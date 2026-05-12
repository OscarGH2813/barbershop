<template>
  <div class="p-8">
    <div class="flex justify-between mb-6">
      <h1 class="text-2xl font-bold text-gray-900">Barberos</h1>
      <button @click="abrirCrear" class="btn-primary">+ Nuevo barbero</button>
    </div>

    <div v-if="cargando" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div v-for="i in 3" :key="i" class="card animate-pulse h-44 bg-gray-100" />
    </div>

    <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div v-for="b in barberos" :key="b.id" class="card">
        <div class="flex items-start gap-4">
          <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center text-2xl">🧔</div>
          <div class="flex-1 min-w-0">
            <p class="font-semibold text-gray-900 truncate">{{ b.user ? b.user.name : '' }}</p>
            <p class="text-sm text-gray-500">{{ b.specialty ? b.specialty : 'Sin especialidad' }}</p>
            <p class="text-xs text-gray-400 mt-0.5">{{ b.years_experience }} años exp.</p>
          </div>
          <span v-if="b.accepts_appointments" class="badge-confirmed">Activo</span>
          <span v-else class="badge-cancelled">Inactivo</span>
        </div>

        <div class="mt-4">
          <p class="text-xs font-medium text-gray-500 mb-2">Servicios:</p>
          <div class="flex flex-wrap gap-1">
            <span v-for="s in b.services" :key="s.id" class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded">
              {{ s.name }}
            </span>
            <span v-if="!b.services || b.services.length === 0" class="text-xs text-gray-400">Sin servicios asignados</span>
          </div>
        </div>

        <div class="mt-4 pt-4 border-t border-gray-100 flex gap-3">
          <button @click="abrirEditar(b)" class="text-sm text-amber-600 hover:text-amber-800 font-medium">Editar</button>
          <button @click="cambiarEstado(b)" class="text-sm text-gray-500 hover:text-gray-700">
            <span v-if="b.accepts_appointments">Desactivar</span>
            <span v-else>Activar</span>
          </button>
        </div>
      </div>
    </div>

    <Teleport to="body">
      <div v-if="mostrarModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4 overflow-y-auto">
        <div class="bg-white rounded-2xl p-8 max-w-lg w-full shadow-2xl my-8">
          <h2 class="text-xl font-bold text-gray-900 mb-6">
            <span v-if="editandoId">Editar barbero</span>
            <span v-else>Nuevo barbero</span>
          </h2>

          <form @submit.prevent="guardarBarbero" class="space-y-4">
            <template v-if="!editandoId">
              <div class="p-4 bg-gray-50 rounded-xl space-y-3">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Cuenta de acceso</p>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1.5">Nombre completo *</label>
                  <input v-model="form.name" type="text" class="input-field" required />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1.5">Email *</label>
                  <input v-model="form.email" type="email" class="input-field" required />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1.5">Contraseña *</label>
                  <input v-model="form.password" type="password" class="input-field" required minlength="8" />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1.5">Teléfono</label>
                  <input v-model="form.phone" type="tel" class="input-field" />
                </div>
              </div>
            </template>

            <div class="p-4 bg-gray-50 rounded-xl space-y-3">
              <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Perfil profesional</p>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Especialidad</label>
                <input v-model="form.specialty" type="text" class="input-field" placeholder="Ej: Barbas clásicas" />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Años de experiencia</label>
                <input v-model.number="form.years_experience" type="number" min="0" class="input-field" />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Bio</label>
                <textarea v-model="form.bio" rows="2" class="input-field resize-none" />
              </div>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Servicios que ofrece</label>
              <div class="grid grid-cols-2 gap-2">
                <label
                  v-for="s in todosServicios"
                  :key="s.id"
                  class="flex items-center gap-2 p-2.5 rounded-lg border border-gray-200 cursor-pointer hover:border-amber-300 transition-colors"
                  :class="form.service_ids.includes(s.id) ? 'border-amber-400 bg-amber-50' : ''"
                >
                  <input type="checkbox" :value="s.id" v-model="form.service_ids" class="accent-amber-600" />
                  <span class="text-sm text-gray-700">{{ s.name }}</span>
                </label>
              </div>
            </div>

            <div v-if="errorForm != ''" class="bg-red-50 border border-red-200 rounded-lg p-3 text-red-700 text-sm">
              {{ errorForm }}
            </div>

            <div class="flex gap-3 pt-2">
              <button type="button" @click="mostrarModal = false" class="btn-secondary flex-1">Cancelar</button>
              <button type="submit" :disabled="guardando" class="btn-primary flex-1">
                <span v-if="guardando">Guardando...</span>
                <span v-else-if="editandoId">Guardar cambios</span>
                <span v-else>Crear barbero</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import http from '@/services/http'
import { serviceService } from '@/services/service.service'

let barberos = ref([])
let todosServicios = ref([])
let cargando = ref(true)
let mostrarModal = ref(false)
let editandoId = ref(null)
let guardando = ref(false)
let errorForm = ref('')

let form = ref({
  name: '',
  email: '',
  password: '',
  phone: '',
  specialty: '',
  years_experience: 0,
  bio: '',
  service_ids: [],
})

onMounted(async function() {
  cargando.value = true
  try {
    const respBarberos = await http.get('/admin/barbers')
    barberos.value = respBarberos.data.barbers

    const respServicios = await serviceService.getAll()
    if (respServicios.services) {
      todosServicios.value = respServicios.services.filter(function(x) {
        return x.is_active === true
      })
    }
  } catch (error) {
    console.log('error al cargar', error)
  }
  cargando.value = false
})

function abrirCrear() {
  editandoId.value = null
  form.value = {
    name: '',
    email: '',
    password: '',
    phone: '',
    specialty: '',
    years_experience: 0,
    bio: '',
    service_ids: [],
  }
  errorForm.value = ''
  mostrarModal.value = true
}

function abrirEditar(b) {
  editandoId.value = b.id
  let serviciosIds = []
  if (b.services) {
    for (let i = 0; i < b.services.length; i++) {
      serviciosIds.push(b.services[i].id)
    }
  }
  form.value = {
    specialty: b.specialty ? b.specialty : '',
    years_experience: b.years_experience ? b.years_experience : 0,
    bio: b.bio ? b.bio : '',
    service_ids: serviciosIds,
  }
  errorForm.value = ''
  mostrarModal.value = true
}

async function guardarBarbero() {
  guardando.value = true
  errorForm.value = ''
  try {
    if (editandoId.value) {
      const respuesta = await http.put('/admin/barbers/' + editandoId.value, {
        specialty: form.value.specialty,
        years_experience: form.value.years_experience,
        bio: form.value.bio,
        service_ids: form.value.service_ids,
        accepts_appointments: true,
      })
      for (let i = 0; i < barberos.value.length; i++) {
        if (barberos.value[i].id === editandoId.value) {
          barberos.value[i] = respuesta.data.barber
          break
        }
      }
    } else {
      const respuesta = await http.post('/admin/barbers', form.value)
      barberos.value.push(respuesta.data.barber)
    }
    mostrarModal.value = false
  } catch (e) {
    if (e.response && e.response.data && e.response.data.message) {
      errorForm.value = e.response.data.message
    } else {
      errorForm.value = 'Error al guardar.'
    }
  }
  guardando.value = false
}

async function cambiarEstado(b) {
  try {
    const respuesta = await http.put('/admin/barbers/' + b.id, {
      accepts_appointments: !b.accepts_appointments
    })
    for (let i = 0; i < barberos.value.length; i++) {
      if (barberos.value[i].id === b.id) {
        barberos.value[i] = respuesta.data.barber
        break
      }
    }
  } catch (error) {
    console.log('error al cambiar estado', error)
  }
}
</script>
