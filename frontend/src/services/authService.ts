import api from './api'

export interface LoginData {
  email: string
  password: string
}

export const authService = {
  login: async (data: LoginData) => {
    // Sanctum não precisa de CSRF token para API token authentication
    const response = await api.post('/login', data)
    return response.data
  },

  logout: async () => {
    const response = await api.post('/logout')
    return response.data
  },

  me: async () => {
    const response = await api.get('/me')
    return response.data
  },
}
