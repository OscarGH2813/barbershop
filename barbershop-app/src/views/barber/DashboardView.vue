<template>
  <div class="p-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-2">Mi agenda de hoy</h1>
    <p class="text-gray-500 mb-6">{{ fechaHoy }}</p>

    <div v-if="cargando" class="space-y-3">
      <div v-for="i in 4" :key="i" class="card animate-pulse h-20 bg-gray-100" />
    </div>

    <div v-else-if="citas.length > 0" class="space-y-3">
      <div v-for="cita in citas" :key="cita.id" class="card flex items-center justify-between">
        <div class="flex items-center gap-4">
          <div class="text-center">
            <p class="text-xl font-mono font-bold text-amber-600">{{ cita.starts_at ? cita.starts_at.slice(11,16) : '' }}</p>
            <p class="text-xs text-gray-400">{{ cita.service ? cita.service.duration_minutes : 0 }}min</p>
          </div>
          <div>
            <p class="font-semibold text-gray-900">{{ cita.client ? cita.client.name : '' }}</p>
            <p class="text-sm text-gray-500">{{ cita.service ? cita.service.name : '' }}</p>
          </div>
        </div>

        <div class="flex items-center gap-2">
          <span :class="'badge-' + cita.status">{{ cita.status_label }}</span>
          <button
            v-if="cita.status === 'confirmed' || cita.status === 'pending'"
            @click="completarCita(cita.id)"
            class="btn-primary text-xs py-1.5 px-3"
          >
            Completar
          </button>
        </div>
      </div>
    </div>

    <div v-else class="card text-center py-12 text-gray-400">
      <p class="text-5xl mb-4">💈</p>
      <p class="text-lg font-medium">No tienes citas hoy</p>
      <p class="text-sm mt-1">¡Disfruta el descanso!</p>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { appointmentService } from '@/services/appointment.service'

let citas = ref([])
let cargando = ref(true)

let fechaHoy = new Date().toLocaleDateString('es-ES', {
  weekday: 'long', day: 'numeric', month: 'long'
})

onMounted(function() {
  cargarCitas()
})

async function cargarCitas() {
  cargando.value = true
  try {
    let hoy = new Date().toISOString().slice(0, 10)
    const data = await appointmentService.getBarberAgenda(hoy)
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
    console.log('error al completar cita', error)
  }
}
</script>
