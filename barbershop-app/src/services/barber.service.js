import http from './http'

export const barberService = {
  async getAll() {
    const response = await http.get('/barbers')
    return response.data
  },

  /** Barberos que ofrecen un servicio específico */
  async getByService(serviceId) {
    const response = await http.get('/barbers', { params: { service_id: serviceId } })
    return response.data
  },
}
