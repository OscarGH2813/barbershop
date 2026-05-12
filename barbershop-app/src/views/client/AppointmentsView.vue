<template>
  <div class="p-8">
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-bold text-gray-900">Mis citas</h1>
      <RouterLink to="/client/book" class="btn-primary">+ Nueva cita</RouterLink>
    </div>

    <div class="flex gap-2 mb-6">
      <button
        v-for="tab in pestanyas"
        :key="tab.value"
        @click="pestanyaActiva = tab.value"
        :class="[
          'px-4 py-2 rounded-lg text-sm font-medium transition-colors',
          pestanyaActiva === tab.value
            ? 'bg-amber-600 text-white'
            : 'bg-white text-gray-600 border border-gray-200 hover:border-amber-300'
        ]"
      >
        {{ tab.label }}
      </button>
    </div>

    <div v-if="cargando" class="space-y-3">
      <div v-for="i in 3" :key="i" class="card animate-pulse h-24 bg-gray-100" />
    </div>

    <div v-else-if="citas.length > 0" class="space-y-3">
      <div
        v-for="cita in citas"
        :key="cita.id"
        class="card flex items-center justify-between hover:shadow-md transition-shadow"
      >
        <div class="flex items-center gap-4">
          <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center text-xl flex-shrink-0">✂️</div>
          <div>
            <p class="font-semibold text-gray-900">{{ cita.service ? cita.service.name : '' }}</p>
            <p class="text-sm text-gray-500">Con {{ cita.barber && cita.barber.user ? cita.barber.user.name : '' }}</p>
            <p class="text-sm text-amber-600 font-medium">{{ formatearFechaHora(cita.starts_at) }}</p>
          </div>
        </div>

        <div class="text-right flex flex-col items-end gap-1.5">
          <p class="font-bold text-gray-900">{{ formatearPrecio(cita.pricing ? cita.pricing.final_price : 0) }}</p>
          <span :class="'badge-' + cita.status">{{ cita.status_label }}</span>

          <button
            v-if="cita.status === 'pending' || cita.status === 'confirmed'"
            @click="cancelarCita(cita)"
            class="text-xs text-red-500 hover:text-red-700 transition-colors"
          >
            Cancelar
          </button>

          <button
            v-if="cita.status === 'completed' && !cita.review"
            @click="abrirResena(cita)"
            class="text-xs text-amber-600 hover:text-amber-800 font-medium transition-colors"
          >
            ★ Dejar reseña
          </button>

          <div v-if="cita.review" class="flex items-center gap-1">
            <span v-for="n in 5" :key="n" class="text-xs" :class="n <= cita.review.rating ? 'text-amber-400' : 'text-gray-200'">★</span>
          </div>
        </div>
      </div>
    </div>

    <div v-else class="card text-center py-12">
      <p class="text-gray-400 text-lg">
        <span v-if="pestanyaActiva === 'upcoming'">No hay citas próximas</span>
        <span v-else>No hay citas en el historial</span>
      </p>
      <RouterLink v-if="pestanyaActiva === 'upcoming'" to="/client/book" class="btn-primary inline-block mt-4">
        Reservar cita
      </RouterLink>
    </div>

    <Teleport to="body">
      <div v-if="resenaModal.mostrar" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl p-8 max-w-md w-full shadow-2xl">
          <h2 class="text-xl font-bold text-gray-900 mb-1">Deja tu valoración</h2>
          <p class="text-gray-500 text-sm mb-6">
            {{ resenaModal.cita ? resenaModal.cita.service.name : '' }} · Con {{ resenaModal.cita && resenaModal.cita.barber && resenaModal.cita.barber.user ? resenaModal.cita.barber.user.name : '' }}
          </p>

          <div class="flex gap-2 mb-6 justify-center">
            <button
              v-for="n in 5"
              :key="n"
              @click="resenaModal.estrellas = n"
              class="text-4xl transition-transform hover:scale-110"
              :class="n <= resenaModal.estrellas ? 'text-amber-400' : 'text-gray-200'"
            >★</button>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Comentario (opcional)</label>
            <textarea
              v-model="resenaModal.comentario"
              rows="3"
              class="input-field resize-none"
              placeholder="Cuéntanos tu experiencia..."
            />
          </div>

          <div v-if="resenaModal.error != ''" class="bg-red-50 border border-red-200 rounded-lg p-3 text-red-700 text-sm mb-4">
            {{ resenaModal.error }}
          </div>

          <div class="flex gap-3">
            <button @click="resenaModal.mostrar = false" class="btn-secondary flex-1">Cancelar</button>
            <button
              @click="enviarResena"
              :disabled="resenaModal.estrellas === 0 || resenaModal.guardando"
              class="btn-primary flex-1"
            >
              <span v-if="resenaModal.guardando">Enviando...</span>
              <span v-else>Enviar reseña</span>
            </button>
          </div>
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup>
import { ref, reactive, watch, onMounted, computed } from 'vue'
import { useAppointmentStore } from '@/stores/appointment.store'
import http from '@/services/http'

let store = useAppointmentStore()
let pestanyaActiva = ref('upcoming')

let pestanyas = [
  { value: 'upcoming', label: 'Próximas'  },
  { value: 'history',  label: 'Historial' },
]

let citas = computed(function() { return store.appointments })
let cargando = computed(function() { return store.loading })

let resenaModal = reactive({
  mostrar: false,
  cita: null,
  estrellas: 0,
  comentario: '',
  guardando: false,
  error: '',
})

async function cargarCitas() {
  if (pestanyaActiva.value === 'upcoming') {
    await store.fetchMyAppointments(true)
  } else {
    await store.fetchMyAppointments(false)
  }
}

watch(pestanyaActiva, function() {
  cargarCitas()
})

onMounted(function() {
  cargarCitas()
})

function cancelarCita(cita) {
  let confirmado = confirm('¿Cancelar la cita del ' + formatearFechaHora(cita.starts_at) + '?')
  if (confirmado) {
    store.cancelAppointment(cita.id).then(function() {
      cargarCitas()
    })
  }
}

function abrirResena(cita) {
  resenaModal.cita = cita
  resenaModal.estrellas = 0
  resenaModal.comentario = ''
  resenaModal.error = ''
  resenaModal.mostrar = true
}

async function enviarResena() {
  resenaModal.guardando = true
  resenaModal.error = ''
  try {
    await http.post('/client/appointments/' + resenaModal.cita.id + '/review', {
      rating: resenaModal.estrellas,
      comment: resenaModal.comentario,
    })
    resenaModal.mostrar = false
    let citaEncontrada = citas.value.find(function(a) {
      return a.id === resenaModal.cita.id
    })
    if (citaEncontrada) {
      citaEncontrada.review = { rating: resenaModal.estrellas }
    }
  } catch (e) {
    if (e.response && e.response.data && e.response.data.message) {
      resenaModal.error = e.response.data.message
    } else {
      resenaModal.error = 'Error al enviar la reseña.'
    }
  }
  resenaModal.guardando = false
}

function formatearFechaHora(iso) {
  return new Date(iso).toLocaleString('es-ES', {
    weekday: 'long', day: 'numeric', month: 'long', hour: '2-digit', minute: '2-digit'
  })
}

function formatearPrecio(v) {
  return new Intl.NumberFormat('es-ES', { style: 'currency', currency: 'EUR' }).format(v)
}
</script>
