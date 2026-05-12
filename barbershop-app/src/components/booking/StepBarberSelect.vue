<template>
  <div>
    <h2 class="text-xl font-bold text-gray-900 mb-1">Elige un barbero</h2>
    <p class="text-gray-500 text-sm mb-6">Todos los barberos disponibles para <strong>{{ service?.name }}</strong></p>

    <div v-if="loading" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div v-for="i in 2" :key="i" class="h-36 bg-gray-100 rounded-xl animate-pulse" />
    </div>

    <div v-else-if="barbers.length === 0" class="card text-center py-10 text-gray-400">
      No hay barberos disponibles para este servicio.
    </div>

    <div v-else class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <button
        v-for="barber in barbers"
        :key="barber.id"
        @click="$emit('select', barber)"
        :disabled="!barber.accepts_appointments"
        class="text-left p-5 rounded-xl border-2 transition-all"
        :class="[
          !barber.accepts_appointments
            ? 'border-gray-100 bg-gray-50 opacity-50 cursor-not-allowed'
            : selected?.id === barber.id
              ? 'border-amber-500 bg-amber-50'
              : 'border-gray-200 bg-white hover:border-amber-500 hover:shadow-md'
        ]"
      >
        <div class="flex items-center gap-4">
          <div class="w-14 h-14 bg-amber-100 rounded-full flex items-center justify-center text-2xl flex-shrink-0">
            💈
          </div>
          <div class="min-w-0">
            <h3 class="font-semibold text-gray-900 truncate">{{ barber.user?.name }}</h3>
            <p class="text-sm text-gray-500">{{ barber.specialty ?? 'Barbero profesional' }}</p>
            <div class="flex items-center gap-1 mt-1">
              <span class="text-amber-500 text-xs">★</span>
              <span class="text-xs text-gray-600">{{ barber.average_rating || 'Nuevo' }}</span>
              <span class="text-xs text-gray-400">· {{ barber.years_experience }} años exp.</span>
            </div>
          </div>
        </div>
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue'
import { barberService } from '@/services/barber.service'

const props = defineProps({
  service:  { type: Object, required: true },
  selected: { type: Object, default: null },
})

defineEmits(['select'])

const barbers = ref([])
const loading = ref(true)

async function load() {
  loading.value = true
  try {
    const data = await barberService.getAll()
    // Filtrar solo los barberos que ofrecen el servicio seleccionado
    barbers.value = data.barbers.filter(b =>
      b.services?.some(s => s.id === props.service.id)
    )
  } finally {
    loading.value = false
  }
}

onMounted(load)
watch(() => props.service?.id, load)
</script>
