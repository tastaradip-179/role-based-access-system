import { createApp } from "vue";
import router from "./router";
import AppLayout from "./layouts/AppLayout.vue";
import '../css/app.css'


createApp(AppLayout)
  .use(router)
  .mount("#app");
