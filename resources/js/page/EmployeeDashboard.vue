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
                                    <img
                                        class="h-16 w-16 rounded-full ring-4 ring-white"
                                        :src="
                                            user?.profile_picture ||
                                            '/default-avatar.png'
                                        "
                                        :alt="user?.first_name"
                                        @error="handleImageError"
                                    />
                                </div>
                                <div class="ml-4">
                                    <div class="flex items-center">
                                        <h1
                                            class="text-2xl font-bold leading-7 text-gray-900 sm:leading-9 sm:truncate"
                                        >
                                            Welcome back,
                                            {{ user?.first_name }}!
                                        </h1>
                                        <span
                                            class="ml-3 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                                            :class="getAvailabilityBadgeClass()"
                                        >
                                            {{
                                                user?.availability_for_sharing
                                                    ? "Available for Mentoring"
                                                    : "Not Available"
                                            }}
                                        </span>
                                    </div>
                                    <dl
                                        class="mt-2 flex flex-col sm:flex-row sm:flex-wrap"
                                    >
                                        <dt class="sr-only">Position</dt>
                                        <dd
                                            class="flex items-center text-sm text-gray-500 font-medium sm:mr-6"
                                        >
                                            <svg
                                                class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400"
                                                viewBox="0 0 20 20"
                                                fill="currentColor"
                                            >
                                                <path
                                                    fill-rule="evenodd"
                                                    d="M6 6V5a3 3 0 013-3h2a3 3 0 013 3v1h2a2 2 0 012 2v3.57A22.952 22.952 0 0110 13a22.95 22.95 0 01-8-1.43V8a2 2 0 012-2h2zm2-1a1 1 0 011-1h2a1 1 0 011 1v1H8V5zm1 5a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1z"
                                                    clip-rule="evenodd"
                                                />
                                            </svg>
                                            {{ user?.position }} -
                                            {{ user?.department }}
                                        </dd>
                                        <dt class="sr-only">Join Date</dt>
                                        <dd
                                            class="flex items-center text-sm text-gray-500 font-medium"
                                        >
                                            <svg
                                                class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400"
                                                viewBox="0 0 20 20"
                                                fill="currentColor"
                                            >
                                                <path
                                                    fill-rule="evenodd"
                                                    d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"
                                                    clip-rule="evenodd"
                                                />
                                            </svg>
                                            Joined
                                            {{ formatDate(user?.date_joined) }}
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                        <div class="mt-6 flex space-x-3 md:mt-0 md:ml-4">
                            <button
                                @click="toggleAvailability"
                                :disabled="loadingAvailability"
                                class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                            >
                                <svg
                                    v-if="!loadingAvailability"
                                    class="mr-2 h-4 w-4"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"
                                    />
                                </svg>
                                <svg
                                    v-else
                                    class="animate-spin mr-2 h-4 w-4"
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
                                {{
                                    user?.availability_for_sharing
                                        ? "Disable"
                                        : "Enable"
                                }}
                                Mentoring
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main content -->
            <div class="px-4 sm:px-6 lg:max-w-6xl lg:mx-auto lg:px-8 py-8">
                <!-- My Stats -->
                <div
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
                                            My Skills
                                        </dt>
                                        <dd
                                            class="text-lg font-medium text-gray-900"
                                        >
                                            {{ myStats.skills }}
                                        </dd>
                                        <dd class="text-xs text-gray-500">
                                            {{ getEndorsementText() }}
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
                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                                            />
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt
                                            class="text-sm font-medium text-gray-500 truncate"
                                        >
                                            My Projects
                                        </dt>
                                        <dd
                                            class="text-lg font-medium text-gray-900"
                                        >
                                            {{ myStats.projects }}
                                        </dd>
                                        <dd class="text-xs text-gray-500">
                                            {{ getProjectStatusText() }}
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
                                            {{ myStats.knowledgeShared }}
                                        </dd>
                                        <dd class="text-xs text-gray-500">
                                            Documents & Resources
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
                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                                            />
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt
                                            class="text-sm font-medium text-gray-500 truncate"
                                        >
                                            Achievements
                                        </dt>
                                        <dd
                                            class="text-lg font-medium text-gray-900"
                                        >
                                            {{ myStats.achievements }}
                                        </dd>
                                        <dd class="text-xs text-gray-500">
                                            Awards & Recognition
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="mb-8">
                    <h2
                        class="text-lg leading-6 font-medium text-gray-900 mb-4"
                    >
                        Quick Actions
                    </h2>
                    <div
                        class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3"
                    >
                        <router-link
                            to="/profile"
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
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                                    />
                                </svg>
                            </div>
                            <span
                                class="mt-2 block text-sm font-medium text-gray-900 group-hover:text-indigo-700"
                                >Update Profile</span
                            >
                            <span class="block text-xs text-gray-500"
                                >Manage your personal information</span
                            >
                        </router-link>

                        <router-link
                            to="/skills"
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
                                >Add or update your skills</span
                            >
                        </router-link>

                        <router-link
                            to="/knowledge-sharing/create"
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
                                        d="M12 6v6m0 0v6m0-6h6m-6 0H6"
                                    />
                                </svg>
                            </div>
                            <span
                                class="mt-2 block text-sm font-medium text-gray-900 group-hover:text-indigo-700"
                                >Share Knowledge</span
                            >
                            <span class="block text-xs text-gray-500"
                                >Contribute to team knowledge</span
                            >
                        </router-link>

                        <router-link
                            to="/projects/create"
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
                                        d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2H5a2 2 0 01-2-2v2m0 0h4m4 0h4"
                                    />
                                </svg>
                            </div>
                            <span
                                class="mt-2 block text-sm font-medium text-gray-900 group-hover:text-indigo-700"
                                >Add Project</span
                            >
                            <span class="block text-xs text-gray-500"
                                >Record your project work</span
                            >
                        </router-link>

                        <router-link
                            to="/certifications/create"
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
                                        d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"
                                    />
                                </svg>
                            </div>
                            <span
                                class="mt-2 block text-sm font-medium text-gray-900 group-hover:text-indigo-700"
                                >Add Certification</span
                            >
                            <span class="block text-xs text-gray-500"
                                >Record your achievements</span
                            >
                        </router-link>

                        <router-link
                            to="/education/create"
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
                                >Add Education</span
                            >
                            <span class="block text-xs text-gray-500"
                                >Update your education</span
                            >
                        </router-link>
                    </div>
                </div>

                <!-- Recent Activity (if we add this feature later) -->
                <div class="bg-white shadow rounded-lg">
                    <div class="px-4 py-5 sm:p-6">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">
                            Recent Activity
                        </h3>
                        <div class="mt-5">
                            <div class="text-sm text-gray-500">
                                <p class="mb-2">✅ Added new skill: Laravel</p>
                                <p class="mb-2">
                                    📊 Updated project: E-commerce Platform
                                </p>
                                <p class="mb-2">
                                    🎓 Added certification: AWS Solutions
                                    Architect
                                </p>
                                <p>📚 Shared knowledge: API Best Practices</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, computed } from "vue";
import { useAuthStore } from "../stores/auth";
import SideBar from "../components/SideBar.vue";
import axios from "axios";

const authStore = useAuthStore();
const user = ref(authStore.user);
const loadingAvailability = ref(false);

const myStats = ref({
    skills: 0,
    projects: 0,
    knowledgeShared: 0,
    achievements: 0,
    totalEndorsements: 0,
    ongoingProjects: 0,
});

const handleImageError = (event) => {
    event.target.src = `https://ui-avatars.com/api/?name=${user.value?.first_name}+${user.value?.last_name}&background=6366f1&color=ffffff`;
};

const getAvailabilityBadgeClass = () => {
    return user.value?.availability_for_sharing
        ? "bg-green-100 text-green-800"
        : "bg-gray-100 text-gray-800";
};

const formatDate = (dateString) => {
    if (!dateString) return "Unknown";
    return new Date(dateString).toLocaleDateString("en-US", {
        year: "numeric",
        month: "long",
        day: "numeric",
    });
};

const getEndorsementText = () => {
    if (myStats.value.totalEndorsements === 0) return "No endorsements yet";
    if (myStats.value.totalEndorsements === 1) return "1 endorsement";
    return `${myStats.value.totalEndorsements} endorsements`;
};

const getProjectStatusText = () => {
    if (myStats.value.ongoingProjects === 0) return "No ongoing projects";
    if (myStats.value.ongoingProjects === 1) return "1 ongoing project";
    return `${myStats.value.ongoingProjects} ongoing`;
};

const toggleAvailability = async () => {
    loadingAvailability.value = true;
    try {
        const response = await axios.post(
            `/api/employees/${user.value.id}/toggle-sharing`
        );
        user.value.availability_for_sharing =
            response.data.availability_for_sharing;
        authStore.user = user.value; // Update store
    } catch (error) {
        console.error("Error toggling availability:", error);
    } finally {
        loadingAvailability.value = false;
    }
};

onMounted(async () => {
    if (user.value?.id) {
        try {
            const [skillsRes, projectsRes, knowledgeRes, achievementsRes] =
                await Promise.all([
                    axios.get(`/api/employee-skills/employee/${user.value.id}`),
                    axios.get(`/api/projects/employee/${user.value.id}`),
                    axios.get(
                        `/api/knowledge-sharing/employee/${user.value.id}`
                    ),
                    axios.get(`/api/achievements/employee/${user.value.id}`),
                ]);

            // Calculate total endorsements
            const totalEndorsements = skillsRes.data.reduce(
                (sum, skill) => sum + (skill.endorsements_count || 0),
                0
            );

            // Count ongoing projects
            const ongoingProjects = projectsRes.data.filter(
                (project) => !project.end_date
            ).length;

            myStats.value = {
                skills: skillsRes.data.length || 0,
                projects: projectsRes.data.length || 0,
                knowledgeShared: knowledgeRes.data.length || 0,
                achievements: achievementsRes.data.length || 0,
                totalEndorsements,
                ongoingProjects,
            };
        } catch (error) {
            console.error("Error fetching user stats:", error);
        }
    }
});
</script>
