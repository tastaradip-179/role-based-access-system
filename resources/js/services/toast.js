import { reactive } from "vue";

export const toastState = reactive({
  messages: [], // { id, text, type }
});

let counter = 0;

export function addToast(text, type = "success") {
  const id = counter++;
  toastState.messages.push({ id, text, type });

  // Auto remove after 3 seconds
  setTimeout(() => removeToast(id), 3000);
}

export function removeToast(id) {
  const index = toastState.messages.findIndex((t) => t.id === id);
  if (index !== -1) toastState.messages.splice(index, 1);
}
