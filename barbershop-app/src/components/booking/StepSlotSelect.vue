<template>
  <div>
    <h2 class="text-xl font-bold text-gray-900 mb-1">Elige un horario</h2>
    <p class="text-gray-500 text-sm mb-6">
      {{ formatDate(date) }} · {{ service?.name }}
    </p>

    <!-- Loading -->
    <div v-if="loading" class="grid grid-cols-3 sm:grid-cols-4 gap-3">
      <div v-for="i in 8" :key="i" class="h-20 bg-gray-100 rounded-xl animate-pulse" />
    </div>

    <!-- Sin slots -->
    <div v-else-if="slots.length === 0" class="card text-center py-10">
      <p class="text-gray-400">No hay horarios disponibles para este día.</p>
      <p class="text-sm text-gray-400 mt-1">Prueba con otra fecha.</p>
    </div>

    <!-- Slots disponibles -->
    <div v-else class="grid grid-cols-3 sm:grid-cols-4 gap-3">
      <button
        v-for="slot in slots"
        :key="slot.starts_at"
        @click="$emit('select', slot)"
        class="flex flex-col items-center p-3 rounded-xl border-2 transition-all"
        :class="selected?.starts_at === slot.starts_at
          ? 'border-amber-500 bg-amber-50'
          : 'border-gray-200 bg-white hover:border-amber-400 hover:shadow-sm'"
      >
        <span class="font-bold text-gray-900 text-lg font-mono">{{ slot.time }}</span>
        <span class="text-sm font-semibold mt-1"
          :class="slot.pricing.increment > 0 ? 'text-amber-600' : 'text-green-600'"
        >
          {{ formatPrice(slot.pricing.final_price) }}
        </span>

        <!-- Indicador de precio dinámico -->
        <span v-if="slot.pricing.increment > 0"
          class="text-xs text-amber-500 mt-0.5"
          :title="'Incluye recargo: +' + formatPrice(slot.pricing.increment)"
        >
          ↑ precio dinámico
        </span>
        <span v-else class="text-xs text-green-500 mt-0.5">precio base</span>
      </button>
    </div>

    <!-- Leyenda de precios -->
    <div v-if="hasIncrements" class="mt-6 p-4 bg-amber-50 border border-amber-200 rounded-xl text-sm">
      <p class="font-medium text-amber-900 mb-1">¿Por qué varía el precio?</p>
      <ul class="text-amber-700 space-y-1">
        <li v-for="rule in appliedRules" :key="rule">• {{ rule }}</li>
      </ul>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  slots:    { type: Array,  required: true },
  loading:  { type: Boolean, default: false },
  selected: { type: Object, default: null },
  service:  { type: Object, required: true },
  date:     { type: String, required: true },
})

defineEmits(['select'])

const hasIncrements = computed(() =>
  props.slots.some(s => s.pricing.increment > 0)
)

// Recopila las reglas únicas aplicadas en los slots del día
const appliedRules = computed(() => {
  const rules = new Set()
  props.slots.forEach(s => s.pricing.applied_rules?.forEach(r => rules.add(r)))
  return [...rules]
})

const formatPrice = (v) =>
  new Intl.NumberFormat('es-ES', { style: 'currency', currency: 'EUR' }).format(v)

const formatDate = (d) =>
  new Date(d).toLocaleDateString('es-ES', { weekday: 'long', day: 'numeric', month: 'long' })
</script>
