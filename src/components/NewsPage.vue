<template>
  <div class="news-container">
    <h2>Новости</h2>
    <button @click="loadNews">Показать новости</button>

    <div v-if="loading">Загрузка...</div>

    <div v-for="news in newsList" :key="news.id" class="news-item">
      <h3>{{ news.title }}</h3>
      <img :src="news.image" :alt="news.title" />
      <p>{{ news.preview }}</p>
    </div>
  </div>
</template>

<script>
export default {
  name: 'NewsPage',
  data() {
    return {
      newsList: [],
      loading: false,
      // --- Данные новостей вынесены сюда ---
      allNews: [
        {
          id: 1,
          title: 'Песков: Россия продолжит спецоперацию, раз Украина не хочет переговоров',
          image: 'https://avatars.dzeninfra.ru/get-ynews/271828/38afe89a1a947a790c0ea49995f12544/366x183',
          preview: 'Представитель Кремля отметил, что за неимением возможности дальше вести разговор с другой стороной Россия продолжит специальную военную операцию...'
        },
        {
          id: 2,
          title: 'Яну Троянову просят приговорить к девяти годам колонии заочно',
          image: 'https://avatars.dzeninfra.ru/get-ynews/271828/c99898c12526f91c8b6485af118e3519/366x183',
          preview: '"Прошу признать Троянову виновной и заочно назначить ей наказание в виде девяти лет лишения свободы в исправительной колонии общего режима, со штрафом...'
        },
        {
          id: 3,
          title: 'Прокуратура нашла в Туле опасные трамвайные рельсы',
          image: 'https://avatars.dzeninfra.ru/get-ynews/271828/c64af6bb5a5f4844c32460986fb4a420/366x183',
          preview: 'При обследовании трамвайных путей на улицах областного центра были выявлены нарушения требований законодательства о безопасной эксплуатации.'
        }
      ]
      // ------------------------------------
    }
  },
  methods: {
    async loadNews() {
      this.loading = true;
      // Убираем fetch, просто присваиваем данные
      this.newsList = this.allNews;
      this.loading = false;
    },
    logout() {
      this.$emit('logout');
    }
  }
}
</script>

<style scoped>
/* Твой CSS остаётся без изменений */
.news-container {
  max-width: 800px;
  margin: 30px auto;
  padding: 20px;
}

.news-item {
  border: 1px solid #b8c45e;
  margin: 20px auto;
  padding: 20px;
  border-radius: 8px;
  text-align: left;
  max-width: 600px;
  background: #faf5ff;
}

.news-item img {
  margin: 10px 0;
  max-width: 100%;
  height: auto;
}

button {
  background: #effe7d;
  color: black;
  border: none;
  padding: 10px 15px;
  border-radius: 6px;
  cursor: pointer;
}

button:hover {
  background: #b8c45e;
}
</style>