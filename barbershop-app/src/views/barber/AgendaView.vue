<template>
  <div class="p-8">
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-bold text-gray-900">Agenda</h1>
      <input v-model="fechaSeleccionada" type="date" class="input-field max-w-48" @change="cargarCitas" />
    </div>

    <div v-if="cargando" class="space-y-3">
      <div v-for="i in 5" :key="i" class="card animate-pulse h-20 bg-gray-100" />
    </div>

    <div v-else-if="citas.length === 0" class="card text-center py-12 text-gray-400">
      No hay citas para el {{ formatearFecha(fechaSeleccionada) }}.
    </div>

    <div v-else class="space-y-3">
      <div
        v-for="cita in citas"
        :key="cita.id"
        class="card border-l-4"
        :class="{
          'border-amber-400': cita.status === 'pending',
          'border-blue-400':  cita.status === 'confirmed',
          'border-green-400': cita.status === 'completed',
          'border-red-400':   cita.status === 'cancelled',
        }"
      >
        <div class="flex justify-between">
          <div>
            <p class="font-bold text-gray-900 font-mono">
              {{ formatearHora(cita.starts_at) }} — {{ formatearHora(cita.ends_at) }}
            </p>
            <p class="font-medium mt-0.5">{{ cita.client ? cita.client.name : '' }}</p>
            <p class="text-sm text-gray-500">{{ cita.service ? cita.service.name : '' }}</p>
            <p v-if="cita.notes" class="text-xs text-gray-400 mt-1 italic">"{{ cita.notes }}"</p>
          </div>
          <div class="text-right flex flex-col items-end gap-2">
            <p class="font-bold text-gray-900">{{ formatearPrecio(cita.pricing ? cita.pricing.final_price : 0) }}</p>
            <span :class="'badge-' + cita.status">{{ cita.status_label }}</span>
            <button
              v-if="cita.status === 'pending' || cita.status === 'confirmed'"
              @click="completarCita(cita.id)"
              class="btn-primary text-xs py-1.5 px-3"
            >
              Completar
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { appointmentService } from '@/services/appointment.service'

let fechaSeleccionada = ref(new Date().toISOString().slice(0, 10))
let citas = ref([])
let cargando = ref(false)

onMounted(function() {
  cargarCitas()
})

async function cargarCitas() {
  cargando.value = true
  try {
    const data = await appointmentService.getBarberAgenda(fechaSeleccionada.value)
    citas.value = data.appointments
  } catch (error) {
    console.log('error al cargar agenda', error)
  }
  cargando.value = false
}

async function completarCita(id) {
  try {
    await appointmentService.complete(id)
    await cargarCitas()
  } catch (error) {
    console.log('error al completar', error)
  }
}

function formatearHora(iso) {
  return new Date(iso).toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' })
}

function formatearFecha(fecha) {
  return new Date(fecha).toLocaleDateString('es-ES', { weekday: 'long', day: 'numeric', month: 'long' })
}

function formatearPrecio(v) {
  return new Intl.NumberFormat('es-ES', { style: 'currency', currency: 'EUR' }).format(v)
}
</script>
