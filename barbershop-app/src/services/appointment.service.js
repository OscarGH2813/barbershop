import http from './http'

export const appointmentService = {
  // Cliente
  async getMyAppointments(upcoming = false) {
    const response = await http.get('/client/appointments', { params: { upcoming } })
    return response.data
  },

  async getAppointment(id) {
    const response = await http.get(`/client/appointments/${id}`)
    return response.data
  },

  async book(data) {
    const response = await http.post('/client/appointments', data)
    return response.data
  },

  async cancel(id, reason = null) {
    const response = await http.post(`/client/appointments/${id}/cancel`, { reason })
    return response.data
  },

  // Barbero
  async getBarberAgenda(date) {
    const response = await http.get('/barber/appointments', { params: { date } })
    return response.data
  },

  async complete(id) {
    const response = await http.post(`/barber/appointments/${id}/complete`)
    return response.data
  },

  // Admin
  async getAll(filters = {}) {
    const response = await http.get('/admin/appointments', { params: filters })
    return response.data
  },
}
