<template>
  <div class="p-8 max-w-2xl">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Mis horarios de trabajo</h1>

    <div class="card">
      <div class="space-y-3">
        <div
          v-for="dia in horarios"
          :key="dia.day_of_week"
          class="flex items-center gap-4 py-3 border-b border-gray-50 last:border-0"
        >
          <div class="w-28">
            <label class="flex items-center gap-2 cursor-pointer">
              <input type="checkbox" v-model="dia.is_active" class="accent-amber-600" />
              <span class="font-medium text-gray-700">{{ dia.day_label }}</span>
            </label>
          </div>

          <template v-if="dia.is_active">
            <input v-model="dia.start_time" type="time" class="input-field max-w-32" />
            <span class="text-gray-400">–</span>
            <input v-model="dia.end_time" type="time" class="input-field max-w-32" />
          </template>
          <span v-else class="text-sm text-gray-400 italic">Día libre</span>
        </div>
      </div>

      <div v-if="mensajeOk != ''" class="mt-4 bg-green-50 border border-green-200 rounded-lg p-3 text-green-700 text-sm">
        {{ mensajeOk }}
      </div>

      <button @click="guardarHorarios" :disabled="guardando" class="btn-primary w-full mt-6">
        <span v-if="guardando">Guardando...</span>
        <span v-else>Guardar horarios</span>
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import http from '@/services/http'

let nombresDias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo']

let horarios = ref([])

for (let i = 0; i < 7; i++) {
  horarios.value.push({
    day_of_week: i + 1,
    day_label: nombresDias[i],
    start_time: '09:00',
    end_time: '19:00',
    is_active: i < 5,
  })
}

let guardando = ref(false)
let mensajeOk = ref('')

onMounted(async function() {
  try {
    const respuesta = await http.get('/barber/schedules')
    let horariosApi = respuesta.data.schedules
    for (let i = 0; i < horariosApi.length; i++) {
      let s = horariosApi[i]
      for (let j = 0; j < horarios.value.length; j++) {
        if (horarios.value[j].day_of_week === s.day_of_week) {
          horarios.value[j].start_time = s.start_time
          horarios.value[j].end_time = s.end_time
          horarios.value[j].is_active = s.is_active
          break
        }
      }
    }
  } catch (error) {
    console.log('no hay horarios guardados todavia')
  }
})

async function guardarHorarios() {
  guardando.value = true
  mensajeOk.value = ''
  try {
    await http.put('/barber/schedules', { schedules: horarios.value })
    mensajeOk.value = 'Horarios guardados correctamente.'
  } catch (error) {
    console.log('error al guardar horarios', error)
  }
  guardando.value = false
}
</script>
