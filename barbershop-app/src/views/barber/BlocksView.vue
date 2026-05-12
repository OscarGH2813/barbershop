<template>
  <div class="p-8 max-w-2xl">
    <div class="flex justify-between mb-6">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Días bloqueados</h1>
        <p class="text-gray-500 text-sm mt-1">Bloquea días completos o franjas horarias en las que no estés disponible</p>
      </div>
      <button @click="abrirCrear" class="btn-primary">+ Nuevo bloqueo</button>
    </div>

    <div v-if="cargando" class="space-y-3">
      <div v-for="i in 3" :key="i" class="card animate-pulse h-16 bg-gray-100" />
    </div>

    <div v-else-if="bloqueos.length === 0" class="card text-center py-10 text-gray-400">
      No tienes días bloqueados próximos.
    </div>

    <div v-else class="space-y-3">
      <div v-for="b in bloqueos" :key="b.id" class="card flex items-center justify-between">
        <div class="flex items-center gap-4">
          <div class="text-center min-w-14">
            <p class="text-lg font-bold text-gray-900">{{ obtenerDia(b.blocked_date) }}</p>
            <p class="text-xs text-gray-400">{{ obtenerMes(b.blocked_date) }}</p>
          </div>
          <div>
            <p v-if="!b.start_time" class="font-medium text-gray-900">Día completo</p>
            <p v-else class="font-medium font-mono text-gray-900">{{ b.start_time }} — {{ b.end_time }}</p>
            <p v-if="b.reason" class="text-sm text-gray-500 mt-0.5">{{ b.reason }}</p>
          </div>
        </div>
        <button @click="borrarBloqueo(b.id)" class="text-red-400 hover:text-red-600 text-sm transition-colors">
          Eliminar
        </button>
      </div>
    </div>

    <Teleport to="body">
      <div v-if="mostrarModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl p-8 max-w-md w-full shadow-2xl">
          <h2 class="text-xl font-bold text-gray-900 mb-6">Nuevo bloqueo</h2>

          <form @submit.prevent="guardarBloqueo" class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1.5">Fecha *</label>
              <input v-model="form.blocked_date" type="date" class="input-field" required :min="hoy" />
            </div>

            <div class="flex items-center gap-2">
              <input v-model="form.fullDay" type="checkbox" id="diacompleto" class="accent-amber-600" />
              <label for="diacompleto" class="text-sm text-gray-700">Bloquear el día completo</label>
            </div>

            <template v-if="!form.fullDay">
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1.5">Desde</label>
                  <input v-model="form.start_time" type="time" class="input-field" />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1.5">Hasta</label>
                  <input v-model="form.end_time" type="time" class="input-field" />
                </div>
              </div>
            </template>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1.5">Motivo (opcional)</label>
              <input v-model="form.reason" type="text" class="input-field" placeholder="Ej: Vacaciones, médico..." />
            </div>

            <div v-if="errorForm != ''" class="bg-red-50 border border-red-200 rounded-lg p-3 text-red-700 text-sm">
              {{ errorForm }}
            </div>

            <div class="flex gap-3 pt-2">
              <button type="button" @click="mostrarModal = false" class="btn-secondary flex-1">Cancelar</button>
              <button type="submit" :disabled="guardando" class="btn-primary flex-1">
                <span v-if="guardando">Guardando...</span>
                <span v-else>Crear bloqueo</span>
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

let bloqueos = ref([])
let cargando = ref(true)
let mostrarModal = ref(false)
let guardando = ref(false)
let errorForm = ref('')
let hoy = new Date().toISOString().slice(0, 10)

let form = ref({
  blocked_date: '',
  fullDay: true,
  start_time: '09:00',
  end_time: '14:00',
  reason: '',
})

onMounted(function() {
  cargarBloqueos()
})

async function cargarBloqueos() {
  cargando.value = true
  try {
    const respuesta = await http.get('/barber/blocks')
    bloqueos.value = respuesta.data.blocks
  } catch (error) {
    console.log('error al cargar bloqueos', error)
  }
  cargando.value = false
}

function abrirCrear() {
  form.value = {
    blocked_date: '',
    fullDay: true,
    start_time: '09:00',
    end_time: '14:00',
    reason: '',
  }
  errorForm.value = ''
  mostrarModal.value = true
}

async function guardarBloqueo() {
  guardando.value = true
  errorForm.value = ''

  let datos = {
    blocked_date: form.value.blocked_date,
    start_time: form.value.fullDay ? null : form.value.start_time,
    end_time: form.value.fullDay ? null : form.value.end_time,
    reason: form.value.reason ? form.value.reason : null,
  }

  try {
    const respuesta = await http.post('/barber/blocks', datos)
    bloqueos.value.push(respuesta.data.block)
    bloqueos.value.sort(function(a, b) {
      return a.blocked_date.localeCompare(b.blocked_date)
    })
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

async function borrarBloqueo(id) {
  if (!confirm('¿Eliminar este bloqueo?')) return
  try {
    await http.delete('/barber/blocks/' + id)
    bloqueos.value = bloqueos.value.filter(function(b) {
      return b.id !== id
    })
  } catch (error) {
    alert('Error al eliminar.')
  }
}

function obtenerDia(d) {
  return new Date(d + 'T12:00:00').getDate()
}

function obtenerMes(d) {
  return new Date(d + 'T12:00:00').toLocaleDateString('es-ES', { month: 'short', year: '2-digit' })
}
</script>
