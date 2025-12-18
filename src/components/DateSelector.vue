<template>
  <div class="date-selector">
    <div class="header">Заголовок</div>

    <!-- Поле ввода одной даты -->
    <div class="field-group">
      <label>Поле ввода даты</label>
      <div class="input-wrapper">
        <input
          v-model="singleDate"
          type="text"
          readonly
          placeholder="--.--.----"
          @click="showCalendar('single')"
        />
        <button @click="showCalendar('single')" class="calendar-btn">
          🗓️
        </button>
      </div>
    </div>

    <!-- Поле ввода диапазона дат -->
    <div class="field-group">
      <label>Поле ввода диапазона дат</label>
      <div class="input-wrapper">
        <input
          v-model="rangeDisplay"
          type="text"
          readonly
          placeholder="--.--.---- — --.--.----"
          @click="showCalendar('range')"
        />
        <button @click="showCalendar('range')" class="calendar-btn">
          🗓️
        </button>
      </div>
    </div>

    <!-- Модальный календарь -->
    <div v-if="isCalendarVisible" class="modal-overlay">
      <div class="modal-content">
        <div class="modal-header">
          <h3>{{ mode === 'single' ? 'Выберите дату' : 'Выберите диапазон дат' }}</h3>
          <button @click="closeCalendar" class="close-btn">×</button>
        </div>
        <div class="calendar">
          <div class="calendar-header">
            <button @click="prevMonth" class="nav-btn">&lt;</button>
            <span>{{ currentMonthName }} {{ currentYear }}</span>
            <button @click="nextMonth" class="nav-btn">&gt;</button>
          </div>
          <div class="calendar-grid">
            <div class="day-header" v-for="day in ['ПН', 'ВТ', 'СР', 'ЧТ', 'ПТ', 'СБ', 'ВС']" :key="day">
              {{ day }}
            </div>
            <div
              v-for="day in calendarDays"
              :key="day.date?.getTime() || Math.random()"
              :class="{
                'calendar-day': true,
                'today': day.isToday,
                'selected': day.isSelected,
                'in-range': day.isInRange,
                'start-date': day.isStart,
                'end-date': day.isEnd,
                'disabled': day.isDisabled
              }"
              @click="selectDate(day)"
            >
              {{ day.day }}
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button @click="closeCalendar" class="btn-cancel">Отмена</button>
          <button 
            @click="confirmSelection" 
            class="btn-select"
            :disabled="!canConfirm"
          >
            Выбрать
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';

// Текущие даты
const singleDate = ref('');
const rangeStart = ref(null);
const rangeEnd = ref(null);

// Отображение диапазона
const rangeDisplay = computed(() => {
  if (rangeStart.value && rangeEnd.value) {
    return `${formatDate(rangeStart.value)} — ${formatDate(rangeEnd.value)}`;
  }
  return '--.--.---- — --.--.----';
});

// Состояние календаря
const isCalendarVisible = ref(false);
const mode = ref(''); // 'single' или 'range'

// Временные даты при выборе
const tempStart = ref(null);
const tempEnd = ref(null);

// Текущий месяц
const currentDate = new Date();
let currentMonth = ref(currentDate.getMonth());
let currentYear = ref(currentDate.getFullYear());

// Названия месяцев
const monthNames = [
  'Январь', 'Февраль', 'Март', 'Апрель', 'Май', 'Июнь',
  'Июль', 'Август', 'Сентябрь', 'Октябрь', 'Ноябрь', 'Декабрь'
];

const currentMonthName = computed(() => {
  return monthNames[currentMonth.value];
});

// Может ли пользователь подтвердить выбор?
const canConfirm = computed(() => {
  if (mode.value === 'single') {
    return tempStart.value !== null;
  } else if (mode.value === 'range') {
    return tempStart.value !== null && tempEnd.value !== null;
  }
  return false;
});

// Генерация дней календаря
const calendarDays = computed(() => {
  const days = [];
  const firstDay = new Date(currentYear.value, currentMonth.value, 1).getDay();
  const lastDay = new Date(currentYear.value, currentMonth.value + 1, 0).getDate();

  // Дни предыдущего месяца
  for (let i = 0; i < (firstDay === 0 ? 6 : firstDay - 1); i++) {
    days.push(createDayObj(null));
  }

  // Дни текущего месяца
  for (let day = 1; day <= lastDay; day++) {
    const date = new Date(currentYear.value, currentMonth.value, day);
    days.push(createDayObj(date));
  }

  // Дни следующего месяца
  const totalDays = days.length;
  for (let i = 0; i < 42 - totalDays; i++) {
    days.push(createDayObj(null));
  }

  return days;
});

function createDayObj(date) {
  if (!date) {
    return {
      day: '',
      date: null,
      isToday: false,
      isSelected: false,
      isInRange: false,
      isStart: false,
      isEnd: false,
      isDisabled: true
    };
  }

  const today = new Date();
  const isToday = date.toDateString() === today.toDateString();

  let isSelected = false;
  let isInRange = false;
  let isStart = false;
  let isEnd = false;

  if (mode.value === 'single') {
    if (tempStart.value) {
      isSelected = date.toDateString() === tempStart.value.toDateString();
    }
  } else if (mode.value === 'range') {
    if (tempStart.value) {
      isStart = date.toDateString() === tempStart.value.toDateString();
    }
    if (tempEnd.value) {
      isEnd = date.toDateString() === tempEnd.value.toDateString();
    }
    if (tempStart.value && tempEnd.value) {
      const start = tempStart.value < tempEnd.value ? tempStart.value : tempEnd.value;
      const end = tempStart.value < tempEnd.value ? tempEnd.value : tempStart.value;
      isInRange = date >= start && date <= end;
      // Убираем start/end из in-range
      if (isStart || isEnd) {
        isInRange = false;
      }
    }
  }

  return {
    day: date.getDate(),
    date,
    isToday,
    isSelected,
    isInRange,
    isStart,
    isEnd,
    isDisabled: false
  };
}

// Функции управления
const showCalendar = (type) => {
  mode.value = type;
  isCalendarVisible.value = true;

  if (type === 'single') {
    tempStart.value = singleDate.value ? new Date(singleDate.value) : null;
    tempEnd.value = null;
  } else if (type === 'range') {
    tempStart.value = rangeStart.value ? new Date(rangeStart.value) : null;
    tempEnd.value = rangeEnd.value ? new Date(rangeEnd.value) : null;
  }
};

const closeCalendar = () => {
  isCalendarVisible.value = false;
  tempStart.value = null;
  tempEnd.value = null;
};

const prevMonth = () => {
  if (currentMonth.value === 0) {
    currentMonth.value = 11;
    currentYear.value--;
  } else {
    currentMonth.value--;
  }
};

const nextMonth = () => {
  if (currentMonth.value === 11) {
    currentMonth.value = 0;
    currentYear.value++;
  } else {
    currentMonth.value++;
  }
};

const selectDate = (day) => {
  if (day.isDisabled) return;

  if (mode.value === 'single') {
    tempStart.value = day.date;
    tempEnd.value = null;
  } else if (mode.value === 'range') {
    if (!tempStart.value || (tempStart.value && tempEnd.value)) {
      // Начинаем новый выбор
      tempStart.value = day.date;
      tempEnd.value = null;
    } else {
      // Выбираем конец
      tempEnd.value = day.date;
    }
  }
};

const confirmSelection = () => {
  if (mode.value === 'single' && tempStart.value) {
    singleDate.value = formatDate(tempStart.value);
  } else if (mode.value === 'range' && tempStart.value && tempEnd.value) {
    // Сортируем даты
    const start = tempStart.value < tempEnd.value ? tempStart.value : tempEnd.value;
    const end = tempStart.value < tempEnd.value ? tempEnd.value : tempStart.value;
    rangeStart.value = start;
    rangeEnd.value = end;
  }
  closeCalendar();
};

const formatDate = (date) => {
  const day = String(date.getDate()).padStart(2, '0');
  const month = String(date.getMonth() + 1).padStart(2, '0');
  const year = date.getFullYear();
  return `${day}.${month}.${year}`;
};
</script>

<style scoped>
.date-selector {
  max-width: 800px;
  margin: 30px auto;
  padding: 20px;
  font-family: Arial, sans-serif;
}

.header {
  font-size: 18px;
  font-weight: bold;
  margin-bottom: 20px;
}

.field-group {
  margin-bottom: 20px;
}

label {
  display: block;
  margin-bottom: 5px;
  font-weight: bold;
  color: #333;
}

.input-wrapper {
  display: flex;
  align-items: center;
}

.input-wrapper input {
  width: 100%;
  padding: 8px;
  border: 1px solid #b8c45e;
  border-radius: 4px;
  font-size: 14px;
  box-sizing: border-box;
}

.calendar-btn {
  background-color: #effe7d;
  border: none;
  padding: 8px 12px;
  cursor: pointer;
  border-radius: 4px;
  margin-left: 5px;
  color: white;
}

/* Модальное окно */
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
}

.modal-content {
  background: white;
  border-radius: 8px;
  padding: 20px;
  width: 300px;
  max-width: 90%;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 15px;
}

.modal-header h3 {
  margin: 0;
  font-size: 18px;
}

.close-btn {
  background: none;
  border: none;
  font-size: 24px;
  cursor: pointer;
  color: #666;
}

.calendar {
  border: 1px solid #b8c45e;
  border-radius: 8px;
  overflow: hidden;
}

.calendar-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 10px;
  background: #f2f8c2;
}

.nav-btn {
  background: none;
  border: none;
  font-size: 16px;
  cursor: pointer;
  color: #333;
}

.calendar-grid {
  display: grid;
  grid-template-columns: repeat(7, 1fr);
  gap: 2px;
  padding: 10px;
}

.day-header {
  text-align: center;
  font-weight: bold;
  padding: 5px;
  background: #f4f8d4;
}

.calendar-day {
  text-align: center;
  padding: 8px;
  cursor: pointer;
  border: 1px solid #eee;
  transition: background 0.2s;
  font-weight: 500;
  border-radius: 4px;
}

.calendar-day:hover {
  background: #f5f3ff;
}

.calendar-day.today {
  background: #effe7d;
  border: 1px solid #b8c45e;
  font-weight: bold;
}

/* Начало и конец диапазона — яркий цвет */
.calendar-day.start-date,
.calendar-day.end-date {
  background: #effe7d;
  color: black;
  border: 1px solid #b8c45e;
  font-weight: bold;
}

/* Промежуточные дни — тусклый цвет */
.calendar-day.in-range {
  background: #f0fc9a;
  color: black;
  border: 1px solid #f1f7ca;
}

.calendar-day.selected {
  background: #effe7d;
  color: black;
  border: 1px solid #b8c45e;
  font-weight: bold;
}

.calendar-day.disabled {
  background: #fafafa;
  color: #ccc;
  cursor: not-allowed;
  pointer-events: none;
}

.modal-footer {
  display: flex;
  justify-content: space-between;
  margin-top: 20px;
}

.btn-cancel,
.btn-select {
  padding: 8px 16px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-size: 14px;
}

.btn-cancel {
  background: #effe7d;
  color: #333;
}

.btn-cancel:hover {
  background: #b8c45e;
}

.btn-select {
  background: #effe7d;
  color: black;
}

.btn-select:hover:not(:disabled) {
  background: #b8c45e;
}

.btn-select:disabled {
  background: rgb(243, 252, 180);
  cursor: not-allowed;
}
</style>