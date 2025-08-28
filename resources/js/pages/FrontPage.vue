<template>
    <div class="min-h-screen flex flex-col bg-gray-50">
        <NavBar />
        <Hero />

        <main class="flex-1 max-w-7xl mx-auto px-4 py-10">
            <h1 class="text-3xl font-bold text-gray-800 mb-6">
                Lemi Kura Knowledge Management System
            </h1>

            <!-- FilterBar -->
            <FilterBar @filter="applyFilters" :departments="departments" />

            <!-- Employee Grid -->
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 mt-6">
                <EmployeeCard
                    v-for="(emp, index) in paginatedEmployees"
                    :key="emp.id"
                    :employee="emp"
                    @open="openDrawer"
                />
            </div>

            <EmptyState v-if="filteredEmployees.length === 0" />

            <!-- Pagination -->
            <Pagination
                class="mt-6"
                :page="page"
                :total="filteredEmployees.length"
                :perPage="perPage"
                @update:page="page = $event"
            />

            <!-- Drawer -->
            <EmployeeDrawer
                v-if="selectedEmployee"
                :employee="selectedEmployee"
                @close="selectedEmployee = null"
            />
        </main>

        <Footer />
    </div>
</template>

<script setup>
import { ref, computed } from "vue";
import NavBar from "../component/NavBar.vue";
import Hero from "../component/Hero.vue";
import Footer from "../component/Footer.vue";
import EmployeeCard from "../component/EmployeeCard.vue";
import EmployeeDrawer from "../component/EmployeeDrawer.vue";
import FilterBar from "../component/FilterBar.vue";
import EmptyState from "../component/EmptyState.vue";
import Pagination from "../component/Pagination.vue";

// Demo Employees (5)
const employees = ref([
    {
        id: "EMP-001",
        name: "Lulit Tesfaye",
        title: "Senior Urban Planner",
        position: "Planner",
        department: "Planning & Development",
        experience: 10,
        previousWork: ["AAU Urban Lab", "Addis City Planning Office"],
        achievements: ["City Planner of the Year 2023"],
        awards: ["Excellence in Urban Design"],
        education: [
            {
                degree: "MSc Urban Planning",
                university: "AAU EiABC",
                year: 2017,
            },
        ],
        projects: ["Lemi Kura Masterplan", "Neighborhood Redevelopment"],
        skills: ["GIS", "AutoCAD", "Stakeholder Engagement"],
        languages: ["Amharic", "English"],
        interests: ["Mentorship", "Urban Policy Research"],
        certificateImages: [
            "https://via.placeholder.com/80",
            "https://via.placeholder.com/80",
        ],
    },
    {
        id: "EMP-002",
        name: "Nahom Bekele",
        title: "IT Systems Engineer",
        position: "Engineer",
        department: "ICT & Innovation",
        experience: 7,
        previousWork: ["Ethio Telecom", "Addis IT Hub"],
        achievements: ["ICT Innovator Award 2024"],
        awards: ["Best Automation System 2023"],
        education: [
            {
                degree: "BSc Software Engineering",
                university: "AAU",
                year: 2016,
            },
        ],
        projects: ["Digital Employee Portal", "Internal Knowledge Base"],
        skills: ["Laravel", "Vue.js", "DevOps"],
        languages: ["Amharic", "English"],
        interests: ["Tech Mentorship", "Open Source Contribution"],
        certificateImages: ["https://via.placeholder.com/80"],
    },
    {
        id: "EMP-003",
        name: "Mahiye Alemu",
        title: "Community Engagement Officer",
        position: "Officer",
        department: "Social Development",
        experience: 5,
        previousWork: ["Lemi Kura Youth Program", "NGO Social Works"],
        achievements: ["Community Leadership Award 2022"],
        awards: ["Outstanding Social Program"],
        education: [{ degree: "BA Sociology", university: "AAU", year: 2015 }],
        projects: ["Neighborhood Feedback Platform", "Local Workshop Series"],
        skills: ["Public Speaking", "Conflict Resolution", "Survey Analysis"],
        languages: ["Amharic", "English", "Oromo"],
        interests: ["Mentoring Youth", "Community Surveys"],
        certificateImages: ["https://via.placeholder.com/80"],
    },
    {
        id: "EMP-004",
        name: "Fikirte Gebre",
        title: "Finance Manager",
        position: "Manager",
        department: "Finance & Budget",
        experience: 8,
        previousWork: [
            "Lemi Kura Finance Office",
            "Regional Finance Authority",
        ],
        achievements: ["Budget Optimization Award 2021"],
        awards: ["Top Manager Award 2022"],
        education: [{ degree: "MBA Finance", university: "AAU", year: 2015 }],
        projects: ["Annual Budget Planning", "Expense Tracking System"],
        skills: ["Excel", "Financial Analysis", "Reporting"],
        languages: ["Amharic", "English"],
        interests: ["Financial Mentorship"],
        certificateImages: ["https://via.placeholder.com/80"],
    },
    {
        id: "EMP-005",
        name: "Samuel Tadesse",
        title: "Health Officer",
        position: "Officer",
        department: "Health & Safety",
        experience: 6,
        previousWork: ["Lemi Kura Health Office", "NGO Health Programs"],
        achievements: ["Health Awareness Campaign 2023"],
        awards: ["Outstanding Health Service Award"],
        education: [
            { degree: "BSc Public Health", university: "AAU", year: 2017 },
        ],
        projects: ["Community Health Survey", "Vaccination Drive"],
        skills: ["First Aid", "Data Analysis", "Community Engagement"],
        languages: ["Amharic", "English"],
        interests: ["Community Health Education"],
        certificateImages: ["https://via.placeholder.com/80"],
    },
]);

// Pagination
const page = ref(1);
const perPage = 3;

// Drawer
const selectedEmployee = ref(null);
const openDrawer = (emp) => {
    selectedEmployee.value = emp;
};

// Departments for filter dropdown
const departments = [
    "Planning & Development",
    "ICT & Innovation",
    "Social Development",
    "Finance & Budget",
    "Health & Safety",
];

// Filters
const searchQuery = ref("");
const selectedDepartment = ref("");
const skillQuery = ref("");

// Filter function
const applyFilters = ({ search, department, skill }) => {
    searchQuery.value = search.toLowerCase();
    selectedDepartment.value = department;
    skillQuery.value = skill.toLowerCase();
};

// Computed filtered employees
const filteredEmployees = computed(() => {
    return employees.value.filter((emp) => {
        const matchName = emp.name.toLowerCase().includes(searchQuery.value);
        const matchDepartment = selectedDepartment.value
            ? emp.department === selectedDepartment.value
            : true;
        const matchSkill = skillQuery.value
            ? emp.skills.some((s) => s.toLowerCase().includes(skillQuery.value))
            : true;
        return matchName && matchDepartment && matchSkill;
    });
});

// Computed paginated employees
const paginatedEmployees = computed(() => {
    const start = (page.value - 1) * perPage;
    return filteredEmployees.value.slice(start, start + perPage);
});

// Example fix for JSON.parse usage:
const safeParse = (value) => {
    if (typeof value === "string" && value !== "undefined") {
        return JSON.parse(value);
    }
    return {};
};
</script>
