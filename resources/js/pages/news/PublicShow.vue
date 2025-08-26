<script setup lang="ts">
import Footer from '@/components/Footer.vue';
import Navbar from '@/components/Navbar.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, Clock, Tag } from 'lucide-vue-next';
import { route } from 'ziggy-js';
import type { ServerPaginatedResponse } from '../../types/datatable';

interface News {
    id: number;
    title: string;
    url?: string | null;
    content: string;
    image?: string | null;
    source?: string | null;
    created_at: string;
    updated_at: string;
}

interface ContentManagement {
    id: number;
    key: string;
    value: string;
    type: 'image' | 'text';
    is_image: boolean;
    value_url: string | null;
    created_at: string | null;
}

interface Response<T> {
    data: T;
}

const props = defineProps<{
    news: Response<News>;
    latestNews: ServerPaginatedResponse<News>;
    contents: ServerPaginatedResponse<ContentManagement>;
}>();
</script>

<template>
    <Head :title="props.news.data.title" />

    <Navbar />
    <section class="min-h-screen bg-gray-50 py-20">
        <div class="mx-auto max-w-7xl px-4">
            <!-- Back Button -->
            <div class="mb-6">
                <Link
                    :href="route('home')"
                    class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 hover:text-gray-900"
                >
                    <ArrowLeft class="h-4 w-4" />
                    Back to Home
                </Link>
            </div>

            <div class="grid grid-cols-1 gap-10 md:grid-cols-3">
                <!-- Main News Article -->
                <article class="mb-8 overflow-hidden rounded-xl border border-gray-100 bg-white shadow-md md:col-span-2 md:mb-0">
                    <img
                        v-if="props.news.data.image"
                        :src="props.news.data.image"
                        :alt="props.news.data.title"
                        class="h-64 w-full rounded-t object-cover"
                    />
                    <div class="p-6 md:p-8">
                        <h1 class="mb-4 flex items-center gap-2 text-2xl font-bold text-gray-800 md:text-3xl">
                            <Tag class="h-5 w-5 text-primary" />
                            {{ props.news.data.title }}
                        </h1>
                        <div class="mb-2 flex items-center gap-2 text-sm font-medium text-gray-400">
                            <Clock class="h-4 w-4 text-primary" />
                            <span>Published: {{ props.news.data.created_at }}</span>
                        </div>
                        <div class="prose mb-6 max-w-none whitespace-pre-line text-gray-700" v-html="props.news.data.content"></div>
                        <div v-if="props.news.data.source" class="mt-4 text-sm text-gray-500">
                            <span class="font-semibold">Source:</span> {{ props.news.data.source }}
                        </div>
                    </div>
                </article>

                <!-- Latest News Section -->
                <aside class="md:col-span-1">
                    <h2 class="mb-6 text-xl font-bold text-sky-500 md:text-2xl">Latest News</h2>
                    <div v-if="!props.latestNews?.data?.length" class="mb-8 text-center text-gray-500">No latest news available.</div>
                    <div v-else class="flex flex-col gap-6">
                        <div
                            v-for="blog in props.latestNews.data"
                            :key="blog.id"
                            class="flex flex-row items-start gap-4 overflow-hidden rounded-xl border border-gray-100 bg-white p-3 shadow-sm transition-all hover:border-sky-100 hover:shadow-md"
                        >
                            <div v-if="blog.image" class="h-24 w-24 flex-shrink-0 overflow-hidden rounded-lg border border-gray-100 bg-gray-50">
                                <img :src="blog.image" :alt="blog.title" class="h-full w-full object-cover" />
                            </div>
                            <div class="flex min-w-0 flex-1 flex-col justify-between">
                                <h3 class="mb-1 line-clamp-2 text-base font-semibold text-gray-800">
                                    {{ blog.title }}
                                </h3>
                                <div class="prose prose-sm mb-2 line-clamp-2 text-xs text-gray-600" v-html="blog.content"></div>
                                <div class="flex items-center justify-between">
                                    <p class="text-xs whitespace-nowrap text-gray-400">{{ blog.created_at }}</p>
                                    <Link
                                        :href="route('news.public-show', { id: blog.id })"
                                        class="inline-block cursor-pointer rounded-full border border-sky-100 px-3 py-1 text-xs leading-normal text-sky-500 transition hover:border-sky-700 hover:text-sky-700"
                                    >
                                        Read More
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
    <Footer :contents="props.contents" />
</template>

<style scoped>
/* Additional CSS to handle HTML content overflow */
:deep(.prose) {
    /* Ensure all child elements respect container width */
    * {
        max-width: 100% !important;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }

    /* Handle specific elements that commonly cause overflow */
    p,
    div,
    span {
        word-break: break-word;
        overflow-wrap: break-word;
    }

    /* Handle images in content */
    img {
        max-width: 100% !important;
        height: auto !important;
        object-fit: contain;
    }

    /* Handle tables */
    table {
        width: 100% !important;
        table-layout: fixed;
        overflow: hidden;
    }

    /* Handle pre/code blocks */
    pre,
    code {
        white-space: pre-wrap !important;
        word-break: break-all;
        overflow-x: auto;
        max-width: 100%;
    }

    /* Handle long URLs or text in content */
    a {
        word-break: break-all;
        overflow-wrap: break-word;
    }
}
</style>
