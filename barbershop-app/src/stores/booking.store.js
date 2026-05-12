import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { appointmentService } from '@/services/appointment.service'
import { availabilityService } from '@/services/availability.service'

export const useBookingStore = defineStore('booking', () => {
  // ─── Estado del flujo de reserva (4 pasos) ──────────────────────────────────
  const step          = ref(1) // 1:servicio 2:barbero 3:fecha 4:hora
  const selectedService = ref(null)
  const selectedBarber  = ref(null)
  const selectedDate    = ref('')     // 'YYYY-MM-DD'
  const selectedSlot    = ref(null)   // { starts_at, ends_at, time, pricing }

  // ─── Estado de disponibilidad ────────────────────────────────────────────────
  const availableSlots    = ref([])
  const loadingSlots      = ref(false)
  const slotsError        = ref('')

  // ─── Estado de confirmación ───────────────────────────────────────────────────
  const booking           = ref(false)
  const bookingError      = ref('')
  const bookingResult     = ref(null)

  // ─── Getters ─────────────────────────────────────────────────────────────────
  const canProceedToStep2 = computed(() => !!selectedService.value)
  const canProceedToStep3 = computed(() => !!selectedBarber.value)
  const canProceedToStep4 = computed(() => !!selectedDate.value)
  const canConfirm        = computed(() => !!selectedSlot.value)

  const finalPrice = computed(() => selectedSlot.value?.pricing?.final_price ?? null)
  const hasDiscount = computed(() =>
    selectedSlot.value?.pricing ? selectedSlot.value.pricing.final_price < selectedSlot.value.pricing.base_price : false
  )

  // ─── Actions ─────────────────────────────────────────────────────────────────
  function selectService(service) {
    selectedService.value = service
    // Resetear los pasos siguientes al cambiar servicio
    selectedBarber.value  = null
    selectedDate.value    = ''
    selectedSlot.value    = null
    availableSlots.value  = []
    step.value = 2
  }

  function selectBarber(barber) {
    selectedBarber.value = barber
    selectedDate.value   = ''
    selectedSlot.value   = null
    availableSlots.value = []
    step.value = 3
  }

  function selectDate(date) {
    selectedDate.value = date
    selectedSlot.value = null
    step.value = 4
    loadSlots()
  }

  function selectSlot(slot) {
    selectedSlot.value = slot
  }

  async function loadSlots() {
    if (!selectedBarber.value || !selectedService.value || !selectedDate.value) return

    loadingSlots.value = true
    slotsError.value   = ''
    availableSlots.value = []

    try {
      const data = await availabilityService.getSlots({
        barberId:  selectedBarber.value.id,
        serviceId: selectedService.value.id,
        date:      selectedDate.value,
      })
      availableSlots.value = data.slots
    } catch (e) {
      slotsError.value = e.response?.data?.message ?? 'Error al cargar disponibilidad.'
    } finally {
      loadingSlots.value = false
    }
  }

  async function confirmBooking(notes = '') {
    if (!canConfirm.value) return

    booking.value      = true
    bookingError.value = ''
    bookingResult.value = null

    try {
      const result = await appointmentService.book({
        barber_id:  selectedBarber.value.id,
        service_id: selectedService.value.id,
        starts_at:  selectedSlot.value.starts_at,
        notes,
      })
      bookingResult.value = result.appointment
      reset()
      return result.appointment
    } catch (e) {
      bookingError.value = e.response?.data?.message ?? 'Error al confirmar la reserva.'
      throw e
    } finally {
      booking.value = false
    }
  }

  function goToStep(n) {
    if (n >= 1 && n <= 4) step.value = n
  }

  function reset() {
    step.value            = 1
    selectedService.value = null
    selectedBarber.value  = null
    selectedDate.value    = ''
    selectedSlot.value    = null
    availableSlots.value  = []
    bookingError.value    = ''
  }

  return {
    // state
    step, selectedService, selectedBarber, selectedDate, selectedSlot,
    availableSlots, loadingSlots, slotsError,
    booking, bookingError, bookingResult,
    // getters
    canProceedToStep2, canProceedToStep3, canProceedToStep4, canConfirm,
    finalPrice, hasDiscount,
    // actions
    selectService, selectBarber, selectDate, selectSlot,
    loadSlots, confirmBooking, goToStep, reset,
  }
})
