<script setup lang="ts">
import { useToast } from "~/composables/useToast"

const { items } = useToast()
</script>

<template>
  <div class="fixed top-4 right-4 z-[100] flex flex-col gap-2 w-80">
    <TransitionGroup name="toast">
      <div
        v-for="t in items"
        :key="t.id"
        :class="[
          'rounded-lg border shadow-md p-4 bg-background text-foreground',
          t.variant === 'success' && 'border-emerald-500/50 bg-emerald-50 text-emerald-900',
          t.variant === 'destructive' && 'border-destructive/50 bg-destructive text-destructive-foreground',
        ]"
      >
        <div class="font-semibold text-sm">{{ t.title }}</div>
        <div v-if="t.description" class="text-xs mt-1 opacity-90">{{ t.description }}</div>
      </div>
    </TransitionGroup>
  </div>
</template>

<style scoped>
.toast-enter-active,
.toast-leave-active {
  transition: all 0.25s ease;
}
.toast-enter-from,
.toast-leave-to {
  opacity: 0;
  transform: translateX(20px);
}
</style>
