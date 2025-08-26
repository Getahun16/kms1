<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, Calendar, Mail, MessageSquare, User } from 'lucide-vue-next';
import { route } from 'ziggy-js';
import { Card, CardContent, CardHeader, CardTitle } from '../../components/ui/card';
import { Separator } from '../../components/ui/separator';
import AppLayout from '../../layouts/AppLayout.vue';
import { type BreadcrumbItem } from '../../types';

interface Contact {
    id: number;
    name: string;
    email: string;
    message: string;
    created_at: string;
    updated_at: string;
}

interface Response<T> {
    data: T;
}

const props = defineProps<{
    contact: Response<Contact>;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'System', href: route('dashboard') },
    { title: 'Contact Us', href: route('contact.index') },
    { title: 'Message Details', href: '#' },
];
</script>

<template>
    <Head title="Contact Message Details" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="container mx-auto max-w-2xl px-4 py-8">
            <!-- Header Section -->
            <div class="mb-8 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Link
                        :href="route('contact.index')"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-md border border-input bg-background text-sm font-medium ring-offset-background transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:outline-none disabled:pointer-events-none disabled:opacity-50"
                    >
                        <ArrowLeft class="h-4 w-4" />
                    </Link>
                    <div>
                        <h1 class="text-3xl font-bold tracking-tight">Message Details</h1>
                        <p class="text-muted-foreground">Contact message information</p>
                    </div>
                </div>
                <!-- <div class="flex items-center gap-2">
          <Link :href="route('contact.edit', { contact: props.contact.data.id })">
            <Button class="gap-2">
              <Edit class="h-4 w-4" />
              Edit
            </Button>
          </Link>
        </div> -->
            </div>

            <!-- Main Content Card -->
            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <User class="h-5 w-5 text-primary" />
                        {{ props.contact.data.name }}
                    </CardTitle>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-sm font-medium text-muted-foreground">
                            <Mail class="h-4 w-4" />
                            Email
                        </div>
                        <span class="font-mono text-sm">{{ props.contact.data.email }}</span>
                    </div>
                    <Separator />
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-sm font-medium text-muted-foreground">
                            <Calendar class="h-4 w-4" />
                            Sent At
                        </div>
                        <span class="font-mono text-sm">{{ props.contact.data.created_at }}</span>
                    </div>
                    <Separator />
                    <div>
                        <div class="mb-2 flex items-center gap-2 text-sm font-medium text-muted-foreground">
                            <MessageSquare class="h-4 w-4" />
                            Message
                        </div>
                        <div class="rounded-md bg-gray-50 p-4 text-sm whitespace-pre-line text-gray-800 dark:bg-gray-900/20 dark:text-gray-200">
                            {{ props.contact.data.message }}
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
