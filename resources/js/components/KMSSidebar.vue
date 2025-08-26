<template>
    <div class="flex h-screen bg-gray-100">
        <!-- Sidebar -->
        <div class="bg-gray-900 text-white w-64 min-h-screen px-4 py-6">
            <!-- Logo -->
            <div class="flex items-center mb-8">
                <Database class="h-8 w-8 text-indigo-400" />
                <span class="ml-2 text-xl font-bold">KMS Admin</span>
            </div>

            <!-- Navigation -->
            <nav class="space-y-2">
                <router-link
                    v-for="item in navItems"
                    :key="item.name"
                    :to="item.href"
                    class="flex items-center px-4 py-2 text-sm font-medium rounded-lg hover:bg-gray-800 transition-colors"
                    :class="{ 'bg-gray-800': $route.path === item.href }"
                >
                    <component :is="item.icon" class="h-5 w-5 mr-3" />
                    {{ item.name }}
                </router-link>
            </nav>

            <!-- User Info -->
            <div class="absolute bottom-6 left-4 right-4">
                <div class="flex items-center p-4 bg-gray-800 rounded-lg">
                    <UserCircle class="h-8 w-8 text-gray-400" />
                    <div class="ml-3">
                        <p class="text-sm font-medium">
                            {{ authStore.user?.first_name || "Admin" }}
                        </p>
                        <p class="text-xs text-gray-400">
                            {{ authStore.user?.email }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 overflow-hidden">
            <slot />
        </div>
    </div>
</template>

<script setup>
import {
    LayoutGrid,
    Users,
    Target,
    Briefcase,
    Share2,
    Trophy,
    Award,
    GraduationCap,
    Heart,
    BarChart3,
    Database,
    Shield,
    Settings,
    UserCircle,
    TrendingUp,
} from "lucide-vue-next";
import { useAuthStore } from "../stores/auth";

const authStore = useAuthStore();

const navItems = [
    { name: "Dashboard", href: "/admin", icon: LayoutGrid },
    { name: "Employees", href: "/admin/employees", icon: Users },
    { name: "Skills", href: "/admin/skills", icon: Target },
    { name: "Projects", href: "/admin/projects", icon: Briefcase },
    { name: "Knowledge Base", href: "/admin/knowledge", icon: Share2 },
    { name: "Achievements", href: "/admin/achievements", icon: Trophy },
    { name: "Certifications", href: "/admin/certifications", icon: Award },
    { name: "Education", href: "/admin/education", icon: GraduationCap },
    { name: "Experiences", href: "/admin/experiences", icon: Briefcase },
    { name: "Endorsements", href: "/admin/endorsements", icon: Heart },
    { name: "Analytics", href: "/admin/analytics", icon: BarChart3 },
    { name: "Reports", href: "/admin/reports", icon: TrendingUp },
    { name: "Roles & Permissions", href: "/admin/roles", icon: Shield },
    { name: "System Settings", href: "/admin/system", icon: Settings },
];
</script>
