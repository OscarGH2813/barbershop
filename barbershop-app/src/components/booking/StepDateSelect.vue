<template>
  <div>
    <h2 class="text-xl font-bold text-gray-900 mb-1">Elige una fecha</h2>
    <p class="text-gray-500 text-sm mb-6">
      Viendo {{ monthLabel }}
    </p>

    <!-- Navegación del mes -->
    <div class="flex items-center justify-between mb-4">
      <button @click="prevMonth" :disabled="isPrevDisabled" class="p-2 rounded-lg hover:bg-gray-100 disabled:opacity-30">
        ←
      </button>
      <span class="font-semibold text-gray-900 capitalize">{{ monthLabel }}</span>
      <button @click="nextMonth" class="p-2 rounded-lg hover:bg-gray-100">
        →
      </button>
    </div>

    <!-- Cabecera días semana -->
    <div class="grid grid-cols-7 mb-2">
      <div v-for="d in dayLabels" :key="d" class="text-center text-xs font-medium text-gray-400 py-1">
        {{ d }}
      </div>
    </div>

    <!-- Días del mes -->
    <div class="grid grid-cols-7 gap-1">
      <!-- Espacios vacíos al inicio -->
      <div v-for="_ in firstDayOffset" :key="`e${_}`" />

      <button
        v-for="day in daysInMonth"
        :key="day"
        @click="selectDay(day)"
        :disabled="isDayDisabled(day) || isLoading"
        class="h-10 w-full rounded-lg text-sm font-medium transition-all"
        :class="getDayClass(day)"
      >
        {{ day }}
      </button>
    </div>

    <div v-if="isLoading" class="mt-4 text-center text-sm text-gray-400">
      Comprobando disponibilidad...
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue'
import { availabilityService } from '@/services/availability.service'

const props = defineProps({
  barber:   { type: Object, required: true },
  service:  { type: Object, required: true },
  selected: { type: String, default: '' },
})

const emit = defineEmits(['select'])

const today        = new Date()
const currentYear  = ref(today.getFullYear())
const currentMonth = ref(today.getMonth() + 1) // 1-12

const availableDates = ref([])
const isLoading      = ref(false)

const dayLabels      = ['L', 'M', 'X', 'J', 'V', 'S', 'D']

const daysInMonth = computed(() =>
  new Date(currentYear.value, currentMonth.value, 0).getDate()
)

// Offset para alinear el día 1 con el día de semana correcto (lunes=0)
const firstDayOffset = computed(() => {
  const firstDay = new Date(currentYear.value, currentMonth.value - 1, 1).getDay()
  return firstDay === 0 ? 6 : firstDay - 1 // convertir domingo=0 a offset=6
})

const monthLabel = computed(() =>
  new Date(currentYear.value, currentMonth.value - 1, 1)
    .toLocaleDateString('es-ES', { month: 'long', year: 'numeric' })
)

const isPrevDisabled = computed(() =>
  currentYear.value === today.getFullYear() && currentMonth.value <= today.getMonth() + 1
)

function dateString(day) {
  return `${currentYear.value}-${String(currentMonth.value).padStart(2,'0')}-${String(day).padStart(2,'0')}`
}

function isDayDisabled(day) {
  const d = new Date(dateString(day))
  const todayStart = new Date(today.toDateString())
  if (d < todayStart) return true
  return !availableDates.value.includes(dateString(day))
}

function getDayClass(day) {
  const ds = dateString(day)
  if (props.selected === ds)    return 'bg-amber-600 text-white'
  if (isDayDisabled(day))       return 'text-gray-300 cursor-not-allowed'
  return 'text-gray-700 hover:bg-amber-100 hover:text-amber-800 cursor-pointer'
}

function selectDay(day) {
  if (!isDayDisabled(day)) emit('select', dateString(day))
}

function prevMonth() {
  if (currentMonth.value === 1) { currentMonth.value = 12; currentYear.value-- }
  else currentMonth.value--
}

function nextMonth() {
  if (currentMonth.value === 12) { currentMonth.value = 1; currentYear.value++ }
  else currentMonth.value++
}

async function loadAvailableDays() {
  isLoading.value      = true
  availableDates.value = []
  try {
    availableDates.value = await availabilityService.getAvailableDays({
      barberId:  props.barber.id,
      serviceId: props.service.id,
      year:      currentYear.value,
      month:     currentMonth.value,
    })
  } finally {
    isLoading.value = false
  }
}

watch([currentYear, currentMonth], loadAvailableDays)
onMounted(loadAvailableDays)
</script>
