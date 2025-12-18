<template>
  <div class="calculator-container">
    <h2>🚗 Расчёт маршрута (ymaps API)</h2>

    <div class="form-group">
      <label>📍 Точка 1</label>
      <input v-model="point1" type="text" placeholder="Москва" />
    </div>

    <div class="form-group">
      <label>📍 Точка 2</label>
      <input v-model="point2" type="text" placeholder="Тула" />
    </div>

    <div class="form-group">
      <label>📍 Точка 3</label>
      <input v-model="point3" type="text" placeholder="Воронеж" />
    </div>

    <div class="form-group">
      <label>📍 Точка 4</label>
      <input v-model="point4" type="text" placeholder="Ростов-на-Дону" />
    </div>

    <div class="form-group">
      <label>⛽ Расход топлива (л/100 км)</label>
      <input v-model.number="fuelConsumption" type="number" min="1" step="0.1" placeholder="7.5" />
    </div>

    <button @click="calculateRoute" class="btn-calculate" :disabled="isLoading">
      {{ isLoading ? 'Строим маршрут...' : 'Построить маршрут' }}
    </button>

    <div v-if="error" class="error">{{ error }}</div>

    <div v-if="result" class="result">
      <h3>📊 Результаты расчёта</h3>
      <p><strong>Маршрут:</strong> {{ result.route }}</p>
      <p><strong>Общее расстояние:</strong> {{ result.totalDistance }} км</p>
      <p><strong>Общее время:</strong> {{ result.totalTime }}</p>
      <p><strong>Расход топлива:</strong> {{ result.totalFuel }} л</p>
      <p><strong>Стоимость:</strong> {{ result.cost }} ₽</p>
    </div>

    <div ref="mapContainer" class="map"></div>
  </div>
</template>

<script>
export default {
  name: 'RouteCalc',
  data() {
    return {
      point1: 'улица Корнеева, 2, Болохово, городское поселение Болохово, Киреевский район, Тульская область',
      point2: 'Первомайская улица, 9, Болохово, городское поселение Болохово Киреевский район, Тульская область',
      point3: 'проспект Ленина, 125к3, Тула',
      point4: 'Советская улица, 96, Тула',
      fuelConsumption: 7.3,
      result: null,
      error: null,
      isLoading: false,
      map: null,
      currentRoute: null,
      ymapsReady: false
    }
  },
    async mounted() {
    // Ждём загрузки ymaps
    while (!window.ymaps) {
      await new Promise(resolve => setTimeout(resolve, 100));
    }

    // Ждём готовности API
    await new Promise(resolve => {
      window.ymaps.ready(resolve);
    });

    // Инициализируем карту
    await this.initMap();
  },
  beforeUnmount() {
    if (this.currentRoute) {
      this.map.geoObjects.remove(this.currentRoute);
    }
    if (this.map) {
      this.map.destroy();
    }
  },
  methods: {
  async initMap() {
      if (this.map) return;

      await this.$nextTick();

      if (!this.$refs.mapContainer) {
        this.error = 'Ошибка: контейнер карты не найден';
        return;
      }

      try {
        this.map = new window.ymaps.Map(this.$refs.mapContainer, {
          center: [54.2, 37.6],
          zoom: 9,
          controls: ['zoomControl', 'fullscreenControl']
        });
      } catch (err) {
        console.error('Ошибка инициализации карты:', err);
        this.error = 'Ошибка: не удалось инициализировать карту';
      }
    },

    async calculateRoute() {
      const points = [this.point1, this.point2, this.point3, this.point4].filter(p => p.trim());

      if (points.length < 2) {
        this.error = 'Введите хотя бы 2 точки';
        return;
      }

      this.isLoading = true;
      this.error = null;
      try {
      // Удаляем старый маршрут
        if (this.currentRoute) {
          this.map.geoObjects.remove(this.currentRoute);
          this.currentRoute = null;
        }

        const geocodedPoints = [];
        const normalizedNames = [];

        for (const point of points) {
          const response = await window.ymaps.geocode(point, { results: 1 });
          const firstResult = response.geoObjects.get(0);
          if (!firstResult) {
            throw new Error(`Не удалось найти адрес: ${point}`);
          }
          geocodedPoints.push(firstResult.geometry.getCoordinates());
          normalizedNames.push(firstResult.getAddressLine());
        }

        // Создаём маршрут по координатам
        this.currentRoute = new window.ymaps.multiRouter.MultiRoute({
          referencePoints: geocodedPoints,
          params: { routingMode: 'auto' }
        }, {
          boundsAutoApply: true,
          routeActiveStrokeWidth: 6
        });

        const multiRoute = this.currentRoute;
        this.map.geoObjects.add(multiRoute);

        // После успешного построения маршрута:
        await new Promise((resolve, reject) => {

          const timeout = setTimeout(() => {
            reject();
          }, 1000);
          multiRoute.model.events.add('requestsuccess', () => {
            clearTimeout(timeout);
            resolve();
          });
          multiRoute.model.events.add('requestfail', () => {
            clearTimeout(timeout);
            reject();
          });
        });

        // Получаем активный маршрут
        const activeRoute = multiRoute.getActiveRoute();
        if (!activeRoute) {
          throw new Error('Активный маршрут не найден');
        }

        // Проверяем, что у маршрута есть пути
        const totalDistanceMeters = activeRoute.properties.get('distance').value;
        const totalDurationSeconds = (
          activeRoute.properties.get('durationInTraffic') ||
          activeRoute.properties.get('duration')
        ).value;

        // Расчёты
        const distanceKm = totalDistanceMeters / 1000;
        const fuelUsed = (distanceKm * this.fuelConsumption) / 100;
        const cost = Math.round(fuelUsed * 60); // цена топлива 60 руб/л

        const hours = Math.floor(totalDurationSeconds / 3600);
        const minutes = Math.floor((totalDurationSeconds % 3600) / 60);
        const timeFormatted = `${hours} ч ${minutes} мин`;

        this.result = {
            //route: routeString,
            totalDistance: distanceKm,
            totalTime: timeFormatted,
            totalFuel: fuelUsed,
            cost: cost
          };

        if (distanceKm === 0) {
          throw new Error('Не удалось рассчитать расстояние. Проверьте адреса.');
        }

        

        try {
          this.map.setBounds(this.currentRoute.getBounds(), { 
            checkZoomRange: true, 
            zoomMargin: 40 
          });
        } catch (e) {
          console.warn('Не удалось установить границы карты');
        }

      } catch (err) {
        console.error('🚨 Ошибка построения маршрута:', err);
        this.error = `Ошибка: ${err.message || 'Не удалось построить маршрут'}`;
      } finally {
        this.isLoading = false;
      }
    }
  }
}
</script>

<style scoped>
.calculator-container {
  max-width: 800px;
  margin: 0 auto;
  padding: 20px;
  font-family: Arial, sans-serif;
}

.form-group {
  margin-bottom: 15px;
}

label {
  display: block;
  margin-bottom: 5px;
  font-weight: bold;
  color: #333;
}

input[type="text"],
input[type="number"] {
  width: 100%;
  padding: 10px;
  border: 1px solid #a78bfa;
  border-radius: 4px;
  font-size: 16px;
  box-sizing: border-box;
}

.btn-calculate {
  background-color: #8b5cf6;
  color: white;
  border: none;
  padding: 12px 24px;
  font-size: 16px;
  border-radius: 6px;
  cursor: pointer;
  margin: 15px 0;
  font-weight: bold;
}

.btn-calculate:hover:not(:disabled) {
  background-color: #7c3aed;
}

.btn-calculate:disabled {
  background-color: #c4b5fd;
  cursor: not-allowed;
}

.error {
  color: #dc2626;
  background: #fecaca;
  padding: 10px;
  border-radius: 4px;
  margin: 10px 0;
  font-weight: bold;
}

.result {
  background: #ddd6fe;
  padding: 15px;
  border-radius: 8px;
  margin: 20px 0;
  border-left: 4px solid #8b5cf6;
}

.result p {
  margin: 5px 0;
  font-size: 16px;
}

.map {
  width: 100%;
  height: 400px;
  margin-top: 20px;
  border: 1px solid #a78bfa;
  border-radius: 8px;
}
</style>