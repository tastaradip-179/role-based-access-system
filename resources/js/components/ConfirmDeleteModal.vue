<template>
  <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg w-full max-w-sm p-6 shadow-lg">
      <h3 class="text-lg font-semibold mb-4">Delete Task</h3>

      <p class="mb-6 text-gray-700">
        Are you sure you want to delete
        <strong class="font-semibold">{{ itemTitle }}</strong>?
        This action cannot be undone.
      </p>

      <div class="flex justify-end gap-3">
        <button
          @click="confirm"
          class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition"
        >
          Yes, Delete
        </button>
        <button
          @click="$emit('close')"
          class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 transition"
        >
          Cancel
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import api from "../services/api";
import { addToast } from "../services/toast";

const props = defineProps({
  itemId: { type: Number, required: true },
  endpoint: { type: String, required: true },
  itemTitle: { type: String, default: "" },
});

const emit = defineEmits(["deleted", "close"]);

const confirm = async () => {
  try {
    await api.delete(`${props.endpoint}/${props.itemId}`);
    addToast("Deleted successfully", "success");
    emit("deleted");
    emit("close");
  } catch {
    addToast("Delete failed", "error");
  }
};
</script>
