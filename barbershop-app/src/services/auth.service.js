import http from './http'

export const authService = {
  async register(data) {
    const response = await http.post('/auth/register', data)
    return response.data
  },

  async login(email, password) {
    const response = await http.post('/auth/login', { email, password })
    return response.data
  },

  async logout() {
    const response = await http.post('/auth/logout')
    return response.data
  },

  async me() {
    const response = await http.get('/auth/me')
    return response.data
  },
}
