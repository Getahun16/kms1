<template>
    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Logo and Brand -->
                <div class="flex items-center">
                    <router-link to="/" class="flex items-center">
                        <div
                            class="h-8 w-8 bg-indigo-600 rounded-lg flex items-center justify-center"
                        >
                            <Database class="h-5 w-5 text-white" />
                        </div>
                        <span class="ml-2 text-xl font-bold text-gray-900"
                            >KMS</span
                        >
                    </router-link>
                </div>

                <!-- Navigation Items -->
                <div class="hidden md:flex items-center space-x-4">
                    <router-link
                        v-if="
                            authStore.isAuthenticated &&
                            authStore.hasRole('Super Admin')
                        "
                        to="/admin"
                        class="text-gray-700 hover:text-indigo-600 px-3 py-2 rounded-md text-sm font-medium"
                    >
                        Admin Dashboard
                    </router-link>

                    <router-link
                        v-if="authStore.isAuthenticated"
                        to="/employees"
                        class="text-gray-700 hover:text-indigo-600 px-3 py-2 rounded-md text-sm font-medium"
                    >
                        Employees
                    </router-link>

                    <router-link
                        v-if="authStore.isAuthenticated"
                        to="/skills"
                        class="text-gray-700 hover:text-indigo-600 px-3 py-2 rounded-md text-sm font-medium"
                    >
                        Skills
                    </router-link>

                    <router-link
                        v-if="authStore.isAuthenticated"
                        to="/projects"
                        class="text-gray-700 hover:text-indigo-600 px-3 py-2 rounded-md text-sm font-medium"
                    >
                        Projects
                    </router-link>

                    <router-link
                        v-if="authStore.isAuthenticated"
                        to="/knowledge-sharing"
                        class="text-gray-700 hover:text-indigo-600 px-3 py-2 rounded-md text-sm font-medium"
                    >
                        Knowledge
                    </router-link>
                </div>

                <!-- User Menu -->
                <div class="flex items-center space-x-4">
                    <div
                        v-if="!authStore.isAuthenticated"
                        class="flex items-center space-x-2"
                    >
                        <router-link
                            to="/login"
                            class="text-gray-500 hover:text-gray-700 px-3 py-2 rounded-md text-sm font-medium"
                        >
                            Login
                        </router-link>
                        <router-link
                            to="/admin"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm font-medium"
                        >
                            Admin Portal
                        </router-link>
                    </div>

                    <div v-else class="flex items-center space-x-4">
                        <span class="text-gray-700 text-sm">
                            {{
                                authStore.user?.first_name ||
                                authStore.user?.name
                            }}
                        </span>
                        <button
                            @click="handleLogout"
                            class="text-gray-500 hover:text-gray-700 px-3 py-2 rounded-md text-sm font-medium"
                        >
                            Logout
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</template>

<script setup>
import { Database } from "lucide-vue-next";
import { useAuthStore } from "../stores/auth";
import { useRouter } from "vue-router";

const authStore = useAuthStore();
const router = useRouter();

const handleLogout = async () => {
    try {
        await authStore.logout();
        router.push("/");
    } catch (error) {
        console.error("Logout failed:", error);
    }
};
</script>
