<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

import { Clock, Edit, FileText, Hash, Tag } from 'lucide-vue-next';
import { Button } from '../../components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '../../components/ui/card';
import { Separator } from '../../components/ui/separator';
import AppLayout from '../../layouts/AppLayout.vue';
import { type BreadcrumbItem } from '../../types';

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

interface Response<T> {
    data: T;
}

const props = defineProps<{
    news: Response<News>;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'News', href: route('news.index') },
    { title: 'Show News', href: '#' },
];
</script>

<template>
    <Head :title="props.news.data.title" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="container mx-auto max-w-4xl px-4 py-8">
            <Card>
                <!-- News Image at Top, Full Width -->
                <img v-if="props.news.data.image" :src="props.news.data.image" alt="News Image" class="h-64 w-full rounded-t object-cover" />
                <CardHeader>
                    <div class="mb-2 flex items-center justify-between">
                        <CardTitle class="flex items-center gap-2">
                            <Tag class="h-5 w-5 text-primary" />
                            {{ props.news.data.title }}
                        </CardTitle>
                        <Link v-if="props.news.data.id" :href="route('news.edit', { news: props.news.data.id })">
                            <Button size="lg" class="gap-2">
                                <Edit class="h-4 w-4" />
                                Edit
                            </Button>
                        </Link>
                    </div>
                    <div class="mb-2 flex items-center gap-2 text-sm font-medium text-muted-foreground">
                        <Clock class="h-4 w-4 text-primary" />
                        <span>Created: {{ props.news.data.created_at }}</span>
                    </div>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-sm font-medium text-muted-foreground">
                            <Hash class="h-4 w-4" />
                            ID
                        </div>
                        <span class="font-mono text-sm">{{ props.news.data.id }}</span>
                    </div>
                    <Separator />
                    <div class="flex items-center justify-between" v-if="props.news.data.url">
                        <div class="flex items-center gap-2 text-sm font-medium text-muted-foreground">
                            <Hash class="h-4 w-4" />
                            URL
                        </div>
                        <a
                            :href="props.news.data.url"
                            target="_blank"
                            class="rounded bg-muted px-2 py-1 font-mono text-sm break-all text-blue-600 underline"
                            >{{ props.news.data.url }}</a
                        >
                    </div>
                    <Separator v-if="props.news.data.url" />
                    <div class="space-y-2">
                        <div class="flex items-center gap-2 text-sm font-medium text-muted-foreground">
                            <FileText class="h-4 w-4" />
                            Content
                        </div>
                        <!-- Fixed HTML content container with proper overflow handling -->
                        <div
                            class="prose prose-sm w-full max-w-none overflow-hidden break-words"
                            style="word-wrap: break-word; overflow-wrap: break-word"
                            v-html="props.news.data.content"
                        ></div>
                    </div>
                    <Separator />
                    <div class="space-y-2" v-if="props.news.data.source">
                        <div class="flex items-center gap-2 text-sm font-medium text-muted-foreground">
                            <Tag class="h-4 w-4" />
                            Source
                        </div>
                        <span class="pl-6 break-words">{{ props.news.data.source }}</span>
                    </div>
                    <Separator v-if="props.news.data.source" />
                </CardContent>
            </Card>
        </div>
    </AppLayout>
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
