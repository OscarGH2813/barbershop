<template>
  <div
    class="min-h-screen flex items-center justify-center p-4 relative"
    style="background-image: url('/nivel-cero-bg.jpg'); background-size: cover; background-position: center top;"
  >
    <div class="absolute inset-0 bg-black/60"></div>
    <div class="w-full max-w-md relative z-10">
      <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-20 h-20 rounded-2xl mb-4 overflow-hidden">
          <img src="/favicon.ico" alt="Nivel Cero" class="w-full h-full object-contain" />
        </div>
        <h1 class="text-3xl font-bold text-white">Nivel Cero</h1>
        <p class="text-gray-400 mt-1">Inicia sesión en tu cuenta</p>
      </div>

      <div class="bg-white/10 backdrop-blur-sm border border-white/20 rounded-2xl p-8">
        <form @submit.prevent="handleLogin" class="space-y-5">
          <div>
            <label class="block text-sm font-medium text-gray-200 mb-1.5">Correo electrónico</label>
            <input
              v-model="email"
              type="email"
              autocomplete="email"
              class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent"
              placeholder="tu@correo.com"
              required
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-200 mb-1.5">Contraseña</label>
            <input
              v-model="password"
              type="password"
              autocomplete="current-password"
              class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent"
              placeholder="••••••••"
              required
            />
          </div>

          <div v-if="errorMessage != ''" class="bg-red-500/20 border border-red-500/30 rounded-lg p-3">
            <p class="text-red-300 text-sm">{{ errorMessage }}</p>
          </div>

          <button
            type="submit"
            :disabled="loading"
            class="w-full bg-amber-600 hover:bg-amber-700 disabled:opacity-50 text-white font-semibold py-3 rounded-lg transition-colors duration-200"
          >
            <span v-if="loading">Iniciando sesión...</span>
            <span v-else>Iniciar sesión</span>
          </button>
        </form>

        <p class="text-center text-gray-400 text-sm mt-6">
          ¿No tienes cuenta?
          <RouterLink to="/register" class="text-amber-400 hover:text-amber-300 font-medium">
            Regístrate aquí
          </RouterLink>
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth.store'

let router = useRouter()
let authStore = useAuthStore()
let loading = ref(false)
let errorMessage = ref('')
let email = ref('')
let password = ref('')

async function handleLogin() {
  loading.value = true
  errorMessage.value = ''

  try {
    await authStore.login(email.value, password.value)

    if (authStore.userRole === 'admin') {
      router.push('/admin')
    } else if (authStore.userRole === 'barber') {
      router.push('/barber')
    } else {
      router.push('/client')
    }
  } catch (error) {
    if (error.response && error.response.data && error.response.data.message) {
      errorMessage.value = error.response.data.message
    } else {
      errorMessage.value = 'Error al iniciar sesión.'
    }
  }

  loading.value = false
}
</script>
