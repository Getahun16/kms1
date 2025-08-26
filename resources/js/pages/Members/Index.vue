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
// ...existing code...
interface Member {
    id: number;
    title: string;
    name: string;
    position: string;
    type: string;
    branch: string;
}

const props = defineProps<{
    members: ServerPaginatedResponse<Member>;
}>();

const breadcrumbs: BreadcrumbItem[] = [{ title: 'Members', href: route('members.index') }];

const { handleSearch, handleSort, handlePageChange, handleFilter, clearFilters, refresh, loading } = useServerDataTable({
    baseRoute: route('members.index'),
    defaultSort: { field: 'name', order: 'asc' },
    defaultPerPage: 15,
});

const selectedItems = ref<Member[]>([]);
const itemToDelete = ref<Member | null>(null);
const deleteDialogOpen = ref(false);
const bulkDeleteDialogOpen = ref(false);
const selectedItemsForBulkDelete = ref<Member[]>([]);

const deleteForm = useForm({});

// Columns definition
const columns = computed(() => [
    createColumn('title', 'Title', { sortable: true, searchable: true }),
    createColumn('name', 'Name', { sortable: true, searchable: true }),
    createColumn('position', 'Position', { sortable: true, searchable: true }),
    createColumn('type', 'Type', { sortable: true, searchable: true }),
    createColumn('branch', 'Branch', { sortable: true, searchable: false, class: 'text-center' }),
]);

const actions = computed(() => [
    {
        label: 'Edit',
        icon: Edit,
        variant: 'outline' as const,
        tooltip: 'Edit member',
        onClick: (item: Member) => router.visit(route('members.edit', item.id)),
        class: 'text-blue-600 hover:text-blue-700 border-blue-200 hover:border-blue-300',
    },
    {
        label: 'Delete',
        icon: Trash2,
        variant: 'destructive' as const,
        tooltip: 'Delete member',
        onClick: (item: Member) => deleteItem(item.id),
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
    const item = props.members.data.find((i: { id: number }) => i.id === id);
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
    deleteForm.delete(route('members.destroy', itemToDelete.value.id), {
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
        route('members.bulk-destroy'),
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

const handleBulkAction = (data: { action: string; selectedRows: Member[] }) => {
    selectedItemsForBulkDelete.value = data.selectedRows;
    if (data.action === 'delete') {
        bulkDeleteDialogOpen.value = true;
    }
};
</script>

<template>
    <Head title="Members Management" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-6 p-6">
            <!-- Header -->
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">Members</h1>
                    <p class="text-gray-600 dark:text-gray-400">Manage organization members and their details.</p>
                </div>
                <div class="flex items-center space-x-3 self-start sm:self-auto">
                    <Button @click="router.visit(route('members.create'))" class="flex cursor-pointer items-center space-x-2">
                        <Plus class="h-4 w-4" />
                        <span>Create Member</span>
                    </Button>
                </div>
            </div>

            <!-- Table -->
            <ServerDataTable
                :data="members.data"
                :columns="columns"
                :actions="actions"
                :bulk-actions="bulkActions"
                :total-records="members.meta.total"
                :current-page="members.meta.current_page"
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
                        <span>Delete Member</span>
                    </DialogTitle>
                    <DialogDescription> Are you sure you want to delete this member? This action cannot be undone. </DialogDescription>
                </DialogHeader>
                <div v-if="itemToDelete" class="space-y-4">
                    <div class="rounded-lg border border-red-200 bg-red-50 p-3 dark:border-red-800 dark:bg-red-900/20">
                        <div class="flex items-start space-x-2">
                            <Trash2 class="mt-0.5 h-4 w-4 text-red-600 dark:text-red-400" />
                            <div class="text-sm text-red-700 dark:text-red-300">
                                <strong>{{ itemToDelete.name }}</strong
                                ><br />
                                <span class="text-xs">{{ itemToDelete.position }}</span
                                ><br />
                                <span class="text-xs">{{ itemToDelete.type }}</span
                                ><br />
                                <span class="text-xs">Branch: {{ itemToDelete.branch }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <DialogFooter class="space-x-2">
                    <Button variant="outline" @click="deleteDialogOpen = false" class="cursor-pointer">Cancel</Button>
                    <Button variant="destructive" @click="confirmDelete" :loading="deleteForm.processing" class="cursor-pointer">
                        <Trash2 class="mr-2 h-4 w-4" />
                        Delete Member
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
                        <span>Delete Multiple Members</span>
                    </DialogTitle>
                    <DialogDescription>
                        Are you sure you want to delete {{ selectedItemsForBulkDelete.length }} selected members? This action cannot be undone.
                    </DialogDescription>
                </DialogHeader>
                <div class="space-y-4">
                    <div class="rounded-lg border border-red-200 bg-red-50 p-3 dark:border-red-800 dark:bg-red-900/20">
                        <div class="flex items-start space-x-2">
                            <Trash2 class="mt-0.5 h-4 w-4 text-red-600 dark:text-red-400" />
                            <div class="text-sm text-red-700 dark:text-red-300">
                                <strong>{{ selectedItemsForBulkDelete.length }} members</strong> will be permanently deleted.
                            </div>
                        </div>
                    </div>
                    <div class="max-h-32 overflow-y-auto text-sm text-gray-600 dark:text-gray-400">
                        <strong>Members to be deleted:</strong>
                        <ul class="mt-1 space-y-1">
                            <li v-for="item in selectedItemsForBulkDelete" :key="item.id">
                                • {{ item.name }} ({{ item.position }}, {{ item.type }})
                            </li>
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
