<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { Edit, Plus, Trash2 } from 'lucide-vue-next';
import { computed, ref } from 'vue';
import { route } from 'ziggy-js';

import { createColumn } from '../../components/DataTable/renderers';
import ServerDataTable from '../../components/DataTable/ServerDataTable.vue';
import { Button } from '../../components/ui/button';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '../../components/ui/dialog';
import { useServerDataTable } from '../../composables/useServerDataTable';
import AppLayout from '../../layouts/AppLayout.vue';
import { BreadcrumbItem } from '../../types';
import { ServerPaginatedResponse } from '../../types/datatable';

interface Bio {
    id: number;
    name: string;
    bio_text: string | null;
    photo?: string | null;
    quote: string | null;
}

const props = defineProps<{
    bios: ServerPaginatedResponse<Bio>;
}>();

const breadcrumbs: BreadcrumbItem[] = [{ title: 'Bios', href: route('bio.index') }];

const { handleSearch, handleSort, handlePageChange, handleFilter, clearFilters, refresh, loading } = useServerDataTable({
    baseRoute: route('bio.index'),
    defaultSort: { field: 'name', order: 'asc' },
    defaultPerPage: 15,
});

const selectedItems = ref<Bio[]>([]);
const itemToDelete = ref<Bio | null>(null);
const deleteDialogOpen = ref(false);
const bulkDeleteDialogOpen = ref(false);
const selectedItemsForBulkDelete = ref<Bio[]>([]);

const deleteForm = useForm({});

// Columns definition

const columns = computed(() => [
    createColumn('name', 'Name', { sortable: true, searchable: true }),
    createColumn('bio_text', 'Bio', {
        sortable: false,
        searchable: true,
        render: (value: string | null) => {
            if (!value) return 'No bio available';
            return value.length > 30 ? value.slice(0, 30) + '...' : value;
        },
    }),
    createColumn('quote', 'Quote', {
        sortable: false,
        searchable: true,
        render: (value: string | null) => {
            if (!value) return 'No quote available';
            return value.length > 30 ? value.slice(0, 30) + '...' : value;
        },
    }),
]);

const actions = computed(() => [
    {
        label: 'Edit',
        icon: Edit,
        variant: 'outline' as const,
        tooltip: 'Edit bio',
        onClick: (item: Bio) => router.visit(route('bio.edit', item.id)),
        class: 'text-blue-600 hover:text-blue-700 border-blue-200 hover:border-blue-300',
    },
    {
        label: 'Delete',
        icon: Trash2,
        variant: 'destructive' as const,
        tooltip: 'Delete bio',
        onClick: (item: Bio) => deleteItem(item.id),
        class: 'text-red-600 hover:text-red-700',
    },
]);

const bulkActions = computed(() => [
    {
        label: 'Delete Selected',
        action: 'delete',
        icon: Trash2,
        variant: 'destructive' as const,
    },
]);

function deleteItem(id: number) {
    const item = props.bios.data.find((i: { id: number }) => i.id === id);
    if (item) {
        itemToDelete.value = item;
        deleteDialogOpen.value = true;
    }
}

const handleRefresh = () => {
    selectedItems.value = [];
    refresh();
};

const handleClearFilters = () => {
    clearFilters();
    selectedItems.value = [];
};

function confirmDelete() {
    if (!itemToDelete.value) return;
    deleteForm.delete(route('bio.destroy', itemToDelete.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            deleteDialogOpen.value = false;
            itemToDelete.value = null;
            refresh();
        },
    });
}

function confirmBulkDelete() {
    if (selectedItemsForBulkDelete.value.length === 0) return;
    router.post(
        route('bio.bulk-destroy'),
        { ids: selectedItemsForBulkDelete.value.map((i) => i.id) },
        {
            preserveScroll: true,
            onSuccess: () => {
                bulkDeleteDialogOpen.value = false;
                selectedItemsForBulkDelete.value = [];
                refresh();
            },
        },
    );
}

const handleBulkAction = (data: { action: string; selectedRows: Bio[] }) => {
    selectedItemsForBulkDelete.value = data.selectedRows;
    if (data.action === 'delete') {
        bulkDeleteDialogOpen.value = true;
    }
};
</script>

<template>
    <Head title="Bio Management" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-6 p-6">
            <!-- Header -->
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">Bio</h1>
                    <p class="text-gray-600 dark:text-gray-400">Manage organization bios and their details.</p>
                </div>
                <div class="flex w-full flex-col items-stretch gap-2 sm:w-auto sm:flex-row sm:items-center sm:space-x-3">
                    <Button
                        @click="router.visit(route('bio.create'))"
                        class="flex w-full cursor-pointer items-center justify-center space-x-2 sm:w-auto"
                    >
                        <Plus class="h-4 w-4" />
                        <span>Create Bio</span>
                    </Button>
                </div>
            </div>

            <!-- Table -->
            <ServerDataTable
                :data="bios.data"
                :columns="columns"
                :actions="actions"
                :bulk-actions="bulkActions"
                :total-records="bios.meta.total"
                :current-page="bios.meta.current_page"
                :loading="loading"
                :default-rows-per-page="10"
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
                @refresh="handleRefresh"
                @bulk-action="handleBulkAction"
            />
        </div>

        <!-- Single Delete Dialog -->
        <Dialog v-model:open="deleteDialogOpen">
            <DialogContent class="sm:max-w-md">
                <DialogHeader>
                    <DialogTitle class="flex items-center space-x-2">
                        <Trash2 class="h-5 w-5 text-red-500" />
                        <span>Delete Bio</span>
                    </DialogTitle>
                    <DialogDescription> Are you sure you want to delete this bio? This action cannot be undone. </DialogDescription>
                </DialogHeader>
                <div v-if="itemToDelete" class="space-y-4">
                    <div class="rounded-lg border border-red-200 bg-red-50 p-3 dark:border-red-800 dark:bg-red-900/20">
                        <div class="flex items-start space-x-2">
                            <Trash2 class="mt-0.5 h-4 w-4 text-red-600 dark:text-red-400" />
                            <div class="text-sm text-red-700 dark:text-red-300">
                                <strong>{{ itemToDelete.name }}</strong
                                ><br />
                                <span class="text-xs">Quote: {{ itemToDelete.quote || 'N/A' }}</span
                                ><br />
                                <span class="text-xs"
                                    >Bio:
                                    {{
                                        itemToDelete.bio_text && itemToDelete.bio_text.length > 50
                                            ? itemToDelete.bio_text.slice(0, 50) + '...'
                                            : itemToDelete.bio_text || 'N/A'
                                    }}</span
                                >
                            </div>
                        </div>
                    </div>
                </div>
                <DialogFooter class="space-x-2">
                    <Button variant="outline" @click="deleteDialogOpen = false" class="cursor-pointer">Cancel</Button>
                    <Button variant="destructive" @click="confirmDelete" :loading="deleteForm.processing" class="cursor-pointer">
                        <Trash2 class="mr-2 h-4 w-4" />
                        Delete Bio
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>

        <!-- Bulk Delete Dialog -->
        <Dialog v-model:open="bulkDeleteDialogOpen">
            <DialogContent class="sm:max-w-lg">
                <DialogHeader>
                    <DialogTitle class="flex items-center space-x-2">
                        <Trash2 class="h-5 w-5 text-red-500" />
                        <span>Delete Multiple Bios</span>
                    </DialogTitle>
                    <DialogDescription>
                        Are you sure you want to delete {{ selectedItemsForBulkDelete.length }} selected bios? This action cannot be undone.
                    </DialogDescription>
                </DialogHeader>
                <div class="space-y-4">
                    <div class="rounded-lg border border-red-200 bg-red-50 p-3 dark:border-red-800 dark:bg-red-900/20">
                        <div class="flex items-start space-x-2">
                            <Trash2 class="mt-0.5 h-4 w-4 text-red-600 dark:text-red-400" />
                            <div class="text-sm text-red-700 dark:text-red-300">
                                <strong>{{ selectedItemsForBulkDelete.length }} bios</strong> will be permanently deleted.
                            </div>
                        </div>
                    </div>
                    <div class="max-h-32 overflow-y-auto text-sm text-gray-600 dark:text-gray-400">
                        <strong>Bios to be deleted:</strong>
                        <ul class="mt-1 space-y-1">
                            <li v-for="item in selectedItemsForBulkDelete" :key="item.id">• {{ item.name }} (Quote: {{ item.quote || 'N/A' }})</li>
                        </ul>
                    </div>
                </div>
                <DialogFooter class="space-x-2">
                    <Button variant="outline" @click="bulkDeleteDialogOpen = false" class="cursor-pointer">Cancel</Button>
                    <Button variant="destructive" @click="confirmBulkDelete" :loading="deleteForm.processing" class="cursor-pointer">
                        <Trash2 class="mr-2 h-4 w-4" />
                        Delete All ({{ selectedItemsForBulkDelete.length }})
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </AppLayout>
</template>
