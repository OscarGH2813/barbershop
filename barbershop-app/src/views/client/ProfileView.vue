<template>
  <div class="p-8 max-w-lg">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Mi perfil</h1>

    <div class="card">
      <form @submit.prevent="guardarPerfil" class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1.5">Nombre</label>
          <input v-model="nombre" type="text" class="input-field" />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
          <input v-model="email" type="email" class="input-field" />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1.5">Teléfono</label>
          <input v-model="telefono" type="tel" class="input-field" />
        </div>

        <div v-if="mensajeOk != ''" class="bg-green-50 border border-green-200 rounded-lg p-3 text-green-700 text-sm">
          {{ mensajeOk }}
        </div>

        <button type="submit" :disabled="guardando" class="btn-primary w-full">
          <span v-if="guardando">Guardando...</span>
          <span v-else>Guardar cambios</span>
        </button>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth.store'
import http from '@/services/http'

let authStore = useAuthStore()
let guardando = ref(false)
let mensajeOk = ref('')
let nombre = ref('')
let email = ref('')
let telefono = ref('')

onMounted(function() {
  if (authStore.user) {
    nombre.value = authStore.user.name ? authStore.user.name : ''
    email.value = authStore.user.email ? authStore.user.email : ''
    telefono.value = authStore.user.phone ? authStore.user.phone : ''
  }
})

async function guardarPerfil() {
  guardando.value = true
  mensajeOk.value = ''
  try {
    const respuesta = await http.put('/client/profile', {
      name: nombre.value,
      email: email.value,
      phone: telefono.value,
    })
    authStore.user = respuesta.data.user
    mensajeOk.value = 'Perfil actualizado correctamente.'
  } catch (error) {
    console.log('error al guardar perfil', error)
  }
  guardando.value = false
}
</script>
