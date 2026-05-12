<template>
  <div class="p-8">
    <div class="mb-8">
      <h1 class="text-2xl font-bold text-gray-900">
        ¡Hola, {{ nombreCorto }}! 👋
      </h1>
      <p class="text-gray-500 mt-1">¿Qué necesitas hoy?</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
      <RouterLink to="/client/book" class="card hover:shadow-md transition-shadow cursor-pointer group">
        <div class="text-3xl mb-3">🪒</div>
        <h3 class="font-semibold text-gray-900 group-hover:text-amber-600 transition-colors">Reservar cita</h3>

        <p class="text-sm text-gray-500 mt-1">Elige servicio, barbero y horario</p>
      </RouterLink>

      <RouterLink to="/client/appointments?upcoming=true" class="card hover:shadow-md transition-shadow cursor-pointer group">
        <div class="text-3xl mb-3">✂️</div>
        <h3 class="font-semibold text-gray-900 group-hover:text-amber-600 transition-colors">Próximas citas</h3>
        <p class="text-sm text-gray-500 mt-1">Ver y gestionar tus reservas</p>
      </RouterLink>

      <RouterLink to="/client/loyalty" class="card hover:shadow-md transition-shadow cursor-pointer group">
        <div class="text-3xl mb-3">💎</div>
        <h3 class="font-semibold text-gray-900 group-hover:text-amber-600 transition-colors">Fidelización</h3>
        <p class="text-sm text-gray-500 mt-1">Ver tus puntos y descuentos</p>
      </RouterLink>
    </div>

    <div v-if="proximaCita" class="card border-l-4 border-amber-500">
      <h2 class="text-lg font-semibold text-gray-900 mb-3">Tu próxima cita</h2>
      <div class="flex items-start justify-between">
        <div>
          <p class="font-medium text-gray-900">{{ proximaCita.service ? proximaCita.service.name : '' }}</p>
          <p class="text-sm text-gray-600 mt-1">
            Con {{ proximaCita.barber && proximaCita.barber.user ? proximaCita.barber.user.name : '' }}
          </p>
          <p class="text-sm text-amber-600 font-medium mt-1">
            {{ formatearFechaHora(proximaCita.starts_at) }}
          </p>
        </div>
        <div class="text-right">
          <p class="text-xl font-bold text-gray-900">
            {{ formatearPrecio(proximaCita.pricing ? proximaCita.pricing.final_price : 0) }}
          </p>
        </div>
      </div>
    </div>

    <div v-else class="card text-center py-8">
      <p class="text-gray-500">No tienes citas próximas.</p>
      <RouterLink to="/client/book" class="btn-primary inline-block mt-4">
        Reservar ahora
      </RouterLink>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth.store'
import { appointmentService } from '@/services/appointment.service'

let authStore = useAuthStore()
let proximaCita = ref(null)
let nombreCorto = ref('')

onMounted(async function() {
  if (authStore.user && authStore.user.name) {
    let partesNombre = authStore.user.name.split(' ')
    nombreCorto.value = partesNombre[0]
  }

  try {
    const data = await appointmentService.getMyAppointments(true)
    if (data.appointments && data.appointments.length > 0) {
      proximaCita.value = data.appointments[0]
    }
  } catch (error) {
    console.log('sin citas proximas')
  }
})

function formatearFechaHora(iso) {
  return new Date(iso).toLocaleString('es-ES', {
    weekday: 'long', day: 'numeric', month: 'long', hour: '2-digit', minute: '2-digit'
  })
}

function formatearPrecio(valor) {
  return new Intl.NumberFormat('es-ES', { style: 'currency', currency: 'EUR' }).format(valor)
}
</script>
