<template>
  <div id="app">
    <header>
      <nav class="navbar">
        <div class="logo">
          <RouterLink to="/">SnackOverflow</RouterLink>
        </div>

        <div class="nav-links">
          <RouterLink to="/">Accueil</RouterLink>
        </div>

        <div class="auth-zone">
          <template v-if="authStore.user">
            <span class="user-pill">
              👤 <strong>{{ authStore.user.prenom }}</strong>
            </span>
            <button @click="handleLogout" class="btn-logout">Déconnexion</button>
          </template>

          <template v-else>
            <RouterLink to="/auth" class="btn-login"> 🔑 Connexion / Inscription </RouterLink>
          </template>
        </div>
      </nav>
    </header>

    <main>
      <RouterView />
    </main>
  </div>
</template>

<script setup>
import { RouterLink, RouterView, useRouter } from 'vue-router'
import { authStore } from './services/auth'

const router = useRouter()

const handleLogout = () => {
  authStore.logout()
  router.push('/auth')
}
</script>

<style>
/* Reset minimal et styles globaux */
body {
  margin: 0;
  font-family: 'Segoe UI', sans-serif;
  background-color: #f4f7f6;
}

.navbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1rem 2rem;
  background: #2c3e50;
  color: white;
}

.nav-links a {
  color: white;
  text-decoration: none;
  margin-right: 1rem;
}

.auth-zone {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.user-pill {
  background: #34495e;
  padding: 0.5rem 1rem;
  border-radius: 20px;
  font-size: 0.9rem;
}

.btn-logout {
  background: #e74c3c;
  border: none;
  color: white;
  padding: 0.5rem 1rem;
  border-radius: 4px;
  cursor: pointer;
  font-size: 0.8rem;
}

.btn-login {
  background: #27ae60;
  color: white;
  padding: 0.6rem 1.2rem;
  border-radius: 4px;
  text-decoration: none;
  font-weight: bold;
}

main {
  padding: 2rem;
}
</style>
