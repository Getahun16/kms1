<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { ArrowLeft, Building2, Calendar, Edit } from 'lucide-vue-next';
import { computed } from 'vue';
import { route } from 'ziggy-js';
import { Badge } from '../../components/ui/badge';
import { Button } from '../../components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '../../components/ui/card';
import AppLayout from '../../layouts/AppLayout.vue';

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
    } else {
        items.push({ title: 'Partner Details', href: '' });
    }

    return items;
});
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <Head :title="partner.data.name" />

        <div class="mx-auto max-w-4xl">
            <div class="mb-6 flex items-center justify-between">
                <Button variant="outline" @click="$inertia.visit(route('admin.partners.index'))">
                    <ArrowLeft class="mr-2 h-4 w-4" />
                    Back to Partners
                </Button>

                <Button @click="$inertia.visit(route('admin.partners.edit', partner.data.id))">
                    <Edit class="mr-2 h-4 w-4" />
                    Edit Partner
                </Button>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <!-- Partner Information -->
                <div class="lg:col-span-2">
                    <Card>
                        <CardHeader>
                            <div class="flex items-center space-x-4">
                                <div class="flex-shrink-0">
                                    <Building2 class="h-8 w-8 text-blue-600" />
                                </div>
                                <div>
                                    <CardTitle class="text-2xl">{{ partner.data.name }}</CardTitle>
                                    <CardDescription>Partner Details</CardDescription>
                                </div>
                            </div>
                        </CardHeader>
                        <CardContent class="space-y-6">
                            <!-- Basic Information -->
                            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Partner ID</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ partner.data.id }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Partner Name</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ partner.data.name }}</p>
                                </div>
                            </div>

                            <!-- Timestamps -->
                            <div class="border-t pt-6">
                                <h3 class="mb-4 text-lg font-medium text-gray-900">Timeline</h3>
                                <div class="space-y-3">
                                    <div class="flex items-center space-x-3">
                                        <Calendar class="h-4 w-4 text-gray-400" />
                                        <div>
                                            <p class="text-sm text-gray-900">Created</p>
                                            <p class="text-xs text-gray-500">{{ partner.data.created_at_formatted }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-3">
                                        <Calendar class="h-4 w-4 text-gray-400" />
                                        <div>
                                            <p class="text-sm text-gray-900">Last Updated</p>
                                            <p class="text-xs text-gray-500">{{ partner.data.updated_at_formatted }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </CardContent>
                    </Card>
                </div>

                <!-- Logo Section -->
                <div class="lg:col-span-1">
                    <Card>
                        <CardHeader>
                            <CardTitle>Partner Logo</CardTitle>
                            <CardDescription>Company branding and visual identity</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div class="text-center">
                                <div v-if="partner.data.logo" class="mb-4">
                                    <img
                                        :src="partner.data.logo"
                                        :alt="partner.data.name"
                                        class="mx-auto h-32 w-32 rounded-lg border object-contain shadow-sm"
                                    />
                                </div>
                                <div v-else class="mb-4">
                                    <div class="mx-auto flex h-32 w-32 items-center justify-center rounded-lg border bg-gray-100">
                                        <Building2 class="h-12 w-12 text-gray-400" />
                                    </div>
                                </div>

                                <Badge :variant="partner.data.logo ? 'default' : 'secondary'">
                                    {{ partner.data.logo ? 'Logo Available' : 'No Logo' }}
                                </Badge>
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
