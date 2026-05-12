<template>
  <div class="p-8">
    <div class="flex justify-between mb-6">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Reglas de precios dinámicos</h1>
        <p class="text-gray-500 text-sm mt-1">Configura cuándo y cuánto sube el precio de los servicios</p>
      </div>
      <button @click="abrirCrear" class="btn-primary">+ Nueva regla</button>
    </div>

    <div class="space-y-4">
      <div v-for="regla in reglas" :key="regla.id" class="card flex items-start justify-between">
        <div class="flex-1">
          <div class="flex items-center gap-2">
            <h3 class="font-semibold text-gray-900">{{ regla.name }}</h3>
            <span v-if="regla.is_active" class="badge-confirmed">Activa</span>
            <span v-else class="badge-cancelled">Inactiva</span>
            <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded font-mono">{{ obtenerEtiquetaTipo(regla.type) }}</span>
          </div>
          <p class="text-xs text-gray-400 mt-1" v-if="regla.conditions && Object.keys(regla.conditions).length > 0">
            {{ resumirCondiciones(regla) }}
          </p>
        </div>
        <div class="flex items-center gap-4 ml-4">
          <div class="text-right">
            <p class="text-2xl font-bold text-amber-600">+{{ formatearPrecio(regla.increment) }}</p>
            <p class="text-xs text-gray-400">incremento</p>
          </div>
          <div class="flex flex-col gap-1">
            <button @click="abrirEditar(regla)" class="text-amber-600 hover:text-amber-800 text-sm font-medium">Editar</button>
            <button @click="cambiarActivo(regla)" class="text-gray-500 hover:text-gray-700 text-sm">
              <span v-if="regla.is_active">Desactivar</span>
              <span v-else>Activar</span>
            </button>
            <button @click="eliminarRegla(regla)" class="text-red-400 hover:text-red-600 text-sm">Eliminar</button>
          </div>
        </div>
      </div>

      <div v-if="reglas.length === 0 && !cargando" class="card text-center py-12 text-gray-400">
        No hay reglas configuradas. Crea la primera.
      </div>
    </div>

    <div class="card mt-6 bg-amber-50 border-amber-200">
      <h3 class="font-semibold text-amber-900 mb-2">¿Cómo funcionan las reglas?</h3>
      <p class="text-sm text-amber-800">
        El sistema evalúa todas las reglas activas al calcular el precio de una reserva.
        Los incrementos se suman al precio base del servicio sin superar el precio máximo configurado.
      </p>
    </div>

    <Teleport to="body">
      <div v-if="mostrarModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl p-8 max-w-lg w-full shadow-2xl">
          <h2 class="text-xl font-bold text-gray-900 mb-6">
            <span v-if="editandoId">Editar regla</span>
            <span v-else>Nueva regla de precio</span>
          </h2>

          <form @submit.prevent="guardarRegla" class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1.5">Nombre *</label>
              <input v-model="form.name" type="text" class="input-field" required placeholder="Ej: Recargo fin de semana" />
            </div>

            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Tipo *</label>
                <select v-model="form.type" class="input-field" required>
                  <option value="weekend">Fin de semana</option>
                  <option value="hours_before">Reserva de última hora</option>
                  <option value="date_range">Rango de fechas</option>
                  <option value="high_demand">Alta demanda</option>
                </select>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Incremento (€) *</label>
                <input v-model.number="form.increment" type="number" min="0" step="0.01" class="input-field" required />
              </div>
            </div>

            <div v-if="form.type === 'hours_before'" class="bg-gray-50 rounded-xl p-4 space-y-2">
              <label class="block text-sm font-medium text-gray-700">Horas mínimas de antelación</label>
              <input v-model.number="condiciones.hours" type="number" min="1" class="input-field" placeholder="Ej: 24" />
              <p class="text-xs text-gray-400">Se aplica si la reserva es con menos de X horas de antelación.</p>
            </div>

            <div v-if="form.type === 'date_range'" class="bg-gray-50 rounded-xl p-4 space-y-3">
              <div class="grid grid-cols-2 gap-3">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Desde</label>
                  <input v-model="condiciones.from" type="date" class="input-field" />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Hasta</label>
                  <input v-model="condiciones.to" type="date" class="input-field" />
                </div>
              </div>
              <p class="text-xs text-gray-400">Se aplica en reservas dentro de ese rango de fechas.</p>
            </div>

            <div v-if="form.type === 'high_demand'" class="bg-gray-50 rounded-xl p-4 space-y-2">
              <label class="block text-sm font-medium text-gray-700">Umbral de ocupación (0-1)</label>
              <input v-model.number="condiciones.threshold" type="number" min="0" max="1" step="0.05" class="input-field" placeholder="Ej: 0.8" />
              <p class="text-xs text-gray-400">Se aplica cuando la ocupación supera ese porcentaje (0.8 = 80%).</p>
            </div>

            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Prioridad</label>
                <input v-model.number="form.priority" type="number" min="0" class="input-field" />
              </div>
              <div class="flex items-end pb-1">
                <label class="flex items-center gap-2 cursor-pointer">
                  <input v-model="form.is_active" type="checkbox" class="accent-amber-600" />
                  <span class="text-sm text-gray-700">Regla activa</span>
                </label>
              </div>
            </div>

            <div v-if="errorForm != ''" class="bg-red-50 border border-red-200 rounded-lg p-3 text-red-700 text-sm">
              {{ errorForm }}
            </div>

            <div class="flex gap-3 pt-2">
              <button type="button" @click="mostrarModal = false" class="btn-secondary flex-1">Cancelar</button>
              <button type="submit" :disabled="guardando" class="btn-primary flex-1">
                <span v-if="guardando">Guardando...</span>
                <span v-else-if="editandoId">Guardar cambios</span>
                <span v-else>Crear regla</span>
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

let reglas = ref([])
let cargando = ref(true)
let mostrarModal = ref(false)
let editandoId = ref(null)
let guardando = ref(false)
let errorForm = ref('')

let form = ref({ name: '', type: 'weekend', increment: 0, priority: 0, is_active: true })
let condiciones = ref({})

onMounted(function() {
  cargarReglas()
})

async function cargarReglas() {
  cargando.value = true
  try {
    const respuesta = await http.get('/admin/price-rules')
    reglas.value = respuesta.data.rules
  } catch (error) {
    console.log('error al cargar reglas', error)
  }
  cargando.value = false
}

function abrirCrear() {
  editandoId.value = null
  form.value = { name: '', type: 'weekend', increment: 0, priority: 0, is_active: true }
  condiciones.value = {}
  errorForm.value = ''
  mostrarModal.value = true
}

function abrirEditar(regla) {
  editandoId.value = regla.id
  form.value = {
    name: regla.name,
    type: regla.type,
    increment: regla.increment,
    priority: regla.priority ? regla.priority : 0,
    is_active: regla.is_active,
  }
  condiciones.value = regla.conditions ? Object.assign({}, regla.conditions) : {}
  errorForm.value = ''
  mostrarModal.value = true
}

function construirCondiciones() {
  if (form.value.type === 'weekend') return null
  if (form.value.type === 'hours_before') return { hours: condiciones.value.hours }
  if (form.value.type === 'date_range') return { from: condiciones.value.from, to: condiciones.value.to }
  if (form.value.type === 'high_demand') return { threshold: condiciones.value.threshold }
  return null
}

async function guardarRegla() {
  guardando.value = true
  errorForm.value = ''
  let payload = {
    name: form.value.name,
    type: form.value.type,
    increment: form.value.increment,
    priority: form.value.priority,
    is_active: form.value.is_active,
    conditions: construirCondiciones(),
  }
  try {
    if (editandoId.value) {
      const respuesta = await http.put('/admin/price-rules/' + editandoId.value, payload)
      for (let i = 0; i < reglas.value.length; i++) {
        if (reglas.value[i].id === editandoId.value) {
          reglas.value[i] = respuesta.data.rule
          break
        }
      }
    } else {
      const respuesta = await http.post('/admin/price-rules', payload)
      reglas.value.push(respuesta.data.rule)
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

async function cambiarActivo(regla) {
  try {
    const respuesta = await http.put('/admin/price-rules/' + regla.id, { is_active: !regla.is_active })
    for (let i = 0; i < reglas.value.length; i++) {
      if (reglas.value[i].id === regla.id) {
        reglas.value[i] = respuesta.data.rule
        break
      }
    }
  } catch (error) {
    console.log('error', error)
  }
}

async function eliminarRegla(regla) {
  if (!confirm('¿Eliminar la regla "' + regla.name + '"?')) return
  try {
    await http.delete('/admin/price-rules/' + regla.id)
    reglas.value = reglas.value.filter(function(r) {
      return r.id !== regla.id
    })
  } catch (e) {
    alert('Error al eliminar.')
  }
}

function obtenerEtiquetaTipo(tipo) {
  if (tipo === 'weekend') return 'Fin de semana'
  if (tipo === 'hours_before') return 'Última hora'
  if (tipo === 'date_range') return 'Rango fechas'
  if (tipo === 'high_demand') return 'Alta demanda'
  return tipo
}

function resumirCondiciones(regla) {
  let c = regla.conditions
  if (!c) return ''
  if (regla.type === 'hours_before') return '< ' + c.hours + 'h de antelación'
  if (regla.type === 'date_range') return c.from + ' → ' + c.to
  if (regla.type === 'high_demand') return 'Ocupación > ' + (c.threshold * 100).toFixed(0) + '%'
  return ''
}

function formatearPrecio(v) {
  return new Intl.NumberFormat('es-ES', { style: 'currency', currency: 'EUR' }).format(v)
}
</script>
