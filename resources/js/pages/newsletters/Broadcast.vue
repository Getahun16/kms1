<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { Send } from 'lucide-vue-next';
import { route } from 'ziggy-js';
import { Button } from '../../components/ui/button';
import AppLayout from '../../layouts/AppLayout.vue';
import { type BreadcrumbItem } from '../../types';

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: route('dashboard') },
    { title: 'Newsletter Management', href: route('admin.newsletters.index') },
    { title: 'Broadcast Message', href: route('admin.newsletters.broadcast.create') },
];

const form = useForm({
    subject: '',
    content: '',
});

const sendBroadcast = () => {
    form.post(route('admin.newsletters.broadcast.send'), {
        onSuccess: () => {
            form.reset();
        },
    });
};
</script>

<template>
    <Head title="Broadcast Newsletter" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <section class="mx-auto max-w-3xl space-y-8 p-6">
            <!-- Header -->
            <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-3xl font-semibold text-gray-900 dark:text-gray-100">Broadcast Message</h1>
                    <p class="mt-1 max-w-md text-gray-600 dark:text-gray-400">Send a broadcast message to all active subscribers.</p>
                </div>
            </header>

            <!-- Broadcast Form -->
            <article class="mx-auto max-w-xl overflow-hidden rounded-lg bg-white shadow-md dark:bg-gray-800">
                <div class="space-y-4 p-4">
                    <section class="mb-4">
                        <h2 class="flex items-center space-x-2 text-base font-medium text-gray-900 dark:text-gray-100">
                            <Send class="h-4 w-4" />
                            <span>Compose Broadcast Message</span>
                        </h2>
                        <p class="mt-1 max-w-md text-sm text-gray-600 dark:text-gray-400">
                            This message will be sent to all active subscribers. Each email will include an unsubscribe link.
                        </p>
                    </section>

                    <form @submit.prevent="sendBroadcast" class="space-y-4">
                        <!-- Subject -->
                        <div>
                            <label for="subject" class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Email Subject </label>
                            <input
                                id="subject"
                                v-model="form.subject"
                                type="text"
                                maxlength="255"
                                placeholder="please enter a subject for your broadcast"
                                class="mt-1 block w-full rounded-md border border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 disabled:opacity-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100"
                                :class="{ 'border-red-500': form.errors.subject }"
                            />
                            <p v-if="form.errors.subject" class="mt-1 text-xs text-red-600">
                                {{ form.errors.subject }}
                            </p>
                        </div>

                        <!-- Content -->
                        <div>
                            <label for="content" class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Email Content </label>
                            <textarea
                                id="content"
                                v-model="form.content"
                                rows="4"
                                placeholder="Write your newsletter content here..."
                                class="mt-1 block w-full resize-none rounded-md border border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100"
                                :class="{ 'border-red-500': form.errors.content }"
                            ></textarea>
                            <p v-if="form.errors.content" class="mt-1 text-xs text-red-600">
                                {{ form.errors.content }}
                            </p>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                Tip: Use line breaks to format your content; they will be preserved in emails.
                            </p>
                        </div>

                        <!-- Info Box -->
                        <div class="space-y-1 rounded-lg bg-blue-50 p-3 text-xs text-blue-900 dark:bg-blue-900/20 dark:text-blue-100">
                            <h3 class="mb-1 font-semibold">What happens when you send:</h3>
                            <ul class="list-inside list-disc space-y-0.5">
                                <li>Email will be sent to all subscribers with "active" status</li>
                                <li>Each email includes an unsubscribe link</li>
                                <li>Unsubscribe requests require admin approval</li>
                                <li>You'll see a confirmation message with delivery statistics</li>
                            </ul>
                        </div>

                        <!-- Buttons -->
                        <div class="flex justify-end space-x-3">
                            <button
                                type="button"
                                @click="form.reset()"
                                :disabled="form.processing"
                                class="rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none disabled:opacity-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
                            >
                                Clear Form
                            </button>
                            <Button
                                type="submit"
                                :disabled="form.processing || !form.subject || !form.content"
                                class="flex items-center space-x-2 px-3 py-1.5 text-sm"
                            >
                                <Send class="h-3 w-3" />
                                <span>{{ form.processing ? 'Sending...' : 'Send Broadcast' }}</span>
                            </Button>
                        </div>
                    </form>
                </div>
            </article>

            <!-- Warning Notice -->
            <aside
                class="mx-auto flex max-w-3xl items-start space-x-3 rounded-lg border border-yellow-200 bg-yellow-50 p-4 dark:border-yellow-800 dark:bg-yellow-900/20"
            >
                <svg class="h-5 w-5 flex-shrink-0 text-yellow-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path
                        fill-rule="evenodd"
                        d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                        clip-rule="evenodd"
                    />
                </svg>
                <div>
                    <h4 class="text-sm font-semibold text-yellow-800 dark:text-yellow-200">Important Notice</h4>
                    <p class="mt-1 text-sm text-yellow-700 dark:text-yellow-300">
                        Once sent, broadcast emails cannot be recalled. Please review your subject and content carefully before sending.
                    </p>
                </div>
            </aside>
        </section>
    </AppLayout>
</template>
