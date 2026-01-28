<template>
  <nav
    v-show="loaded"
    class="bg-white shadow-sm border-b"
  >
    <div class="max-w-7xl mx-auto px-4">
      <div class="flex items-center justify-between h-14">
        <div class="flex items-center space-x-6">
          <router-link
            to="/"
            class="text-gray-700 font-medium hover:text-blue-600 transition"
            exact-active-class="text-blue-600"
          >
            Dashboard
          </router-link>

          <router-link
            v-if="isAdmin || isEmployee"
            to="/tasks"
            class="text-gray-700 font-medium hover:text-blue-600 transition"
            exact-active-class="text-blue-600"
          >
            Tasks
          </router-link>

          <router-link
            v-if="isAdmin || isEmployee"
            to="/calendar"
            class="text-gray-700 font-medium hover:text-blue-600 transition"
            exact-active-class="text-blue-600"
          >
            Calendar
          </router-link>

          <router-link
            v-if="isAdmin"
            to="/customer"
            class="text-gray-700 font-medium hover:text-blue-600 transition"
            exact-active-class="text-blue-600"
          >
            Customer
          </router-link>
        </div>

        <button
          @click="logout"
          class="bg-red-500 text-white px-4 py-1.5 rounded-lg text-sm font-medium hover:bg-red-600 transition"
        >
          Logout
        </button>
      </div>
    </div>
  </nav>
</template>


<script setup>
import { computed } from "vue";
import { authState, isAdmin, isEmployee, isCustomer } from "../services/auth";
import { useRouter } from "vue-router";

const router = useRouter();

const loaded = computed(() => authState.loaded);

const logout = () => {
  localStorage.removeItem("token");
  authState.user = null;
  router.push("/login");
};
</script>
