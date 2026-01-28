<template>
  <div class="p-6 space-y-8">
    <!-- Page Title -->
    <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
      <!-- Tasks Summary -->
      <div class="bg-gray-100 rounded-xl p-5 text-center shadow">
        <h3 class="text-gray-600 font-medium mb-2">Total Tasks</h3>
        <p class="text-2xl font-semibold text-gray-800">{{ tasks.length }}</p>
      </div>

      <div class="bg-gray-100 rounded-xl p-5 text-center shadow">
        <h3 class="text-gray-600 font-medium mb-2">Pending Tasks</h3>
        <p class="text-2xl font-semibold text-gray-800">{{ pendingTasks.length }}</p>
      </div>

      <div class="bg-gray-100 rounded-xl p-5 text-center shadow">
        <h3 class="text-gray-600 font-medium mb-2">Completed Tasks</h3>
        <p class="text-2xl font-semibold text-gray-800">{{ completedTasks.length }}</p>
      </div>

      <!-- Events Summary -->
      <div class="bg-gray-100 rounded-xl p-5 text-center shadow">
        <h3 class="text-gray-600 font-medium mb-2">Upcoming Events</h3>
        <p class="text-2xl font-semibold text-gray-800">{{ upcomingEvents.length }}</p>
      </div>
    </div>

    <!-- Recent Tasks Table -->
    <div class="bg-white rounded-xl shadow p-5">
      <h2 class="text-xl font-semibold mb-4">Recent Tasks</h2>
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Title</th>
              <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Status</th>
              <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Priority</th>
              <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Due Date</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr v-for="task in recentTasks" :key="task.id">
              <td class="px-4 py-2 text-gray-700">{{ task.title }}</td>
              <td class="px-4 py-2">
                <span
                  :class="{
                    'bg-yellow-100 text-yellow-800': task.status === 'Pending',
                    'bg-blue-100 text-blue-800': task.status === 'In Progress',
                    'bg-green-100 text-green-800': task.status === 'Completed'
                  }"
                  class="px-2 py-1 rounded-full text-xs font-medium"
                >
                  {{ task.status }}
                </span>
              </td>
              <td class="px-4 py-2 text-gray-700">{{ task.priority }}</td>
              <td class="px-4 py-2 text-gray-700">{{ formatDate(task.due_at) }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Admin Actions -->
    <div v-if="isAdmin()" class="bg-white rounded-xl shadow p-5 space-y-3">
      <h2 class="text-xl font-semibold">Admin Actions</h2>
      <div class="flex space-x-3">
        <button
          @click="$router.push('/tasks')"
          class="bg-blue-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-blue-700 transition"
        >
          Manage All Tasks
        </button>
        <button
          @click="$router.push('/calendar')"
          class="bg-blue-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-blue-700 transition"
        >
          View All Events
        </button>
      </div>
    </div>
  </div>
</template>


<script setup>
import { ref, computed, onMounted } from "vue";
import api from "../services/api";
import { isAdmin } from "../services/auth";

// Tasks
const tasks = ref([]);

// Events
const events = ref([]);

const loadData = async () => {
  try {
    const tasksRes = await api.get("/tasks");
    tasks.value = tasksRes.data;

    const eventsRes = await api.get("/calendar/events");
    events.value = eventsRes.data;
  } catch (err) {
    console.error("Failed to load dashboard data", err);
  }
};

onMounted(loadData);

// Computed properties
const pendingTasks = computed(() =>
  tasks.value.filter((t) => t.status === "Pending")
);
const completedTasks = computed(() =>
  tasks.value.filter((t) => t.status === "Completed")
);
const upcomingEvents = computed(() =>
  events.value.filter((e) => new Date(e.date) >= new Date())
);

// Recent tasks (last 5)
const recentTasks = computed(() => tasks.value.slice(-5).reverse());

// Helper to format date
const formatDate = (dateStr) => {
  const d = new Date(dateStr);
  return d.toLocaleDateString() + " " + d.toLocaleTimeString();
};
</script>

