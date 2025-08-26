import "./bootstrap";
import { createApp } from "vue";
import { createPinia } from "pinia";
import router from "./router/index.js"; // Use the correct router
import axios from "axios";

// Import main App component
import App from "./App.vue";

// Configure Axios
axios.defaults.baseURL = window.location.origin;
axios.defaults.withCredentials = true;
axios.defaults.headers.common["X-Requested-With"] = "XMLHttpRequest";

// Add CSRF token if available
const token = document.querySelector('meta[name="csrf-token"]');
if (token) {
    axios.defaults.headers.common["X-CSRF-TOKEN"] =
        token.getAttribute("content");
}

// Create Pinia store first
const pinia = createPinia();

// Create app and use pinia before setting up interceptors
const app = createApp(App);
app.use(pinia);

// Now we can use the auth store in interceptors
import { useAuthStore } from "./stores/auth";

// Request interceptor for auth token
axios.interceptors.request.use(
    (config) => {
        const token = localStorage.getItem("auth_token");
        if (token) {
            config.headers.Authorization = `Bearer ${token}`;
        }
        return config;
    },
    (error) => {
        return Promise.reject(error);
    }
);

// Response interceptor for handling auth errors
axios.interceptors.response.use(
    (response) => response,
    (error) => {
        if (error.response?.status === 401) {
            console.log(
                "401 Unauthorized response, clearing auth and redirecting to login"
            );
            const authStore = useAuthStore();
            authStore.clearAuth();

            if (router.currentRoute.value.name !== "Login") {
                router.push("/login");
            }
        }
        return Promise.reject(error);
    }
);

app.use(router);

// Make axios available globally
app.config.globalProperties.$axios = axios;
window.axios = axios;

app.mount("#app");
