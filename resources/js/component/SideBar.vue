<template>
    <div class="flex h-screen bg-gray-100">
        <!-- Sidebar -->
        <aside
            :class="[
                'fixed inset-y-0 left-0 z-30 w-64 transform bg-white shadow-lg transition-transform lg:translate-x-0 lg:static lg:inset-0',
                sidebarOpen ? 'translate-x-0' : '-translate-x-full',
            ]"
        >
            <div
                class="flex items-center justify-center h-16 bg-blue-600 text-white font-bold text-xl"
            >
                Admin
            </div>
            <nav class="mt-5">
                <a
                    href="#"
                    class="flex items-center px-6 py-2 text-gray-700 hover:bg-blue-100 hover:text-blue-700"
                >
                    <span class="material-icons mr-3">dashboard</span>
                    Dashboard
                </a>
                <a
                    href="#"
                    class="flex items-center px-6 py-2 text-gray-700 hover:bg-blue-100 hover:text-blue-700"
                >
                    <span class="material-icons mr-3">people</span>
                    Users
                </a>
                <a
                    href="#"
                    class="flex items-center px-6 py-2 text-gray-700 hover:bg-blue-100 hover:text-blue-700"
                >
                    <span class="material-icons mr-3">settings</span>
                    Settings
                </a>
            </nav>
        </aside>

        <!-- Overlay for mobile -->
        <div
            class="fixed inset-0 z-20 bg-black opacity-50 lg:hidden"
            v-if="sidebarOpen"
            @click="sidebarOpen = false"
        ></div>

        <!-- Main content -->
        <div class="flex flex-col flex-1">
            <!-- Top bar -->
            <header
                class="flex items-center justify-between bg-white px-4 py-3 shadow-md"
            >
                <button
                    @click="sidebarOpen = true"
                    class="text-gray-600 focus:outline-none lg:hidden"
                >
                    <svg
                        class="h-6 w-6"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        viewBox="0 0 24 24"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <h1 class="text-xl font-semibold">Admin Dashboard</h1>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-600">Hello, Admin</span>
                    <img
                        class="h-8 w-8 rounded-full border"
                        src="https://i.pravatar.cc/40"
                        alt="User"
                    />
                </div>
            </header>

            <!-- Page content -->
            <main class="flex-1 overflow-y-auto p-6">
                <h2 class="text-2xl font-bold text-gray-800">
                    Welcome to your dashboard
                </h2>
                <p class="mt-2 text-gray-600">
                    Here you can manage your system content.
                </p>

                <div
                    class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3"
                >
                    <div class="rounded-xl bg-white p-6 shadow hover:shadow-lg">
                        <h3 class="text-lg font-semibold text-gray-800">
                            Users
                        </h3>
                        <p class="mt-2 text-gray-600">
                            Manage all registered users.
                        </p>
                    </div>
                    <div class="rounded-xl bg-white p-6 shadow hover:shadow-lg">
                        <h3 class="text-lg font-semibold text-gray-800">
                            Reports
                        </h3>
                        <p class="mt-2 text-gray-600">
                            View analytics and reports.
                        </p>
                    </div>
                    <div class="rounded-xl bg-white p-6 shadow hover:shadow-lg">
                        <h3 class="text-lg font-semibold text-gray-800">
                            Settings
                        </h3>
                        <p class="mt-2 text-gray-600">
                            Update configuration and options.
                        </p>
                    </div>
                </div>
            </main>
        </div>
    </div>
</template>

<script setup>
import { ref } from "vue";

const sidebarOpen = ref(false);
</script>

<style scoped>
/* Optional: add smooth scroll for content */
main {
    scroll-behavior: smooth;
}
</style>
