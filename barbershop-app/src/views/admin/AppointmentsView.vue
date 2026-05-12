<template>
  <div class="p-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Todas las citas</h1>

    <div class="flex gap-3 mb-6">
      <input v-model="filtros.date" type="date" class="input-field max-w-44" @change="cargarCitas" />
      <select v-model="filtros.status" class="input-field max-w-44" @change="cargarCitas">
        <option value="">Todos los estados</option>
        <option value="pending">Pendiente</option>
        <option value="confirmed">Confirmada</option>
        <option value="completed">Completada</option>
        <option value="cancelled">Cancelada</option>
      </select>
    </div>

    <div class="card overflow-hidden p-0">
      <table class="w-full text-sm">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left font-medium text-gray-500">Fecha y hora</th>
            <th class="px-6 py-3 text-left font-medium text-gray-500">Cliente</th>
            <th class="px-6 py-3 text-left font-medium text-gray-500">Barbero</th>
            <th class="px-6 py-3 text-left font-medium text-gray-500">Servicio</th>
            <th class="px-6 py-3 text-left font-medium text-gray-500">Estado</th>
            <th class="px-6 py-3 text-right font-medium text-gray-500">Precio</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <tr v-for="cita in citas" :key="cita.id" class="hover:bg-gray-50">
            <td class="px-6 py-4 font-mono text-xs">{{ formatearFecha(cita.starts_at) }}</td>
            <td class="px-6 py-4">{{ cita.client ? cita.client.name : '' }}</td>
            <td class="px-6 py-4">{{ cita.barber && cita.barber.user ? cita.barber.user.name : '' }}</td>
            <td class="px-6 py-4 text-gray-600">{{ cita.service ? cita.service.name : '' }}</td>
            <td class="px-6 py-4"><span :class="'badge-' + cita.status">{{ cita.status_label }}</span></td>
            <td class="px-6 py-4 text-right font-medium">{{ formatearPrecio(cita.pricing ? cita.pricing.final_price : 0) }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import http from '@/services/http'

let citas = ref([])
let filtros = ref({ date: '', status: '' })

onMounted(function() {
  cargarCitas()
})

async function cargarCitas() {
  try {
    const respuesta = await http.get('/admin/appointments', { params: filtros.value })
    citas.value = respuesta.data.appointments
  } catch (error) {
    console.log('error al cargar citas', error)
  }
}

function formatearFecha(iso) {
  return new Date(iso).toLocaleString('es-ES', {
    day: '2-digit', month: '2-digit', year: '2-digit', hour: '2-digit', minute: '2-digit'
  })
}

function formatearPrecio(valor) {
  return new Intl.NumberFormat('es-ES', { style: 'currency', currency: 'EUR' }).format(valor)
}
</script>
