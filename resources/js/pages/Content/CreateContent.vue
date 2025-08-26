<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { useField } from 'vee-validate';
import { onBeforeUnmount, ref } from 'vue';
import { route } from 'ziggy-js';
import { object, string } from 'zod';
import { useValidatedForm } from '../../composables/useValidatedForm';

import { Link } from '@inertiajs/vue3';
import { AlertCircle, ArrowLeft, Pencil, Save } from 'lucide-vue-next';
import { Button } from '../../components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '../../components/ui/card';
import { Input } from '../../components/ui/input';
import { Label } from '../../components/ui/label';
import AppLayout from '../../layouts/AppLayout.vue';

const contentSchema = object({
    key: string().min(1, 'Key is required'),
    value: string().optional(),
});

const { value: keyValue, errorMessage: keyError, handleBlur: keyBlur } = useField<string>('key');
const { value: valueValue, errorMessage: valueError, handleBlur: valueBlur } = useField<string>('value');

const { isSubmitting, getBackendError, hasBackendError, clearBackendError } = useValidatedForm(
    contentSchema,
    {
        key: '',
        value: '',
    },
    route('content.store'),
);

const valueFile = ref<File | null>(null);
const valueFilePreview = ref<string | null>(null);
const valueFileError = ref<string | null>(null);

/* const handleFileChange = (e: Event) => {
    const input = e.target as HTMLInputElement;
    const file = input.files?.[0];
    if (file) {
        valueFile.value = file;
        valueFilePreview.value = URL.createObjectURL(file);
        valueFileError.value = null;
    } else {
        valueFile.value = null;
        valueFilePreview.value = null;
    }
}; */

onBeforeUnmount(() => {
    if (valueFilePreview.value) {
        URL.revokeObjectURL(valueFilePreview.value);
    }
});

const submit = async () => {
    valueFileError.value = null;

    const formData = new FormData();
    formData.append('key', keyValue.value);
    formData.append('value', valueValue.value ?? '');
    if (valueFile.value) {
        formData.append('value_file', valueFile.value);
    }

    await router.post(route('content.store'), formData, {
        preserveState: true,
        forceFormData: true,
        onSuccess: () => {
            router.visit(route('content.index'));
        },
    });
};
</script>

<template>
    <Head title="Create Content" />
    <AppLayout>
        <div class="container mx-auto max-w-3xl px-4 py-10">
            <div class="mb-8 flex items-center gap-4">
                <Link :href="route('content.index')" class="inline-flex h-10 w-10 items-center justify-center rounded-md border hover:bg-accent">
                    <ArrowLeft class="h-4 w-4" />
                </Link>
                <div>
                    <h1 class="text-2xl font-bold">Create Content</h1>
                    <p class="text-muted-foreground">Add a new content entry (text or image).</p>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Pencil class="h-5 w-5 text-primary" />
                            Content Details
                        </CardTitle>
                        <CardDescription> Fill in the key, value (text), or upload an image. </CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-6">
                        <!-- Key -->
                        <div>
                            <Label for="key">Key</Label>
                            <Input
                                id="key"
                                v-model="keyValue"
                                @blur="keyBlur"
                                @input="clearBackendError('key')"
                                :class="keyError || hasBackendError('key') ? 'border-destructive' : ''"
                                placeholder="Enter content key (e.g. telegram, facebook, logo, etc.)"
                            />
                            <p v-if="keyError || getBackendError('key')" class="mt-1 flex items-center gap-1 text-sm text-destructive">
                                <AlertCircle class="h-3 w-3" />
                                {{ keyError || getBackendError('key') }}
                            </p>
                        </div>

                        <!-- Value (Text) -->
                        <div>
                            <Label for="value">Value (Text)</Label>
                            <textarea
                                id="value"
                                v-model="valueValue"
                                @blur="valueBlur"
                                @input="clearBackendError('value')"
                                class="mt-1 block w-full rounded-md border border-input p-2 text-sm shadow-sm focus:ring-2 focus:ring-primary"
                                rows="3"
                                placeholder="Enter value (e.g. link, description, etc.)"
                            ></textarea>
                            <p v-if="valueError || getBackendError('value')" class="mt-1 flex items-center gap-1 text-sm text-destructive">
                                <AlertCircle class="h-3 w-3" />
                                {{ valueError || getBackendError('value') }}
                            </p>
                        </div>

                        <!-- Value (Image/File) -->
                        <!-- <div>
              <Label class="text-sm font-medium flex items-center gap-2">
                <FileImage class="h-4 w-4" />
                Value (Image, optional)
              </Label>
              <input type="file" accept="image/*" @change="handleFileChange" class="mt-1" />
              <p v-if="valueFileError" class="text-sm text-destructive flex items-center gap-1 mt-1">
                <AlertCircle class="h-3 w-3" /> {{ valueFileError }}
              </p>
              <div v-if="valueFilePreview" class="mt-4">
                <img :src="valueFilePreview" alt="Preview" class="w-32 h-32 rounded object-cover border" />
              </div>
            </div> -->
                    </CardContent>
                </Card>

                <div class="flex justify-end">
                    <Button type="submit" :disabled="isSubmitting" class="gap-2">
                        <Save class="h-4 w-4" />
                        {{ isSubmitting ? 'Saving...' : 'Create Content' }}
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
