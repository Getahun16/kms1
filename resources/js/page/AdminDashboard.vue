<template>
    <div class="min-h-screen bg-gray-100">
        <SideBar />
        <div class="lg:pl-64">
            <!-- Page header -->
            <div class="bg-white shadow">
                <div class="px-4 sm:px-6 lg:max-w-6xl lg:mx-auto lg:px-8">
                    <div
                        class="py-6 md:flex md:items-center md:justify-between"
                    >
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <div
                                        class="h-12 w-12 bg-indigo-600 rounded-lg flex items-center justify-center"
                                    >
                                        <svg
                                            class="h-8 w-8 text-white"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"
                                            />
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="flex items-center">
                                        <h1
                                            class="text-2xl font-bold leading-7 text-gray-900 sm:leading-9 sm:truncate"
                                        >
                                            Admin Dashboard
                                        </h1>
                                    </div>
                                    <dl
                                        class="mt-2 flex flex-col sm:flex-row sm:flex-wrap"
                                    >
                                        <dt class="sr-only">Account status</dt>
                                        <dd
                                            class="flex items-center text-sm text-gray-500 font-medium capitalize sm:mr-6"
                                        >
                                            <svg
                                                class="flex-shrink-0 mr-1.5 h-5 w-5 text-green-400"
                                                viewBox="0 0 20 20"
                                                fill="currentColor"
                                            >
                                                <path
                                                    fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                    clip-rule="evenodd"
                                                />
                                            </svg>
                                            System Administrator
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main content -->
            <div class="px-4 sm:px-6 lg:max-w-6xl lg:mx-auto lg:px-8 py-8">
                <!-- Loading State -->
                <div v-if="loading" class="text-center py-12">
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
                    <p class="mt-2 text-gray-500">Loading dashboard...</p>
                </div>

                <!-- Stats -->
                <div
                    v-else
                    class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-8"
                >
                    <div
                        class="bg-white overflow-hidden shadow rounded-lg hover:shadow-md transition-shadow duration-200"
                    >
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <div class="p-3 bg-blue-100 rounded-lg">
                                        <svg
                                            class="h-6 w-6 text-blue-600"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"
                                            />
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt
                                            class="text-sm font-medium text-gray-500 truncate"
                                        >
                                            Total Employees
                                        </dt>
                                        <dd
                                            class="text-lg font-medium text-gray-900"
                                        >
                                            {{ stats.totalEmployees }}
                                        </dd>
                                        <dd class="text-xs text-gray-500">
                                            Active staff members
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div
                        class="bg-white overflow-hidden shadow rounded-lg hover:shadow-md transition-shadow duration-200"
                    >
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <div class="p-3 bg-green-100 rounded-lg">
                                        <svg
                                            class="h-6 w-6 text-green-600"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"
                                            />
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt
                                            class="text-sm font-medium text-gray-500 truncate"
                                        >
                                            Active Projects
                                        </dt>
                                        <dd
                                            class="text-lg font-medium text-gray-900"
                                        >
                                            {{ stats.activeProjects }}
                                        </dd>
                                        <dd class="text-xs text-gray-500">
                                            Currently ongoing
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div
                        class="bg-white overflow-hidden shadow rounded-lg hover:shadow-md transition-shadow duration-200"
                    >
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <div class="p-3 bg-yellow-100 rounded-lg">
                                        <svg
                                            class="h-6 w-6 text-yellow-600"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M13 10V3L4 14h7v7l9-11h-7z"
                                            />
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt
                                            class="text-sm font-medium text-gray-500 truncate"
                                        >
                                            Total Skills
                                        </dt>
                                        <dd
                                            class="text-lg font-medium text-gray-900"
                                        >
                                            {{ stats.totalSkills }}
                                        </dd>
                                        <dd class="text-xs text-gray-500">
                                            Skill categories
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div
                        class="bg-white overflow-hidden shadow rounded-lg hover:shadow-md transition-shadow duration-200"
                    >
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <div class="p-3 bg-purple-100 rounded-lg">
                                        <svg
                                            class="h-6 w-6 text-purple-600"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"
                                            />
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt
                                            class="text-sm font-medium text-gray-500 truncate"
                                        >
                                            Knowledge Shared
                                        </dt>
                                        <dd
                                            class="text-lg font-medium text-gray-900"
                                        >
                                            {{ stats.knowledgeShared }}
                                        </dd>
                                        <dd class="text-xs text-gray-500">
                                            Documents & Resources
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="mt-8">
                    <h2 class="text-lg leading-6 font-medium text-gray-900">
                        Quick Actions
                    </h2>
                    <div
                        class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3"
                    >
                        <router-link
                            to="/admin/employees"
                            class="relative group block w-full bg-white border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 hover:bg-indigo-50 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                        >
                            <div
                                class="mx-auto h-12 w-12 bg-gray-100 rounded-lg flex items-center justify-center group-hover:bg-indigo-100 transition-colors duration-200"
                            >
                                <svg
                                    class="h-6 w-6 text-gray-400 group-hover:text-indigo-600"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"
                                    />
                                </svg>
                            </div>
                            <span
                                class="mt-2 block text-sm font-medium text-gray-900 group-hover:text-indigo-700"
                                >Manage Employees</span
                            >
                            <span class="block text-xs text-gray-500"
                                >View and manage all employees</span
                            >
                        </router-link>

                        <router-link
                            to="/admin/roles"
                            class="relative group block w-full bg-white border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 hover:bg-indigo-50 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                        >
                            <div
                                class="mx-auto h-12 w-12 bg-gray-100 rounded-lg flex items-center justify-center group-hover:bg-indigo-100 transition-colors duration-200"
                            >
                                <svg
                                    class="h-6 w-6 text-gray-400 group-hover:text-indigo-600"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"
                                    />
                                </svg>
                            </div>
                            <span
                                class="mt-2 block text-sm font-medium text-gray-900 group-hover:text-indigo-700"
                                >Roles & Permissions</span
                            >
                            <span class="block text-xs text-gray-500"
                                >Manage user roles and access</span
                            >
                        </router-link>

                        <router-link
                            to="/admin/reports"
                            class="relative group block w-full bg-white border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 hover:bg-indigo-50 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                        >
                            <div
                                class="mx-auto h-12 w-12 bg-gray-100 rounded-lg flex items-center justify-center group-hover:bg-indigo-100 transition-colors duration-200"
                            >
                                <svg
                                    class="h-6 w-6 text-gray-400 group-hover:text-indigo-600"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"
                                    />
                                </svg>
                            </div>
                            <span
                                class="mt-2 block text-sm font-medium text-gray-900 group-hover:text-indigo-700"
                                >View Reports</span
                            >
                            <span class="block text-xs text-gray-500"
                                >Analytics and system reports</span
                            >
                        </router-link>

                        <router-link
                            to="/admin/skills"
                            class="relative group block w-full bg-white border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 hover:bg-indigo-50 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                        >
                            <div
                                class="mx-auto h-12 w-12 bg-gray-100 rounded-lg flex items-center justify-center group-hover:bg-indigo-100 transition-colors duration-200"
                            >
                                <svg
                                    class="h-6 w-6 text-gray-400 group-hover:text-indigo-600"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M13 10V3L4 14h7v7l9-11h-7z"
                                    />
                                </svg>
                            </div>
                            <span
                                class="mt-2 block text-sm font-medium text-gray-900 group-hover:text-indigo-700"
                                >Manage Skills</span
                            >
                            <span class="block text-xs text-gray-500"
                                >Add and organize skills</span
                            >
                        </router-link>

                        <router-link
                            to="/admin/knowledge"
                            class="relative group block w-full bg-white border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 hover:bg-indigo-50 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                        >
                            <div
                                class="mx-auto h-12 w-12 bg-gray-100 rounded-lg flex items-center justify-center group-hover:bg-indigo-100 transition-colors duration-200"
                            >
                                <svg
                                    class="h-6 w-6 text-gray-400 group-hover:text-indigo-600"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"
                                    />
                                </svg>
                            </div>
                            <span
                                class="mt-2 block text-sm font-medium text-gray-900 group-hover:text-indigo-700"
                                >Knowledge Base</span
                            >
                            <span class="block text-xs text-gray-500"
                                >Manage shared knowledge</span
                            >
                        </router-link>

                        <router-link
                            to="/admin/system"
                            class="relative group block w-full bg-white border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 hover:bg-indigo-50 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                        >
                            <div
                                class="mx-auto h-12 w-12 bg-gray-100 rounded-lg flex items-center justify-center group-hover:bg-indigo-100 transition-colors duration-200"
                            >
                                <svg
                                    class="h-6 w-6 text-gray-400 group-hover:text-indigo-600"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"
                                    />
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                                    />
                                </svg>
                            </div>
                            <span
                                class="mt-2 block text-sm font-medium text-gray-900 group-hover:text-indigo-700"
                                >System Settings</span
                            >
                            <span class="block text-xs text-gray-500"
                                >Configure system preferences</span
                            >
                        </router-link>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="mt-8 bg-white shadow rounded-lg">
                    <div class="px-4 py-5 sm:p-6">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">
                            Recent System Activity
                        </h3>
                        <div class="mt-5">
                            <div class="flow-root">
                                <ul class="-mb-8">
                                    <li
                                        v-for="(
                                            activity, index
                                        ) in recentActivity"
                                        :key="index"
                                    >
                                        <div class="relative pb-8">
                                            <span
                                                v-if="
                                                    index !==
                                                    recentActivity.length - 1
                                                "
                                                class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200"
                                            ></span>
                                            <div
                                                class="relative flex space-x-3"
                                            >
                                                <div>
                                                    <span
                                                        class="h-8 w-8 rounded-full bg-blue-500 flex items-center justify-center ring-8 ring-white"
                                                    >
                                                        <span
                                                            class="text-white text-sm"
                                                            >{{
                                                                activity.icon
                                                            }}</span
                                                        >
                                                    </span>
                                                </div>
                                                <div
                                                    class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4"
                                                >
                                                    <div>
                                                        <p
                                                            class="text-sm text-gray-500"
                                                        >
                                                            {{
                                                                activity.description
                                                            }}
                                                        </p>
                                                    </div>
                                                    <div
                                                        class="text-right text-sm whitespace-nowrap text-gray-500"
                                                    >
                                                        <time>{{
                                                            activity.time
                                                        }}</time>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import SideBar from "../component/SideBar.vue";
import axios from "axios";

const loading = ref(true);
const stats = ref({
    totalEmployees: 0,
    activeProjects: 0,
    totalSkills: 0,
    knowledgeShared: 0,
});

const recentActivity = ref([
    {
        icon: "👤",
        description: "New employee John Doe registered",
        time: "2 hours ago",
    },
    {
        icon: "📊",
        description: 'Project "E-commerce Platform" completed',
        time: "4 hours ago",
    },
    {
        icon: "🏆",
        description: "Achievement awarded to Jane Smith",
        time: "6 hours ago",
    },
    {
        icon: "📚",
        description: "New knowledge document shared",
        time: "8 hours ago",
    },
    {
        icon: "⚡",
        description: "System backup completed successfully",
        time: "12 hours ago",
    },
]);

onMounted(async () => {
    try {
        // Fetch dashboard stats with better error handling
        const [employeesRes, projectsRes, skillsRes, knowledgeRes] =
            await Promise.allSettled([
                axios.get("/api/employees"),
                axios.get("/api/projects/ongoing"),
                axios.get("/api/skills"),
                axios.get("/api/knowledge-sharing"),
            ]);

        stats.value = {
            totalEmployees:
                employeesRes.status === "fulfilled"
                    ? employeesRes.value.data.meta?.total ||
                      employeesRes.value.data.data?.length ||
                      0
                    : 0,
            activeProjects:
                projectsRes.status === "fulfilled"
                    ? projectsRes.value.data.data?.length ||
                      projectsRes.value.data.length ||
                      0
                    : 0,
            totalSkills:
                skillsRes.status === "fulfilled"
                    ? skillsRes.value.data.meta?.total ||
                      skillsRes.value.data.data?.length ||
                      0
                    : 0,
            knowledgeShared:
                knowledgeRes.status === "fulfilled"
                    ? knowledgeRes.value.data.meta?.total ||
                      knowledgeRes.value.data.data?.length ||
                      0
                    : 0,
        };
    } catch (error) {
        console.error("Error fetching dashboard stats:", error);
    } finally {
        loading.value = false;
    }
});
</script>
