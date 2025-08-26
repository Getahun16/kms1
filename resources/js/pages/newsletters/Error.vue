<template>
    <AppLayout title="Newsletter Error">
        <div class="min-h-screen bg-gray-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
            <div class="sm:mx-auto sm:w-full sm:max-w-md">
                <div class="mx-auto h-12 w-12 text-red-600">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                    Oops! Something went wrong
                </h2>
                <p class="mt-2 text-center text-sm text-gray-600">
                    {{ message }}
                </p>
            </div>

            <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
                <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">
                    <div class="text-center">
                        <template v-if="type === 'confirmation_error'">
                            <p class="text-gray-600 mb-6">
                                The confirmation link may have expired or already been used. If you need to confirm your subscription, please try subscribing again.
                            </p>
                        </template>
                        
                        <template v-else-if="type === 'unsubscribe_error'">
                            <p class="text-gray-600 mb-6">
                                The unsubscribe link may be invalid or you may already be unsubscribed. If you're still receiving emails, please contact us for assistance.
                            </p>
                        </template>
                        
                        <template v-else>
                            <p class="text-gray-600 mb-6">
                                An unexpected error occurred. Please try again or contact us if the problem persists.
                            </p>
                        </template>
                        
                        <div class="space-y-4">
                            <Link
                                :href="route('newsletter.subscribe')"
                                class="w-full flex justify-center py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                            >
                                Try Subscribing Again
                            </Link>
                            
                            <Link
                                :href="route('home')"
                                class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                            >
                                Return to Home
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue'
import { Link } from '@inertiajs/vue3'

defineProps<{
    message: string
    type?: string
}>()
</script>
