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
        <p class="text-gray-400 mt-1">Crea tu cuenta de cliente</p>
      </div>

      <div class="bg-white/10 backdrop-blur-sm border border-white/20 rounded-2xl p-8">
        <form @submit.prevent="handleRegister" class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-200 mb-1.5">Nombre completo</label>
            <input
              v-model="nombre"
              type="text"
              class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-500"
              placeholder="Juan García"
              required
            />
            <p v-if="errores.name" class="text-red-400 text-xs mt-1">{{ errores.name[0] }}</p>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-200 mb-1.5">Correo electrónico</label>
            <input
              v-model="email"
              type="email"
              class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-500"
              placeholder="tu@correo.com"
              required
            />
            <p v-if="errores.email" class="text-red-400 text-xs mt-1">{{ errores.email[0] }}</p>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-200 mb-1.5">Teléfono (opcional)</label>
            <input
              v-model="telefono"
              type="tel"
              class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-500"
              placeholder="+34 600 000 000"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-200 mb-1.5">Contraseña</label>
            <input
              v-model="password"
              type="password"
              class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-500"
              placeholder="Mínimo 8 caracteres"
              required
            />
            <p v-if="errores.password" class="text-red-400 text-xs mt-1">{{ errores.password[0] }}</p>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-200 mb-1.5">Confirmar contraseña</label>
            <input
              v-model="passwordConfirm"
              type="password"
              class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-500"
              placeholder="Repite la contraseña"
              required
            />
          </div>

          <div v-if="errorMessage != ''" class="bg-red-500/20 border border-red-500/30 rounded-lg p-3">
            <p class="text-red-300 text-sm">{{ errorMessage }}</p>
          </div>

          <button
            type="submit"
            :disabled="loading"
            class="w-full bg-amber-600 hover:bg-amber-700 disabled:opacity-50 text-white font-semibold py-3 rounded-lg transition-colors mt-2"
          >
            <span v-if="loading">Creando cuenta...</span>
            <span v-else>Crear cuenta</span>
          </button>
        </form>

        <p class="text-center text-gray-400 text-sm mt-6">
          ¿Ya tienes cuenta?
          <RouterLink to="/login" class="text-amber-400 hover:text-amber-300 font-medium">
            Inicia sesión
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
let errores = ref({})
let errorMessage = ref('')
let nombre = ref('')
let email = ref('')
let telefono = ref('')
let password = ref('')
let passwordConfirm = ref('')

async function handleRegister() {
  loading.value = true
  errores.value = {}
  errorMessage.value = ''

  let datos = {
    name: nombre.value,
    email: email.value,
    phone: telefono.value,
    password: password.value,
    password_confirmation: passwordConfirm.value,
  }

  try {
    await authStore.register(datos)
    router.push('/client')
  } catch (error) {
    if (error.response && error.response.status === 422) {
      errores.value = error.response.data.errors
    } else if (error.response && error.response.data && error.response.data.message) {
      errorMessage.value = error.response.data.message
    } else {
      errorMessage.value = 'Error al crear la cuenta.'
    }
  }

  loading.value = false
}
</script>
