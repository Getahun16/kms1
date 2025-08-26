<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Star } from 'lucide-vue-next';
import { z } from 'zod';
import { Button } from '../../components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '../../components/ui/card';
import { Input } from '../../components/ui/input';
import { Label } from '../../components/ui/label';
import AppLayout from '../../layouts/AppLayout.vue';

interface Props {
    breadcrumbs?: Array<{ title: string; href: string }>;
}

withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [
        { title: 'Branches', href: route('branches.index') },
        { title: 'Create', href: '' },
    ],
});

const form = useForm({
    name: '',
    is_main: false,
    location: '',
    phone: '',
    map_location: '', // Add map location field
});

const branchSchema = z.object({
    name: z.string().min(1, 'Name is required').max(255),
    is_main: z.boolean(),
    location: z.string().min(1, 'Location is required').max(255),
    phone: z.string().min(1, 'Phone is required').max(255),
    map_location: z.string().url('Map location must be a valid URL').optional().or(z.literal('')),
});

const handleSubmit = () => {
    const result = branchSchema.safeParse(form.data());
    if (!result.success) {
        form.errors = {};
        result.error.issues.forEach((err) => {
            if (err.path[0]) {
                form.errors[err.path[0] as keyof typeof form.errors] = err.message;
            }
        });
        return;
    }
    form.post(route('branches.store'), {
        onSuccess: () => {
            router.visit(route('branches.index'));
        },
    });
};

const handleCancel = () => {
    router.visit(route('branches.index'));
};
</script>

<template>
    <Head title="Create Branch" />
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
                        <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl dark:text-gray-100">Create Branch</h1>
                        <p class="text-sm text-gray-600 sm:text-base dark:text-gray-400">Add a new branch to your organization.</p>
                    </div>
                </div>
            </div>

            <form @submit.prevent="handleSubmit" class="space-y-6">
                <div class="grid grid-cols-1 gap-6 lg:gap-8 xl:grid-cols-2">
                    <!-- Branch Information -->
                    <Card class="xl:col-span-2">
                        <CardHeader>
                            <CardTitle class="flex items-center space-x-2">
                                <Star class="h-5 w-5" />
                                <span>Branch Information</span>
                            </CardTitle>
                            <CardDescription> Enter the details for the new branch. </CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3 lg:gap-6">
                                <div class="space-y-2">
                                    <Label for="name">Name *</Label>
                                    <Input
                                        id="name"
                                        v-model="form.name"
                                        placeholder="Branch name"
                                        :class="{ 'border-red-500': form.errors.name }"
                                        class="w-full"
                                    />
                                    <p v-if="form.errors.name" class="text-sm text-red-600">{{ form.errors.name }}</p>
                                </div>

                                <div class="space-y-2">
                                    <Label for="is_main">Main Branch</Label>
                                    <select
                                        id="is_main"
                                        v-model="form.is_main"
                                        :class="[
                                            'w-full rounded border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100',
                                            { 'border-red-500': form.errors.is_main },
                                        ]"
                                    >
                                        <option :value="true">Yes</option>
                                        <option :value="false">No</option>
                                    </select>
                                    <p v-if="form.errors.is_main" class="text-sm text-red-600">{{ form.errors.is_main }}</p>
                                </div>

                                <div class="space-y-2">
                                    <Label for="location">Location *</Label>
                                    <Input
                                        id="location"
                                        v-model="form.location"
                                        placeholder="Branch location"
                                        :class="{ 'border-red-500': form.errors.location }"
                                        class="w-full"
                                    />
                                    <p v-if="form.errors.location" class="text-sm text-red-600">{{ form.errors.location }}</p>
                                </div>

                                <div class="space-y-2">
                                    <Label for="phone">Phone *</Label>
                                    <Input
                                        id="phone"
                                        v-model="form.phone"
                                        placeholder="Branch phone"
                                        :class="{ 'border-red-500': form.errors.phone }"
                                        class="w-full"
                                    />
                                    <p v-if="form.errors.phone" class="text-sm text-red-600">{{ form.errors.phone }}</p>
                                </div>

                                <div class="space-y-2 md:col-span-2 lg:col-span-1">
                                    <Label for="map_location">Map Location</Label>
                                    <Input
                                        id="map_location"
                                        v-model="form.map_location"
                                        placeholder="Paste Google Maps URL or location link"
                                        :class="{ 'border-red-500': form.errors.map_location }"
                                        class="w-full"
                                    />
                                    <p v-if="form.errors.map_location" class="text-sm text-red-600">{{ form.errors.map_location }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Optional: Add a Google Maps link for easy navigation</p>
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
                        :disabled="form.errors.name || form.errors.is_main || form.errors.location || form.errors.phone"
                    >
                        Create Branch
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
