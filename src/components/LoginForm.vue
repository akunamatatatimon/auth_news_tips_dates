<template>
  <div class="login-container">
    <h2>Авторизация</h2>

    <div class="form-group">
      <label>Логин:</label>
      <input v-model="username" type="text" placeholder="Введите логин" />
    </div>
    <div class="form-group">
      <label>Пароль:</label>
      <input v-model="password" type="password" placeholder="Введите пароль" />
    </div>

    <button @click="login">Войти</button>

    <button v-if="isBiometricAvailable" @click="biometricLogin" class="biometric-btn">
      Вход через биометрию
    </button>

    <div v-if="error" class="error">{{ error }}</div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      username: '',
      password: '',
      error: '',
      isBiometricAvailable: false
    }
  },
  async mounted() {
    this.isBiometricAvailable = !!window.PublicKeyCredential;

    //сохраненные учетные данные
    const savedUser = localStorage.getItem('user');
    if (savedUser) {
      const user = JSON.parse(savedUser);
      this.username = user.username;
      this.password = user.password;
    }
  },
  methods: {
    login() {
      const savedUser = localStorage.getItem('user');
      if (!savedUser) {
        this.error = 'Пользователь не зарегистрирован. Используйте demo / 12345';
        return;
      }

      const user = JSON.parse(savedUser);
      if (this.username === user.username && this.password === user.password) {
        this.error = '';
        this.$emit('login-success');
      } else {
        this.error = 'Логин/пароль неверный';
      }
    },
    async biometricLogin() {
      // Эмуляция биометрии
      try {
        this.error = '';
        await new Promise(resolve => setTimeout(resolve, 1000)); // имитация сканирования

        const savedUser = localStorage.getItem('user');
        if (!savedUser) {
          this.error = 'Биометрия не настроена. Сначала войдите по логину/паролю.';
          return;
        }

        // Успешная биометрия
        this.$emit('login-success');
      } catch (err) {
        this.error = 'Биометрия неверна';
      }
    }
  }
}
</script>

<style scoped>
.login-container {
  max-width: 400px;
  margin: 50px auto;
  padding: 20px;
  border: 1px solid #b8c45e;
  border-radius: 8px;
  background: #fbfdec;
}

.form-group {
  margin: 15px 0;
  text-align: left;
}

label {
  display: block;
  margin-bottom: 5px;
  font-weight: bold;
}

input {
  width: 100%;
  padding: 8px;
  border: 1px solid #b8c45e;
  border-radius: 4px;
}

button {
  width: 100%;
  padding: 10px;
  margin: 10px 0;
  border: none;
  border-radius: 4px;
  background: #effe7d;
  color: black;
  cursor: pointer;
}

button:hover {
  background: #b8c45e;
}

.biometric-btn {
  background: #e9f592;
  color: #333;
}

.biometric-btn:hover {
  background: #b8c45e;
}

.error {
  color: #dc2626;
  margin-top: 15px;
  font-weight: bold;
}
</style>