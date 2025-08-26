<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { useField } from 'vee-validate';
import { route } from 'ziggy-js';

import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectGroup, SelectItem, SelectLabel, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Textarea } from '@/components/ui/textarea';
import { useValidatedForm } from '@/composables/useValidatedForm';
import AppLayout from '@/layouts/AppLayout.vue';
import { AlertCircle, ArrowLeft, Save } from 'lucide-vue-next';
import { z } from 'zod';

const breadcrumbs = [
    { title: 'Mission/Vision', href: route('mission-vision.index') },
    { title: 'Create Mission/Vision', href: route('mission-vision.create') },
];

const missionVisionSchema = z.object({
    type: z.enum(['mission', 'vision'], { message: 'Type must be mission or vision' }),
    description: z.string().min(1, 'Description is required'),
});

const initialValues: { type: 'mission' | 'vision'; description: string } = {
    type: 'mission',
    description: '',
};

const { isSubmitting, getBackendError, clearBackendError, hasBackendError, submitForm } = useValidatedForm(
    missionVisionSchema,
    initialValues,
    route('mission-vision.store'),
);

const { value: typeValue, errorMessage: typeError } = useField<string>('type');
const { value: descriptionValue, errorMessage: descriptionError, handleBlur: descriptionBlur } = useField<string>('description');

const submit = submitForm(
    () => {},
    () => {},
);
</script>
<template>
    <Head title="Create Mission/Vision" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="container mx-auto max-w-3xl px-4 py-8">
            <form @submit.prevent="submit" class="space-y-6">
                <Card class="w-full">
                    <CardHeader>
                        <CardTitle>Add Mission/Vision</CardTitle>
                        <CardDescription>Enter details for the new mission or vision</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="grid grid-cols-1 gap-6">
                            <div class="space-y-2">
                                <Label for="type">Type <span class="text-red-600">*</span></Label>
                                <Select v-model="typeValue">
                                    <SelectTrigger class="w-full">
                                        <SelectValue placeholder="Select type" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectGroup>
                                            <SelectLabel>Type</SelectLabel>
                                            <SelectItem value="mission">Mission</SelectItem>
                                            <SelectItem value="vision">Vision</SelectItem>
                                        </SelectGroup>
                                    </SelectContent>
                                </Select>
                                <p v-if="typeError || hasBackendError('type')" class="mb-2 flex items-center gap-1 text-sm text-destructive">
                                    <AlertCircle class="h-3 w-3" />
                                    {{ typeError || getBackendError('type') }}
                                </p>
                            </div>
                            <div class="space-y-2">
                                <Label for="description">Description <span class="text-red-600">*</span></Label>
                                <Textarea
                                    id="description"
                                    v-model="descriptionValue"
                                    @blur="descriptionBlur"
                                    @input="clearBackendError('description')"
                                    placeholder="Description"
                                    :class="['w-full', descriptionError || hasBackendError('description') ? 'border-destructive' : '']"
                                />
                                <p
                                    v-if="descriptionError || hasBackendError('description')"
                                    class="mb-2 flex items-center gap-1 text-sm text-destructive"
                                >
                                    <AlertCircle class="h-3 w-3" />
                                    {{ descriptionError || getBackendError('description') }}
                                </p>
                            </div>
                        </div>
                    </CardContent>
                </Card>
                <div class="flex justify-end">
                    <Link :href="route('mission-vision.index')">
                        <Button variant="outline" type="button">
                            <ArrowLeft class="h-4 w-4" />
                            Cancel
                        </Button>
                    </Link>
                    <Button type="submit" :disabled="isSubmitting" class="ml-2 gap-2">
                        <Save class="h-4 w-4" />
                        <span v-if="isSubmitting">Creating...</span>
                        <span v-else>Create</span>
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
