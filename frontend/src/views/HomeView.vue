<script setup>
import { ref, onMounted } from 'vue'
import { api } from '../services/api'
import { RouterLink } from 'vue-router'

const topSnacks = ref([])
const allSnacks = ref([])
const loading = ref(true)

onMounted(async () => {
  try {
    // Appels simultanés vers Symfony
    const [resTop, resAll] = await Promise.all([api.get('/snacks/top'), api.get('/snacks')])
    topSnacks.value = resTop.data
    allSnacks.value = resAll.data
  } catch (e) {
    console.error('Erreur API Symfony:', e)
  } finally {
    loading.value = false
  }
})
</script>

<template>
  <div v-if="loading">Chargement des snacks...</div>
  <div v-else>
    <section class="top-section">
      <h2>🏆 Les 3 Snacks du mois</h2>
      <div class="grid top-grid">
        <RouterLink
          v-for="snack in topSnacks"
          :key="snack.id"
          :to="`/snack/${snack.id}`"
          class="card top-card"
        >
          <h3>{{ snack.nom }}</h3>
          <p class="note">⭐ {{ snack.moyenne }}/5</p>
        </RouterLink>
      </div>
    </section>

    <hr />

    <section>
      <h2>Tous nos Snacks répertoriés</h2>
      <div class="grid">
        <RouterLink
          v-for="snack in allSnacks"
          :key="snack.id"
          :to="`/snack/${snack.id}`"
          class="card"
        >
          <h3>{{ snack.nom }}</h3>
          <p class="adresse">📍 {{ snack.adresse }}</p>
          <span class="badge">⭐ {{ snack.moyenne }}/5</span>
        </RouterLink>
      </div>
    </section>
  </div>
</template>

<style scoped>
.grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 1.5rem;
  margin-top: 1rem;
}
.card {
  border: 1px solid #ddd;
  padding: 1.5rem;
  border-radius: 8px;
  text-decoration: none;
  color: #333;
  transition:
    transform 0.2s,
    box-shadow 0.2s;
  background: white;
  display: block;
}
.card:hover {
  transform: translateY(-4px);
  box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
}
.top-card {
  border: 2px solid #f39c12;
  background: #fffdf9;
}
.note,
.badge {
  font-weight: bold;
  color: #d35400;
  font-size: 1.2rem;
}
.adresse {
  color: #7f8c8d;
  font-size: 0.9rem;
  margin: 8px 0;
}
hr {
  margin: 3rem 0;
  border: 0;
  border-top: 1px solid #eee;
}
</style>
