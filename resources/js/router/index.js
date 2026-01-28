import { createRouter, createWebHistory } from "vue-router";
import { authState, loadUser } from "../services/auth";
import Login from "../views/Login.vue";
import Dashboard from "../views/Dashboard.vue";
import Tasks from "../views/Tasks.vue";
import Calendar from "../views/Calendar.vue";
import CustomerProfile from "../views/CustomerProfile.vue";

const routes = [
  { path: "/login", component: Login },
  {
    path: '/',
    name: 'Dashboard',
    component: () => import('../views/Dashboard.vue')
  },
  {
    path: "/tasks",
    component: Tasks,
    meta: { roles: ["admin", "employee"] },
  },
  {
    path: "/calendar",
    component: Calendar,
    meta: { roles: ["admin", "employee"] },
  },
  {
    path: "/customer",
    component: CustomerProfile,
    meta: { roles: ["customer"] },
  },
];


const router = createRouter({
  history: createWebHistory(),
  routes,
});

router.beforeEach(async (to, from, next) => {
  if (!localStorage.getItem("token") && to.path !== "/login") {
    return next("/login");
  }

  if (!authState.loaded) {
    await loadUser();
  }

  if (to.meta.roles && !to.meta.roles.includes(authState.user?.role)) {
    return next("/");
  }

  next();
});

export default router;
