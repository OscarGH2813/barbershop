import axios from 'axios'
import router from '@/router'

const http = axios.create({
  baseURL: '/api',
  headers: {
    'Content-Type': 'application/json',
    'Accept':       'application/json',
  },
})

// Interceptor de REQUEST: añade el token Bearer si existe
http.interceptors.request.use((config) => {
  const token = localStorage.getItem('auth_token')
  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }
  return config
})

// Interceptor de RESPONSE: manejo centralizado de errores
http.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      // Token expirado o inválido: limpiar sesión y redirigir al login
      localStorage.removeItem('auth_token')
      router.push({ name: 'login' })
    }

    if (error.response?.status === 403) {
      router.push({ name: 'unauthorized' })
    }

    return Promise.reject(error)
  }
)

export default http
