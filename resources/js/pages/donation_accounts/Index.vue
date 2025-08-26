<script setup lang="ts">
import ServerDataTable from '@/components/DataTable/ServerDataTable.vue';
import { CommonColumns, createColumn, renderImage } from '@/components/DataTable/renderers';
import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { useServerDataTable } from '@/composables/useServerDataTable';
import AppLayout from '@/layouts/AppLayout.vue';
import { type ServerPaginatedResponse } from '@/types/datatable';
import { Head, router, useForm } from '@inertiajs/vue3';
import { Edit, Plus, Trash2 } from 'lucide-vue-next';
import { ref } from 'vue';
import { route } from 'ziggy-js';

interface DonationAccount {
    id: number;
    account_name: string;
    account_number: string;
    logo?: string | null;
    finance_institution_name: string;
    created_at: string;
    updated_at: string;
}

defineProps<{ donationAccounts: ServerPaginatedResponse<DonationAccount> }>();

const columns = [
    CommonColumns.id(),
    createColumn('account_name', 'Account Name', { sortable: true, searchable: true, class: 'font-semibold' }),
    createColumn('account_number', 'Account Number', { sortable: true, searchable: true, class: 'text-gray-600 dark:text-gray-400' }),
    createColumn('finance_institution_name', 'Finance Institution', { sortable: true, searchable: true, class: 'text-gray-600 dark:text-gray-400' }),
    createColumn('logo', 'Logo', {
        sortable: false,
        searchable: false,
        render: (value) => renderImage(value, 'account logo', 40),
        class: 'text-center',
        headerClass: 'text-center',
    }),
    CommonColumns.createdAt(),
];

const { handleSearch, handleSort, handlePageChange, handleFilter, clearFilters, refresh, loading } = useServerDataTable({
    baseRoute: route('donation-accounts.index'),
    defaultSort: { field: 'account_name', order: 'asc' },
    defaultPerPage: 8,
    columns: columns.map((col) => ({ key: col.key, sortable: col.sortable, searchable: col.searchable })),
});

const deleteDialogOpen = ref(false);
const bulkDeleteDialogOpen = ref(false);
const itemToDelete = ref<DonationAccount | null>(null);
const selectedItemsForBulkDelete = ref<DonationAccount[]>([]);
const deleteForm = useForm({});

const showDeleteDialog = (row: DonationAccount) => {
    itemToDelete.value = row;
    deleteDialogOpen.value = true;
};

const confirmDelete = () => {
    if (!itemToDelete.value) return;
    deleteForm.delete(route('donation-accounts.destroy', itemToDelete.value.id), {
        onBefore: () => {
            deleteDialogOpen.value = false;
            itemToDelete.value = null;
        },
        onSuccess: () => refresh(),
        onError: () => {},
    });
};

const showBulkDeleteDialog = (items: DonationAccount[]) => {
    selectedItemsForBulkDelete.value = items;
    bulkDeleteDialogOpen.value = true;
};

const confirmBulkDelete = () => {
    const ids = selectedItemsForBulkDelete.value.map((item) => item.id);
    router.delete(route('donation-accounts.bulk-destroy'), {
        data: { ids },
        onSuccess: () => {
            refresh();
            bulkDeleteDialogOpen.value = false;
            selectedItemsForBulkDelete.value = [];
        },
        onError: () => {
            bulkDeleteDialogOpen.value = false;
        },
    });
};

const actions = [
    {
        icon: Edit,
        variant: 'outline' as const,
        tooltip: 'Edit donation account',
        onClick: (row: DonationAccount) => {
            router.visit(route('donation-accounts.edit', { donationAccount: row.id }));
        },
        class: 'text-green-600 hover:text-green-700 border-green-200 hover:border-green-300',
    },
    {
        icon: Trash2,
        variant: 'destructive' as const,
        tooltip: 'Delete donation account',
        onClick: showDeleteDialog,
        class: 'text-red-600 hover:text-red-700',
    },
];

const handleBulkAction = (data: { action: string; selectedRows: DonationAccount[] }) => {
    if (data.action === 'delete') {
        showBulkDeleteDialog(data.selectedRows);
    }
};

const handleClearFilters = () => clearFilters();
</script>

<template>
    <Head title="Donation Accounts" />
    <AppLayout>
        <div class="space-y-6 p-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">Donation Accounts</h1>
                    <p class="text-gray-600 dark:text-gray-400">Manage donation accounts for your organization</p>
                </div>
                <div class="flex justify-end">
                    <Button
                        @click="router.visit(route('donation-accounts.create'))"
                        class="flex w-full cursor-pointer items-center space-x-2 sm:w-auto"
                    >
                        <Plus class="h-4 w-4" />
                        <span class="whitespace-nowrap">Create Donation Account</span>
                    </Button>
                </div>
            </div>
            <ServerDataTable
                :data="donationAccounts.data"
                :columns="columns"
                :actions="actions"
                :total-records="donationAccounts.total"
                :loading="loading"
                :current-page="donationAccounts.current_page"
                :default-rows-per-page="8"
                searchable
                sortable
                paginator
                filterable
                exportable
                selection-mode="multiple"
                @search="handleSearch"
                @sort="handleSort"
                @page-change="handlePageChange"
                @filter="handleFilter"
                @clear-filters="handleClearFilters"
                @refresh="refresh"
                @bulk-action="handleBulkAction"
            />
        </div>
        <!-- Single Delete Confirmation Dialog -->
        <Dialog v-model:open="deleteDialogOpen">
            <DialogContent class="sm:max-w-md">
                <DialogHeader>
                    <DialogTitle class="flex items-center space-x-2">
                        <Trash2 class="h-5 w-5 text-red-500" />
                        <span>Delete Donation Account</span>
                    </DialogTitle>
                    <DialogDescription> Are you sure you want to delete this donation account? </DialogDescription>
                </DialogHeader>
                <div v-if="itemToDelete" class="space-y-4">
                    <div class="rounded-lg border border-red-200 bg-red-50 p-3 dark:border-red-800 dark:bg-red-900/20">
                        <div class="flex items-start space-x-2">
                            <Trash2 class="mt-0.5 h-4 w-4 text-red-600 dark:text-red-400" />
                            <div class="text-sm text-red-700 dark:text-red-300">
                                <strong>{{ itemToDelete.account_name }}</strong> will be deleted.
                            </div>
                        </div>
                    </div>
                </div>
                <DialogFooter class="space-x-2">
                    <Button variant="outline" @click="deleteDialogOpen = false">Cancel</Button>
                    <Button variant="destructive" @click="confirmDelete" :loading="deleteForm.processing">
                        <Trash2 class="mr-2 h-4 w-4" />Delete
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
        <!-- Bulk Delete Confirmation Dialog -->
        <Dialog v-model:open="bulkDeleteDialogOpen">
            <DialogContent class="sm:max-w-lg">
                <DialogHeader>
                    <DialogTitle class="flex items-center space-x-2">
                        <Trash2 class="h-5 w-5 text-red-500" />
                        <span>Delete Multiple Donation Accounts</span>
                    </DialogTitle>
                    <DialogDescription> Are you sure you want to delete {{ selectedItemsForBulkDelete.length }} selected items? </DialogDescription>
                </DialogHeader>
                <div class="space-y-4">
                    <div class="rounded-lg border border-red-200 bg-red-50 p-3 dark:border-red-800 dark:bg-red-900/20">
                        <div class="flex items-start space-x-2">
                            <Trash2 class="mt-0.5 h-4 w-4 text-red-600 dark:text-red-400" />
                            <div class="text-sm text-red-700 dark:text-red-300">
                                <strong>{{ selectedItemsForBulkDelete.length }} items</strong> will be deleted.
                            </div>
                        </div>
                    </div>
                    <div class="max-h-32 overflow-y-auto">
                        <div class="text-sm text-gray-600 dark:text-gray-400">
                            <strong>Items to be deleted:</strong>
                            <ul class="mt-1 space-y-1">
                                <li v-for="item in selectedItemsForBulkDelete" :key="item.id" class="text-sm">• {{ item.account_name }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <DialogFooter class="space-x-2">
                    <Button variant="outline" @click="bulkDeleteDialogOpen = false"> Cancel </Button>
                    <Button variant="destructive" @click="confirmBulkDelete" :loading="deleteForm.processing">
                        <Trash2 class="mr-2 h-4 w-4" />
                        Delete All ({{ selectedItemsForBulkDelete.length }})
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </AppLayout>
</template>
