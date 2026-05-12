<template>
  <div class="p-8">
    <div class="mb-8">
      <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
      <p class="text-gray-500 mt-1">Resumen del negocio — {{ fechaHoy }}</p>
    </div>

    <div v-if="cargando" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
      <div v-for="i in 6" :key="i" class="card animate-pulse h-28 bg-gray-100 rounded-xl" />
    </div>

    <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-6 mb-8">
      <StatCard
        v-for="stat in estadisticas"
        :key="stat.label"
        :label="stat.label"
        :value="stat.value"
        :icon="stat.icon"
        :color="stat.color"
      />
    </div>

    <div class="card">
      <h2 class="text-lg font-semibold text-gray-900 mb-4">Citas de hoy</h2>

      <div v-if="!cargando && citasHoy.length === 0" class="text-center py-8 text-gray-400">
        No hay citas programadas para hoy.
      </div>

      <div v-else class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead>
            <tr class="text-left border-b border-gray-100">
              <th class="pb-3 font-medium text-gray-500">Hora</th>
              <th class="pb-3 font-medium text-gray-500">Cliente</th>
              <th class="pb-3 font-medium text-gray-500">Barbero</th>
              <th class="pb-3 font-medium text-gray-500">Servicio</th>
              <th class="pb-3 font-medium text-gray-500">Estado</th>
              <th class="pb-3 font-medium text-gray-500 text-right">Precio</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-50">
            <tr v-for="cita in citasHoy" :key="cita.id" class="hover:bg-gray-50 transition-colors">
              <td class="py-3 font-mono font-medium">{{ cita.starts_at }}</td>
              <td class="py-3">{{ cita.client }}</td>
              <td class="py-3">{{ cita.barber }}</td>
              <td class="py-3 text-gray-600">{{ cita.service }}</td>
              <td class="py-3">
                <span :class="'badge-' + cita.status">{{ cita.status }}</span>
              </td>
              <td class="py-3 text-right font-medium">{{ formatearPrecio(cita.final_price) }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import http from '@/services/http'
import StatCard from '@/components/ui/StatCard.vue'

let cargando = ref(true)
let estadisticas = ref([])
let citasHoy = ref([])

let fechaHoy = new Date().toLocaleDateString('es-ES', {
  weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
})

onMounted(function() {
  cargarDatos()
})

async function cargarDatos() {
  try {
    const respuesta = await http.get('/admin/dashboard')
    const datos = respuesta.data

    estadisticas.value = [
      { label: 'Clientes',     value: datos.stats.total_clients,        icon: '👥', color: 'blue'   },
      { label: 'Barberos',     value: datos.stats.total_barbers,        icon: '💈', color: 'purple' },
      { label: 'Citas hoy',    value: datos.stats.appointments_today,   icon: '📅', color: 'amber'  },
      { label: 'Pendientes',   value: datos.stats.appointments_pending, icon: '⏳', color: 'yellow' },
      { label: 'Ingresos hoy', value: formatearPrecio(datos.stats.revenue_today),  icon: '💰', color: 'green'  },
      { label: 'Ingresos mes', value: formatearPrecio(datos.stats.revenue_month),  icon: '📈', color: 'green'  },
    ]

    citasHoy.value = datos.today_appointments
  } catch (error) {
    console.log('error al cargar dashboard', error)
  }

  cargando.value = false
}

function formatearPrecio(valor) {
  return new Intl.NumberFormat('es-ES', { style: 'currency', currency: 'EUR' }).format(valor)
}
</script>
