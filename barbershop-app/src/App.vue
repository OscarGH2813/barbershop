<template>
  <RouterView />
</template>

<script setup>
import { RouterView } from 'vue-router'
import { useTheme } from '@/composables/useTheme'

// Inicializa el tema antes del primer render (evita flash)
useTheme()
</script>
