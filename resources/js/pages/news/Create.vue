<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useValidatedForm } from '@/composables/useValidatedForm';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { AlertCircle, FileText, Plus } from 'lucide-vue-next';
import Editor from 'primevue/editor';
import { useField } from 'vee-validate';
import { ref } from 'vue';
import { route } from 'ziggy-js';
import { z } from 'zod';

const breadcrumbs = [
    { title: 'News', href: route('news.index') },
    { title: 'Create News', href: route('news.create') },
];

const newsSchema = z.object({
    title: z.string().min(5, 'Title must be at least 5 characters').max(255, 'Title must not exceed 255 characters'),
    url: z.string().url('URL must be a valid URL').max(255, 'URL must not exceed 255 characters').optional().or(z.literal('')),
    content: z.string().min(10, 'Content must be at least 10 characters').max(5000, 'Content must not exceed 5000 characters'),
    image: z
        .union([
            z
                .string()
                .optional()
                .refine((val) => !val || /^.*\.(jpg|jpeg|png|gif|bmp|webp)$/i.test(val), {
                    message: 'Image must be a valid image file (jpg, jpeg, png, gif, bmp, webp)',
                }),
            z
                .instanceof(File, { message: 'Image must be a file' })
                .refine((file) => ['image/jpeg', 'image/png', 'image/gif', 'image/bmp', 'image/webp'].includes(file.type), {
                    message: 'Only image files are allowed',
                }),
        ])
        .optional(),
    source: z.string().min(1, 'Source must not be empty').max(255, 'Source must not exceed 255 characters').optional().or(z.literal('')),
});

const imageSchema = z.object({
    image: z.instanceof(File, { message: 'Image must be a file' }).refine((file) => ['image/jpeg', 'image/png'].includes(file.type), {
        message: 'Only JPG or PNG images are allowed',
    }),
});

const initialValues = {
    title: '',
    url: '',
    content: '',
    image: '', // set to empty string to match expected type
    source: '',
};

const { isSubmitting, getBackendError, clearBackendError, hasBackendError, submitForm } = useValidatedForm(
    newsSchema,
    initialValues,
    route('news.store'),
);

const { value: titleValue, errorMessage: titleError, handleBlur: titleBlur } = useField<string>('title');
const { value: urlValue, errorMessage: urlError, handleBlur: urlBlur } = useField<string>('url');
const { value: contentValue, errorMessage: contentError, handleBlur: contentBlur } = useField<string>('content');
const { value: imageValue, errorMessage: imageError, handleBlur: imageBlur } = useField<File | null>('image');
const { value: sourceValue, errorMessage: sourceError, handleBlur: sourceBlur } = useField<string>('source');

const imageFile = ref<File | null>(null);
const imagePreview = ref<string | null>(null);
const imageInputRef = ref<HTMLInputElement | null>(null);

function handleImageChange(e: Event) {
    const files = (e.target as HTMLInputElement).files;
    if (files && files[0]) {
        const result = imageSchema.safeParse({ image: files[0] });
        if (!result.success) {
            imageFile.value = null;
            imageValue.value = null;
            imagePreview.value = null;
            return;
        }
        imageFile.value = files[0];
        imageValue.value = files[0]; // set File object
        const reader = new FileReader();
        reader.onload = (ev) => {
            imagePreview.value = ev.target?.result as string;
        };
        reader.readAsDataURL(files[0]);
    } else {
        imageFile.value = null;
        imageValue.value = null;
        imagePreview.value = null;
    }
}

const submit = submitForm(
    () => {},
    (errors) => {},
    (data) => {
        // Only include image if it's a valid File
        if (imageFile.value instanceof File) {
            (data as any).image = imageFile.value;
        } else {
            // Remove image from payload entirely if not a valid File
            if ('image' in data) {
                delete (data as any).image;
            }
        }
        return data;
    },
);
</script>
<template>
    <Head title="Create News" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="container mx-auto max-w-3xl px-4 py-8">
            <!-- Image at Top with Upload Button -->
            <div class="relative mb-6">
                <img v-if="imagePreview" :src="imagePreview" alt="News Image" class="h-64 w-full rounded-t object-cover" />
                <button
                    type="button"
                    @click="imageInputRef?.click()"
                    class="absolute top-4 right-4 z-10 flex cursor-pointer items-center justify-center rounded-full border-4 border-black bg-white p-2 shadow-xl"
                    style="background-color: rgba(255, 255, 255, 0.98); box-shadow: 0 2px 12px 2px rgba(0, 0, 0, 0.25)"
                >
                    <FileText class="h-5 w-5 text-black" />
                    <span class="sr-only">Upload Image</span>
                </button>
                <input ref="imageInputRef" id="image" type="file" accept="image/*" @change="handleImageChange" class="hidden" />
                <p v-if="imageError || hasBackendError('image')" class="mt-2 flex items-center gap-1 text-sm text-destructive">
                    <AlertCircle class="h-3 w-3" />
                    {{ imageError || getBackendError('image') }}
                </p>
            </div>
            <form @submit.prevent="submit" class="space-y-6">
                <Card class="w-full">
                    <CardHeader>
                        <CardTitle>Create News</CardTitle>
                        <CardDescription>Enter all details for the new news item</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div class="space-y-2">
                                <Label for="title">Title <span class="text-red-600">*</span></Label>
                                <Input
                                    id="title"
                                    v-model="titleValue"
                                    @blur="titleBlur"
                                    @input="clearBackendError('title')"
                                    placeholder="News title"
                                    :class="titleError || hasBackendError('title') ? 'border-destructive' : ''"
                                />
                                <p v-if="titleError || hasBackendError('title')" class="mb-2 flex items-center gap-1 text-sm text-destructive">
                                    <AlertCircle class="h-3 w-3" />
                                    {{ titleError || getBackendError('title') }}
                                </p>
                            </div>
                            <div class="space-y-2">
                                <Label for="url">URL <span class="text-red-600">*</span></Label>
                                <Input
                                    id="url"
                                    v-model="urlValue"
                                    @blur="urlBlur"
                                    @input="clearBackendError('url')"
                                    placeholder="Unique URL"
                                    :class="urlError || hasBackendError('url') ? 'border-destructive' : ''"
                                />
                                <p v-if="urlError || hasBackendError('url')" class="mb-2 flex items-center gap-1 text-sm text-destructive">
                                    <AlertCircle class="h-3 w-3" />
                                    {{ urlError || getBackendError('url') }}
                                </p>
                            </div>
                        </div>
                        <div class="mt-6 mb-4 space-y-2">
                            <Label for="content">Content <span class="text-red-600">*</span></Label>
                            <Editor
                                id="content"
                                v-model="contentValue"
                                @blur="contentBlur"
                                @input="clearBackendError('content')"
                                editorStyle="height: 320px"
                            />
                            <p v-if="contentError || hasBackendError('content')" class="mb-2 flex items-center gap-1 text-sm text-destructive">
                                <AlertCircle class="h-3 w-3" />
                                {{ contentError || getBackendError('content') }}
                            </p>
                        </div>
                        <div class="mb-4 space-y-2">
                            <Label for="source">Source</Label>
                            <Input
                                id="source"
                                v-model="sourceValue"
                                @blur="sourceBlur"
                                @input="clearBackendError('source')"
                                placeholder="Source name"
                                :class="sourceError || hasBackendError('source') ? 'border-destructive' : ''"
                            />
                            <p v-if="sourceError || hasBackendError('source')" class="mb-2 flex items-center gap-1 text-sm text-destructive">
                                <AlertCircle class="h-3 w-3" />
                                {{ sourceError || getBackendError('source') }}
                            </p>
                        </div>
                    </CardContent>
                </Card>
                <div class="flex justify-end">
                    <Link :href="route('news.index')">
                        <Button variant="outline" type="button">Cancel</Button>
                    </Link>
                    <Button type="submit" :disabled="isSubmitting" class="ml-2 gap-2">
                        <Plus class="h-4 w-4" />
                        <span v-if="isSubmitting">Creating...</span>
                        <span v-else>Create News</span>
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
