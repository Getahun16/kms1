import { defineStore } from "pinia";
import axios from "axios";

export const useAuthStore = defineStore("auth", {
    state: () => ({
        user: null,
        token: null,
        permissions: [],
        isAuthenticated: false,
        initialized: false,
    }),

    getters: {
        hasRole: (state) => (roleName) => {
            return (
                state.user?.roles?.some((role) => role.name === roleName) ||
                false
            );
        },

        hasPermission: (state) => (permissionName) => {
            return state.permissions.includes(permissionName);
        },

        userType: (state) => {
            return state.user?.user_type || "employee";
        },

        isAdmin: (state) => {
            return (
                state.user?.roles?.some(
                    (role) => role.name === "Super Admin"
                ) || false
            );
        },

        isManager: (state) => {
            return (
                state.user?.roles?.some((role) =>
                    ["Manager", "HR Manager"].includes(role.name)
                ) || false
            );
        },
    },

    actions: {
        async login(credentials) {
            try {
                console.log("[AuthStore] Attempting login with:", credentials);
                const response = await axios.post(
                    "/api/auth/login", // Add /api prefix back
                    credentials
                );

                this.token = response.data.access_token;
                this.user = response.data.user || response.data.employee;
                this.permissions = response.data.permissions || [];
                this.isAuthenticated = true;
                this.initialized = true;

                // Set default Authorization header
                axios.defaults.headers.common[
                    "Authorization"
                ] = `Bearer ${this.token}`;

                // Store in localStorage for persistence
                localStorage.setItem("auth_token", this.token);
                localStorage.setItem("auth_user", JSON.stringify(this.user));
                localStorage.setItem(
                    "auth_permissions",
                    JSON.stringify(this.permissions)
                );
                localStorage.setItem("auth_initialized", "true");

                console.log("[AuthStore] Login successful, user:", this.user);

                return {
                    success: true,
                    user: this.user,
                    token: this.token,
                };
            } catch (error) {
                console.error("[AuthStore] Login failed:", error);
                this.clearAuth();
                throw error;
            }
        },

        async logout() {
            try {
                if (this.token) {
                    await axios.post("/api/auth/logout"); // Add /api prefix back
                }
            } catch (error) {
                console.error("Logout error:", error);
            } finally {
                this.clearAuth();
                // Redirect to login after logout
                if (window.location.pathname !== "/login") {
                    window.location.href = "/login";
                }
            }
        },

        async fetchUser() {
            try {
                const response = await axios.get("/api/auth/user"); // Add /api prefix back
                this.user = response.data.user || response.data.employee;
                this.permissions = response.data.permissions || [];

                // Update localStorage
                localStorage.setItem("auth_user", JSON.stringify(this.user));
                localStorage.setItem(
                    "auth_permissions",
                    JSON.stringify(this.permissions)
                );

                return this.user;
            } catch (error) {
                console.error("Failed to fetch user:", error);
                this.clearAuth();
                throw error;
            }
        },

        async refreshToken() {
            try {
                const response = await axios.post("/api/auth/refresh");
                this.token = response.data.access_token;
                axios.defaults.headers.common[
                    "Authorization"
                ] = `Bearer ${this.token}`;
                localStorage.setItem("auth_token", this.token);
                return this.token;
            } catch (error) {
                console.error("Token refresh failed:", error);
                this.clearAuth();
                throw error;
            }
        },

        initializeAuth() {
            if (this.initialized) {
                console.log("[AuthStore] Already initialized");
                return;
            }

            console.log("[AuthStore] Initializing auth state...");

            const token = localStorage.getItem("auth_token");
            const user = localStorage.getItem("auth_user");
            const permissions = localStorage.getItem("auth_permissions");
            const wasInitialized = localStorage.getItem("auth_initialized");

            if (token && user && wasInitialized) {
                try {
                    this.token = token;
                    this.user = JSON.parse(user);
                    this.permissions = JSON.parse(permissions || "[]");
                    this.isAuthenticated = true;
                    this.initialized = true;

                    // Set Authorization header
                    axios.defaults.headers.common[
                        "Authorization"
                    ] = `Bearer ${token}`;

                    console.log(
                        "[AuthStore] Auth state initialized from localStorage:",
                        {
                            user: this.user,
                            isAuthenticated: this.isAuthenticated,
                        }
                    );

                    // Verify token is still valid by making a quick API call
                    this.verifyToken();
                } catch (error) {
                    console.error("Error parsing stored auth data:", error);
                    this.clearAuth();
                }
            } else {
                console.log(
                    "[AuthStore] No valid auth data found in localStorage"
                );
                this.initialized = true;
            }
        },

        async verifyToken() {
            try {
                await axios.get("/api/auth/user"); // Add /api prefix back
            } catch (error) {
                if (error.response?.status === 401) {
                    console.log("Token expired or invalid, clearing auth");
                    this.clearAuth();
                }
            }
        },

        clearAuth() {
            console.log("Clearing auth state");

            this.user = null;
            this.token = null;
            this.permissions = [];
            this.isAuthenticated = false;
            this.initialized = true;

            delete axios.defaults.headers.common["Authorization"];

            localStorage.removeItem("auth_token");
            localStorage.removeItem("auth_user");
            localStorage.removeItem("auth_permissions");
            localStorage.removeItem("auth_initialized");
        },
    },
});
