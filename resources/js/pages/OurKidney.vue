<script setup lang="ts">
import Footer from '@/components/Footer.vue';
import Navbar from '@/components/Navbar.vue';
import { ServerPaginatedResponse } from '@/types/ServerPaginatedResponse';
import { Head } from '@inertiajs/vue3';
import { Droplet, ShieldCheck } from 'lucide-vue-next';
import { defineComponent, h } from 'vue';

interface ContentItem {
    id: number;
    key: string;
    value: string;
    type: 'image' | 'text';
    is_image: boolean;
    value_url: string | null;
    created_at: string | null;
}

// Single defineProps call with all required props
defineProps<{
    contents?: Array<{
        id: number;
        title: string;
        content?: string;
        type?: string;
        image?: string;
    }>;
    pageTitle?: string;
    pageDescription?: string;
    footerContents?: any;
    ourKidneyContents: ServerPaginatedResponse<ContentItem>;
}>();
const kidneyFunctions = [
    'Filter up to 200 liters of blood daily',
    'Eliminate waste and excess water',
    'Maintain blood pressure balance',
    'Regulate minerals and calcium metabolism',
    'Support red blood cell production',
];

const preventionTips = [
    'Control high blood pressure',
    'Reduce salt and protein intake',
    'Stay physically active and manage weight',
    'Avoid unnecessary painkillers',
    'Stop smoking and check kidneys regularly',
];

// Define ListItem as a local component
const ListItem = defineComponent({
    name: 'ListItem',
    props: {
        text: { type: String, required: true },
        icon: { type: Object, required: true },
        color: { type: String, default: 'text-blue-300' },
    },
    setup(props) {
        return () =>
            h('li', { class: 'flex items-start gap-3 text-gray-800 text-base leading-relaxed' }, [
                h(props.icon, { class: `${props.color} mt-1 shrink-0`, size: 20 }),
                h('span', props.text),
            ]);
    },
});
</script>

<template>
    <Navbar />
    <Head title="Our Kidney - Ethiopian Kidney Association" />

    <section class="mt-16 bg-gray-100 px-4 py-12 lg:px-20">
        <div class="mx-auto max-w-7xl space-y-20">
            <!-- Section Title -->
            <div class="text-center">
                <h2 class="mb-4 text-4xl font-bold text-sky-500">{{ pageTitle || 'Our Kidney' }}</h2>
                <p class="mx-auto max-w-3xl text-lg text-gray-700" v-if="pageDescription">
                    {{ pageDescription }}
                </p>
                <p class="mx-auto max-w-3xl text-lg text-gray-700" v-else>
                    Learn about the vital role of the kidneys, how to protect them, and the impact of kidney disease.
                </p>
            </div>

            <!-- Dynamic Content Sections (only if contents exist and have data) -->
            <template v-if="contents && contents.length > 0">
                <div v-for="content in contents" :key="content.id" class="space-y-10">
                    <!-- Function of Kidney or similar sections -->
                    <div v-if="content.type === 'kidney_functions'" class="grid grid-cols-1 items-center gap-10 md:grid-cols-2">
                        <div>
                            <h3 class="mb-4 text-2xl font-semibold text-blue-400">{{ content.title }}</h3>
                            <div v-if="content.content" v-html="content.content" class="prose prose-lg text-gray-800"></div>
                            <ul v-else class="space-y-4">
                                <ListItem v-for="(item, i) in kidneyFunctions" :key="i" :text="item" :icon="Droplet" color="text-sky-500" />
                            </ul>
                        </div>
                        <div class="flex justify-center">
                            <img
                                :src="content.image || 'https://www.ethiopiankidneyassociation.com/img/img-4.png'"
                                :alt="content.title"
                                class="w-full max-w-md rounded-lg object-cover shadow-lg"
                            />
                        </div>
                    </div>

                    <!-- Prevention Tips -->
                    <div v-else-if="content.type === 'prevention_tips'" class="grid grid-cols-1 items-center gap-10 md:grid-cols-2">
                        <div>
                            <h3 class="mb-6 text-2xl font-semibold text-sky-500">{{ content.title }}</h3>
                            <div v-if="content.content" v-html="content.content" class="prose prose-lg text-gray-800"></div>
                            <ul v-else class="space-y-4">
                                <ListItem v-for="(item, i) in preventionTips" :key="i" :text="item" :icon="ShieldCheck" color="text-green-500" />
                            </ul>
                        </div>
                        <div class="flex flex-col items-center">
                            <img
                                :src="content.image || 'https://www.ethiopiankidneyassociation.com/img/img-3.png'"
                                :alt="content.title"
                                class="max-w-full rounded-xl object-cover shadow-lg"
                            />
                        </div>
                    </div>

                    <!-- General Content Sections -->
                    <div v-else class="rounded-lg bg-white p-6 shadow-md md:p-10">
                        <h3 class="mb-4 text-2xl font-semibold text-blue-400">{{ content.title }}</h3>
                        <div v-if="content.content" v-html="content.content" class="prose prose-lg text-gray-800"></div>
                        <img v-if="content.image" :src="content.image" :alt="content.title" class="mt-4 w-full max-w-md rounded-lg shadow-lg" />
                    </div>
                </div>
            </template>

            <!-- Default content (always show these sections) -->
            <template v-else>
                <!-- Function of Kidney -->
                <div class="grid grid-cols-1 items-center gap-10 md:grid-cols-2">
                    <div>
                        <h3 class="mb-4 text-2xl font-semibold text-blue-400">Function of the Kidney</h3>
                        <ul class="space-y-4">
                            <ListItem v-for="(item, i) in kidneyFunctions" :key="i" :text="item" :icon="Droplet" color="text-sky-500" />
                        </ul>
                    </div>
                    <div class="flex justify-center">
                        <img
                            src="https://www.ethiopiankidneyassociation.com/img/img-4.png"
                            alt="Kidney Diagram"
                            class="w-full max-w-md rounded-lg object-cover shadow-lg"
                        />
                    </div>
                </div>

                <!-- Prevention Tips -->
                <div class="grid grid-cols-1 items-center gap-10 md:grid-cols-2">
                    <div>
                        <h3 class="mb-6 text-2xl font-semibold text-sky-500">How to Prevent Kidney Disease</h3>
                        <ul class="space-y-4">
                            <ListItem v-for="(item, i) in preventionTips" :key="i" :text="item" :icon="ShieldCheck" color="text-green-500" />
                        </ul>
                    </div>
                    <div class="flex flex-col items-center">
                        <img
                            src="https://www.ethiopiankidneyassociation.com/img/img-3.png"
                            alt="Preventing Kidney Disease"
                            class="max-w-full rounded-xl object-cover shadow-lg"
                        />
                    </div>
                </div>

                <!-- Kidney Disease in Ethiopia -->
                <div class="rounded-lg bg-white p-6 shadow-md md:p-10">
                    <h3 class="mb-4 text-2xl font-semibold text-blue-400">Kidney Disease in Ethiopia</h3>
                    <p class="leading-relaxed text-gray-800">
                        In Ethiopia, kidney disease is rising due to lifestyle changes, hypertension, and diabetes. EKA works with the Ministry of
                        Health to raise awareness and reduce the impact.
                    </p>
                </div>
            </template>

            <!-- World Kidney Day - always show this section -->
            <div class="rounded-xl border border-blue-200 bg-sky-50 p-8 text-center shadow-lg md:p-12">
                <div class="mb-4 flex justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-sky-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.5"
                            d="M12 4c1.657 0 3 1.79 3 4s-1.343 4-3 4-3-1.79-3-4 1.343-4 3-4zm0 0v16"
                        />
                    </svg>
                </div>
                <h3 class="mb-4 text-3xl font-bold text-sky-600">World Kidney Day</h3>
                <p class="mx-auto max-w-3xl text-lg leading-relaxed text-gray-700">
                    World Kidney Day is celebrated every second Thursday of March to raise global awareness about the importance of kidney health and
                    the prevention of kidney-related diseases. It's a call to action for education and early detection worldwide.
                </p>
            </div>
        </div>
    </section>
    <Footer :contents="ourKidneyContents" />
</template>
