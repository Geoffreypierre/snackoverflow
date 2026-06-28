<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, RouterLink } from 'vue-router'
import { api } from '../services/api'

const route = useRoute()
const snack = ref(null)

onMounted(async () => {
  const res = await api.get(`/snacks/${route.params.id}`)
  snack.value = res.data
})
</script>

<template>
  <div v-if="snack">
    <RouterLink to="/" class="back">← Retour à l'accueil</RouterLink>

    <div class="header-snack">
      <div>
        <h1>{{ snack.nom }}</h1>
        <p class="adresse">📍 {{ snack.adresse }}</p>
      </div>
      <div class="big-note">⭐ {{ snack.moyenne }}/5</div>
    </div>

    <h2>Menus proposés :</h2>
    <div class="menu-grid">
      <RouterLink
        v-for="menu in snack.menus"
        :key="menu.id"
        :to="`/menu/${menu.id}`"
        class="menu-card"
      >
        <div class="menu-info">
          <h3>{{ menu.plat }}</h3>
          <p>Avec : {{ menu.accompagnement }}</p>
        </div>
        <div class="menu-meta">
          <span class="prix">{{ menu.prix }} €</span>
          <span class="note-menu">⭐ {{ menu.moyenne }}/5</span>
        </div>
      </RouterLink>
    </div>
  </div>
</template>

<style scoped>
.back {
  text-decoration: none;
  color: #3498db;
  font-weight: bold;
}
.header-snack {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin: 1.5rem 0 3rem 0;
  padding: 2rem;
  background: #ecf0f1;
  border-radius: 12px;
}
.header-snack h1 {
  margin: 0;
  font-size: 2.5rem;
}
.big-note {
  font-size: 2rem;
  font-weight: bold;
  color: #e67e22;
  background: white;
  padding: 10px 20px;
  border-radius: 50px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
}
.menu-grid {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}
.menu-card {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1.5rem;
  border: 1px solid #ddd;
  border-radius: 8px;
  text-decoration: none;
  color: inherit;
  background: white;
}
.menu-card:hover {
  border-color: #3498db;
}
.menu-meta {
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  gap: 8px;
}
.prix {
  font-size: 1.3rem;
  font-weight: bold;
  color: #27ae60;
}
</style>
