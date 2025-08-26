<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { toTypedSchema } from '@vee-validate/zod';
import { useField, useForm } from 'vee-validate';
import { computed, watch } from 'vue';
import { route } from 'ziggy-js';
import { object, string, z } from 'zod';

import { ArrowLeft, Fingerprint, MapPin, Save, User, Users } from 'lucide-vue-next';
import { Button } from '../../components/ui/button';
import { Card, CardContent, CardDescription, CardFooter, CardHeader, CardTitle } from '../../components/ui/card';
import { Input } from '../../components/ui/input';
import { Label } from '../../components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '../../components/ui/select';
import AppLayout from '../../layouts/AppLayout.vue';

// Define constants for dropdown options
const ID_TYPES = [
    { value: 'national_id', label: 'National ID' },
    { value: 'passport', label: 'Passport ID' },
    { value: 'driver_license', label: 'Driver License' },
    { value: 'kebele_id', label: 'Kebele ID' },
];

const ADDRESS_TYPES = [
    { value: 'permanent', label: 'Permanent' },
    { value: 'temporary', label: 'Temporary' },
];

const GENDER_OPTIONS = [
    { value: 'male', label: 'Male' },
    { value: 'female', label: 'Female' },
    { value: 'other', label: 'Other' },
];

// Define the Membership interface based on your MembershipResource
interface Membership {
    id: number;
    full_name: string;
    date_of_birth: string;
    email: string;
    phone_number: string;
    gender: string;
    occupation: string;
    id_type: string;
    id_number: string;
    issued_authority: string;
    issued_place: string;
    issued_date: string;
    expiry_date: string;
    address_type: string;
    nationality: string;
    city: string;
    district_or_wereda: string;
    district_or_wereda_number: string;
    father_name: string;
    mother_name: string;
    grandfather_name: string;
}

const props = defineProps<{
    membership: {
        data: Membership;
    };
}>();

// Use a computed property to safely access the nested data
const membershipData = computed(() => props.membership.data ?? props.membership);
const membershipId = computed(() => membershipData.value.id);

const breadcrumbs = [
    { title: 'System', href: route('dashboard') },
    { title: 'Memberships', href: route('membership.index') },
    { title: 'Edit Membership', href: route('membership.edit', { membership: membershipId.value }) },
];

// Zod validation schema
const membershipSchema = toTypedSchema(
    object({
        full_name: string().min(1, 'Full name is required'),
        date_of_birth: string().min(1, 'Date of birth is required'),
        email: string().email('Invalid email address').optional().or(z.literal('')),
        phone_number: string().min(1, 'Phone number is required'),
        gender: z.enum(['male', 'female', 'other'], { message: 'Gender is required' }),
        occupation: string().optional(),
        id_type: string().min(1, 'ID type is required'),
        id_number: string().min(1, 'ID number is required'),
        issued_authority: string().min(1, 'Issuing authority is required'),
        issued_place: string().min(1, 'Issued place is required'),
        issued_date: string().min(1, 'Issued date is required'),
        expiry_date: string().min(1, 'Expiry date is required'),
        address_type: string().min(1, 'Address type is required'),
        nationality: string().min(1, 'Nationality is required'),
        city: string().min(1, 'City is required'),
        district_or_wereda: string().min(1, 'District/Wereda is required'),
        district_or_wereda_number: string().min(1, 'District/Wereda number is required'),
        father_name: string().min(1, "Father's name is required"),
        mother_name: string().min(1, "Mother's name is required"),
        grandfather_name: string().min(1, "Grandfather's name is required"),
    }),
);

const { handleSubmit, errors, isSubmitting, setErrors, setValues } = useForm({
    validationSchema: membershipSchema,
});

// Define fields
const { value: fullName } = useField<string | number | undefined>('full_name');
const { value: dateOfBirth } = useField<string | number | undefined>('date_of_birth');
const { value: email } = useField<string | number | undefined>('email');
const { value: phoneNumber } = useField<string | number | undefined>('phone_number');
const { value: gender } = useField<string | number | undefined>('gender');
const { value: occupation } = useField<string | number | undefined>('occupation');
const { value: idType } = useField<string | number | undefined>('id_type');
const { value: idNumber } = useField<string | number | undefined>('id_number');
const { value: issuedAuthority } = useField<string | number | undefined>('issued_authority');
const { value: issuedPlace } = useField<string | number | undefined>('issued_place');
const { value: issuedDate } = useField<string | number | undefined>('issued_date');
const { value: expiryDate } = useField<string | number | undefined>('expiry_date');
const { value: addressType } = useField<string | number | undefined>('address_type');
const { value: nationality } = useField<string | number | undefined>('nationality');
const { value: city } = useField<string | number | undefined>('city');
const { value: districtOrWereda } = useField<string | number | undefined>('district_or_wereda');
const { value: districtOrWeredaNumber } = useField<string | number | undefined>('district_or_wereda_number');
const { value: fatherName } = useField<string | number | undefined>('father_name');
const { value: motherName } = useField<string | number | undefined>('mother_name');
const { value: grandfatherName } = useField<string | number | undefined>('grandfather_name');

// Watch for prop changes and set form values
watch(
    membershipData,
    (newMembership) => {
        if (newMembership) {
            setValues({
                full_name: newMembership.full_name,
                date_of_birth: newMembership.date_of_birth,
                email: newMembership.email,
                phone_number: newMembership.phone_number,
                gender: (['male', 'female', 'other'].includes(newMembership.gender) ? newMembership.gender : undefined) as
                    | 'male'
                    | 'female'
                    | 'other'
                    | undefined,
                occupation: newMembership.occupation,
                id_type: newMembership.id_type,
                id_number: newMembership.id_number,
                issued_authority: newMembership.issued_authority,
                issued_place: newMembership.issued_place,
                issued_date: newMembership.issued_date,
                expiry_date: newMembership.expiry_date,
                address_type: newMembership.address_type,
                nationality: newMembership.nationality,
                city: newMembership.city,
                district_or_wereda: newMembership.district_or_wereda,
                district_or_wereda_number: newMembership.district_or_wereda_number,
                father_name: newMembership.father_name,
                mother_name: newMembership.mother_name,
                grandfather_name: newMembership.grandfather_name,
            });
        }
    },
    { immediate: true, deep: true },
);

const submit = handleSubmit((values) => {
    router.put(route('membership.update', { membership: membershipId.value }), values, {
        onError: (backendErrors) => {
            setErrors(backendErrors);
        },
        onSuccess: () => {
            router.visit(route('membership.index'));
        },
    });
});
</script>

<template>
    <Head :title="`Edit Membership: ${fullName}`" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="container mx-auto max-w-5xl px-4 py-10">
            <div class="mb-8 flex items-center gap-4">
                <Link :href="route('membership.index')" class="inline-flex h-10 w-10 items-center justify-center rounded-md border hover:bg-accent">
                    <ArrowLeft class="h-4 w-4" />
                </Link>
                <div>
                    <h1 class="text-2xl font-bold">Edit Membership</h1>
                    <p class="text-muted-foreground">Update the details for {{ fullName }}.</p>
                </div>
            </div>

            <form @submit="submit">
                <Card>
                    <CardHeader class="pb-2">
                        <CardTitle>Membership Update Form</CardTitle>
                        <CardDescription>Please review and update the member's information.</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-6">
                        <!-- Personal & Contact Information -->
                        <div>
                            <h3 class="mb-3 flex items-center gap-2 border-b pb-2 text-lg font-medium">
                                <User class="h-5 w-5 text-primary" /> Personal & Contact Information
                            </h3>
                            <div class="grid grid-cols-1 gap-4 pt-2 md:grid-cols-3">
                                <div>
                                    <Label for="full_name">Full Name*</Label>
                                    <Input id="full_name" v-model="fullName" placeholder="Enter full name" />
                                    <p v-if="errors.full_name" class="mt-1 text-sm text-destructive">{{ errors.full_name }}</p>
                                </div>
                                <div>
                                    <Label for="date_of_birth">Date of Birth*</Label>
                                    <Input id="date_of_birth" type="date" v-model="dateOfBirth" />
                                    <p v-if="errors.date_of_birth" class="mt-1 text-sm text-destructive">{{ errors.date_of_birth }}</p>
                                </div>
                                <div>
                                    <Label for="gender">Gender*</Label>
                                    <Select v-model="gender">
                                        <SelectTrigger :class="errors.gender ? 'border-destructive' : ''">
                                            <SelectValue placeholder="Select gender" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem v-for="option in GENDER_OPTIONS" :key="option.value" :value="option.value">
                                                {{ option.label }}
                                            </SelectItem>
                                        </SelectContent>
                                    </Select>
                                    <p v-if="errors.gender" class="mt-1 text-sm text-destructive">{{ errors.gender }}</p>
                                </div>
                                <div>
                                    <Label for="email">Email (Optional)</Label>
                                    <Input id="email" type="email" v-model="email" placeholder="Enter email address" />
                                    <p v-if="errors.email" class="mt-1 text-sm text-destructive">{{ errors.email }}</p>
                                </div>
                                <div>
                                    <Label for="phone_number">Phone Number*</Label>
                                    <Input id="phone_number" v-model="phoneNumber" placeholder="Enter phone number" />
                                    <p v-if="errors.phone_number" class="mt-1 text-sm text-destructive">{{ errors.phone_number }}</p>
                                </div>
                                <div>
                                    <Label for="occupation">Occupation (Optional)</Label>
                                    <Input id="occupation" v-model="occupation" placeholder="Enter occupation" />
                                    <p v-if="errors.occupation" class="mt-1 text-sm text-destructive">{{ errors.occupation }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Identification Details -->
                        <div>
                            <h3 class="mb-3 flex items-center gap-2 border-b pb-2 text-lg font-medium">
                                <Fingerprint class="h-5 w-5 text-primary" /> Identification Details
                            </h3>
                            <div class="grid grid-cols-1 gap-4 pt-2 md:grid-cols-3">
                                <div>
                                    <Label for="id_type">ID Type*</Label>
                                    <Select v-model="idType">
                                        <SelectTrigger :class="errors.id_type ? 'border-destructive' : ''">
                                            <SelectValue placeholder="Select ID type" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem v-for="type in ID_TYPES" :key="type.value" :value="type.value">
                                                {{ type.label }}
                                            </SelectItem>
                                        </SelectContent>
                                    </Select>
                                    <p v-if="errors.id_type" class="mt-1 text-sm text-destructive">{{ errors.id_type }}</p>
                                </div>
                                <div>
                                    <Label for="id_number">ID Number*</Label>
                                    <Input id="id_number" v-model="idNumber" placeholder="Enter ID number" />
                                    <p v-if="errors.id_number" class="mt-1 text-sm text-destructive">{{ errors.id_number }}</p>
                                </div>
                                <div>
                                    <Label for="issued_authority">Issued Authority*</Label>
                                    <Input id="issued_authority" v-model="issuedAuthority" placeholder="Enter issuing authority" />
                                    <p v-if="errors.issued_authority" class="mt-1 text-sm text-destructive">{{ errors.issued_authority }}</p>
                                </div>
                                <div>
                                    <Label for="issued_place">Issued Place*</Label>
                                    <Input id="issued_place" v-model="issuedPlace" placeholder="Enter place of issue" />
                                    <p v-if="errors.issued_place" class="mt-1 text-sm text-destructive">{{ errors.issued_place }}</p>
                                </div>
                                <div>
                                    <Label for="issued_date">Issued Date*</Label>
                                    <Input id="issued_date" type="date" v-model="issuedDate" />
                                    <p v-if="errors.issued_date" class="mt-1 text-sm text-destructive">{{ errors.issued_date }}</p>
                                </div>
                                <div>
                                    <Label for="expiry_date">Expiry Date*</Label>
                                    <Input id="expiry_date" type="date" v-model="expiryDate" />
                                    <p v-if="errors.expiry_date" class="mt-1 text-sm text-destructive">{{ errors.expiry_date }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Address Details -->
                        <div>
                            <h3 class="mb-3 flex items-center gap-2 border-b pb-2 text-lg font-medium">
                                <MapPin class="h-5 w-5 text-primary" /> Address Details
                            </h3>
                            <div class="grid grid-cols-1 gap-4 pt-2 md:grid-cols-3">
                                <div>
                                    <Label for="address_type">Address Type*</Label>
                                    <Select v-model="addressType">
                                        <SelectTrigger :class="errors.address_type ? 'border-destructive' : ''">
                                            <SelectValue placeholder="Select address type" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem v-for="type in ADDRESS_TYPES" :key="type.value" :value="type.value">
                                                {{ type.label }}
                                            </SelectItem>
                                        </SelectContent>
                                    </Select>
                                    <p v-if="errors.address_type" class="mt-1 text-sm text-destructive">{{ errors.address_type }}</p>
                                </div>
                                <div>
                                    <Label for="nationality">Nationality*</Label>
                                    <Input id="nationality" v-model="nationality" placeholder="Enter nationality" />
                                    <p v-if="errors.nationality" class="mt-1 text-sm text-destructive">{{ errors.nationality }}</p>
                                </div>
                                <div>
                                    <Label for="city">City*</Label>
                                    <Input id="city" v-model="city" placeholder="Enter city" />
                                    <p v-if="errors.city" class="mt-1 text-sm text-destructive">{{ errors.city }}</p>
                                </div>
                                <div>
                                    <Label for="district_or_wereda">District / Wereda*</Label>
                                    <Input id="district_or_wereda" v-model="districtOrWereda" placeholder="Enter district or wereda" />
                                    <p v-if="errors.district_or_wereda" class="mt-1 text-sm text-destructive">{{ errors.district_or_wereda }}</p>
                                </div>
                                <div>
                                    <Label for="district_or_wereda_number">District / Wereda Number*</Label>
                                    <Input id="district_or_wereda_number" v-model="districtOrWeredaNumber" placeholder="Enter number" />
                                    <p v-if="errors.district_or_wereda_number" class="mt-1 text-sm text-destructive">
                                        {{ errors.district_or_wereda_number }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Family Information -->
                        <div>
                            <h3 class="mb-3 flex items-center gap-2 border-b pb-2 text-lg font-medium">
                                <Users class="h-5 w-5 text-primary" /> Family Information
                            </h3>
                            <div class="grid grid-cols-1 gap-4 pt-2 md:grid-cols-3">
                                <div>
                                    <Label for="father_name">Father's Name*</Label>
                                    <Input id="father_name" v-model="fatherName" placeholder="Enter father's full name" />
                                    <p v-if="errors.father_name" class="mt-1 text-sm text-destructive">{{ errors.father_name }}</p>
                                </div>
                                <div>
                                    <Label for="mother_name">Mother's Name*</Label>
                                    <Input id="mother_name" v-model="motherName" placeholder="Enter mother's full name" />
                                    <p v-if="errors.mother_name" class="mt-1 text-sm text-destructive">{{ errors.mother_name }}</p>
                                </div>
                                <div>
                                    <Label for="grandfather_name">Grandfather's Name*</Label>
                                    <Input id="grandfather_name" v-model="grandfatherName" placeholder="Enter grandfather's name" />
                                    <p v-if="errors.grandfather_name" class="mt-1 text-sm text-destructive">{{ errors.grandfather_name }}</p>
                                </div>
                            </div>
                        </div>
                    </CardContent>
                    <CardFooter class="flex justify-between border-t pt-6">
                        <p class="text-xs text-muted-foreground">* Required fields</p>
                        <Button type="submit" :disabled="isSubmitting" class="gap-2">
                            <Save class="h-4 w-4" />
                            {{ isSubmitting ? 'Updating...' : 'Update Membership' }}
                        </Button>
                    </CardFooter>
                </Card>
            </form>
        </div>
    </AppLayout>
</template>
