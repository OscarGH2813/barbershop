<template>
  <div class="card flex items-center gap-4">
    <div :class="[
      'w-12 h-12 rounded-xl flex items-center justify-center text-2xl flex-shrink-0',
      colorClasses[color] ?? colorClasses.amber
    ]">
      {{ icon }}
    </div>
    <div>
      <p class="text-sm text-gray-500 font-medium">{{ label }}</p>
      <p class="text-xl font-bold text-gray-900 mt-0.5">{{ value }}</p>
    </div>
  </div>
</template>

<script setup>
defineProps({
  label: { type: String, required: true },
  value: { type: [String, Number], required: true },
  icon:  { type: String, default: '📊' },
  color: { type: String, default: 'amber' },
})

const colorClasses = {
  amber:  'bg-amber-100',
  blue:   'bg-blue-100',
  green:  'bg-green-100',
  purple: 'bg-purple-100',
  yellow: 'bg-yellow-100',
  red:    'bg-red-100',
}
</script>
