import http from './http'

export const availabilityService = {
  /**
   * Obtiene los slots disponibles para un barbero+servicio en una fecha.
   * Cada slot incluye starts_at, ends_at, time y pricing con precio dinámico.
   */
  async getSlots({ barberId, serviceId, date }) {
    const response = await http.get('/availability', {
      params: { barber_id: barberId, service_id: serviceId, date },
    })
    return response.data
  },

  /**
   * Devuelve los días del mes que tienen al menos un slot disponible.
   * Útil para deshabilitar días sin disponibilidad en el calendario.
   */
  async getAvailableDays({ barberId, serviceId, year, month }) {
    const daysInMonth = new Date(year, month, 0).getDate()
    const today       = new Date()
    const checks      = []

    for (let day = 1; day <= daysInMonth; day++) {
      const date = `${year}-${String(month).padStart(2, '0')}-${String(day).padStart(2, '0')}`
      const d    = new Date(date)

      // No comprobar días pasados
      if (d < new Date(today.toDateString())) continue

      checks.push(
        availabilityService
          .getSlots({ barberId, serviceId, date })
          .then(data => ({ date, hasSlots: data.slots.length > 0 }))
          .catch(() => ({ date, hasSlots: false }))
      )
    }

    const results = await Promise.all(checks)
    return results.filter(r => r.hasSlots).map(r => r.date)
  },
}
