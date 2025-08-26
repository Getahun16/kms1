<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Separator } from '@/components/ui/separator';
import { useValidatedForm } from '@/composables/useValidatedForm';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { AlertCircle, FileText, Save } from 'lucide-vue-next';
import { useField } from 'vee-validate';
import { ref } from 'vue';
import { route } from 'ziggy-js';
import { z } from 'zod';

interface DonationAccount {
    id: number;
    account_name: string;
    account_number: string;
    logo?: string | null;
    finance_institution_name: string;
    created_at: string;
    updated_at: string;
}

interface Response<T> {
    data: T;
}

const props = defineProps<{ donationAccount: Response<DonationAccount> }>();

const breadcrumbs = [
    { title: 'Donation Accounts', href: route('donation-accounts.index') },
    { title: 'Edit Donation Account', href: '#' },
];

const donationAccountSchema = z.object({
    account_name: z.string().min(3, 'Account name must be at least 3 characters').max(255),
    account_number: z.string().min(3, 'Account number must be at least 3 characters').max(255),
    logo: z
        .union([
            z
                .string()
                .optional()
                .refine((val) => !val || /^.*\.(jpg|jpeg|png|gif|bmp|webp|svg)$/i.test(val), {
                    message: 'Logo must be a valid image file (jpg, jpeg, png, gif, bmp, webp, svg)',
                }),
            z
                .instanceof(File, { message: 'Logo must be a file' })
                .refine((file) => ['image/jpeg', 'image/png', 'image/gif', 'image/bmp', 'image/webp', 'image/svg+xml'].includes(file.type), {
                    message: 'Only image files are allowed',
                }),
        ])
        .optional(),
    finance_institution_name: z.string().min(3, 'Finance institution name must be at least 3 characters').max(255),
});

type DonationAccountForm = z.infer<typeof donationAccountSchema>;

const initialValues: Partial<DonationAccountForm> = {
    account_name: props.donationAccount.data.account_name,
    account_number: props.donationAccount.data.account_number,
    logo: undefined,
    finance_institution_name: props.donationAccount.data.finance_institution_name,
};

const imageFile = ref<File | null>(null);
const imageInputRef = ref<HTMLInputElement | null>(null);
const imagePreview = ref<string | null>(props.donationAccount.data.logo ?? null);

const validatedForm = useValidatedForm(
    donationAccountSchema,
    initialValues,
    route('donation-accounts.update', { donationAccount: props.donationAccount.data.id }),
);
const { isSubmitting, getBackendError, clearBackendError, hasBackendError, submitForm } = validatedForm;

const { value: accountNameValue, errorMessage: accountNameError, handleBlur: accountNameBlur } = useField<string>('account_name');
const { value: accountNumberValue, errorMessage: accountNumberError, handleBlur: accountNumberBlur } = useField<string>('account_number');
const { value: logoValue, errorMessage: logoError, handleBlur: logoBlur } = useField<File | null>('logo');
const {
    value: financeInstitutionValue,
    errorMessage: financeInstitutionError,
    handleBlur: financeInstitutionBlur,
} = useField<string>('finance_institution_name');

function handleLogoChange(e: Event) {
    const files = (e.target as HTMLInputElement).files;
    if (files && files[0]) {
        const result = donationAccountSchema.shape.logo.safeParse(files[0]);
        if (!result.success) {
            imageFile.value = null;
            logoValue.value = null;
            imagePreview.value = null;
            return;
        }
        imageFile.value = files[0];
        logoValue.value = files[0];
        const reader = new FileReader();
        reader.onload = (ev) => {
            imagePreview.value = ev.target?.result as string;
        };
        reader.readAsDataURL(files[0]);
    } else {
        imageFile.value = null;
        logoValue.value = null;
        imagePreview.value = null;
    }
}

const submit = submitForm(
    () => {},
    (errors: any) => {},
    (data: any) => {
        if (imageFile.value instanceof File) {
            (data as any).logo = imageFile.value;
        } else {
            delete (data as any).logo;
        }
        return data;
    },
);
</script>
<template>
    <Head :title="'Edit Donation Account'" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="container mx-auto max-w-3xl px-4 py-8">
            <div class="relative mb-6">
                <img v-if="imagePreview" :src="imagePreview" alt="Account Logo" class="h-64 w-full rounded-t object-cover" />
                <button
                    type="button"
                    @click="imageInputRef?.click()"
                    class="absolute top-4 right-4 z-10 flex cursor-pointer items-center justify-center rounded-full border-4 border-black bg-white p-2 shadow-xl"
                    style="background-color: rgba(255, 255, 255, 0.98); box-shadow: 0 2px 12px 2px rgba(0, 0, 0, 0.25)"
                >
                    <FileText class="h-5 w-5 text-black" />
                    <span class="sr-only">Edit Logo</span>
                </button>
                <input ref="imageInputRef" id="logo" type="file" accept="image/*" @change="handleLogoChange" class="hidden" />
                <p v-if="logoError || hasBackendError('logo')" class="mt-2 flex items-center gap-1 text-sm text-destructive">
                    <AlertCircle class="h-3 w-3" />
                    {{ logoError || getBackendError('logo') }}
                </p>
            </div>
            <form @submit.prevent="submit" class="space-y-6">
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <FileText class="h-5 w-5 text-primary" />
                            Basic Information
                        </CardTitle>
                        <CardDescription> Update the details of this donation account </CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-6">
                        <div class="space-y-6">
                            <div class="space-y-2">
                                <Label for="account_name">Account Name</Label>
                                <Input
                                    id="account_name"
                                    v-model="accountNameValue"
                                    @blur="accountNameBlur"
                                    @input="clearBackendError('account_name')"
                                    placeholder="Account name"
                                    :class="accountNameError || hasBackendError('account_name') ? 'border-destructive' : ''"
                                />
                                <p
                                    v-if="accountNameError || hasBackendError('account_name')"
                                    class="flex items-center gap-1 text-sm text-destructive"
                                >
                                    <AlertCircle class="h-3 w-3" />
                                    {{ accountNameError || getBackendError('account_name') }}
                                </p>
                            </div>
                            <Separator />
                            <div class="space-y-2">
                                <Label for="account_number">Account Number</Label>
                                <Input
                                    id="account_number"
                                    v-model="accountNumberValue"
                                    @blur="accountNumberBlur"
                                    @input="clearBackendError('account_number')"
                                    placeholder="Account number"
                                    :class="accountNumberError || hasBackendError('account_number') ? 'border-destructive' : ''"
                                />
                                <p
                                    v-if="accountNumberError || hasBackendError('account_number')"
                                    class="flex items-center gap-1 text-sm text-destructive"
                                >
                                    <AlertCircle class="h-3 w-3" />
                                    {{ accountNumberError || getBackendError('account_number') }}
                                </p>
                            </div>
                            <Separator />
                            <div class="space-y-2">
                                <Label for="finance_institution_name">Finance Institution Name</Label>
                                <Input
                                    id="finance_institution_name"
                                    v-model="financeInstitutionValue"
                                    @blur="financeInstitutionBlur"
                                    @input="clearBackendError('finance_institution_name')"
                                    placeholder="Finance institution name"
                                    :class="financeInstitutionError || hasBackendError('finance_institution_name') ? 'border-destructive' : ''"
                                />
                                <p
                                    v-if="financeInstitutionError || hasBackendError('finance_institution_name')"
                                    class="flex items-center gap-1 text-sm text-destructive"
                                >
                                    <AlertCircle class="h-3 w-3" />
                                    {{ financeInstitutionError || getBackendError('finance_institution_name') }}
                                </p>
                            </div>
                        </div>
                    </CardContent>
                </Card>
                <div class="flex items-center justify-between pt-6">
                    <Link :href="route('donation-accounts.index')">
                        <Button variant="outline" type="button"> Cancel </Button>
                    </Link>
                    <Button type="submit" :disabled="isSubmitting" class="gap-2">
                        <Save class="h-4 w-4" />
                        {{ isSubmitting ? 'Updating...' : 'Update Donation Account' }}
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
