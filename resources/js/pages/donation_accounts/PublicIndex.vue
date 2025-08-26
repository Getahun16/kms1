<script setup lang="ts">
import Footer from '@/components/Footer.vue';
import Navbar from '@/components/Navbar.vue';
import type { ServerPaginatedResponse } from '@/types/datatable';

type DonationAccount = {
    id: number;
    account_name: string;
    account_number: string;
    logo: string | null;
    finance_institution_name: string;
    created_at: string | null;
    updated_at: string | null;
};
interface ContentItem {
    id: number;
    key: string;
    value: string;
    type: 'image' | 'text';
    is_image: boolean;
    value_url: string | null;
    created_at: string | null;
}
const props = defineProps<{
    donationAccounts: ServerPaginatedResponse<DonationAccount>;
    contents: ServerPaginatedResponse<ContentItem>;
}>();
</script>
<template>
    <Navbar />
    <section class="mx-auto mt-12 bg-white p-6 sm:p-10">
        <h1 class="mb-6 text-center text-3xl font-bold text-sky-500 sm:text-4xl">Support Our Work</h1>

        <p class="mx-auto mb-10 max-w-2xl text-center text-lg leading-relaxed text-gray-700">
            Your donation helps us advance kidney health awareness, prevention, and care across Ethiopia. Every contribution matters.
        </p>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div v-for="account in props.donationAccounts.data" :key="account.id" class="rounded-xl border border-blue-200 bg-blue-50 p-6 shadow-sm">
                <div class="mb-4 flex items-center gap-3">
                    <img
                        v-if="account.logo"
                        :src="account.logo"
                        :alt="account.finance_institution_name"
                        width="40"
                        height="40"
                        class="object-contain"
                    />
                    <div v-else class="flex h-10 w-10 items-center justify-center rounded-full bg-sky-100">
                        <span class="font-semibold text-sky-600">💳</span>
                    </div>
                    <h2 class="text-xl font-semibold text-sky-500">
                        {{ account.finance_institution_name }}
                    </h2>
                </div>
                <div class="space-y-2">
                    <p class="text-gray-700">
                        🏦 Account Name:
                        <span class="font-semibold text-sky-600">{{ account.account_name }}</span>
                    </p>
                    <p class="text-gray-700">
                        💳 Account Number:
                        <span class="font-semibold text-sky-600">{{ account.account_number }}</span>
                    </p>
                </div>
            </div>
        </div>
    </section>
    <Footer :contents="contents" />
</template>
