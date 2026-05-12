<template>
  <div class="flex h-screen" :class="isDark ? 'dark' : ''">
    <aside class="w-64 bg-zinc-950 text-white flex flex-col border-r border-zinc-800">
      <div class="p-6 border-b border-zinc-800">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 bg-amber-600 rounded-xl flex items-center justify-center text-xl">👑</div>
          <div>
            <h2 class="font-bold text-sm">Admin Panel</h2>
            <p class="text-xs text-amber-500 font-medium">Administrador</p>
          </div>
        </div>
      </div>

      <nav class="flex-1 p-4 space-y-1">
        <RouterLink
          v-for="item in navigation"
          :key="item.to"
          :to="item.to"
          class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors"
          :class="[$route.path === item.to ? 'bg-amber-600 text-white' : 'text-zinc-400 hover:text-white hover:bg-zinc-800']"
        >
          <span class="text-base">{{ item.icon }}</span>
          {{ item.label }}
        </RouterLink>
      </nav>

      <div class="p-4 border-t border-zinc-800 space-y-1">
        <button
          @click="toggle"
          class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-zinc-400 hover:text-white hover:bg-zinc-800 w-full transition-colors"
        >
          <span v-if="isDark === true">☀️</span>
          <span v-else>🌙</span>
          <span v-if="isDark === true">Modo claro</span>
          <span v-else>Modo oscuro</span>
        </button>
        <button
          @click="handleLogout"
          class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-zinc-400 hover:text-white hover:bg-zinc-800 w-full"
        >
          <span>↩️</span> Cerrar sesión
        </button>
      </div>
    </aside>

    <main class="flex-1 overflow-auto bg-gray-50 dark:bg-zinc-950">
      <RouterView />
    </main>
  </div>
</template>

<script setup>
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth.store'
import { useTheme } from '@/composables/useTheme'

let router = useRouter()
let authStore = useAuthStore()
let temaApp = useTheme()
let isDark = temaApp.isDark
let toggle = temaApp.toggle

let navigation = [
  { to: '/admin',              icon: '💈', label: 'Dashboard'      },
  { to: '/admin/appointments', icon: '✂️', label: 'Citas'          },
  { to: '/admin/barbers',      icon: '🧔', label: 'Barberos'       },
  { to: '/admin/services',     icon: '🪒', label: 'Servicios'      },
  { to: '/admin/users',        icon: '👥', label: 'Usuarios'       },
  { to: '/admin/price-rules',  icon: '💎', label: 'Precios dinám.' },
  { to: '/admin/holidays',     icon: '🏖️', label: 'Festivos'       },
]

async function handleLogout() {
  await authStore.logout()
  router.push('/login')
}
</script>
