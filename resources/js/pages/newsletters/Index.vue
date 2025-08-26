<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Eye, Mail, Plus, Send, Trash2, UserX } from 'lucide-vue-next';
import { ref } from 'vue';
import { route } from 'ziggy-js';
import ServerDataTable from '../../components/DataTable/ServerDataTable.vue';
import { CommonColumns, createColumn, renderStatusBadge } from '../../components/DataTable/renderers';
import { useServerDataTable } from '../../composables/useServerDataTable';
import AppLayout from '../../layouts/AppLayout.vue';
import { type BreadcrumbItem } from '../../types';

const showDetails = ref(false);
const selectedNewsletter = ref<Newsletter | null>(null);

interface ServerPaginatedResponse<T> {
    data: T[];
    total: number;
    current_page: number;
    last_page: number;
    per_page: number;
}

interface Newsletter {
    id: number;
    email: string;
    status: string;
    subscribed_at: string;
    confirmed_at: string | null;
    unsubscribed_at: string | null;
    created_at: string;
    updated_at: string;
}

defineProps<{
    newsletters: ServerPaginatedResponse<Newsletter>;
    statistics: {
        total: number;
        active: number;
        pending: number;
        unsubscribe_requested: number;
        unsubscribed: number;
        recent_subscriptions: number;
    };
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: route('dashboard') },
    { title: 'Newsletter Management', href: route('admin.newsletters.index') },
];

// Table columns configuration
const columns = [
    CommonColumns.id(),
    createColumn('email', 'Email Address', {
        sortable: true,
        searchable: true,
        class: 'font-semibold',
    }),
    createColumn('status', 'Status', {
        sortable: true,
        searchable: false,
        width: '120px',
        render: (value) => {
            const statusMap = {
                active: 'Active',
                pending: 'Pending',
                unsubscribe_requested: 'Unsubscribe Requested',
                unsubscribed: 'Unsubscribed',
            };
            const label = statusMap[value as keyof typeof statusMap] || value;
            return renderStatusBadge(value === 'active', label, label, 'default', 'secondary');
        },
        class: 'text-center',
        headerClass: 'text-center',
    }),
    createColumn('subscribed_at', 'Subscribed At', {
        sortable: true,
        searchable: false,
        width: '160px',
        render: (value) => {
            if (!value) return '-';
            return new Date(value).toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'short',
                day: 'numeric',
            });
        },
        class: 'text-gray-600 dark:text-gray-400',
    }),
    createColumn('confirmed_at', 'Confirmed At', {
        sortable: true,
        searchable: false,
        width: '160px',
        render: (value) => {
            if (!value) return 'Not confirmed';
            return new Date(value).toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'short',
                day: 'numeric',
            });
        },
        class: 'text-gray-600 dark:text-gray-400',
    }),
    CommonColumns.createdAt(),
];

// Setup server data table
const { handleSearch, handleSort, handlePageChange, handleFilter, clearFilters, refresh, loading } = useServerDataTable({
    baseRoute: route('admin.newsletters.index'),
    defaultSort: { field: 'subscribed_at', order: 'desc' },
    defaultPerPage: 10,
    columns: columns.map((col) => ({
        key: col.key,
        sortable: col.sortable,
        searchable: col.searchable,
    })),
});

// Table actions configuration
const actions = [
    {
        icon: Eye,
        variant: 'outline' as const,
        tooltip: 'View newsletter details',
        onClick: (row: Newsletter) => {
            viewNewsletterDetails(row);
        },
        class: 'text-blue-600 hover:text-blue-700 border-blue-200 hover:border-blue-300',
        condition: () => true, // Allow viewing for all statuses
    },
    {
        icon: Mail,
        variant: 'outline' as const,
        tooltip: 'Resend confirmation email',
        onClick: (row: Newsletter) => {
            resendConfirmation(row);
        },
        class: 'text-green-600 hover:text-green-700 border-green-200 hover:border-green-300',
        condition: (row: Newsletter) => row.status === 'pending',
    },
    {
        icon: UserX,
        variant: 'outline' as const,
        tooltip: 'Approve unsubscribe request / Unsubscribe user',
        onClick: (row: Newsletter) => {
            unsubscribeUser(row);
        },
        class: 'text-red-600 hover:text-red-700 border-red-200 hover:border-red-300',
        condition: (row: Newsletter) => row.status === 'active' || row.status === 'unsubscribe_requested',
    },
    {
        icon: Trash2,
        variant: 'outline' as const,
        tooltip: 'Delete newsletter subscription',
        onClick: (row: Newsletter) => {
            deleteNewsletter(row);
        },
        class: 'text-red-600 hover:text-red-700 border-red-200 hover:border-red-300',
        condition: () => true, // Allow deleting for all statuses
    },
];

// Action handlers
const viewNewsletterDetails = (newsletter: Newsletter) => {
    // Create a simple details modal/alert for now
    selectedNewsletter.value = newsletter;
    showDetails.value = true;
};

const resendConfirmation = (newsletter: Newsletter) => {
    if (confirm(`Resend confirmation email to ${newsletter.email}?`)) {
        router.post(
            route('admin.newsletters.resend-confirmation', newsletter.id),
            {},
            {
                onSuccess: () => {
                    refresh();
                },
                onError: (error) => {
                    console.error('Error resending confirmation:', error);
                },
            },
        );
    }
};

const unsubscribeUser = (newsletter: Newsletter) => {
    const isRequest = newsletter.status === 'unsubscribe_requested';
    const actionText = isRequest ? 'approve this unsubscribe request' : 'unsubscribe this user';
    const confirmText = isRequest
        ? `Approve unsubscribe request for ${newsletter.email}? This will change their status to 'unsubscribed' and they will no longer receive newsletters.`
        : `Are you sure you want to unsubscribe ${newsletter.email}? This will change their status to 'unsubscribed'.`;

    if (confirm(confirmText)) {
        router.post(
            route('admin.newsletters.admin-unsubscribe', newsletter.id),
            {},
            {
                onSuccess: () => {
                    refresh();
                },
                onError: (error) => {
                    console.error(`Error ${actionText}:`, error);
                },
            },
        );
    }
};

const deleteNewsletter = (newsletter: Newsletter) => {
    const confirmText = `Are you sure you want to permanently delete the subscription for ${newsletter.email}? This action cannot be undone and will remove all data associated with this subscription.`;

    if (confirm(confirmText)) {
        router.delete(route('admin.newsletters.delete', newsletter.id), {
            onSuccess: () => {
                refresh();
            },
            onError: (error) => {
                console.error('Error deleting newsletter:', error);
            },
        });
    }
};
const closeDetails = () => {
    showDetails.value = false;
    selectedNewsletter.value = null;
};

// Handle clear filters
const handleClearFilters = () => clearFilters();
</script>

<template>
    <Head title="Newsletter Management" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-6 p-6">
            <!-- Statistics Cards (Icon & Number Above, Text Below, Modern Style) -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:grid-cols-3 md:gap-6 lg:grid-cols-5">
                <!-- Active Subscribers -->
                <div class="flex flex-col items-center justify-center rounded-lg bg-white px-2 py-6 shadow-sm dark:bg-gray-800">
                    <div class="mb-2 flex h-12 w-12 items-center justify-center rounded-full bg-green-100 dark:bg-green-900">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" class="h-8 w-8 text-green-500">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <div class="mb-1 text-2xl font-bold text-gray-900 dark:text-gray-100">{{ statistics.active || 0 }}</div>
                    <div class="text-center text-sm font-medium text-gray-500 dark:text-gray-400">Active Subscribers</div>
                </div>
                <!-- Pending Confirmation -->
                <div class="flex flex-col items-center justify-center rounded-lg bg-white px-2 py-6 shadow-sm dark:bg-gray-800">
                    <div class="mb-2 flex h-12 w-12 items-center justify-center rounded-full bg-yellow-100 dark:bg-yellow-900">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" class="h-8 w-8 text-yellow-500">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                            ></path>
                        </svg>
                    </div>
                    <div class="mb-1 text-2xl font-bold text-gray-900 dark:text-gray-100">{{ statistics.pending || 0 }}</div>
                    <div class="text-center text-sm font-medium text-gray-500 dark:text-gray-400">Pending Confirmation</div>
                </div>
                <!-- Unsubscribe Requests -->
                <div class="flex flex-col items-center justify-center rounded-lg bg-white px-2 py-6 shadow-sm dark:bg-gray-800">
                    <div class="mb-2 flex h-12 w-12 items-center justify-center rounded-full bg-orange-100 dark:bg-orange-900">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" class="h-8 w-8 text-orange-500">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"
                            ></path>
                        </svg>
                    </div>
                    <div class="mb-1 text-2xl font-bold text-gray-900 dark:text-gray-100">{{ statistics.unsubscribe_requested || 0 }}</div>
                    <div class="text-center text-sm font-medium text-gray-500 dark:text-gray-400">Unsubscribe Requests</div>
                </div>
                <!-- Unsubscribed -->
                <div class="flex flex-col items-center justify-center rounded-lg bg-white px-2 py-6 shadow-sm dark:bg-gray-800">
                    <div class="mb-2 flex h-12 w-12 items-center justify-center rounded-full bg-red-100 dark:bg-red-900">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" class="h-8 w-8 text-red-500">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </div>
                    <div class="mb-1 text-2xl font-bold text-gray-900 dark:text-gray-100">{{ statistics.unsubscribed || 0 }}</div>
                    <div class="text-center text-sm font-medium text-gray-500 dark:text-gray-400">Unsubscribed</div>
                </div>
                <!-- Total Subscribers -->
                <div class="flex flex-col items-center justify-center rounded-lg bg-white px-2 py-6 shadow-sm dark:bg-gray-800">
                    <div class="mb-2 flex h-12 w-12 items-center justify-center rounded-full bg-blue-100 dark:bg-blue-900">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" class="h-8 w-8 text-blue-500">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                            ></path>
                        </svg>
                    </div>
                    <div class="mb-1 text-2xl font-bold text-gray-900 dark:text-gray-100">{{ statistics.total || 0 }}</div>
                    <div class="text-center text-sm font-medium text-gray-500 dark:text-gray-400">Total Subscribers</div>
                </div>
            </div>

            <!-- Header with Create Button (Responsive) -->
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">Newsletter Subscribers</h1>
                    <p class="text-gray-600 dark:text-gray-400">Manage your newsletter subscribers and their status</p>
                </div>
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:space-x-3">
                    <Link
                        :href="route('admin.newsletters.broadcast.create')"
                        class="inline-flex w-full items-center justify-center rounded-md border border-transparent bg-green-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-green-700 focus:ring-2 focus:ring-green-500 focus:ring-offset-2 focus:outline-none sm:w-auto"
                    >
                        <Send class="mr-2 h-4 w-4" />
                        <span>Send Broadcast</span>
                    </Link>
                    <Link
                        :href="route('newsletter.subscribe')"
                        class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none sm:w-auto dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
                    >
                        <Plus class="mr-2 h-4 w-4" />
                        <span>Submission Form</span>
                    </Link>
                </div>
                <!-- Newsletter Details Modal -->
                <div v-if="showDetails" class="bg-opacity-50 fixed inset-0 z-50 flex items-center justify-center bg-black">
                    <div class="relative mx-2 w-full max-w-md rounded-lg bg-white p-6 shadow-lg sm:mx-0 dark:bg-gray-800">
                        <h2 class="mb-4 text-xl font-semibold text-gray-900 dark:text-gray-100">Subscription Details</h2>

                        <div class="space-y-2 text-gray-700 dark:text-gray-300">
                            <div><strong>Email:</strong> {{ selectedNewsletter?.email }}</div>
                            <div><strong>Status:</strong> {{ selectedNewsletter?.status }}</div>
                            <div>
                                <strong>Subscribed:</strong>
                                {{
                                    new Date(selectedNewsletter?.subscribed_at || '').toLocaleDateString('en-US', {
                                        year: 'numeric',
                                        month: 'short',
                                        day: 'numeric',
                                    })
                                }}
                            </div>
                            <div>
                                <strong>Confirmed:</strong>
                                {{
                                    selectedNewsletter?.confirmed_at
                                        ? new Date(selectedNewsletter.confirmed_at).toLocaleDateString('en-US', {
                                              year: 'numeric',
                                              month: 'short',
                                              day: 'numeric',
                                          })
                                        : 'Not confirmed'
                                }}
                            </div>
                            <div v-if="selectedNewsletter?.unsubscribed_at">
                                <strong>Unsubscribed:</strong>
                                {{
                                    new Date(selectedNewsletter.unsubscribed_at).toLocaleDateString('en-US', {
                                        year: 'numeric',
                                        month: 'short',
                                        day: 'numeric',
                                    })
                                }}
                            </div>
                            <div>
                                <strong>Created:</strong>
                                {{
                                    new Date(selectedNewsletter?.created_at || '').toLocaleDateString('en-US', {
                                        year: 'numeric',
                                        month: 'short',
                                        day: 'numeric',
                                    })
                                }}
                            </div>
                        </div>

                        <button
                            @click="closeDetails"
                            class="absolute top-3 right-3 text-gray-500 hover:text-gray-700 dark:hover:text-gray-300"
                            aria-label="Close details"
                        >
                            ✕
                        </button>
                    </div>
                </div>
            </div>

            <ServerDataTable
                :data="newsletters.data"
                :columns="columns"
                :actions="actions"
                :total-records="newsletters.total"
                :loading="loading"
                :current-page="newsletters.current_page"
                :default-rows-per-page="10"
                searchable
                sortable
                paginator
                filterable
                exportable
                multiple-select
                @search="handleSearch"
                @sort="handleSort"
                @page-change="handlePageChange"
                @filter="handleFilter"
                @clear-filters="handleClearFilters"
                @refresh="refresh"
            />
        </div>
    </AppLayout>
</template>
