<template>
  <div class="p-8">
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-bold text-gray-900">Servicios</h1>
      <button @click="abrirCrear" class="btn-primary">+ Nuevo servicio</button>
    </div>

    <div v-if="cargando" class="space-y-3">
      <div v-for="i in 3" :key="i" class="card animate-pulse h-20 bg-gray-100" />
    </div>

    <div v-else class="card overflow-hidden p-0">
      <table class="w-full text-sm">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left font-medium text-gray-500">Servicio</th>
            <th class="px-6 py-3 text-left font-medium text-gray-500">Duración</th>
            <th class="px-6 py-3 text-left font-medium text-gray-500">Precio base</th>
            <th class="px-6 py-3 text-left font-medium text-gray-500">Precio máx.</th>
            <th class="px-6 py-3 text-left font-medium text-gray-500">Estado</th>
            <th class="px-6 py-3" />
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <tr v-for="s in servicios" :key="s.id" class="hover:bg-gray-50">
            <td class="px-6 py-4">
              <p class="font-medium">{{ s.name }}</p>
              <p v-if="s.description" class="text-xs text-gray-400 mt-0.5">{{ s.description }}</p>
            </td>
            <td class="px-6 py-4 text-gray-600">{{ s.duration_minutes }} min</td>
            <td class="px-6 py-4">{{ formatearPrecio(s.base_price) }}</td>
            <td class="px-6 py-4">{{ formatearPrecio(s.max_price) }}</td>
            <td class="px-6 py-4">
              <span v-if="s.is_active" class="badge-confirmed">Activo</span>
              <span v-else class="badge-cancelled">Inactivo</span>
            </td>
            <td class="px-6 py-4 text-right space-x-3">
              <button @click="abrirEditar(s)" class="text-amber-600 hover:text-amber-800 text-sm font-medium">Editar</button>
              <button @click="eliminarServicio(s)" class="text-red-400 hover:text-red-600 text-sm">Eliminar</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <Teleport to="body">
      <div v-if="mostrarModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl p-8 max-w-lg w-full shadow-2xl">
          <h2 class="text-xl font-bold text-gray-900 mb-6">
            <span v-if="editandoId">Editar servicio</span>
            <span v-else>Nuevo servicio</span>
          </h2>

          <form @submit.prevent="guardarServicio" class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1.5">Nombre *</label>
              <input v-model="form.name" type="text" class="input-field" required />
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1.5">Descripción</label>
              <textarea v-model="form.description" rows="2" class="input-field resize-none" />
            </div>

            <div class="grid grid-cols-3 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Duración (min) *</label>
                <input v-model.number="form.duration_minutes" type="number" min="5" max="240" class="input-field" required />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Precio base (€) *</label>
                <input v-model.number="form.base_price" type="number" min="0" step="0.01" class="input-field" required />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Precio máx. (€) *</label>
                <input v-model.number="form.max_price" type="number" min="0" step="0.01" class="input-field" required />
              </div>
            </div>

            <div class="flex items-center gap-2">
              <input v-model="form.is_active" type="checkbox" id="svc-active" class="accent-amber-600" />
              <label for="svc-active" class="text-sm text-gray-700">Servicio activo</label>
            </div>

            <div v-if="errorForm != ''" class="bg-red-50 border border-red-200 rounded-lg p-3 text-red-700 text-sm">
              {{ errorForm }}
            </div>

            <div class="flex gap-3 pt-2">
              <button type="button" @click="mostrarModal = false" class="btn-secondary flex-1">Cancelar</button>
              <button type="submit" :disabled="guardando" class="btn-primary flex-1">
                <span v-if="guardando">Guardando...</span>
                <span v-else-if="editandoId">Guardar cambios</span>
                <span v-else>Crear servicio</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { serviceService } from '@/services/service.service'

let servicios = ref([])
let cargando = ref(true)
let mostrarModal = ref(false)
let editandoId = ref(null)
let guardando = ref(false)
let errorForm = ref('')

let form = ref({
  name: '',
  description: '',
  duration_minutes: 30,
  base_price: 0,
  max_price: 0,
  is_active: true,
})

onMounted(function() {
  cargarServicios()
})

async function cargarServicios() {
  cargando.value = true
  try {
    const data = await serviceService.adminGetAll()
    servicios.value = data.services
  } catch (error) {
    console.log('error cargando servicios', error)
  }
  cargando.value = false
}

function abrirCrear() {
  editandoId.value = null
  form.value = {
    name: '',
    description: '',
    duration_minutes: 30,
    base_price: 0,
    max_price: 0,
    is_active: true,
  }
  errorForm.value = ''
  mostrarModal.value = true
}

function abrirEditar(s) {
  editandoId.value = s.id
  form.value = {
    name: s.name,
    description: s.description ? s.description : '',
    duration_minutes: s.duration_minutes,
    base_price: s.base_price,
    max_price: s.max_price,
    is_active: s.is_active,
  }
  errorForm.value = ''
  mostrarModal.value = true
}

async function guardarServicio() {
  guardando.value = true
  errorForm.value = ''
  try {
    if (editandoId.value) {
      const data = await serviceService.update(editandoId.value, form.value)
      for (let i = 0; i < servicios.value.length; i++) {
        if (servicios.value[i].id === editandoId.value) {
          servicios.value[i] = data.service
          break
        }
      }
    } else {
      const data = await serviceService.create(form.value)
      servicios.value.push(data.service)
    }
    mostrarModal.value = false
  } catch (e) {
    if (e.response && e.response.data && e.response.data.message) {
      errorForm.value = e.response.data.message
    } else {
      errorForm.value = 'Error al guardar.'
    }
  }
  guardando.value = false
}

async function eliminarServicio(s) {
  if (!confirm('¿Eliminar el servicio "' + s.name + '"?')) return
  try {
    await serviceService.remove(s.id)
    servicios.value = servicios.value.filter(function(x) {
      return x.id !== s.id
    })
  } catch (e) {
    alert('Error al eliminar.')
  }
}

function formatearPrecio(v) {
  return new Intl.NumberFormat('es-ES', { style: 'currency', currency: 'EUR' }).format(v)
}
</script>
