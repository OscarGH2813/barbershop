import http from './http'

export const serviceService = {
  async getAll() {
    const response = await http.get('/services')
    return response.data
  },

  // Admin
  async adminGetAll() {
    const response = await http.get('/admin/services')
    return response.data
  },

  async create(data) {
    const response = await http.post('/admin/services', data)
    return response.data
  },

  async update(id, data) {
    const response = await http.put(`/admin/services/${id}`, data)
    return response.data
  },

  async remove(id) {
    const response = await http.delete(`/admin/services/${id}`)
    return response.data
  },
}
