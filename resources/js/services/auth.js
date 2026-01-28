import { reactive } from "vue";
import api from "./api";

export const authState = reactive({
  user: null,
  loaded: false,
});

export async function loadUser() {
  try {
    const res = await api.get("/me");
    authState.user = res.data;
  } catch {
    authState.user = null;
  } finally {
    authState.loaded = true;
  }
}

// Get current user (for CustomerPage)
export const getUser = () => {
  return user.value || JSON.parse(localStorage.getItem("user") || "{}");
};

export function isAdmin() {
  return authState.user?.role === "admin";
}

export function isEmployee() {
  return authState.user?.role === "employee";
}

export function isCustomer() {
  return authState.user?.role === "customer";
}
