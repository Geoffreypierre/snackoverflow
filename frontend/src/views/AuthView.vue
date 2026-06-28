<script setup>
import { ref } from 'vue'
import { authStore } from '../services/auth'
import { api } from '../services/api'
import { useRouter } from 'vue-router'

const router = useRouter()
const mode = ref('login')

const loginForm = ref({ email: '', password: '' })
const regForm = ref({ nom: '', prenom: '', email: '', password: '' })

const erreur = ref('')
const succes = ref('')

const seConnecter = async () => {
  erreur.value = ''
  try {
    await authStore.login(loginForm.value)
    router.push('/')
  } catch (e) {
    erreur.value = 'Email ou mot de passe incorrect.'
  }
}

const sInscrire = async () => {
  erreur.value = ''
  succes.value = ''
  try {
    const res = await api.post('/register', regForm.value)
    succes.value = res.data.statut
    mode.value = 'login'
  } catch (e) {
    erreur.value = e.response?.data?.erreur || "Erreur lors de l'inscription"
  }
}
</script>

<template>
  <div class="auth-container">
    <div class="tabs">
      <button :class="{ active: mode === 'login' }" @click="mode = 'login'">Connexion</button>
      <button :class="{ active: mode === 'register' }" @click="mode = 'register'">
        Inscription
      </button>
    </div>

    <p v-if="erreur" class="alert error">{{ erreur }}</p>
    <p v-if="succes" class="alert success">{{ succes }}</p>

    <form v-if="mode === 'login'" @submit.prevent="seConnecter" class="form">
      <h3>Connexion</h3>
      <input v-model="loginForm.email" type="email" placeholder="Email" required />
      <input v-model="loginForm.password" type="password" placeholder="Mot de passe" required />
      <button type="submit" class="btn-primary">Se connecter</button>
      <p class="toggle-link">
        Pas encore de compte ? <a @click="mode = 'register'">Inscrivez-vous ici</a>
      </p>
    </form>

    <form v-else @submit.prevent="sInscrire" class="form">
      <h3>Inscription</h3>
      <input v-model="regForm.prenom" type="text" placeholder="Prénom" required />
      <input v-model="regForm.nom" type="text" placeholder="Nom" required />
      <input v-model="regForm.email" type="email" placeholder="Email" required />
      <input v-model="regForm.password" type="password" placeholder="Mot de passe" required />
      <button type="submit" class="btn-primary">Créer mon compte</button>
      <p class="toggle-link">Déjà inscrit ? <a @click="mode = 'login'">Connectez-vous</a></p>
    </form>
  </div>
</template>
