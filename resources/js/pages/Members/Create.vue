<script setup lang="ts">
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import { ArrowLeft, Star } from 'lucide-vue-next';
import { z } from 'zod';
import { Button } from '../../components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '../../components/ui/card';
import { Input } from '../../components/ui/input';
import { Label } from '../../components/ui/label';
import AppLayout from '../../layouts/AppLayout.vue';
const memberSchema = z.object({
    title: z.string().min(1, 'Title is required').max(255),
    name: z.string().min(1, 'Name is required').max(255),
    position: z.string().min(1, 'Position is required').max(255),
    type: z.string().min(1, 'Type is required').max(255),
    branch_id: z.union([z.string(), z.number()]).refine((val) => val !== '', 'Branch is required'),
});

interface Props {
    breadcrumbs?: Array<{ title: string; href: string }>;
}

withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [
        { title: 'Members', href: route('members.index') },
        { title: 'Create', href: '' },
    ],
});

const page = usePage();
type Branch = { id: number | string; name: string; location: string };
const branches = (page.props.branches as Branch[]) || [];

const form = useForm({
    title: '',
    name: '',
    position: '',
    type: '',
    branch_id: '',
});

const handleSubmit = () => {
    const result = memberSchema.safeParse(form.data());
    if (!result.success) {
        // Map Zod errors to form.errors
        form.errors = {};
        result.error.issues.forEach((err) => {
            const key = err.path[0] as keyof typeof form.errors;
            if (key) {
                form.errors[key] = err.message;
            }
        });
        return;
    }
    form.post(route('members.store'), {
        onSuccess: () => {
            router.visit(route('members.index'));
        },
    });
};

const handleCancel = () => {
    router.visit(route('members.index'));
};
</script>

<template>
    <Head title="Create Member" />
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
                        <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl dark:text-gray-100">Create Member</h1>
                        <p class="text-sm text-gray-600 sm:text-base dark:text-gray-400">Add a new member to your organization.</p>
                    </div>
                </div>
            </div>

            <form @submit.prevent="handleSubmit" class="space-y-6">
                <div class="grid grid-cols-1 gap-6 lg:gap-8 xl:grid-cols-2">
                    <!-- Member Information -->
                    <Card class="xl:col-span-2">
                        <CardHeader>
                            <CardTitle class="flex items-center space-x-2">
                                <Star class="h-5 w-5" />
                                <span>Member Information</span>
                            </CardTitle>
                            <CardDescription> Enter the details for the new member. </CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3 lg:gap-6">
                                <div class="space-y-2">
                                    <Label for="title">Title *</Label>
                                    <Input
                                        id="title"
                                        v-model="form.title"
                                        placeholder="e.g., Mr, Ms, Dr"
                                        :class="{ 'border-red-500': form.errors.title }"
                                        class="w-full"
                                    />
                                    <p v-if="form.errors.title" class="text-sm text-red-600">{{ form.errors.title }}</p>
                                </div>

                                <div class="space-y-2 md:col-span-2 lg:col-span-1">
                                    <Label for="name">Name *</Label>
                                    <Input
                                        id="name"
                                        v-model="form.name"
                                        placeholder="Full name"
                                        :class="{ 'border-red-500': form.errors.name }"
                                        class="w-full"
                                    />
                                    <p v-if="form.errors.name" class="text-sm text-red-600">{{ form.errors.name }}</p>
                                </div>

                                <div class="space-y-2">
                                    <Label for="position">Position *</Label>
                                    <Input
                                        id="position"
                                        v-model="form.position"
                                        placeholder="e.g., Manager, Developer"
                                        :class="{ 'border-red-500': form.errors.position }"
                                        class="w-full"
                                    />
                                    <p v-if="form.errors.position" class="text-sm text-red-600">{{ form.errors.position }}</p>
                                </div>

                                <div class="space-y-2">
                                    <Label for="type">Type *</Label>
                                    <select
                                        id="type"
                                        v-model="form.type"
                                        :class="[
                                            'w-full rounded border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100',
                                            { 'border-red-500': form.errors.type },
                                        ]"
                                    >
                                        <option value="" disabled>Select member type</option>
                                        <option value="Board Member">Board Member</option>
                                        <option value="Branch Member">Branch Member</option>
                                    </select>
                                    <p v-if="form.errors.type" class="text-sm text-red-600">{{ form.errors.type }}</p>
                                </div>

                                <div class="space-y-2">
                                    <Label for="branch_id">Branch *</Label>
                                    <select
                                        id="branch_id"
                                        v-model="form.branch_id"
                                        :class="[
                                            'w-full rounded border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100',
                                            { 'border-red-500': form.errors.branch_id },
                                        ]"
                                    >
                                        <option value="" disabled>Select a branch</option>
                                        <option v-for="branch in branches" :key="branch.id" :value="branch.id">
                                            {{ branch.name }} - {{ branch.location }}
                                        </option>
                                    </select>
                                    <p v-if="form.errors.branch_id" class="text-sm text-red-600">{{ form.errors.branch_id }}</p>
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
                        :disabled="form.errors.title || form.errors.name || form.errors.position || form.errors.type || form.errors.branch_id"
                    >
                        Create Member
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
