<template>
    <transition name="slide">
        <div v-if="employee" class="fixed inset-0 z-50 flex">
            <!-- Overlay -->
            <div class="flex-1 bg-black/50" @click="$emit('close')"></div>

            <!-- Drawer -->
            <div class="w-full max-w-lg bg-white p-6 overflow-y-auto">
                <div class="flex justify-between items-center border-b pb-2">
                    <h2 class="text-xl font-bold">{{ employee.name }}</h2>
                    <button
                        @click="$emit('close')"
                        class="text-gray-500 hover:text-gray-700"
                    >
                        ✕
                    </button>
                </div>

                <div class="mt-4 space-y-4">
                    <p>
                        <span class="font-medium">Title:</span>
                        {{ employee.title }}
                    </p>
                    <p>
                        <span class="font-medium">Position:</span>
                        {{ employee.position }}
                    </p>
                    <p>
                        <span class="font-medium">Department:</span>
                        {{ employee.department }}
                    </p>
                    <p>
                        <span class="font-medium">Experience:</span>
                        {{ employee.experience }} yrs
                    </p>
                    <p>
                        <span class="font-medium">Previous Work:</span>
                        {{ employee.previousWork.join(", ") }}
                    </p>

                    <!-- Skills -->
                    <div>
                        <h3 class="font-semibold text-gray-800">Skills</h3>
                        <div class="flex flex-wrap gap-2 mt-1">
                            <span
                                v-for="(skill, i) in employee.skills"
                                :key="i"
                                class="px-2 py-1 bg-indigo-100 text-indigo-700 text-xs rounded-full"
                                >{{ skill }}</span
                            >
                        </div>
                    </div>

                    <!-- Projects -->
                    <div>
                        <h3 class="font-semibold text-gray-800">Projects</h3>
                        <ul class="list-disc pl-5 text-sm">
                            <li v-for="(p, i) in employee.projects" :key="i">
                                {{ p }}
                            </li>
                        </ul>
                    </div>

                    <!-- Awards / Certificates -->
                    <div>
                        <h3 class="font-semibold text-gray-800">
                            Achievements & Certificates
                        </h3>
                        <div class="flex flex-wrap gap-3 mt-2">
                            <div
                                v-for="(img, i) in employee.certificateImages"
                                :key="i"
                                class="w-20 h-20 bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center"
                            >
                                <img
                                    :src="img"
                                    alt="certificate"
                                    class="object-cover w-full h-full"
                                />
                            </div>
                        </div>
                    </div>

                    <!-- Education -->
                    <div>
                        <h3 class="font-semibold text-gray-800">Education</h3>
                        <ul class="list-disc pl-5 text-sm">
                            <li v-for="(e, i) in employee.education" :key="i">
                                {{ e.degree }} - {{ e.university }} ({{
                                    e.year
                                }})
                            </li>
                        </ul>
                    </div>

                    <!-- Languages & Interests -->
                    <div>
                        <p>
                            <span class="font-medium">Languages:</span>
                            {{ employee.languages.join(", ") }}
                        </p>
                        <p>
                            <span class="font-medium">Interests:</span>
                            {{ employee.interests.join(", ") }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </transition>
</template>

<script setup>
const props = defineProps({
    employee: Object,
});
</script>

<style>
.slide-enter-active,
.slide-leave-active {
    transition: all 0.3s ease;
}
.slide-enter-from {
    transform: translateX(100%);
    opacity: 0;
}
.slide-enter-to {
    transform: translateX(0);
    opacity: 1;
}
.slide-leave-from {
    transform: translateX(0);
    opacity: 1;
}
.slide-leave-to {
    transform: translateX(100%);
    opacity: 0;
}
</style>
