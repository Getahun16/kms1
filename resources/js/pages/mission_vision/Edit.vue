<script setup lang="ts">
import { Select, SelectContent, SelectGroup, SelectItem, SelectLabel, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Head, Link } from '@inertiajs/vue3';
import { AlertCircle, ArrowLeft, FileText, Save, Tag } from 'lucide-vue-next';
import { useField } from 'vee-validate';
import { route } from 'ziggy-js';
import { z } from 'zod';
import { Button } from '../../components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '../../components/ui/card';
import { Input } from '../../components/ui/input';
import { Label } from '../../components/ui/label';
import { Separator } from '../../components/ui/separator';
import { useValidatedForm } from '../../composables/useValidatedForm';
import AppLayout from '../../layouts/AppLayout.vue';
import { type BreadcrumbItem } from '../../types';

interface MissionVision {
    id: number;
    type: string;
    description: string;
    created_at: string;
    updated_at: string;
}

interface Response<T> {
    data: T;
}

const props = defineProps<{ missionVision: Response<MissionVision> }>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Mission/Vision', href: route('mission-vision.index') },
    { title: 'Edit Mission/Vision', href: '#' },
];

const missionVisionSchema = z.object({
    type: z.enum(['mission', 'vision'], 'Type must be mission or vision'),
    description: z.string().min(10, 'Description must be at least 10 characters').max(5000, 'Description must not exceed 5000 characters'),
});

type MissionVisionForm = z.infer<typeof missionVisionSchema>;

const initialValues: Partial<MissionVisionForm> = {
    type: props.missionVision.data.type as 'mission' | 'vision',
    description: props.missionVision.data.description,
};

const validatedForm = useValidatedForm(
    missionVisionSchema,
    initialValues,
    route('mission-vision.update', { missionVision: props.missionVision.data.id }),
);
const { isSubmitting, getBackendError, clearBackendError, hasBackendError, submitForm } = validatedForm;

const { value: typeValue, errorMessage: typeError } = useField<string>('type');
const { value: descriptionValue, errorMessage: descriptionError, handleBlur: descriptionBlur } = useField<string>('description');

const submit = submitForm();
</script>
<template>
    <Head :title="'Edit Mission/Vision'" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="container mx-auto max-w-3xl px-4 py-8">
            <form @submit.prevent="submit" class="space-y-6">
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <FileText class="h-5 w-5 text-primary" />
                            Basic Information
                        </CardTitle>
                        <CardDescription> Update the mission/vision details </CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-6">
                        <div class="space-y-6">
                            <div class="space-y-2">
                                <Label for="type" class="flex items-center gap-2 text-sm font-medium">
                                    <Tag class="h-4 w-4 text-muted-foreground" />
                                    Type
                                </Label>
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
                                <p v-if="typeError || hasBackendError('type')" class="flex items-center gap-1 text-sm text-destructive">
                                    <AlertCircle class="h-3 w-3" />
                                    {{ typeError || getBackendError('type') }}
                                </p>
                            </div>
                            <Separator />
                            <div class="space-y-2">
                                <Label for="description" class="flex items-center gap-2 text-sm font-medium">
                                    <FileText class="h-4 w-4 text-muted-foreground" />
                                    Description
                                </Label>
                                <Input
                                    id="description"
                                    v-model="descriptionValue"
                                    @blur="descriptionBlur"
                                    @input="clearBackendError('description')"
                                    type="text"
                                    class="w-full"
                                    :class="descriptionError || hasBackendError('description') ? 'border-destructive' : ''"
                                    placeholder="Enter description"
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
                <div class="flex items-center justify-between pt-6">
                    <Link :href="route('mission-vision.index')">
                        <Button variant="outline" type="button">
                            <ArrowLeft class="h-4 w-4" />
                            Cancel
                        </Button>
                    </Link>
                    <Button type="submit" :disabled="isSubmitting" class="gap-2">
                        <Save class="h-4 w-4" />
                        {{ isSubmitting ? 'Updating...' : 'Update Mission/Vision' }}
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
