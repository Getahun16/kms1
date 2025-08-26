<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { Edit, Plus, Trash2 } from 'lucide-vue-next';
// import { useToast } from 'primevue/usetoast';
import { ref } from 'vue';
import { route } from 'ziggy-js';
import ServerDataTable from '../../components/DataTable/ServerDataTable.vue';
import { CommonColumns, createColumn, renderImage } from '../../components/DataTable/renderers';
import { useServerDataTable } from '../../composables/useServerDataTable';
import AppLayout from '../../layouts/AppLayout.vue';

interface ContentItem {
    id: number;
    key: string;
    value?: string;
    value_url?: string;
    is_image?: boolean;
    [key: string]: any;
}

interface ContentsData {
    data: ContentItem[];
    total: number;
    current_page: number;
    [key: string]: any;
}

defineProps<{ contents: ContentsData }>();

const breadcrumbs = [
    { title: 'System', href: route('dashboard') },
    { title: 'Content Management', href: route('content.index') },
];

const columns = [
    CommonColumns.id(),
    createColumn('key', 'Key', {
        sortable: true,
        searchable: true,
        class: 'font-semibold',
    }),
    createColumn('value', 'Value', {
        sortable: false,
        searchable: true,
        render: (value, row) => {
            if (row.is_image && row.value_url) {
                return renderImage(row.value_url, 'image', 40);
            }
            return value?.length > 60 ? value.slice(0, 60) + '...' : (value ?? '-');
        },
        class: 'text-gray-600 dark:text-gray-400',
    }),
    CommonColumns.createdAt(),
];

const { handleSearch, handleSort, handlePageChange, handleFilter, clearFilters, refresh, loading } = useServerDataTable({
    baseRoute: route('content.index'),
    defaultSort: { field: 'key', order: 'asc' },
    defaultPerPage: 10,
    columns: columns.map((col) => ({
        key: col.key,
        sortable: col.sortable,
        searchable: col.searchable,
    })),
});

const deleteDialogOpen = ref(false);
const itemToDelete = ref<ContentItem | null>(null);
const deleteForm = useForm({});

const showDeleteDialog: (row: ContentItem) => void = (row) => {
    itemToDelete.value = row as ContentItem;
    deleteDialogOpen.value = true;
};
interface ConfirmDeleteOptions {
    onBefore: () => void;
    onSuccess: () => void;
}

const confirmDelete: () => void = () => {
    if (!itemToDelete.value) return;
    deleteForm.delete(route('content.destroy', itemToDelete.value!.id), {
        onBefore: (): void => {
            deleteDialogOpen.value = false;
            itemToDelete.value = null;
        },
        onSuccess: (): void => refresh(),
    } as ConfirmDeleteOptions);
};

const bulkDeleteDialogOpen = ref(false);
const selectedItems = ref<ContentItem[]>([]);

const handleBulkAction = ({ action, selectedRows }: { action: string; selectedRows: ContentItem[] }) => {
    if (action === 'delete') {
        selectedItems.value = selectedRows;
        bulkDeleteDialogOpen.value = true;
    }
};

const confirmBulkDelete = () => {
    const ids = selectedItems.value.map((item) => item.id);
    router.post(
        route('content.bulk-destroy'),
        { ids },
        {
            onSuccess: () => {
                bulkDeleteDialogOpen.value = false;
                selectedItems.value = [];
                refresh();
            },
        },
    );
};

const actions = [
    {
        icon: Edit,
        variant: 'outline' as const,
        tooltip: 'Edit content',
        onClick: (row: ContentItem) => router.visit(route('content.edit', row.id)),
        class: 'text-green-600 hover:text-green-700 border-green-200 hover:border-green-300',
    },
    {
        icon: Trash2,
        variant: 'destructive' as const,
        tooltip: 'Delete content',
        onClick: showDeleteDialog,
        class: 'text-red-600 hover:text-red-700',
    },
];

const bulkActions = [
    {
        label: 'Delete Selected',
        action: 'delete',
        icon: Trash2,
        variant: 'destructive' as const,
    },
];
</script>

<template>
    <Head title="Content Management" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-6 p-6">
            <!-- Header -->
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">Content Management</h1>
                    <p class="text-gray-600 dark:text-gray-400">Manage dynamic content like social links, images, and texts.</p>
                </div>
                <div class="flex-shrink-0">
                    <Button @click="router.visit(route('content.create'))" class="flex items-center space-x-2">
                        <Plus class="h-4 w-4" />
                        <span>Add Content</span>
                    </Button>
                </div>
            </div>
            <!-- Delete Dialog -->
            <Dialog v-model:open="deleteDialogOpen">
                <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
                    <DialogContent class="relative z-60 w-full max-w-md rounded-xl bg-white p-6 shadow-xl dark:bg-gray-900">
                        <DialogHeader>
                            <DialogTitle class="flex items-center space-x-2">
                                <Trash2 class="h-5 w-5 text-red-500" />
                                <span>Delete Content</span>
                            </DialogTitle>
                            <DialogDescription> Are you sure you want to delete this content? </DialogDescription>
                        </DialogHeader>
                        <div v-if="itemToDelete" class="mt-4 text-sm text-red-700 dark:text-red-300">
                            <strong>{{ itemToDelete.key }}</strong> will be permanently removed.
                        </div>
                        <DialogFooter class="mt-6 flex justify-end space-x-2">
                            <Button variant="outline" @click="deleteDialogOpen = false">Cancel</Button>
                            <Button variant="destructive" @click="confirmDelete" :loading="deleteForm.processing">
                                <Trash2 class="mr-2 h-4 w-4" />
                                Delete
                            </Button>
                        </DialogFooter>
                    </DialogContent>
                </div>
            </Dialog>

            <!-- Bulk Delete Dialog -->
            <Dialog v-model:open="bulkDeleteDialogOpen">
                <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
                    <DialogContent class="relative z-60 w-full max-w-lg rounded-xl bg-white p-6 shadow-xl dark:bg-gray-900">
                        <DialogHeader>
                            <DialogTitle class="flex items-center space-x-2">
                                <Trash2 class="h-5 w-5 text-red-500" />
                                <span>Delete Selected Contents</span>
                            </DialogTitle>
                            <DialogDescription> Are you sure you want to delete {{ selectedItems.length }} selected contents? </DialogDescription>
                        </DialogHeader>
                        <div class="mt-2 max-h-48 overflow-y-auto text-sm text-gray-600 dark:text-gray-400">
                            <ul class="list-disc pl-5">
                                <li v-for="item in selectedItems" :key="item.id">{{ item.key }}</li>
                            </ul>
                        </div>
                        <DialogFooter class="mt-6 flex justify-end space-x-2">
                            <Button variant="outline" @click="bulkDeleteDialogOpen = false">Cancel</Button>
                            <Button variant="destructive" @click="confirmBulkDelete" :loading="deleteForm.processing">
                                <Trash2 class="mr-2 h-4 w-4" />
                                Delete All ({{ selectedItems.length }})
                            </Button>
                        </DialogFooter>
                    </DialogContent>
                </div>
            </Dialog>

            <!-- Data Table -->
            <ServerDataTable
                :data="contents.data"
                :columns="columns"
                :actions="actions"
                :total-records="contents.total"
                :loading="loading"
                :current-page="contents.current_page"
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
            />
        </div>
    </AppLayout>
</template>
