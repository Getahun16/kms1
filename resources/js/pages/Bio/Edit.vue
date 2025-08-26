<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Clock } from 'lucide-vue-next';
import { ref } from 'vue';
import { route } from 'ziggy-js';
import { Button } from '../../components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '../../components/ui/card';
import { Input } from '../../components/ui/input';
import { Label } from '../../components/ui/label';
import { Textarea } from '../../components/ui/textarea';
import AppLayout from '../../layouts/AppLayout.vue';
import { type BreadcrumbItem } from '../../types';

import { z } from 'zod';

// Bio Interface
interface Bio {
    id: number;
    name: string;
    bio_text: string;
    quote: string;
}

interface Props {
    bio: Bio;
    breadcrumbs?: BreadcrumbItem[];
}

const props = withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [
        { title: 'Bio', href: route('bio.index') },
        { title: 'Edit', href: '' },
    ],
});

// Zod validation schema
const bioSchema = z.object({
    name: z.string().min(1, 'Name is required'),
    bio_text: z.string().min(1, 'Bio text is required'),
    quote: z.string().optional(),
});

const form = useForm({
    name: props.bio?.name ?? '',
    bio_text: props.bio?.bio_text ?? '',
    quote: props.bio?.quote ?? '',
});

// Local validation errors (client-side)
const validationErrors = ref<Record<string, string>>({});

const handleSubmit = async () => {
    validationErrors.value = {};

    // Validate with Zod
    const result = bioSchema.safeParse(form);

    if (!result.success) {
        for (const issue of result.error.issues) {
            validationErrors.value[issue.path[0] as string] = issue.message;
        }
        return; // Stop submit on validation errors
    }

    // Prepare FormData for file upload
    const data = new FormData();
    data.append('name', form.name);
    data.append('bio_text', form.bio_text);
    data.append('quote', form.quote);

    form.post(route('bio.update', props.bio.id), {
        preserveScroll: true,
        onSuccess: () => {
            router.visit(route('bio.index'));
        },
        onError: (errors) => {
            console.log('Server validation errors:', errors);
            // You can optionally merge server errors into validationErrors here if desired
        },
    });
};

const handleCancel = () => {
    router.visit(route('bio.index'));
};
</script>

<template>
    <Head title="Edit Bio" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto max-w-3xl space-y-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <Button variant="outline" size="sm" @click="handleCancel" class="cursor-pointer">
                        <ArrowLeft class="mr-2 h-4 w-4" />
                        Back
                    </Button>
                    <div>
                        <h1 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">Edit Bio</h1>
                        <p class="text-gray-600 dark:text-gray-400">Update bio details like name, title, and biography.</p>
                    </div>
                </div>
            </div>

            <form @submit.prevent="handleSubmit" class="space-y-6" enctype="multipart/form-data">
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center space-x-2">
                            <Clock class="h-5 w-5" />
                            <span>Bio Information</span>
                        </CardTitle>
                        <CardDescription>Update the fields below and click save.</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <!-- Name -->
                        <div class="space-y-2">
                            <Label for="name">Name *</Label>
                            <Input
                                id="name"
                                v-model="form.name"
                                placeholder="Full name"
                                :class="{ 'border-red-500': validationErrors.name || form.errors.name }"
                            />
                            <p v-if="validationErrors.name" class="text-sm text-red-600">{{ validationErrors.name }}</p>
                            <p v-else-if="form.errors.name" class="text-sm text-red-600">{{ form.errors.name }}</p>
                        </div>

                        <!-- Bio Text -->
                        <div class="space-y-2">
                            <Label for="bio_text">Bio *</Label>
                            <Textarea
                                id="bio_text"
                                v-model="form.bio_text"
                                placeholder="Short biography"
                                :class="{ 'border-red-500': validationErrors.bio_text || form.errors.bio_text }"
                                rows="4"
                            />
                            <p v-if="validationErrors.bio_text" class="text-sm text-red-600">{{ validationErrors.bio_text }}</p>
                            <p v-else-if="form.errors.bio_text" class="text-sm text-red-600">{{ form.errors.bio_text }}</p>
                        </div>

                        <!-- Quote -->
                        <div class="space-y-2">
                            <Label for="quote">Quote</Label>
                            <Textarea
                                id="quote"
                                v-model="form.quote"
                                placeholder="Favorite quote"
                                :class="{ 'border-red-500': validationErrors.quote || form.errors.quote }"
                                rows="4"
                            />
                            <p v-if="validationErrors.quote" class="text-sm text-red-600">{{ validationErrors.quote }}</p>
                            <p v-else-if="form.errors.quote" class="text-sm text-red-600">{{ form.errors.quote }}</p>
                        </div>
                    </CardContent>
                </Card>

                <!-- Form Actions -->
                <div class="flex items-center justify-end space-x-4 border-t pt-6">
                    <Button type="button" variant="outline" @click="handleCancel" class="cursor-pointer">Cancel</Button>
                    <Button type="submit" :loading="form.processing" class="cursor-pointer">Update Bio</Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
