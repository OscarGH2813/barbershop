<template>
  <div class="p-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Usuarios</h1>

    <div class="flex gap-3 mb-6">
      <input
        v-model="busqueda"
        type="text"
        placeholder="Buscar por nombre o email..."
        class="input-field max-w-xs"
        @input="buscarConRetraso"
      />
      <select v-model="filtroRol" class="input-field max-w-36" @change="cargarUsuarios">
        <option value="">Todos los roles</option>
        <option value="client">Clientes</option>
        <option value="barber">Barberos</option>
        <option value="admin">Admins</option>
      </select>
    </div>

    <div class="card overflow-hidden p-0">
      <table class="w-full text-sm">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left font-medium text-gray-500">Usuario</th>
            <th class="px-6 py-3 text-left font-medium text-gray-500">Rol</th>
            <th class="px-6 py-3 text-left font-medium text-gray-500">Estado</th>
            <th class="px-6 py-3 text-left font-medium text-gray-500">Registrado</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <tr v-for="u in usuarios" :key="u.id" class="hover:bg-gray-50">
            <td class="px-6 py-4">
              <p class="font-medium">{{ u.name }}</p>
              <p class="text-xs text-gray-400">{{ u.email }}</p>
            </td>
            <td class="px-6 py-4">
              <span class="text-xs font-medium bg-gray-100 text-gray-700 px-2 py-0.5 rounded">
                {{ u.roles && u.roles.length > 0 ? u.roles[0] : '—' }}
              </span>
            </td>
            <td class="px-6 py-4">
              <span v-if="u.is_active" class="badge-confirmed">Activo</span>
              <span v-else class="badge-cancelled">Inactivo</span>
            </td>
            <td class="px-6 py-4 text-gray-500">
              {{ new Date(u.created_at).toLocaleDateString('es-ES') }}
            </td>
          </tr>
        </tbody>
      </table>

      <div v-if="meta.last_page > 1" class="flex justify-between items-center px-6 py-4 border-t border-gray-100">
        <button @click="paginaAnterior" :disabled="paginaActual === 1" class="btn-secondary text-sm">Anterior</button>
        <span class="text-sm text-gray-500">Página {{ meta.current_page }} de {{ meta.last_page }}</span>
        <button @click="paginaSiguiente" :disabled="paginaActual === meta.last_page" class="btn-secondary text-sm">Siguiente</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import http from '@/services/http'

let usuarios = ref([])
let meta = ref({ current_page: 1, last_page: 1, total: 0 })
let cargando = ref(false)
let busqueda = ref('')
let filtroRol = ref('')
let paginaActual = ref(1)
let timerBusqueda = null

onMounted(function() {
  cargarUsuarios()
})

async function cargarUsuarios() {
  cargando.value = true
  try {
    const respuesta = await http.get('/admin/users', {
      params: {
        search: busqueda.value,
        role: filtroRol.value,
        page: paginaActual.value
      }
    })
    usuarios.value = respuesta.data.users
    meta.value = respuesta.data.meta
  } catch (error) {
    console.log('error cargando usuarios', error)
  }
  cargando.value = false
}

function buscarConRetraso() {
  clearTimeout(timerBusqueda)
  timerBusqueda = setTimeout(function() {
    cargarUsuarios()
  }, 400)
}

function paginaAnterior() {
  paginaActual.value = paginaActual.value - 1
  cargarUsuarios()
}

function paginaSiguiente() {
  paginaActual.value = paginaActual.value + 1
  cargarUsuarios()
}
</script>
