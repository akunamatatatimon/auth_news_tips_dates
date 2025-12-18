<template>
  <div id="app">
    <Login v-if="!isLoggedIn" @login-success="handleLoginSuccess" />
    <div v-else class="user-panel">
      <div class="button-group">
        <button @click="show = 'news'">Новости</button>
        <button @click="show = 'note'">Заметки</button>
        <button @click="show = 'date'">Выбор даты</button>
        <button @click="handleLogout" class="logout-btn">🚪 Выйти</button>
      </div>

      <div class="content">
        <News v-if="show === 'news'" />
        <NoteApp v-else-if="show === 'note'" />
        <DateSelector v-else-if="show === 'date'" />
      </div>
    </div>
  </div>
</template>

<script>
import Login from './components/LoginForm.vue'
import News from './components/NewsPage.vue'
import NoteApp from './components/NoteApp.vue'
import DateSelector from './components/DateSelector.vue'

export default {
  name: 'App',
  components: {
    Login,
    News,
    NoteApp,
    DateSelector
  },
  data() {
    return {
      isLoggedIn: false,
      show: 'news'
    }
  },
  created() {
    const savedUser = localStorage.getItem('user');
    if (!savedUser) {
      localStorage.setItem('user', JSON.stringify({
        username: 'demo',
        password: '12345'
      }));
    }
  },
  methods: {
    handleLoginSuccess() {
      this.isLoggedIn = true;
      console.log('✅ Успешный вход. isLoggedIn = true');
    },
    handleLogout() {
      this.isLoggedIn = false;
      console.log('🚪 Выход из системы. isLoggedIn = false');
    }
  }
}
</script>

<style>
#app {
  font-family: Avenir, Helvetica, Arial, sans-serif;
  color: #2c3e50;
  padding: 20px;
}

.user-panel {
  max-width: 1000px;
  margin: 0 auto;
}

.button-group {
  margin-bottom: 20px;
}

button {
  margin: 5px;
  padding: 10px 16px;
  border: none;
  border-radius: 6px;
  background: #effe7d;
  color: black;
  cursor: pointer;
  font-size: 16px;
}

button:hover {
  background: #b8c45e;
}

.logout-btn {
  background: #e74c3c;
}

.logout-btn:hover {
  background: #c0392b;
}

.content {
  padding: 20px;
  border: 1px solid #eee;
  border-radius: 8px;
  background: #fafafa;
}
</style>