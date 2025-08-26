<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import { Upload, ArrowLeft } from 'lucide-vue-next';
import { Button } from '../../components/ui/button';
import { Input } from '../../components/ui/input';
import { Label } from '../../components/ui/label';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '../../components/ui/card';
import InputError from '../../components/InputError.vue';
import AppLayout from '../../layouts/AppLayout.vue';
import { type BreadcrumbItem } from '../../types';
import { ref } from 'vue';

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: route('dashboard') },
    { title: 'Partners', href: route('admin.partners.index') },
    { title: 'Create Partner', href: route('admin.partners.create') },
];

const form = useForm({
    name: '',
    logo: null as File | null,
});

const logoPreview = ref<string | null>(null);
const fileInput = ref<HTMLInputElement | null>(null);

const handleFileSelect = (event: Event) => {
    const target = event.target as HTMLInputElement;
    const file = target.files?.[0];
    
    if (file) {
        form.logo = file;
        
        // Create preview
        const reader = new FileReader();
        reader.onload = (e) => {
            logoPreview.value = e.target?.result as string;
        };
        reader.readAsDataURL(file);
    }
};

const removeLogo = () => {
    form.logo = null;
    logoPreview.value = null;
    if (fileInput.value) {
        fileInput.value.value = '';
    }
};

const submit = () => {
    form.post(route('admin.partners.store'), {
        forceFormData: true,
        onSuccess: () => {
            form.reset();
            logoPreview.value = null;
        },
    });
};
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <Head title="Create Partner" />

        <div class="w-full max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12  min-h-[calc(100vh-4rem)]">
            <div class="mb-6">
                <Button variant="outline" @click="$inertia.visit(route('admin.partners.index'))">
                    <ArrowLeft class="w-4 h-4 mr-2" />
                    Back to Partners
                </Button>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>Create New Partner</CardTitle>
                    <CardDescription>
                        Add a new business partner to your organization
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit" class="space-y-6">
                        <!-- Partner Name -->
                        <div class="space-y-2">
                            <Label for="name">Partner Name *</Label>
                            <Input
                                id="name"
                                v-model="form.name"
                                type="text"
                                placeholder="Enter partner name"
                                required
                            />
                            <InputError :message="form.errors.name" />
                        </div>

                        <!-- Logo Upload -->
                        <div class="space-y-2">
                            <Label for="logo">Partner Logo *</Label>
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6">
                                <!-- Logo Preview -->
                                <div v-if="logoPreview" class="text-center mb-4">
                                    <img
                                        :src="logoPreview"
                                        alt="Logo preview"
                                        class="mx-auto h-24 w-24 object-contain rounded-md border"
                                    />
                                    <Button
                                        type="button"
                                        variant="outline"
                                        size="sm"
                                        class="mt-2"
                                        @click="removeLogo"
                                    >
                                        Remove
                                    </Button>
                                </div>

                                <!-- Upload Area -->
                                <div v-else class="text-center">
                                    <Upload class="mx-auto h-12 w-12 text-gray-400" />
                                    <div class="mt-4">
                                        <Button
                                            type="button"
                                            variant="outline"
                                            @click="fileInput?.click()"
                                        >
                                            Choose Logo
                                        </Button>
                                  
                                    </div>
                                </div>

                                <!-- Hidden File Input -->
                                <input
                                    ref="fileInput"
                                    type="file"
                                    accept="image/*"
                                    class="hidden"
                                    @change="handleFileSelect"
                                />
                            </div>
                            <InputError :message="form.errors.logo" />
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end space-x-4">
                            <Button
                                type="button"
                                variant="outline"
                                @click="$inertia.visit(route('admin.partners.index'))"
                            >
                                Cancel
                            </Button>
                            <Button
                                type="submit"
                                :disabled="form.processing"
                            >
                                {{ form.processing ? 'Creating...' : 'Create Partner' }}
                            </Button>
                        </div>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
