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
import { ref, onMounted, computed } from 'vue';

interface Partner {
    id: number;
    name: string;
    logo: string | null;
    logo_path: string | null;
    created_at: string;
    updated_at: string;
    created_at_formatted: string;
    updated_at_formatted: string;
}

const props = defineProps<{
    partner: {
        data: Partner;
    };
}>();

const breadcrumbs = computed(() => {
    const items = [
        { title: 'Dashboard', href: route('dashboard') },
        { title: 'Partners', href: route('admin.partners.index') },
    ];

    if (props.partner?.data?.id) {
        items.push({ title: props.partner.data.name, href: route('admin.partners.show', props.partner.data.id) });
        items.push({ title: 'Edit', href: route('admin.partners.edit', props.partner.data.id) });
    } else {
        items.push({ title: 'Edit Partner', href: '' });
    }

    return items;
});

const form = useForm({
    name: props.partner?.data?.name || '',
    logo: null as File | null,
});

const logoPreview = ref<string | null>(null);
const fileInput = ref<HTMLInputElement | null>(null);

onMounted(() => {
    if (props.partner?.data?.logo) {
        logoPreview.value = props.partner.data.logo;
    }
});

const handleFileSelect = (event: Event) => {
    const target = event.target as HTMLInputElement;
    const file = target.files?.[0];

    if (file) {
        console.log('Selected file:', file); // ✅ Debug
        form.logo = file;

        const reader = new FileReader();
        reader.onload = (e) => {
            logoPreview.value = e.target?.result as string;
        };
        reader.readAsDataURL(file);
    } else {
        console.log('No file selected');
    }
};

const removeLogo = () => {
    form.logo = null;
    logoPreview.value = null;

    if (fileInput.value) {
        fileInput.value.value = ''; // Clear input value
    }
};

const submit = () => {

    if (props.partner?.data?.id) {
        form.post(route('admin.partners.update', props.partner.data.id), {
            forceFormData: true,
            preserveScroll: true,
        });
    }
};
</script>


<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <Head :title="`Edit ${partner.data.name}`" />

        <div class="w-full max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12  min-h-[calc(100vh-4rem)]">
            <div class="mb-6">
                <Button variant="outline" @click="$inertia.visit(route('admin.partners.index'))">
                    <ArrowLeft class="w-4 h-4 mr-2" />
                    Back to Partners
                </Button>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>Edit Partner</CardTitle>
                    <CardDescription>
                        Update {{ partner.data.name }}'s information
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
                            <Label for="logo">Partner Logo</Label>
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6">
                                <!-- Logo Preview -->
                                <div v-if="logoPreview" class="text-center mb-4">
                                    <img
                                        :src="logoPreview"
                                        alt="Logo preview"
                                        class="mx-auto h-24 w-24 object-contain rounded-md border"
                                    />
                                    <div class="mt-2 space-x-2">
                                        <Button
                                            type="button"
                                            variant="outline"
                                            size="sm"
                                            @click="fileInput?.click()"
                                        >
                                            Change
                                        </Button>
                                        <Button
                                            type="button"
                                            variant="outline"
                                            size="sm"
                                            @click="removeLogo"
                                        >
                                            Remove
                                        </Button>
                                    </div>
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
                                        <p class="mt-2 text-sm text-gray-500">
                                            PNG, JPG, GIF, SVG up to 2MB
                                        </p>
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
                                {{ form.processing ? 'Updating...' : 'Update Partner' }}
                            </Button>
                        </div>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
