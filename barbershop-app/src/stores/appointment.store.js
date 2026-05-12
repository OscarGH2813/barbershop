import { defineStore } from 'pinia'
import { ref } from 'vue'
import { appointmentService } from '@/services/appointment.service'

export const useAppointmentStore = defineStore('appointments', () => {
  const appointments = ref([])
  const current      = ref(null)
  const loading      = ref(false)
  const error        = ref(null)

  async function fetchMyAppointments(upcoming = false) {
    loading.value = true
    error.value   = null
    try {
      const data = await appointmentService.getMyAppointments(upcoming)
      appointments.value = data.appointments
    } catch (e) {
      error.value = e.response?.data?.message ?? 'Error al cargar citas.'
    } finally {
      loading.value = false
    }
  }

  async function cancelAppointment(id, reason) {
    loading.value = true
    try {
      await appointmentService.cancel(id, reason)
      // Actualizar estado local sin refetch
      const index = appointments.value.findIndex(a => a.id === id)
      if (index !== -1) {
        appointments.value[index].status = 'cancelled'
      }
    } finally {
      loading.value = false
    }
  }

  return {
    appointments,
    current,
    loading,
    error,
    fetchMyAppointments,
    cancelAppointment,
  }
})
