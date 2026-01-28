<template>
  <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg w-full max-w-md p-6 shadow-lg">
      <h3 class="text-xl font-semibold mb-4">{{ isEdit ? "Edit Task" : "Create Task" }}</h3>

      <form @submit.prevent="submit" class="space-y-4">
        <input
          v-model="form.title"
          placeholder="Title"
          required
          class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
        />

        <textarea
          v-model="form.description"
          placeholder="Description"
          class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
        />

        <!-- Admin only -->
        <select
          v-if="isAdmin"
          v-model="form.assigned_to"
          class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
          <option disabled value="">Assign Employee</option>
          <option
            v-for="emp in employees"
            :key="emp.id"
            :value="emp.id"
          >
            {{ emp.name }}
          </option>
        </select>

        <select
          v-model="form.status"
          class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
          <option>Pending</option>
          <option>In Progress</option>
          <option>Completed</option>
        </select>

        <select
          v-model="form.priority"
          class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
          <option value="low">Low</option>
          <option value="medium">Medium</option>
          <option value="high">High</option>
        </select>

        <input
          type="datetime-local"
          v-model="form.due_at"
          class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
        />

        <div class="flex justify-end gap-2 mt-4">
          <button
            type="submit"
            class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600 transition"
          >
            {{ isEdit ? "Update" : "Create" }}
          </button>
          <button
            type="button"
            @click="$emit('close')"
            class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 transition"
          >
            Cancel
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { reactive, computed, onMounted } from "vue";
import api from "../services/api";
import { isAdmin } from "../services/auth";
import { addToast } from "../services/toast";

const props = defineProps({
  task: { type: Object, default: null },
});

const emit = defineEmits(["saved", "close"]);

const isEdit = computed(() => !!props.task);

const form = reactive({
  title: props.task?.title || "",
  description: props.task?.description || "",
  assigned_to: props.task?.assigned_to || "",
  status: props.task?.status || "Pending",
  priority: props.task?.priority || "Medium",
  due_at: props.task?.due_at || "",
});

const employees = reactive([]);

const isAdminUser = computed(() => isAdmin());

onMounted(async () => {
  if (isAdminUser.value) {
    try {
      const res = await api.get("/employees");
      employees.push(...res.data); // or res.data.data if API wraps it
    } catch (err) {
      addToast("Failed to load employees", "error");
    }
  }
});


const submit = async () => {
  try {
    let res;
    if (isEdit.value) {
      res = await api.put(`/tasks/${props.task.id}`, form);
      addToast("Task updated successfully", "success");
    } else {
      res = await api.post("/tasks", form);
      addToast("Task created successfully", "success");
    }

    emit("saved"); 
    emit("task-saved", res.data); 
    emit("close");
  } catch (e) {
    addToast("Something went wrong", "error");
  }
};
</script>
