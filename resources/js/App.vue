<template>
    <div id="app">
        <div
            v-if="!authStore.initialized"
            class="min-h-screen flex items-center justify-center bg-gray-50"
        >
            <div class="text-center">
                <svg
                    class="animate-spin h-8 w-8 text-indigo-600 mx-auto"
                    viewBox="0 0 24 24"
                >
                    <circle
                        class="opacity-25"
                        cx="12"
                        cy="12"
                        r="10"
                        stroke="currentColor"
                        stroke-width="4"
                    ></circle>
                    <path
                        class="opacity-75"
                        fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                    ></path>
                </svg>
                <p class="mt-2 text-gray-600">Initializing application...</p>
            </div>
        </div>
        <router-view v-else />
    </div>
</template>

<script setup>
import { onMounted } from "vue";
import { useAuthStore } from "./stores/auth";

const authStore = useAuthStore();

onMounted(() => {
    // Initialize authentication state from localStorage
    authStore.initializeAuth();
});
</script>

<style>
/* Global styles */
* {
    box-sizing: border-box;
}

html,
body {
    margin: 0;
    padding: 0;
    font-family: "Inter", sans-serif;
}

#app {
    min-height: 100vh;
}
</style>
