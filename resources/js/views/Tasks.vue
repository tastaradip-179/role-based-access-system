<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <h2 class="text-2xl font-semibold text-gray-800">
        Tasks
      </h2>

      <button
        v-if="isAdmin()"
        @click="openCreate"
        class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition"
      >
        + Create Task
      </button>
    </div>

    <!-- Task List -->
    <div class="bg-white rounded-xl shadow divide-y">
      <div
        v-for="task in tasks"
        :key="task.id"
        class="flex items-center justify-between px-6 py-4"
      >
        <!-- Task info -->
        <div>
          <p class="font-medium text-gray-800">
            {{ task.title }}
          </p>
          <p class="text-sm text-gray-500">
            Status: {{ task.status }}
          </p>
        </div>

        <!-- Actions -->
        <div class="flex items-center space-x-3">
          <button
            @click="openEdit(task)"
            class="text-sm px-3 py-1.5 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100 transition"
          >
            Edit
          </button>

          <!-- Admin only -->
          <button
            v-if="isAdmin()"
            @click="openDelete(task)"
            class="text-sm px-3 py-1.5 rounded-lg bg-red-500 text-white hover:bg-red-600 transition"
          >
            Delete
          </button>
        </div>
      </div>

      <!-- Empty state -->
      <div
        v-if="tasks.length === 0"
        class="px-6 py-10 text-center text-gray-500"
      >
        No tasks found.
      </div>
    </div>

    <!-- Create / Edit Modal -->
    <TaskModal
      v-if="showModal"
      :task="selectedTask"
      @close="showModal = false"
      @saved="loadTasks"
      @task-saved="onTaskSaved"
    />

    <!-- Delete confirmation -->
    <ConfirmDeleteModal
      v-if="showDelete"
      :item-id="selectedTask.id"
      endpoint="/tasks"
      :item-title="selectedTask.title"
      @close="showDelete = false"
      @deleted="loadTasks"
    />
  </div>
</template>


<script setup>
import { ref, onMounted } from "vue";
import api from "../services/api";
import { isAdmin } from "../services/auth";
import TaskModal from "../components/TaskModal.vue";
import ConfirmDeleteModal from "../components/ConfirmDeleteModal.vue";
import { eventBus } from "../services/eventBus";

const tasks = ref([]);
const showModal = ref(false);
const showDelete = ref(false);
const selectedTask = ref(null);

const openDelete = (task) => {
  selectedTask.value = task;
  showDelete.value = true;
};

const loadTasks = async () => {
  const res = await api.get("/tasks");
  tasks.value = res.data;
};

onMounted(loadTasks);

const onTaskSaved = (task) => {
  eventBus.emit("task-saved", task);
};

const openCreate = () => {
  selectedTask.value = null;
  showModal.value = true;
};

const openEdit = (task) => {
  selectedTask.value = task;
  showModal.value = true;
};
</script>

