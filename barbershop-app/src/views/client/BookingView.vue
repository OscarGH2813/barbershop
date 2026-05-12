<template>
  <div class="p-6 lg:p-8">
    <div class="mb-8">
      <h1 class="text-2xl font-bold text-gray-900">Reservar cita</h1>
      <p class="text-gray-500 mt-1">Completa los pasos para confirmar tu cita</p>
    </div>

    <div class="flex items-center gap-2 mb-8 overflow-x-auto pb-2">
      <template v-for="(etiqueta, i) in etiquetasPasos" :key="i">
        <div class="flex items-center gap-2 flex-shrink-0">
          <button
            @click="volverAPaso(i + 1)"
            :disabled="store.step <= i + 1"
            class="flex items-center gap-2 transition-all"
            :class="store.step <= i ? 'opacity-40' : ''"
          >
            <div
              class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold transition-colors"
              :class="store.step > i + 1
                ? 'bg-green-500 text-white'
                : store.step === i + 1
                  ? 'bg-amber-600 text-white'
                  : 'bg-gray-200 text-gray-500'"
            >
              <span v-if="store.step > i + 1">✓</span>
              <span v-else>{{ i + 1 }}</span>
            </div>
            <span class="text-sm font-medium hidden sm:block"
              :class="store.step === i + 1 ? 'text-amber-600' : 'text-gray-400'"
            >
              {{ etiqueta }}
            </span>
          </button>
          <div v-if="i < 3" class="w-8 h-px bg-gray-300 flex-shrink-0" />
        </div>
      </template>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      <div class="lg:col-span-2">
        <StepServiceSelect
          v-if="store.step === 1"
          :selected="store.selectedService"
          @select="store.selectService"
        />

        <StepBarberSelect
          v-else-if="store.step === 2"
          :service="store.selectedService"
          :selected="store.selectedBarber"
          @select="store.selectBarber"
        />

        <StepDateSelect
          v-else-if="store.step === 3"
          :barber="store.selectedBarber"
          :service="store.selectedService"
          :selected="store.selectedDate"
          @select="store.selectDate"
        />

        <div v-else-if="store.step === 4">
          <StepSlotSelect
            :slots="store.availableSlots"
            :loading="store.loadingSlots"
            :selected="store.selectedSlot"
            :service="store.selectedService"
            :date="store.selectedDate"
            @select="store.selectSlot"
          />

          <div v-if="store.selectedSlot" class="mt-6 space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1.5">
                Notas para el barbero <span class="text-gray-400">(opcional)</span>
              </label>
              <textarea
                v-model="notas"
                rows="3"
                class="input-field resize-none"
                placeholder="Cuéntale algo al barbero sobre lo que quieres..."
              />
            </div>

            <div v-if="store.bookingError" class="bg-red-50 border border-red-200 rounded-xl p-4 text-red-700 text-sm">
              {{ store.bookingError }}
            </div>

            <button
              @click="confirmarCita"
              :disabled="store.booking"
              class="btn-primary w-full py-4 text-base"
            >
              <span v-if="store.booking">Confirmando reserva...</span>
              <span v-else>Confirmar cita · {{ obtenerPrecioFinal() }}</span>
            </button>
          </div>
        </div>
      </div>

      <div class="lg:col-span-1">
        <BookingSummary />
      </div>
    </div>

    <Teleport to="body">
      <div v-if="mostrarExito" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl p-8 max-w-md w-full text-center shadow-2xl">
          <div class="text-6xl mb-4">🔥</div>
          <h2 class="text-2xl font-bold text-gray-900 mb-2">¡Cita confirmada!</h2>
          <p class="text-gray-500 mb-6">
            Tu cita ha sido reservada correctamente.
            Te esperamos el <strong>{{ resumenExito }}</strong>.
          </p>
          <div class="space-y-3">
            <RouterLink to="/client/appointments" class="btn-primary block">
              Ver mis citas
            </RouterLink>
            <button @click="nuevaReserva" class="btn-secondary w-full">
              Hacer otra reserva
            </button>
          </div>
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useBookingStore } from '@/stores/booking.store'
import StepServiceSelect from '@/components/booking/StepServiceSelect.vue'
import StepBarberSelect  from '@/components/booking/StepBarberSelect.vue'
import StepDateSelect    from '@/components/booking/StepDateSelect.vue'
import StepSlotSelect    from '@/components/booking/StepSlotSelect.vue'
import BookingSummary    from '@/components/booking/BookingSummary.vue'

let store = useBookingStore()
let notas = ref('')
let mostrarExito = ref(false)
let resumenExito = ref('')

let etiquetasPasos = ['Servicio', 'Barbero', 'Fecha', 'Horario']

function volverAPaso(paso) {
  if (store.step > paso) {
    store.goToStep(paso)
  }
}

async function confirmarCita() {
  try {
    const cita = await store.confirmBooking(notas.value)
    resumenExito.value = new Date(cita.starts_at).toLocaleString('es-ES', {
      weekday: 'long', day: 'numeric', month: 'long', hour: '2-digit', minute: '2-digit'
    })
    mostrarExito.value = true
  } catch (error) {
    console.log('error al confirmar cita', error)
  }
}

function nuevaReserva() {
  mostrarExito.value = false
  notas.value = ''
  store.reset()
}

function obtenerPrecioFinal() {
  if (store.selectedSlot && store.selectedSlot.pricing && store.selectedSlot.pricing.final_price) {
    return new Intl.NumberFormat('es-ES', { style: 'currency', currency: 'EUR' }).format(store.selectedSlot.pricing.final_price)
  }
  return ''
}
</script>
