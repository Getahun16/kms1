<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { toTypedSchema } from '@vee-validate/zod';
import { useField, useForm } from 'vee-validate';
import { route } from 'ziggy-js';
import { object, string } from 'zod';

import { ArrowLeft, Save } from 'lucide-vue-next';
import { Button } from '../../components/ui/button';
import { Card, CardContent, CardDescription, CardFooter, CardHeader, CardTitle } from '../../components/ui/card';
import { Input } from '../../components/ui/input';
import { Label } from '../../components/ui/label';
import AppLayout from '../../layouts/AppLayout.vue';

// Zod validation schema based on ContactUsRequest
const contactSchema = toTypedSchema(
    object({
        name: string().min(1, 'Name is required'),
        email: string().email('Please provide a valid email address').min(1, 'Email is required'),
        message: string().min(1, 'Message is required').max(2000, 'Message is too long'),
    }),
);

const { handleSubmit, errors, isSubmitting, setErrors } = useForm({
    validationSchema: contactSchema,
});

const { value: name } = useField<string>('name');
const { value: email } = useField<string>('email');
const { value: message } = useField<string>('message');

const submit = handleSubmit((values) => {
    router.post(route('contact.store'), values, {
        onError: (backendErrors) => {
            setErrors(backendErrors);
        },
        onSuccess: () => {
            router.visit(route('contact.index'));
        },
    });
});
</script>

<template>
    <Head title="Contact Us" />
    <AppLayout>
        <div class="container mx-auto max-w-xl px-4 py-10">
            <div class="mb-8 flex items-center gap-4">
                <Link :href="route('contact.index')" class="inline-flex h-10 w-10 items-center justify-center rounded-md border hover:bg-accent">
                    <ArrowLeft class="h-4 w-4" />
                </Link>
                <div>
                    <h1 class="text-2xl font-bold">Contact Us</h1>
                    <p class="text-muted-foreground">Send us your message or inquiry.</p>
                </div>
            </div>

            <form @submit="submit">
                <Card>
                    <CardHeader class="pb-2">
                        <CardTitle>Contact Form</CardTitle>
                        <CardDescription>Please fill out the form below to send your message.</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-6">
                        <div class="grid grid-cols-1 gap-6 pt-2">
                            <div>
                                <Label for="name">Name*</Label>
                                <Input id="name" v-model="name" placeholder="Enter your name" />
                                <p v-if="errors.name" class="mt-1 text-sm text-destructive">{{ errors.name }}</p>
                            </div>
                            <div>
                                <Label for="email">Email*</Label>
                                <Input id="email" type="email" v-model="email" placeholder="Enter your email address" />
                                <p v-if="errors.email" class="mt-1 text-sm text-destructive">{{ errors.email }}</p>
                            </div>
                            <div>
                                <Label for="message">Message*</Label>
                                <textarea
                                    id="message"
                                    v-model="message"
                                    placeholder="Type your message"
                                    rows="5"
                                    class="block w-full rounded-md border border-input p-2 text-sm shadow-sm focus:ring-2 focus:ring-primary"
                                ></textarea>
                                <p v-if="errors.message" class="mt-1 text-sm text-destructive">{{ errors.message }}</p>
                            </div>
                        </div>
                    </CardContent>
                    <CardFooter class="flex justify-between border-t pt-6">
                        <p class="text-xs text-muted-foreground">* Required fields</p>
                        <Button type="submit" :disabled="isSubmitting" class="gap-2">
                            <Save class="h-4 w-4" />
                            {{ isSubmitting ? 'Sending...' : 'Send Message' }}
                        </Button>
                    </CardFooter>
                </Card>
            </form>
        </div>
    </AppLayout>
</template>
