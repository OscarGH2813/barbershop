<template>
  <div class="flex h-screen" :class="isDark ? 'dark' : ''">
    <aside class="w-64 bg-zinc-950 text-white flex flex-col border-r border-zinc-800">
      <div class="p-6 border-b border-zinc-800">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 bg-amber-600 rounded-xl flex items-center justify-center text-xl">👑</div>
          <div>
            <h2 class="font-bold text-sm">Nivel Cero</h2>
            <p class="text-xs text-zinc-400">{{ authStore.user ? authStore.user.name : '' }}</p>
          </div>
        </div>
      </div>

      <nav class="flex-1 p-4 space-y-1">
        <RouterLink
          v-for="item in navigation"
          :key="item.to"
          :to="item.to"
          class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors"
          :class="[
            (item.exact ? $route.path === item.to : $route.path.startsWith(item.to + '/') || $route.path === item.to)
              ? 'bg-amber-600 text-white'
              : 'text-zinc-400 hover:text-white hover:bg-zinc-800'
          ]"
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
          class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-zinc-400 hover:text-white hover:bg-zinc-800 w-full transition-colors"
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
  { to: '/client',              icon: '💈', label: 'Inicio',       exact: true },
  { to: '/client/appointments', icon: '✂️', label: 'Mis citas'    },
  { to: '/client/book',         icon: '🪒', label: 'Reservar'     },
  { to: '/client/loyalty',      icon: '💎', label: 'Fidelización' },
  { to: '/client/profile',      icon: '🕶️', label: 'Mi perfil'    },
]

async function handleLogout() {
  await authStore.logout()
  router.push('/login')
}
</script>
