<template>
  <div class="p-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Mi programa de fidelización</h1>

    <div v-if="cargando" class="card animate-pulse h-48" />

    <div v-else-if="fidelizacion" class="space-y-6">
      <div class="card">
        <div class="flex items-center justify-between mb-4">
          <h2 class="font-semibold text-gray-900">Progreso hacia tu próximo descuento</h2>
          <span v-if="fidelizacion.has_discount_available" class="bg-green-100 text-green-800 text-sm font-medium px-3 py-1 rounded-full">
            ¡Descuento disponible!
          </span>
        </div>

        <div class="flex items-center gap-4 mb-4">
          <div class="text-4xl font-bold text-amber-600">{{ fidelizacion.completed_count }}</div>
          <div class="text-gray-400 text-lg">/</div>
          <div class="text-2xl font-medium text-gray-400">{{ fidelizacion.next_reward_at }}</div>
          <div class="text-gray-500 text-sm">servicios</div>
        </div>

        <div class="w-full bg-gray-100 rounded-full h-3">
          <div
            class="bg-amber-500 h-3 rounded-full transition-all duration-500"
            :style="{ width: porcentajeProgreso + '%' }"
          />
        </div>

        <p class="text-sm text-gray-500 mt-2">
          Te faltan {{ fidelizacion.next_reward_at - fidelizacion.completed_count }} servicios para obtener un 15% de descuento.
        </p>
      </div>

      <div class="grid grid-cols-2 gap-4">
        <div class="card text-center">
          <p class="text-3xl font-bold text-amber-600">{{ fidelizacion.total_services_redeemed }}</p>
          <p class="text-sm text-gray-500 mt-1">Descuentos aplicados</p>
        </div>
        <div class="card text-center">
          <p class="text-sm text-gray-500">Último servicio</p>
          <p class="font-medium text-gray-900 mt-1">
            <span v-if="fidelizacion.last_service_at">{{ formatearFecha(fidelizacion.last_service_at) }}</span>
            <span v-else>Sin servicios aún</span>
          </p>
        </div>
      </div>

      <div class="card bg-amber-50 border-amber-200">
        <h3 class="font-semibold text-amber-900 mb-3">¿Cómo funciona?</h3>
        <ul class="space-y-2 text-sm text-amber-800">
          <li class="flex items-start gap-2"><span>✓</span> Cada servicio completado suma 1 punto</li>
          <li class="flex items-start gap-2"><span>✓</span> Al llegar a 10 puntos, recibes un 15% de descuento automático</li>
          <li class="flex items-start gap-2"><span>✓</span> El descuento se aplica en tu próxima reserva</li>
          <li class="flex items-start gap-2"><span>✓</span> ¡El programa nunca caduca!</li>
        </ul>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import http from '@/services/http'

let cargando = ref(true)
let fidelizacion = ref(null)
let porcentajeProgreso = ref(0)

onMounted(async function() {
  try {
    const respuesta = await http.get('/client/loyalty')
    fidelizacion.value = respuesta.data.loyalty

    if (fidelizacion.value) {
      let resto = fidelizacion.value.completed_count % 10
      porcentajeProgreso.value = (resto / 10) * 100
    }
  } catch (error) {
    console.log('error al cargar fidelizacion', error)
  }
  cargando.value = false
})

function formatearFecha(iso) {
  return new Date(iso).toLocaleDateString('es-ES', { day: 'numeric', month: 'long', year: 'numeric' })
}
</script>
