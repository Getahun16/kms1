<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { AlertCircle, FileText, Hash, Save, Tag } from 'lucide-vue-next';
import Editor from 'primevue/editor';
import { ref } from 'vue';
import { route } from 'ziggy-js';
import { Button } from '../../components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '../../components/ui/card';
import { Input } from '../../components/ui/input';
import { Label } from '../../components/ui/label';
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
    { title: 'Edit News', href: '#' },
];

// Simple Inertia form
const form = useForm({
    title: props.news.data.title,
    url: props.news.data.url ?? '',
    content: props.news.data.content,
    source: props.news.data.source ?? '',
    image: null as File | null,
});

const imagePreview = ref<string | null>(null);
const imageInputRef = ref<HTMLInputElement | null>(null);
const imageError = ref<string | null>(null);

function handleImageChange(e: Event) {
    const files = (e.target as HTMLInputElement).files;
    imageError.value = null;

    if (files && files[0]) {
        const file = files[0];

        // Basic client-side validation
        if (!file.type.startsWith('image/')) {
            imageError.value = 'Only image files are allowed';
            form.image = null;
            imagePreview.value = null;
            return;
        }

        form.image = file;
        const reader = new FileReader();
        reader.onload = (ev) => {
            imagePreview.value = ev.target?.result as string;
        };
        reader.readAsDataURL(file);
    } else {
        form.image = null;
        imagePreview.value = null;
    }
}

const submit = () => {
    // Clear previous image error
    imageError.value = null;

    // Basic validation
    if (!form.title.trim()) {
        return;
    }

    if (!form.content.trim()) {
        return;
    }

    // Submit form
    form.post(route('news.update', { news: props.news.data.id }), {
        onSuccess: () => {
            // Redirect handled by server
        },
        onError: (errors) => {
            console.error('Form submission errors:', errors);
        },
    });
};
</script>

<template>
    <Head :title="'Edit News'" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="container mx-auto max-w-3xl px-4 py-8">
            <!-- Image at Top with Upload Button -->
            <div class="relative mb-6">
                <img
                    v-if="imagePreview || props.news.data.image"
                    :src="imagePreview || (props.news.data.image ? `/storage/${props.news.data.image}` : '')"
                    alt="News Image"
                    class="h-64 w-full rounded-t object-cover"
                />
                <button
                    type="button"
                    @click="imageInputRef?.click()"
                    class="absolute top-4 right-4 z-10 flex cursor-pointer items-center justify-center rounded-full border-4 border-black bg-white p-2 shadow-xl"
                    style="background-color: rgba(255, 255, 255, 0.98); box-shadow: 0 2px 12px 2px rgba(0, 0, 0, 0.25)"
                >
                    <FileText class="h-5 w-5 text-black" />
                    <span class="sr-only">Edit Image</span>
                </button>
                <input ref="imageInputRef" id="image" type="file" accept="image/*" @change="handleImageChange" class="hidden" />
                <p v-if="imageError || form.errors.image" class="mt-2 flex items-center gap-1 text-sm text-destructive">
                    <AlertCircle class="h-3 w-3" />
                    {{ imageError || form.errors.image }}
                </p>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <FileText class="h-5 w-5 text-primary" />
                            Basic Information
                        </CardTitle>
                        <CardDescription> Update the basic details of this news item </CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-6">
                        <div class="space-y-6">
                            <div class="space-y-2">
                                <Label for="title" class="flex items-center gap-2 text-sm font-medium">
                                    <Tag class="h-4 w-4 text-muted-foreground" />
                                    Title *
                                </Label>
                                <Input
                                    id="title"
                                    v-model="form.title"
                                    placeholder="News title"
                                    :class="form.errors.title ? 'border-destructive' : ''"
                                    required
                                />
                                <p v-if="form.errors.title" class="flex items-center gap-1 text-sm text-destructive">
                                    <AlertCircle class="h-3 w-3" />
                                    {{ form.errors.title }}
                                </p>
                            </div>
                            <Separator />
                            <div class="space-y-2">
                                <Label for="url" class="flex items-center gap-2 text-sm font-medium">
                                    <Hash class="h-4 w-4 text-muted-foreground" />
                                    URL (Optional)
                                </Label>
                                <Input
                                    id="url"
                                    v-model="form.url"
                                    placeholder="https://example.com/news (optional)"
                                    :class="form.errors.url ? 'border-destructive' : ''"
                                />
                                <p v-if="form.errors.url" class="flex items-center gap-1 text-sm text-destructive">
                                    <AlertCircle class="h-3 w-3" />
                                    {{ form.errors.url }}
                                </p>
                            </div>
                            <Separator />
                            <div class="space-y-2">
                                <Label for="source" class="flex items-center gap-2 text-sm font-medium">
                                    <Tag class="h-4 w-4 text-muted-foreground" />
                                    Source (Optional)
                                </Label>
                                <Input
                                    id="source"
                                    v-model="form.source"
                                    placeholder="Source name (optional)"
                                    :class="form.errors.source ? 'border-destructive' : ''"
                                />
                                <p v-if="form.errors.source" class="flex items-center gap-1 text-sm text-destructive">
                                    <AlertCircle class="h-3 w-3" />
                                    {{ form.errors.source }}
                                </p>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <FileText class="h-5 w-5 text-primary" />
                            Content
                        </CardTitle>
                        <CardDescription> Edit the news content </CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-6">
                        <div class="space-y-2">
                            <Label for="content" class="flex items-center gap-2 text-sm font-medium">
                                <FileText class="h-4 w-4 text-muted-foreground" />
                                Content *
                            </Label>
                            <Editor id="content" v-model="form.content" editorStyle="height: 320px" />
                            <p v-if="form.errors.content" class="mb-2 flex items-center gap-1 text-sm text-destructive">
                                <AlertCircle class="h-3 w-3" />
                                {{ form.errors.content }}
                            </p>
                        </div>
                    </CardContent>
                </Card>

                <div class="flex items-center justify-between pt-6">
                    <Link :href="route('news.index')">
                        <Button variant="outline" type="button"> Cancel </Button>
                    </Link>
                    <Button type="submit" :disabled="form.processing || !form.title.trim() || !form.content.trim()" class="gap-2">
                        <Save class="h-4 w-4" />
                        {{ form.processing ? 'Updating...' : 'Update News' }}
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
