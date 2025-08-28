<script setup lang="ts">
import { Head, router, useForm } from "@inertiajs/vue3";
import { ArrowLeft, Star } from "lucide-vue-next";
import { z } from "zod";
import { Button } from "../../components/ui/button";
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from "../../components/ui/card";
import { Input } from "../../components/ui/input";
import { Label } from "../../components/ui/label";
import AppLayout from "../../layouts/AppLayout.vue";
import { route } from "ziggy-js";

const breadcrumbs = [
    { title: "Employees", href: route("employees.index") },
    { title: "Create", href: "" },
];

const form = useForm({
    first_name: "",
    last_name: "",
    position: "",
    department: "",
    email: "",
    phone: "",
    internal_extension: "",
    profile_picture: "",
    date_joined: "",
    linkedin: "",
    facebook: "",
    twitter: "",
    github: "",
    personal_website: "",
    languages: "",
    mentoring_interest: "",
    availability_for_sharing: false,
    password: "",
});

const employeeSchema = z.object({
    first_name: z.string().min(1, "First name is required").max(255),
    last_name: z.string().min(1, "Last name is required").max(255),
    position: z.string().min(1, "Position is required").max(255),
    department: z.string().max(255).optional(),
    email: z.string().email("Invalid email address").max(255),
    phone: z.string().max(255).optional(),
    internal_extension: z.string().max(255).optional(),
    profile_picture: z.string().max(255).optional(),
    date_joined: z.string().optional(),
    linkedin: z.string().max(255).optional(),
    facebook: z.string().max(255).optional(),
    twitter: z.string().max(255).optional(),
    github: z.string().max(255).optional(),
    personal_website: z.string().max(255).optional(),
    languages: z.string().max(255).optional(),
    mentoring_interest: z.string().max(5000).optional(),
    availability_for_sharing: z.boolean(),
    password: z
        .string()
        .min(6, "Password is required and must be at least 6 characters"),
});

const handleSubmit = () => {
    const result = employeeSchema.safeParse(form.data());
    form.errors = {};
    if (!result.success) {
        result.error.issues.forEach((err) => {
            if (err.path[0]) {
                form.errors[err.path[0] as keyof typeof form.errors] =
                    err.message;
            }
        });
        return;
    }
    form.post(route("employees.store"), {
        ...form.data(),
        onSuccess: () => {
            router.visit(route("employees.index"));
        },
    });
};

const handleCancel = () => {
    router.visit(route("employees.index"));
};
</script>

<template>
    <Head title="Create Employee" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto max-w-6xl space-y-6 p-4 sm:p-6 lg:p-8">
            <!-- Header -->
            <div
                class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
            >
                <div
                    class="flex flex-col space-y-2 sm:flex-row sm:items-center sm:space-y-0 sm:space-x-4"
                >
                    <Button
                        variant="outline"
                        size="sm"
                        @click="handleCancel"
                        class="w-fit cursor-pointer"
                    >
                        <ArrowLeft class="mr-2 h-4 w-4" />
                        Back
                    </Button>
                    <div>
                        <h1
                            class="text-2xl font-semibold text-gray-900 sm:text-3xl dark:text-gray-100"
                        >
                            Create Employee
                        </h1>
                        <p
                            class="text-sm text-gray-600 sm:text-base dark:text-gray-400"
                        >
                            Add a new employee to your organization.
                        </p>
                    </div>
                </div>
            </div>

            <form @submit.prevent="handleSubmit" class="space-y-6">
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center space-x-2">
                            <Star class="h-5 w-5" />
                            <span>Employee Information</span>
                        </CardTitle>
                        <CardDescription>
                            Enter the details for the new employee.
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div
                            class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3 lg:gap-6"
                        >
                            <div class="space-y-2">
                                <Label for="first_name">First Name *</Label>
                                <Input
                                    id="first_name"
                                    v-model="form.first_name"
                                    placeholder="First name"
                                    :class="{
                                        'border-red-500':
                                            form.errors.first_name,
                                    }"
                                    class="w-full"
                                />
                                <p
                                    v-if="form.errors.first_name"
                                    class="text-sm text-red-600"
                                >
                                    {{ form.errors.first_name }}
                                </p>
                            </div>
                            <div class="space-y-2">
                                <Label for="last_name">Last Name *</Label>
                                <Input
                                    id="last_name"
                                    v-model="form.last_name"
                                    placeholder="Last name"
                                    :class="{
                                        'border-red-500': form.errors.last_name,
                                    }"
                                    class="w-full"
                                />
                                <p
                                    v-if="form.errors.last_name"
                                    class="text-sm text-red-600"
                                >
                                    {{ form.errors.last_name }}
                                </p>
                            </div>
                            <div class="space-y-2">
                                <Label for="position">Position *</Label>
                                <Input
                                    id="position"
                                    v-model="form.position"
                                    placeholder="Position"
                                    :class="{
                                        'border-red-500': form.errors.position,
                                    }"
                                    class="w-full"
                                />
                                <p
                                    v-if="form.errors.position"
                                    class="text-sm text-red-600"
                                >
                                    {{ form.errors.position }}
                                </p>
                            </div>
                            <div class="space-y-2">
                                <Label for="department">Department</Label>
                                <Input
                                    id="department"
                                    v-model="form.department"
                                    placeholder="Department"
                                    :class="{
                                        'border-red-500':
                                            form.errors.department,
                                    }"
                                    class="w-full"
                                />
                                <p
                                    v-if="form.errors.department"
                                    class="text-sm text-red-600"
                                >
                                    {{ form.errors.department }}
                                </p>
                            </div>
                            <div class="space-y-2">
                                <Label for="email">Email *</Label>
                                <Input
                                    id="email"
                                    v-model="form.email"
                                    placeholder="Email"
                                    :class="{
                                        'border-red-500': form.errors.email,
                                    }"
                                    class="w-full"
                                />
                                <p
                                    v-if="form.errors.email"
                                    class="text-sm text-red-600"
                                >
                                    {{ form.errors.email }}
                                </p>
                            </div>
                            <div class="space-y-2">
                                <Label for="phone">Phone</Label>
                                <Input
                                    id="phone"
                                    v-model="form.phone"
                                    placeholder="Phone"
                                    :class="{
                                        'border-red-500': form.errors.phone,
                                    }"
                                    class="w-full"
                                />
                                <p
                                    v-if="form.errors.phone"
                                    class="text-sm text-red-600"
                                >
                                    {{ form.errors.phone }}
                                </p>
                            </div>
                            <div class="space-y-2">
                                <Label for="internal_extension"
                                    >Internal Extension</Label
                                >
                                <Input
                                    id="internal_extension"
                                    v-model="form.internal_extension"
                                    placeholder="Internal extension"
                                    :class="{
                                        'border-red-500':
                                            form.errors.internal_extension,
                                    }"
                                    class="w-full"
                                />
                                <p
                                    v-if="form.errors.internal_extension"
                                    class="text-sm text-red-600"
                                >
                                    {{ form.errors.internal_extension }}
                                </p>
                            </div>
                            <div class="space-y-2">
                                <Label for="profile_picture"
                                    >Profile Picture URL</Label
                                >
                                <Input
                                    id="profile_picture"
                                    v-model="form.profile_picture"
                                    placeholder="Profile picture URL"
                                    :class="{
                                        'border-red-500':
                                            form.errors.profile_picture,
                                    }"
                                    class="w-full"
                                />
                                <p
                                    v-if="form.errors.profile_picture"
                                    class="text-sm text-red-600"
                                >
                                    {{ form.errors.profile_picture }}
                                </p>
                            </div>
                            <div class="space-y-2">
                                <Label for="date_joined">Date Joined</Label>
                                <Input
                                    id="date_joined"
                                    type="date"
                                    v-model="form.date_joined"
                                    :class="{
                                        'border-red-500':
                                            form.errors.date_joined,
                                    }"
                                    class="w-full"
                                />
                                <p
                                    v-if="form.errors.date_joined"
                                    class="text-sm text-red-600"
                                >
                                    {{ form.errors.date_joined }}
                                </p>
                            </div>
                            <div class="space-y-2">
                                <Label for="linkedin">LinkedIn</Label>
                                <Input
                                    id="linkedin"
                                    v-model="form.linkedin"
                                    placeholder="LinkedIn URL"
                                    :class="{
                                        'border-red-500': form.errors.linkedin,
                                    }"
                                    class="w-full"
                                />
                                <p
                                    v-if="form.errors.linkedin"
                                    class="text-sm text-red-600"
                                >
                                    {{ form.errors.linkedin }}
                                </p>
                            </div>
                            <div class="space-y-2">
                                <Label for="facebook">Facebook</Label>
                                <Input
                                    id="facebook"
                                    v-model="form.facebook"
                                    placeholder="Facebook URL"
                                    :class="{
                                        'border-red-500': form.errors.facebook,
                                    }"
                                    class="w-full"
                                />
                                <p
                                    v-if="form.errors.facebook"
                                    class="text-sm text-red-600"
                                >
                                    {{ form.errors.facebook }}
                                </p>
                            </div>
                            <div class="space-y-2">
                                <Label for="twitter">Twitter</Label>
                                <Input
                                    id="twitter"
                                    v-model="form.twitter"
                                    placeholder="Twitter URL"
                                    :class="{
                                        'border-red-500': form.errors.twitter,
                                    }"
                                    class="w-full"
                                />
                                <p
                                    v-if="form.errors.twitter"
                                    class="text-sm text-red-600"
                                >
                                    {{ form.errors.twitter }}
                                </p>
                            </div>
                            <div class="space-y-2">
                                <Label for="github">GitHub</Label>
                                <Input
                                    id="github"
                                    v-model="form.github"
                                    placeholder="GitHub URL"
                                    :class="{
                                        'border-red-500': form.errors.github,
                                    }"
                                    class="w-full"
                                />
                                <p
                                    v-if="form.errors.github"
                                    class="text-sm text-red-600"
                                >
                                    {{ form.errors.github }}
                                </p>
                            </div>
                            <div class="space-y-2">
                                <Label for="personal_website"
                                    >Personal Website</Label
                                >
                                <Input
                                    id="personal_website"
                                    v-model="form.personal_website"
                                    placeholder="Personal website URL"
                                    :class="{
                                        'border-red-500':
                                            form.errors.personal_website,
                                    }"
                                    class="w-full"
                                />
                                <p
                                    v-if="form.errors.personal_website"
                                    class="text-sm text-red-600"
                                >
                                    {{ form.errors.personal_website }}
                                </p>
                            </div>
                            <div class="space-y-2">
                                <Label for="languages">Languages</Label>
                                <Input
                                    id="languages"
                                    v-model="form.languages"
                                    placeholder="Languages"
                                    :class="{
                                        'border-red-500': form.errors.languages,
                                    }"
                                    class="w-full"
                                />
                                <p
                                    v-if="form.errors.languages"
                                    class="text-sm text-red-600"
                                >
                                    {{ form.errors.languages }}
                                </p>
                            </div>
                            <div class="space-y-2">
                                <Label for="mentoring_interest"
                                    >Mentoring Interest</Label
                                >
                                <Input
                                    id="mentoring_interest"
                                    v-model="form.mentoring_interest"
                                    placeholder="Mentoring interest"
                                    :class="{
                                        'border-red-500':
                                            form.errors.mentoring_interest,
                                    }"
                                    class="w-full"
                                />
                                <p
                                    v-if="form.errors.mentoring_interest"
                                    class="text-sm text-red-600"
                                >
                                    {{ form.errors.mentoring_interest }}
                                </p>
                            </div>
                            <div class="space-y-2">
                                <Label for="availability_for_sharing"
                                    >Available for Sharing</Label
                                >
                                <select
                                    id="availability_for_sharing"
                                    v-model="form.availability_for_sharing"
                                    :class="[
                                        'w-full rounded border',
                                        form.errors.availability_for_sharing
                                            ? 'border-red-500'
                                            : 'border-gray-300',
                                    ]"
                                >
                                    <option :value="true">Yes</option>
                                    <option :value="false">No</option>
                                </select>
                                <p
                                    v-if="form.errors.availability_for_sharing"
                                    class="text-sm text-red-600"
                                >
                                    {{ form.errors.availability_for_sharing }}
                                </p>
                            </div>
                            <div class="space-y-2">
                                <Label for="password">Password *</Label>
                                <Input
                                    id="password"
                                    type="password"
                                    v-model="form.password"
                                    placeholder="Password"
                                    :class="{
                                        'border-red-500': form.errors.password,
                                    }"
                                    class="w-full"
                                />
                                <p
                                    v-if="form.errors.password"
                                    class="text-sm text-red-600"
                                >
                                    {{ form.errors.password }}
                                </p>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Form Actions -->
                <div
                    class="flex flex-col items-center justify-end space-y-3 border-t pt-6 sm:flex-row sm:space-y-0 sm:space-x-4"
                >
                    <Button
                        type="button"
                        variant="outline"
                        @click="handleCancel"
                        class="order-2 w-full cursor-pointer sm:order-1 sm:w-auto"
                    >
                        Cancel
                    </Button>
                    <Button
                        type="submit"
                        :loading="form.processing"
                        class="order-1 w-full cursor-pointer sm:order-2 sm:w-auto"
                    >
                        Create Employee
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
