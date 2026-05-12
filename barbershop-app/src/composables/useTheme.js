import { ref, watchEffect } from 'vue'

let savedTheme = localStorage.getItem('theme')
let isDark = ref(savedTheme === 'dark')

watchEffect(function() {
  if (isDark.value === true) {
    document.documentElement.classList.add('dark')
    localStorage.setItem('theme', 'dark')
  } else {
    document.documentElement.classList.remove('dark')
    localStorage.setItem('theme', 'light')
  }
})

export function useTheme() {
  function toggle() {
    if (isDark.value === true) {
      isDark.value = false
    } else {
      isDark.value = true
    }
  }
  return { isDark, toggle }
}
