<template>
  <div class="p-8">
    <div class="flex justify-between mb-6">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Festivos</h1>
        <p class="text-gray-500 text-sm mt-1">Los días festivos bloquean la disponibilidad de todos los barberos</p>
      </div>
      <button @click="abrirCrear" class="btn-primary">+ Nuevo festivo</button>
    </div>

    <div v-if="cargando" class="space-y-3">
      <div v-for="i in 4" :key="i" class="card animate-pulse h-16 bg-gray-100" />
    </div>

    <div v-else class="card overflow-hidden p-0">
      <table class="w-full text-sm">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left font-medium text-gray-500">Fecha</th>
            <th class="px-6 py-3 text-left font-medium text-gray-500">Nombre</th>
            <th class="px-6 py-3 text-left font-medium text-gray-500">Recurrencia</th>
            <th class="px-6 py-3" />
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <tr v-if="festivos.length === 0">
            <td colspan="4" class="px-6 py-10 text-center text-gray-400">No hay festivos configurados.</td>
          </tr>
          <tr v-for="f in festivos" :key="f.id" class="hover:bg-gray-50">
            <td class="px-6 py-4 font-mono font-medium">{{ formatearFecha(f.date) }}</td>
            <td class="px-6 py-4">{{ f.name }}</td>
            <td class="px-6 py-4">
              <span v-if="f.is_recurring_annually" class="badge-confirmed">Cada año</span>
              <span v-else class="badge-cancelled">Solo este año</span>
            </td>
            <td class="px-6 py-4 text-right space-x-3">
              <button @click="abrirEditar(f)" class="text-amber-600 hover:text-amber-800 text-sm font-medium">Editar</button>
              <button @click="eliminarFestivo(f)" class="text-red-400 hover:text-red-600 text-sm">Eliminar</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <Teleport to="body">
      <div v-if="mostrarModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl p-8 max-w-md w-full shadow-2xl">
          <h2 class="text-xl font-bold text-gray-900 mb-6">
            <span v-if="editandoId">Editar festivo</span>
            <span v-else>Nuevo festivo</span>
          </h2>

          <form @submit.prevent="guardarFestivo" class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1.5">Fecha *</label>
              <input v-model="form.date" type="date" class="input-field" required />
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1.5">Nombre *</label>
              <input v-model="form.name" type="text" class="input-field" required placeholder="Ej: Navidad" />
            </div>

            <div class="flex items-center gap-2">
              <input v-model="form.is_recurring_annually" type="checkbox" id="recurrente" class="accent-amber-600" />
              <label for="recurrente" class="text-sm text-gray-700">
                Se repite cada año (festivo nacional)
              </label>
            </div>

            <div v-if="errorForm != ''" class="bg-red-50 border border-red-200 rounded-lg p-3 text-red-700 text-sm">
              {{ errorForm }}
            </div>

            <div class="flex gap-3 pt-2">
              <button type="button" @click="mostrarModal = false" class="btn-secondary flex-1">Cancelar</button>
              <button type="submit" :disabled="guardando" class="btn-primary flex-1">
                <span v-if="guardando">Guardando...</span>
                <span v-else-if="editandoId">Guardar</span>
                <span v-else>Crear festivo</span>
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
import http from '@/services/http'

let festivos = ref([])
let cargando = ref(true)
let mostrarModal = ref(false)
let editandoId = ref(null)
let guardando = ref(false)
let errorForm = ref('')

let form = ref({ date: '', name: '', is_recurring_annually: false })

onMounted(function() {
  cargarFestivos()
})

async function cargarFestivos() {
  cargando.value = true
  try {
    const respuesta = await http.get('/admin/holidays')
    festivos.value = respuesta.data.holidays
  } catch (error) {
    console.log('error al cargar festivos', error)
  }
  cargando.value = false
}

function abrirCrear() {
  editandoId.value = null
  form.value = { date: '', name: '', is_recurring_annually: false }
  errorForm.value = ''
  mostrarModal.value = true
}

function abrirEditar(f) {
  editandoId.value = f.id
  form.value = {
    date: f.date,
    name: f.name,
    is_recurring_annually: f.is_recurring_annually,
  }
  errorForm.value = ''
  mostrarModal.value = true
}

async function guardarFestivo() {
  guardando.value = true
  errorForm.value = ''
  try {
    if (editandoId.value) {
      const respuesta = await http.put('/admin/holidays/' + editandoId.value, form.value)
      for (let i = 0; i < festivos.value.length; i++) {
        if (festivos.value[i].id === editandoId.value) {
          festivos.value[i] = respuesta.data.holiday
          break
        }
      }
    } else {
      const respuesta = await http.post('/admin/holidays', form.value)
      festivos.value.push(respuesta.data.holiday)
      festivos.value.sort(function(a, b) {
        return a.date.localeCompare(b.date)
      })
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

async function eliminarFestivo(f) {
  if (!confirm('¿Eliminar el festivo "' + f.name + '"?')) return
  try {
    await http.delete('/admin/holidays/' + f.id)
    festivos.value = festivos.value.filter(function(x) {
      return x.id !== f.id
    })
  } catch (e) {
    alert('Error al eliminar.')
  }
}

function formatearFecha(d) {
  return new Date(d + 'T12:00:00').toLocaleDateString('es-ES', {
    weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
  })
}
</script>
