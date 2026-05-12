<template>
  <div class="card border-amber-200 bg-amber-50 sticky top-6">
    <h3 class="font-semibold text-amber-900 mb-4">Resumen de tu reserva</h3>

    <div class="space-y-3 text-sm">
      <div class="flex justify-between">
        <span class="text-gray-600">Servicio</span>
        <span class="font-medium">{{ store.selectedService?.name ?? '—' }}</span>
      </div>
      <div class="flex justify-between">
        <span class="text-gray-600">Barbero</span>
        <span class="font-medium">{{ store.selectedBarber?.user?.name ?? '—' }}</span>
      </div>
      <div class="flex justify-between">
        <span class="text-gray-600">Fecha</span>
        <span class="font-medium">{{ store.selectedDate ? formatDate(store.selectedDate) : '—' }}</span>
      </div>
      <div class="flex justify-between">
        <span class="text-gray-600">Hora</span>
        <span class="font-medium font-mono">{{ store.selectedSlot?.time ?? '—' }}</span>
      </div>

      <hr class="border-amber-200" />

      <!-- Desglose de precio -->
      <template v-if="store.selectedSlot">
        <div class="flex justify-between text-gray-500">
          <span>Precio base</span>
          <span>{{ formatPrice(store.selectedSlot.pricing.base_price) }}</span>
        </div>
        <div v-if="store.selectedSlot.pricing.increment > 0" class="flex justify-between text-amber-700">
          <span>Recargo dinámico</span>
          <span>+{{ formatPrice(store.selectedSlot.pricing.increment) }}</span>
        </div>
        <div class="flex justify-between text-xl font-bold text-gray-900 pt-1">
          <span>Total</span>
          <span class="text-amber-600">{{ formatPrice(store.selectedSlot.pricing.final_price) }}</span>
        </div>
      </template>
      <div v-else class="text-center text-gray-400 py-2">
        Selecciona un horario para ver el precio
      </div>
    </div>
  </div>
</template>

<script setup>
import { useBookingStore } from '@/stores/booking.store'

const store = useBookingStore()

const formatPrice = (v) =>
  new Intl.NumberFormat('es-ES', { style: 'currency', currency: 'EUR' }).format(v)

const formatDate = (d) =>
  new Date(d).toLocaleDateString('es-ES', { weekday: 'short', day: 'numeric', month: 'short' })
</script>
