<script setup lang="ts">
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import { ArrowLeft, Clock } from 'lucide-vue-next';
import { route } from 'ziggy-js';
import { z } from 'zod';
import { Button } from '../../components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '../../components/ui/card';
import { Input } from '../../components/ui/input';
import { Label } from '../../components/ui/label';
const memberSchema = z.object({
    title: z.string().min(1, 'Title is required').max(255),
    name: z.string().min(1, 'Name is required').max(255),
    position: z.string().min(1, 'Position is required').max(255),
    type: z.string().min(1, 'Type is required').max(255),
    branch_id: z.union([z.string(), z.number()]).refine((val) => val !== '', 'Branch is required'),
});
//import { Textarea } from '../../components/ui/textarea';
import AppLayout from '../../layouts/AppLayout.vue';
import { type BreadcrumbItem } from '../../types';

interface Member {
    id: number;
    title: string;
    name: string;
    position: string;
    type: string;
    branch_id: number;
}

interface Props {
    member: {
        data: Member;
    };
    breadcrumbs?: BreadcrumbItem[];
}

const props = withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [
        { title: 'Members', href: route('members.index') },
        { title: 'Edit', href: '' },
    ],
});

const memberData = props.member?.data ?? {};
const page = usePage();
type Branch = { id: number | string; name: string; location: string };
const branches = (page.props.branches as Branch[]) || [];

const form = useForm({
    title: memberData.title ?? '',
    name: memberData.name ?? '',
    position: memberData.position ?? '',
    type: memberData.type ?? '',
    branch_id: memberData.branch_id ?? '',
});

const handleSubmit = () => {
    const result = memberSchema.safeParse(form.data());
    if (!result.success) {
        // Map Zod errors to form.errors
        form.errors = {};
        result.error.issues.forEach((err) => {
            if (err.path[0]) {
                form.errors[err.path[0] as keyof typeof form.errors] = err.message;
            }
        });
        return;
    }
    form.post(route('members.update', props.member.data.id), {
        preserveScroll: true,
        onSuccess: () => {
            router.visit(route('members.index'));
        },
        onError: (errors) => {
            console.log('Form errors:', errors);
        },
    });
};

const handleCancel = () => {
    router.visit(route('members.index'));
};
</script>

<template>
    <Head title="Edit Member" />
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
                        <h1 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">Edit Member</h1>
                        <p class="text-gray-600 dark:text-gray-400">Update member details like name, title, and position.</p>
                    </div>
                </div>
            </div>

            <form @submit.prevent="handleSubmit" class="space-y-6">
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center space-x-2">
                            <Clock class="h-5 w-5" />
                            <span>Member Information</span>
                        </CardTitle>
                        <CardDescription>Update the fields below and click save.</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <!-- Title -->
                        <div class="space-y-2">
                            <Label for="title">Title</Label>
                            <Input
                                id="title"
                                v-model="form.title"
                                placeholder="e.g., Mr., Ms., Dr."
                                :class="{ 'border-red-500': form.errors.title }"
                            />
                            <p v-if="form.errors.title" class="text-sm text-red-600">{{ form.errors.title }}</p>
                        </div>

                        <!-- Name -->
                        <div class="space-y-2">
                            <Label for="name">Name *</Label>
                            <Input id="name" v-model="form.name" placeholder="Full name" :class="{ 'border-red-500': form.errors.name }" />
                            <p v-if="form.errors.name" class="text-sm text-red-600">{{ form.errors.name }}</p>
                        </div>

                        <!-- Position -->
                        <div class="space-y-2">
                            <Label for="position">Position</Label>
                            <Input
                                id="position"
                                v-model="form.position"
                                placeholder="e.g., Manager"
                                :class="{ 'border-red-500': form.errors.position }"
                            />
                            <p v-if="form.errors.position" class="text-sm text-red-600">{{ form.errors.position }}</p>
                        </div>

                        <!-- Type -->
                        <div class="space-y-2">
                            <Label for="type">Type *</Label>
                            <select
                                id="type"
                                v-model="form.type"
                                :class="[
                                    'w-full rounded border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:outline-none',
                                    { 'border-red-500': form.errors.type },
                                ]"
                            >
                                <option value="" disabled>Select member type</option>
                                <option value="Board Member">Board Member</option>
                                <option value="Branch Member">Branch Member</option>
                            </select>
                            <p v-if="form.errors.type" class="text-sm text-red-600">{{ form.errors.type }}</p>
                        </div>

                        <!-- Branch -->
                        <div class="space-y-2">
                            <Label for="branch_id">Branch *</Label>
                            <select
                                id="branch_id"
                                v-model="form.branch_id"
                                :class="[
                                    'w-full rounded border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:outline-none',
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
                    </CardContent>
                </Card>

                <!-- Form Actions -->
                <div class="flex items-center justify-end space-x-4 border-t pt-6">
                    <Button type="button" variant="outline" @click="handleCancel" class="cursor-pointer">Cancel</Button>
                    <Button type="submit" :loading="form.processing" class="cursor-pointer">Update Member</Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
