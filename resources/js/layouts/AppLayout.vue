<template>
  <div class="min-h-screen bg-gray-100 flex flex-col">
    <!-- Top Navigation -->
    <NavBar />

    <!-- Page Content -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 py-6">
      <router-view />
    </main>

    <!-- Toasts -->
    <ToastContainer />
  </div>
</template>

<script setup>
import { onMounted } from "vue";
import { loadUser } from "../services/auth";
import NavBar from "../components/NavBar.vue";
import ToastContainer from "../components/ToastContainer.vue";

onMounted(() => {
  loadUser();
});
</script>
