<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { RotateCcw, Undo2 } from 'lucide-vue-next';
import { computed, ref } from 'vue';
import { route } from 'ziggy-js';

import ServerDataTable from '@/components/DataTable/ServerDataTable.vue';
import { createColumn } from '@/components/DataTable/renderers';
import { useServerDataTable } from '@/composables/useServerDataTable';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { type ServerPaginatedResponse } from '@/types/datatable';
import { type Faq } from '@/types/faq';

import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';

defineProps<{
    trashed: ServerPaginatedResponse<Faq>;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: route('dashboard') },
    { title: 'FAQs', href: route('faqs.index') },
    { title: 'Trashed', href: route('faqs.trashed') },
];

// Column definitions
const columns = [
    createColumn('question', 'Question', { sortable: true, searchable: true }),
    createColumn('answer', 'Answer', {
        sortable: false,
        searchable: true,
        render: (value) => (value.length > 100 ? value.slice(0, 100) + '...' : value),
    }),
    createColumn('deleted_at', 'Deleted At', {
        sortable: true,
        searchable: false,
        render: (value) => (value ? new Date(value).toLocaleString() : '-'),
        class: 'text-sm text-gray-500',
        headerClass: 'text-left',
    }),
];

// Table logic
const { handleSearch, handleSort, handlePageChange, handleFilter, clearFilters, refresh, loading } = useServerDataTable({
    baseRoute: route('faqs.trashed'),
    defaultSort: { field: 'deleted_at', order: 'desc' },
    defaultPerPage: 10,
    columns: columns.map((col) => ({
        key: col.key,
        sortable: col.sortable,
        searchable: col.searchable,
    })),
});

// Single Restore
const restoreDialogOpen = ref(false);
const itemToRestore = ref<Faq | null>(null);
const restoreForm = useForm({});

const showRestoreDialog = (row: Faq) => {
    itemToRestore.value = row;
    restoreDialogOpen.value = true;
};

const confirmRestore = () => {
    if (!itemToRestore.value) return;
    restoreForm.post(route('faqs.restore', itemToRestore.value.id), {
        onBefore: () => {
            restoreDialogOpen.value = false;
        },
        onSuccess: () => {
            itemToRestore.value = null;
            refresh();
        },
    });
};

// Bulk Restore
const bulkRestoreDialogOpen = ref(false);
const selectedItemsForBulkRestore = ref<Faq[]>([]);
const bulkRestoreCount = computed(() => selectedItemsForBulkRestore.value.length);

const showBulkRestoreDialog = (items: Faq[]) => {
    selectedItemsForBulkRestore.value = items;
    bulkRestoreDialogOpen.value = true;
};

const confirmBulkRestore = () => {
    const ids = selectedItemsForBulkRestore.value.map((item) => item.id);
    router.post(
        route('faqs.bulk-restore'),
        { ids },
        {
            onSuccess: () => {
                refresh();
                selectedItemsForBulkRestore.value = [];
                bulkRestoreDialogOpen.value = false;
            },
            onError: () => {
                bulkRestoreDialogOpen.value = false;
            },
        },
    );
};

// Actions
const actions = [
    {
        icon: RotateCcw,
        tooltip: 'Restore',
        variant: 'outline' as const,
        onClick: showRestoreDialog,
    },
];

const bulkActions = [
    {
        label: 'Restore Selected',
        action: 'restore',
        variant: 'default' as const,
        icon: Undo2,
    },
];

const handleBulkAction = ({ action, selectedRows }: { action: string; selectedRows: Faq[] }) => {
    if (action === 'restore') {
        showBulkRestoreDialog(selectedRows);
    }
};
</script>

<template>
    <Head title="Trashed FAQs" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-6 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Trashed FAQs</h1>
                    <p class="text-gray-600 dark:text-gray-400">Manage and restore soft-deleted FAQ records</p>
                </div>
                <div class="flex gap-2">
                    <Button @click="router.visit(route('faqs.index'))">← Back to List</Button>
                    <Button v-if="bulkRestoreCount > 0" variant="default" @click="showBulkRestoreDialog(selectedItemsForBulkRestore)">
                        <RotateCcw class="mr-2 h-4 w-4" /> Restore Selected ({{ bulkRestoreCount }})
                    </Button>
                </div>
            </div>

            <ServerDataTable
                :data="trashed.data"
                :columns="columns"
                :actions="actions"
                :total-records="trashed.total"
                :loading="loading"
                :current-page="trashed.current_page"
                :default-rows-per-page="10"
                searchable
                sortable
                paginator
                filterable
                exportable
                selection-mode="multiple"
                :bulk-actions="bulkActions"
                @search="handleSearch"
                @sort="handleSort"
                @page-change="handlePageChange"
                @filter="handleFilter"
                @clear-filters="clearFilters"
                @refresh="refresh"
                @bulk-action="handleBulkAction"
                @select="selectedItemsForBulkRestore = $event"
            />
        </div>

        <!-- Single Restore Dialog -->
        <Dialog v-model:open="restoreDialogOpen">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle class="flex items-center space-x-2">
                        <RotateCcw class="h-5 w-5 text-green-500" />
                        <span>Restore FAQ</span>
                    </DialogTitle>
                    <DialogDescription>Are you sure you want to restore this FAQ?</DialogDescription>
                </DialogHeader>
                <DialogFooter class="space-x-2">
                    <Button variant="outline" @click="restoreDialogOpen = false">Cancel</Button>
                    <Button variant="default" @click="confirmRestore" :loading="restoreForm.processing">
                        <RotateCcw class="mr-2 h-4 w-4" /> Restore
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>

        <!-- Bulk Restore Dialog -->
        <Dialog v-model:open="bulkRestoreDialogOpen">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle class="flex items-center space-x-2">
                        <RotateCcw class="h-5 w-5 text-green-500" />
                        <span>Restore Selected</span>
                    </DialogTitle>
                    <DialogDescription>Restore {{ selectedItemsForBulkRestore.length }} selected FAQs?</DialogDescription>
                </DialogHeader>
                <div class="max-h-32 overflow-y-auto text-sm text-gray-700 dark:text-gray-300">
                    <ul class="list-inside list-disc">
                        <li v-for="item in selectedItemsForBulkRestore" :key="item.id">ID {{ item.id }} - {{ item.question }}</li>
                    </ul>
                </div>
                <DialogFooter class="space-x-2">
                    <Button variant="outline" @click="bulkRestoreDialogOpen = false">Cancel</Button>
                    <Button variant="default" @click="confirmBulkRestore">
                        <RotateCcw class="mr-2 h-4 w-4" /> Restore All ({{ selectedItemsForBulkRestore.length }})
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </AppLayout>
</template>
