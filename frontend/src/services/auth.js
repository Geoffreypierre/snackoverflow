import { reactive } from 'vue'
import { api } from './api'

export const authStore = reactive({
  user: JSON.parse(localStorage.getItem('user')) || null,
  token: localStorage.getItem('jwt_token') || null,

  async login(credentials) {
    const res = await api.post('/login', credentials)
    const token = res.data.token

    localStorage.setItem('jwt_token', token)
    this.token = token

    await new Promise(resolve => setTimeout(resolve, 0))

    const meRes = await api.get('/me')
    this.user = meRes.data
    localStorage.setItem('user', JSON.stringify(this.user))
  },

  logout() {
    this.user = null
    this.token = null
    localStorage.removeItem('user')
    localStorage.removeItem('jwt_token')
  }
})
