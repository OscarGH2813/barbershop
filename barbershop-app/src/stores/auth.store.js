import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { authService } from '@/services/auth.service'

export const useAuthStore = defineStore('auth', () => {
  let user = ref(null)
  let token = ref(localStorage.getItem('auth_token'))

  const isAuthenticated = computed(() => {
    if (token.value && user.value) {
      return true
    }
    return false
  })

  const userRole = computed(() => {
    if (!user.value) return null
    if (!user.value.roles) return null
    if (user.value.roles.length === 0) return null
    return user.value.roles[0]
  })

  const isAdmin = computed(() => userRole.value === 'admin')
  const isBarber = computed(() => userRole.value === 'barber')
  const isClient = computed(() => userRole.value === 'client')

  async function register(data) {
    const result = await authService.register(data)
    token.value = result.token
    user.value = result.user
    localStorage.setItem('auth_token', result.token)
    return result
  }

  async function login(email, password) {
    const result = await authService.login(email, password)
    token.value = result.token
    user.value = result.user
    localStorage.setItem('auth_token', result.token)
    return result
  }

  async function logout() {
    try {
      await authService.logout()
    } catch (error) {
      console.log('error al cerrar sesion', error)
    }
    token.value = null
    user.value = null
    localStorage.removeItem('auth_token')
  }

  async function fetchMe() {
    try {
      const result = await authService.me()
      user.value = result.user
    } catch (error) {
      token.value = null
      user.value = null
      localStorage.removeItem('auth_token')
    }
  }

  return {
    user,
    token,
    isAuthenticated,
    userRole,
    isAdmin,
    isBarber,
    isClient,
    register,
    login,
    logout,
    fetchMe,
  }
})
