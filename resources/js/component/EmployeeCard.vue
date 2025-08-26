<template>
    <div
        class="bg-white rounded-2xl shadow hover:shadow-lg transition cursor-pointer p-4 flex flex-col"
        @click="$emit('open', employee)"
    >
        <div class="flex items-center space-x-3">
            <div
                class="h-14 w-14 rounded-full bg-indigo-100 flex items-center justify-center font-bold text-indigo-600"
            >
                {{ employee.name.charAt(0) }}
            </div>
            <div>
                <h3 class="font-semibold text-gray-800">{{ employee.name }}</h3>
                <p class="text-sm text-gray-500">
                    {{ employee.title }} | {{ employee.department }}
                </p>
            </div>
        </div>

        <div class="mt-3 text-sm text-gray-600 line-clamp-3">
            <p>
                <span class="font-medium">Experience:</span>
                {{ employee.experience }} yrs
            </p>
            <p>
                <span class="font-medium">Skills:</span>
                {{ employee.skills.slice(0, 3).join(", ") }}...
            </p>
            <p>
                <span class="font-medium">Projects:</span>
                {{ employee.projects.slice(0, 2).join(", ") }}...
            </p>
        </div>
    </div>
</template>

<script setup>
const props = defineProps({
    employee: Object,
});
</script>

<style>
/* Tailwind handles most styles */
</style>
