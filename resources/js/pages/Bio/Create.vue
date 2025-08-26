<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Star } from 'lucide-vue-next';
import { ref } from 'vue';
import { route } from 'ziggy-js';
import { Button } from '../../components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '../../components/ui/card';
import { Input } from '../../components/ui/input';
import { Label } from '../../components/ui/label';
import AppLayout from '../../layouts/AppLayout.vue';

import { z } from 'zod';

interface Props {
    breadcrumbs?: Array<{ title: string; href: string }>;
}

withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [
        { title: 'Bio', href: route('bio.index') },
        { title: 'Create', href: '' },
    ],
});

// Zod validation schema
const bioSchema = z.object({
    name: z.string().min(1, 'Name is required'),
    bio_text: z.string().min(1, 'Bio is required'),
    quote: z.string().optional(),
});

const form = useForm({
    name: '',
    bio_text: '',
    quote: '',
});

const validationErrors = ref<Record<string, string>>({});

const handleSubmit = async () => {
    validationErrors.value = {};

    const result = bioSchema.safeParse(form);

    if (!result.success) {
        for (const issue of result.error.issues) {
            validationErrors.value[issue.path[0] as string] = issue.message;
        }
        return;
    }

    const data = new FormData();
    data.append('name', form.name);
    data.append('bio_text', form.bio_text);
    data.append('quote', form.quote);

    form.post(route('bio.store'), {
        preserveScroll: true,
        forceFormData: true,
        onError: (errors) => {
            console.log('Server validation errors:', errors);
        },
    });
};

const handleCancel = () => {
    router.visit(route('bio.index'));
};
</script>

<template>
    <Head title="Create Bio" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto max-w-6xl space-y-6 p-4 sm:p-6 lg:p-8">
            <!-- Header -->
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex flex-col space-y-2 sm:flex-row sm:items-center sm:space-y-0 sm:space-x-4">
                    <Button variant="outline" size="sm" @click="handleCancel" class="w-fit cursor-pointer">
                        <ArrowLeft class="mr-2 h-4 w-4" />
                        Back
                    </Button>
                    <div>
                        <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl dark:text-gray-100">Create Bio</h1>
                        <p class="text-sm text-gray-600 sm:text-base dark:text-gray-400">Add a new bio to your organization.</p>
                    </div>
                </div>
            </div>

            <form @submit.prevent="handleSubmit" class="space-y-6" enctype="multipart/form-data">
                <div class="grid grid-cols-1 gap-6 lg:gap-8 xl:grid-cols-2">
                    <!-- Bio Information -->
                    <Card class="xl:col-span-2">
                        <CardHeader>
                            <CardTitle class="flex items-center space-x-2">
                                <Star class="h-5 w-5" />
                                <span>Bio Information</span>
                            </CardTitle>
                            <CardDescription> Enter the details for the new bio. </CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3 lg:gap-6">
                                <div class="space-y-2">
                                    <Label for="name">Name *</Label>
                                    <Input
                                        id="name"
                                        v-model="form.name"
                                        placeholder="Full name"
                                        :class="{ 'border-red-500': validationErrors.name || form.errors.name }"
                                        class="w-full"
                                    />
                                    <p v-if="validationErrors.name" class="text-sm text-red-600">{{ validationErrors.name }}</p>
                                    <p v-else-if="form.errors.name" class="text-sm text-red-600">{{ form.errors.name }}</p>
                                </div>

                                <div class="space-y-2 md:col-span-2 lg:col-span-1">
                                    <Label for="bio_text">Bio *</Label>
                                    <textarea
                                        id="bio_text"
                                        v-model="form.bio_text"
                                        placeholder="Short biography"
                                        rows="4"
                                        :class="[
                                            'resize-vertical w-full rounded border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100',
                                            { 'border-red-500': validationErrors.bio_text || form.errors.bio_text },
                                        ]"
                                    ></textarea>
                                    <p v-if="validationErrors.bio_text" class="text-sm text-red-600">{{ validationErrors.bio_text }}</p>
                                    <p v-else-if="form.errors.bio_text" class="text-sm text-red-600">{{ form.errors.bio_text }}</p>
                                </div>

                                <div class="space-y-2">
                                    <Label for="quote">Quote</Label>
                                    <textarea
                                        id="quote"
                                        v-model="form.quote"
                                        placeholder="Favorite quote (optional)"
                                        rows="3"
                                        :class="[
                                            'resize-vertical w-full rounded border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100',
                                            { 'border-red-500': validationErrors.quote || form.errors.quote },
                                        ]"
                                    ></textarea>
                                    <p v-if="validationErrors.quote" class="text-sm text-red-600">{{ validationErrors.quote }}</p>
                                    <p v-else-if="form.errors.quote" class="text-sm text-red-600">{{ form.errors.quote }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Optional: Add an inspiring quote or personal motto</p>
                                </div>
                            </div>
                        </CardContent>
                    </Card>
                </div>

                <!-- Form Actions -->
                <div class="flex flex-col items-center justify-end space-y-3 border-t pt-6 sm:flex-row sm:space-y-0 sm:space-x-4">
                    <Button type="button" variant="outline" @click="handleCancel" class="order-2 w-full cursor-pointer sm:order-1 sm:w-auto">
                        Cancel
                    </Button>
                    <Button
                        type="submit"
                        :loading="form.processing"
                        class="order-1 w-full cursor-pointer sm:order-2 sm:w-auto"
                        :disabled="
                            validationErrors.name ||
                            validationErrors.title ||
                            validationErrors.bio_text ||
                            validationErrors.photo ||
                            validationErrors.quote
                        "
                    >
                        Create Bio
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
