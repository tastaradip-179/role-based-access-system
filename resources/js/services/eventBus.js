import { reactive } from "vue";

export const eventBus = reactive({
  callbacks: [],
  emit(event, data) {
    this.callbacks.forEach(cb => cb(event, data));
  },
  on(cb) {
    this.callbacks.push(cb);
  }
});
