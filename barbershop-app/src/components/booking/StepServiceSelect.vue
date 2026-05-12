<template>
  <div>
    <h2 class="text-xl font-bold text-gray-900 mb-1">Elige un servicio</h2>
    <p class="text-gray-500 text-sm mb-6">¿Qué quieres hacerte hoy?</p>

    <div v-if="loading" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div v-for="i in 3" :key="i" class="h-32 bg-gray-100 rounded-xl animate-pulse" />
    </div>

    <div v-else class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <button
        v-for="service in services"
        :key="service.id"
        @click="$emit('select', service)"
        class="text-left p-5 rounded-xl border-2 transition-all hover:border-amber-500 hover:shadow-md"
        :class="selected?.id === service.id
          ? 'border-amber-500 bg-amber-50'
          : 'border-gray-200 bg-white'"
      >
        <div class="flex justify-between items-start mb-2">
          <h3 class="font-semibold text-gray-900">{{ service.name }}</h3>
          <span class="text-amber-600 font-bold">{{ formatPrice(service.base_price) }}</span>
        </div>
        <p class="text-sm text-gray-500 mb-3">{{ service.description }}</p>
        <div class="flex items-center gap-3 text-xs text-gray-400">
          <span>⏱ {{ service.duration_minutes }} min</span>
          <span>↑ máx {{ formatPrice(service.max_price) }}</span>
        </div>
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { serviceService } from '@/services/service.service'

const props = defineProps({
  selected: { type: Object, default: null },
})

defineEmits(['select'])

const services = ref([])
const loading  = ref(true)

onMounted(async () => {
  try {
    const data = await serviceService.getAll()
    services.value = data.services
  } finally {
    loading.value = false
  }
})

const formatPrice = (v) =>
  new Intl.NumberFormat('es-ES', { style: 'currency', currency: 'EUR' }).format(v)
</script>
