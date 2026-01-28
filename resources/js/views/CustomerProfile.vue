<template>
  <div class="p-6 space-y-6">
    <h1 class="text-3xl font-bold text-gray-800 mb-4">Customer Profile</h1>

    <!-- Profile Card -->
    <div class="bg-white shadow rounded-xl p-6 space-y-2">
      <p><span class="font-semibold">Name:</span> {{ user.name }}</p>
      <p><span class="font-semibold">Email:</span> {{ user.email }}</p>
      <p><span class="font-semibold">Role:</span> {{ user.role }}</p>
    </div>

    <!-- Customer Tasks -->
    <div class="bg-white shadow rounded-xl p-6 space-y-4">
      <h2 class="text-xl font-semibold">My Tasks</h2>

      <ul class="space-y-3">
        <li
          v-for="task in tasks"
          :key="task.id"
          class="flex justify-between items-center p-3 bg-gray-50 rounded-lg shadow-sm"
        >
          <div>
            <p class="font-medium text-gray-800">{{ task.title }}</p>
            <p class="text-sm text-gray-600">{{ task.status }} • {{ task.priority }}</p>
          </div>
          <p class="text-sm text-gray-500">{{ formatDate(task.due_at) }}</p>
        </li>
      </ul>
    </div>

    <!-- Customer Events -->
    <div class="bg-white shadow rounded-xl p-6 space-y-4">
      <h2 class="text-xl font-semibold">My Events</h2>

      <ul class="space-y-3">
        <li
          v-for="event in events"
          :key="event.id"
          class="flex justify-between items-center p-3 bg-gray-50 rounded-lg shadow-sm"
        >
          <div>
            <p class="font-medium text-gray-800">{{ event.title }}</p>
            <p class="text-sm text-gray-600">{{ event.start | formatDate }}</p>
          </div>
        </li>
      </ul>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import api from "../services/api";
import { getUser } from "../services/auth";

const user = ref({});
const tasks = ref([]);
const events = ref([]);

// Format date helper
const formatDate = (dateStr) => {
  const d = new Date(dateStr);
  return d.toLocaleDateString() + " " + d.toLocaleTimeString();
};

const loadData = async () => {
  try {
    // Load logged-in user
    user.value = getUser();

    // Load tasks assigned to this customer
    const tasksRes = await api.get("/tasks");
    tasks.value = tasksRes.data.filter((t) => t.user_id === user.value.id);

    // Load events assigned to this customer
    const eventsRes = await api.get("/calendar/events");
    events.value = eventsRes.data.filter((e) => e.user_id === user.value.id);
  } catch (err) {
    console.error("Failed to load customer data", err);
  }
};

onMounted(loadData);
</script>
