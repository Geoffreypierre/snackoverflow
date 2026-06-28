<script setup>
import { ref, onMounted, computed } from 'vue'
import { useRoute, RouterLink } from 'vue-router'
import { api } from '../services/api'
import { authStore } from '../services/auth'

const route = useRoute()
const menu = ref(null)

// Formulaire
const formNote = ref(5)
const formDesc = ref('')
const erreurApi = ref('')
const envoiEnCours = ref(false)

const chargerMenu = async () => {
  const res = await api.get(`/menus/${route.params.id}`)
  menu.value = res.data
}

onMounted(chargerMenu)

// Tri des avis du plus récent au plus vieux
const avisTries = computed(() => {
  if (!menu.value?.avis) return []
  return [...menu.value.avis].sort((a, b) => new Date(b.date) - new Date(a.date))
})

const posterAvis = async () => {
  erreurApi.value = ''
  envoiEnCours.value = true

  try {
    await api.post('/avis', {
      userId: authStore.user.id,
      menuId: menu.value.id,
      note: formNote.value,
      description: formDesc.value,
    })

    formDesc.value = ''
    await chargerMenu() // On recharge les données pour voir l'avis apparaître !
  } catch (error) {
    if (error.response?.status === 429) {
      erreurApi.value = "⏳ Règle des 24h : Vous avez déjà posté un avis aujourd'hui !"
    } else {
      erreurApi.value = "Une erreur est survenue lors de l'envoi."
    }
  } finally {
    envoiEnCours.value = false
  }
}
</script>

<template>
  <div v-if="menu">
    <RouterLink :to="`/snack/${menu.snackId}`" class="back">← Retour au Snack</RouterLink>

    <div class="compo-box">
      <div class="head">
        <h1>🍽️ Détail du Menu</h1>
        <span class="score">⭐ {{ menu.moyenne }}/5</span>
      </div>

      <ul class="details">
        <li><strong>Entrée :</strong> {{ menu.entree || 'Aucune' }}</li>
        <li><strong>Plat principal :</strong> {{ menu.plat }}</li>
        <li><strong>Accompagnement :</strong> {{ menu.accompagnement }}</li>
        <li><strong>Boisson :</strong> {{ menu.boisson }}</li>
        <li><strong>Dessert :</strong> {{ menu.dessert }}</li>
        <li class="tag-prix">Prix : {{ menu.prix }} €</li>
      </ul>
    </div>

    <div class="form-zone">
      <h3>Donner votre avis sur ce menu</h3>

      <div v-if="!authStore.user" class="alerte-co">
        🔒 Vous devez être connecté en haut à droite pour noter ce menu.
      </div>

      <form v-else @submit.prevent="posterAvis" class="form">
        <div class="row">
          <label>Votre Note :</label>
          <select v-model="formNote">
            <option :value="5">⭐⭐⭐⭐⭐ (5/5)</option>
            <option :value="4">⭐⭐⭐⭐ (4/5)</option>
            <option :value="3">⭐⭐⭐ (3/5)</option>
            <option :value="2">⭐⭐ (2/5)</option>
            <option :value="1">⭐ (1/5 - Infect)</option>
          </select>
        </div>

        <textarea
          v-model="formDesc"
          placeholder="Décrivez votre expérience (cuisson, quantité, accueil...)"
          required
          rows="3"
        ></textarea>

        <p v-if="erreurApi" class="err">{{ erreurApi }}</p>

        <button type="submit" :disabled="envoiEnCours">Publier mon avis</button>
      </form>
    </div>

    <h3 class="titre-avis">Avis des utilisateurs ({{ avisTries.length }})</h3>
    <div class="avis-list">
      <div v-for="avis in avisTries" :key="avis.id" class="avis-card">
        <div class="avis-top">
          <strong>👤 {{ avis.user.prenom }} {{ avis.user.nom }}</strong>
          <span>⭐ {{ avis.note }}/5</span>
        </div>
        <p>{{ avis.description }}</p>
        <small>{{ new Date(avis.date).toLocaleDateString('fr-FR') }}</small>
      </div>
    </div>
  </div>
</template>

<style scoped>
.back {
  text-decoration: none;
  color: #3498db;
  font-weight: bold;
  display: inline-block;
  margin-bottom: 1rem;
}
.compo-box {
  background: white;
  border: 1px solid #ddd;
  border-radius: 8px;
  padding: 2rem;
  margin-bottom: 2rem;
}
.head {
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 2px solid #eee;
  padding-bottom: 1rem;
}
.score {
  font-size: 1.8rem;
  font-weight: bold;
  color: #e67e22;
}
.details {
  list-style: none;
  padding: 0;
  font-size: 1.1rem;
  line-height: 2;
  margin-top: 1.5rem;
}
.tag-prix {
  font-size: 1.4rem;
  font-weight: bold;
  color: #27ae60;
  margin-top: 1rem;
}

.form-zone {
  background: #f8f9fa;
  padding: 1.5rem;
  border-radius: 8px;
  border-left: 4px solid #3498db;
  margin-bottom: 3rem;
}
.alerte-co {
  color: #7f8c8d;
  font-style: italic;
}
.form {
  display: flex;
  flex-direction: column;
  gap: 1rem;
  margin-top: 1rem;
}
.row {
  display: flex;
  gap: 1rem;
  align-items: center;
  font-weight: bold;
}
textarea,
select {
  padding: 8px;
  border-radius: 4px;
  border: 1px solid #ccc;
  font-family: inherit;
}
button {
  align-self: flex-start;
  background: #3498db;
  color: white;
  border: none;
  padding: 10px 20px;
  border-radius: 4px;
  cursor: pointer;
  font-weight: bold;
}
button:disabled {
  background: #95a5a6;
}
.err {
  color: #e74c3c;
  font-weight: bold;
  margin: 0;
}

.titre-avis {
  border-bottom: 2px solid #333;
  padding-bottom: 8px;
}
.avis-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
  margin-top: 1rem;
}
.avis-card {
  background: white;
  border: 1px solid #eee;
  padding: 1rem;
  border-radius: 6px;
}
.avis-top {
  display: flex;
  justify-content: space-between;
  margin-bottom: 8px;
  color: #2c3e50;
}
small {
  color: #95a5a6;
}
</style>
