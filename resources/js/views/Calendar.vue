<template>
  <FullCalendar :options="options" />
</template>

<script setup>
import { ref, reactive } from "vue";
import FullCalendar from "@fullcalendar/vue3";
import dayGridPlugin from "@fullcalendar/daygrid";
import api from "../services/api";

// Reactive events array
const calendarEvents = ref([]);

import { eventBus } from "../services/eventBus";

eventBus.on((event, task) => {
  if (event === "task-saved") {
    // Check if task already exists in calendar
    const idx = calendarEvents.value.findIndex(e => e.id === task.id);
    const newEvent = {
      id: task.id,
      title: task.title,
      start: `${task.due_at}`, // adjust if you store date/time separately
      end: `${task.due_at}`,
    };

    if (idx !== -1) {
      calendarEvents.value[idx] = newEvent; // update
    } else {
      calendarEvents.value.push(newEvent); // add new
    }
  }
});

// Fetch events from backend
const loadEvents = async () => {
  const res = await api.get("/calendar/events");
  calendarEvents.value = res.data.map(e => ({
    id: e.id,
    title: e.name,
    start: `${e.date}T${e.start_time}`,
    end: `${e.date}T${e.end_time}`,
  }));
};

// Initial load
loadEvents();

const options = reactive({
  plugins: [dayGridPlugin],
  initialView: "dayGridMonth",
  events: calendarEvents,
});
</script>
