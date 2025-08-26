<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Clock } from 'lucide-vue-next';
import { onMounted, watch } from 'vue';
import { route } from 'ziggy-js';
import { z } from 'zod';
import { Button } from '../../components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '../../components/ui/card';
import { Input } from '../../components/ui/input';
import { Label } from '../../components/ui/label';
import AppLayout from '../../layouts/AppLayout.vue';
import { type BreadcrumbItem } from '../../types';

interface Branch {
    id: number;
    name: string;
    is_main: boolean;
    location: string;
    phone: string;
    map_location?: string;
}

interface Props {
    branch: Branch;
    breadcrumbs?: BreadcrumbItem[];
}

const props = withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [
        { title: 'Branches', href: route('branches.index') },
        { title: 'Edit', href: '' },
    ],
});

// Initialize form with boolean is_main
const form = useForm({
    name: '',
    is_main: false as boolean,
    location: '',
    phone: '',
    map_location: '',
});

// Populate form on mount
onMounted(() => {
    const branch = props.branch;
    if (branch) {
        form.name = branch.name ?? '';
        form.is_main = branch.is_main;
        form.location = branch.location ?? '';
        form.phone = branch.phone ?? '';
        form.map_location = branch.map_location ?? '';
    }
});

// Update if props change (e.g. hot reload)
watch(
    () => props.branch,
    (newBranch) => {
        if (newBranch) {
            form.name = newBranch.name ?? '';
            form.is_main = newBranch.is_main;
            form.location = newBranch.location ?? '';
            form.phone = newBranch.phone ?? '';
            form.map_location = newBranch.map_location ?? '';
        }
    },
);

// Schema using boolean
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

    form.post(route('branches.update', props.branch.id), {
        preserveScroll: true,
        onSuccess: () => router.visit(route('branches.index')),
        onError: (errors) => console.log('Form errors:', errors),
    });
};

const handleCancel = () => {
    router.visit(route('branches.index'));
};
</script>

<template>
    <Head title="Edit Branch" />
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
                        <h1 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">Edit Branch</h1>
                        <p class="text-gray-600 dark:text-gray-400">Update branch details like name, location, and phone.</p>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <form @submit.prevent="handleSubmit" class="space-y-6">
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center space-x-2">
                            <Clock class="h-5 w-5" />
                            <span>Branch Information</span>
                        </CardTitle>
                        <CardDescription>Update the fields below and click save.</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <!-- Name -->
                        <div class="space-y-2">
                            <Label for="name">Name *</Label>
                            <Input id="name" v-model="form.name" placeholder="Branch name" :class="{ 'border-red-500': form.errors.name }" />
                            <p v-if="form.errors.name" class="text-sm text-red-600">{{ form.errors.name }}</p>
                        </div>

                        <!-- Is Main -->
                        <div class="space-y-2">
                            <Label for="is_main">Main Branch</Label>
                            <select
                                id="is_main"
                                v-model="form.is_main"
                                :class="['w-full rounded border', form.errors.is_main ? 'border-red-500' : 'border-gray-300']"
                            >
                                <option :value="true" style="background-color: white; color: black">Yes</option>
                                <option :value="false" style="background-color: white; color: black">No</option>
                            </select>
                            <p v-if="form.errors.is_main" class="text-sm text-red-600">{{ form.errors.is_main }}</p>
                        </div>

                        <!-- Location -->
                        <div class="space-y-2">
                            <Label for="location">Location</Label>
                            <Input
                                id="location"
                                v-model="form.location"
                                placeholder="Branch location"
                                :class="{ 'border-red-500': form.errors.location }"
                            />
                            <p v-if="form.errors.location" class="text-sm text-red-600">{{ form.errors.location }}</p>
                        </div>

                        <!-- Phone -->
                        <div class="space-y-2">
                            <Label for="phone">Phone</Label>
                            <Input id="phone" v-model="form.phone" placeholder="Branch phone" :class="{ 'border-red-500': form.errors.phone }" />
                            <p v-if="form.errors.phone" class="text-sm text-red-600">{{ form.errors.phone }}</p>
                        </div>

                        <!-- Map Location -->
                        <div class="space-y-2">
                            <Label for="map_location">Map Location</Label>
                            <Input
                                id="map_location"
                                v-model="form.map_location"
                                placeholder="Paste Google Maps URL or location link"
                                :class="{ 'border-red-500': form.errors.map_location }"
                            />
                            <p v-if="form.errors.map_location" class="text-sm text-red-600">{{ form.errors.map_location }}</p>
                        </div>
                    </CardContent>
                </Card>

                <!-- Actions -->
                <div class="flex items-center justify-end space-x-4 border-t pt-6">
                    <Button type="button" variant="outline" @click="handleCancel" class="cursor-pointer">Cancel</Button>
                    <Button type="submit" :loading="form.processing" class="cursor-pointer">Update Branch</Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
