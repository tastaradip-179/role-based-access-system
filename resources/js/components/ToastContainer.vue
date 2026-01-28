<template>
  <div class="fixed top-5 right-5 flex flex-col gap-2 z-50">
    <div
      v-for="toast in toastState.messages"
      :key="toast.id"
      :class="[
        'flex justify-between items-center min-w-[200px] px-4 py-2 rounded shadow text-white',
        toast.type === 'success' ? 'bg-green-600' : '',
        toast.type === 'error' ? 'bg-red-600' : ''
      ]"
    >
      {{ toast.text }}
      <button
        @click="remove(toast.id)"
        class="ml-4 font-bold hover:opacity-80 transition-opacity"
      >
        ×
      </button>
    </div>
  </div>
</template>

<script setup>
import { toastState, removeToast } from "../services/toast.js";

const remove = (id) => removeToast(id);
</script>
