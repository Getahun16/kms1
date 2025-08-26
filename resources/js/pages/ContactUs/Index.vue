<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { Eye, Plus, Trash2 } from 'lucide-vue-next';
import { ref } from 'vue';
import { route } from 'ziggy-js';
import ServerDataTable from '../../components/DataTable/ServerDataTable.vue';
import { CommonColumns, createColumn } from '../../components/DataTable/renderers';
import { Button } from '../../components/ui/button';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '../../components/ui/dialog';
import { useServerDataTable } from '../../composables/useServerDataTable';
import AppLayout from '../../layouts/AppLayout.vue';
import { BreadcrumbItem } from '../../types';
import { ServerPaginatedResponse } from '../../types/datatable';
// import { useToast } from 'primevue/usetoast';
// import { usePage } from '@inertiajs/vue3';

// Define the Contact interface based on your ContactUsResource
interface Contact {
    id: number;
    name: string;
    email: string;
    message: string;
    created_at: string;
    updated_at: string;
}

defineProps<{
    contacts: ServerPaginatedResponse<Contact>;
    error?: string;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'System', href: route('dashboard') },
    { title: 'Contact Us', href: route('contact.index') },
];

const columns = [
    CommonColumns.id(),
    createColumn('name', 'Name', {
        sortable: true,
        searchable: true,
        class: 'font-semibold',
    }),
    createColumn('email', 'Email', {
        sortable: true,
        searchable: true,
        class: 'text-gray-600 dark:text-gray-400',
    }),
    createColumn('message', 'Message', {
        sortable: false,
        searchable: true,
        class: 'text-gray-600 dark:text-gray-400 break-words max-w-xs whitespace-pre-line',
        render: (value) => {
            const msg = value || '';
            return msg.length > 50 ? `${msg.slice(0, 50).replace(/\n/g, ' ')}...` : msg.replace(/\n/g, ' ');
        },
    }),
    createColumn('created_at', 'Created At', {
        sortable: true,
        searchable: false,
        class: 'text-gray-600 dark:text-gray-400',
    }),
];

const { handleSearch, handleSort, handlePageChange, handleFilter, clearFilters, refresh, loading } = useServerDataTable({
    baseRoute: route('contact.index'),
    defaultSort: { field: 'created_at', order: 'desc' },
    defaultPerPage: 10,
    columns: columns.map((col) => ({
        key: col.key,
        sortable: col.sortable,
        searchable: col.searchable,
    })),
});

const deleteDialogOpen = ref(false);
const itemToDelete = ref<Contact | null>(null);
const deleteForm = useForm({});

const showDeleteDialog = (row: Contact) => {
    itemToDelete.value = row;
    deleteDialogOpen.value = true;
};

const confirmDelete = () => {
    if (!itemToDelete.value) return;

    deleteForm.delete(route('contact.destroy', itemToDelete.value.id), {
        onBefore: () => {
            deleteDialogOpen.value = false;
            itemToDelete.value = null;
        },
        onSuccess: () => refresh(),
    });
};

const bulkDeleteDialogOpen = ref(false);
const selectedItems = ref<Contact[]>([]);

const handleBulkAction = ({ action, selectedRows }: { action: string; selectedRows: Contact[] }) => {
    if (action === 'delete') {
        selectedItems.value = selectedRows;
        bulkDeleteDialogOpen.value = true;
    }
};

const confirmBulkDelete = () => {
    const ids = selectedItems.value.map((item) => item.id);

    router.post(
        route('contact.bulk-destroy'),
        {
            ids,
        },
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
        icon: Eye,
        variant: 'outline' as const,
        tooltip: 'View message',
        onClick: (row: Contact) => {
            router.visit(route('contact.show', row.id));
        },
        class: 'text-blue-600 hover:text-blue-700 border-blue-200 hover:border-blue-300',
    },
    {
        icon: Trash2,
        variant: 'destructive' as const,
        tooltip: 'Delete message',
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

// const toast = useToast();
// const page = usePage();

// const showFlashToast = () => {
//   const flash = page.props.flash as { success?: string; error?: string; };
//   if (flash.success) {
//     toast.add({ severity: 'success', summary: 'Success', detail: flash.success, life: 3000 });
//   }
//   if (flash.error) {
//     toast.add({ severity: 'error', summary: 'Error', detail: flash.error, life: 3000 });
//   }
// };

// let removeFinishListener: (() => void) | null = null;

// onMounted(() => {
//   removeFinishListener = router.on('finish', showFlashToast);
// });

// onUnmounted(() => {
//   if (removeFinishListener) removeFinishListener();
// });
</script>

<template>
    <Head title="Contact Us Messages" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-6 p-6">
            <!-- Header -->
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">Contact Us Messages</h1>
                    <p class="text-sm text-gray-600 sm:text-base dark:text-gray-400">View and manage contact messages sent by users.</p>
                </div>
                <div class="flex w-full flex-col items-center space-y-2 space-x-0 sm:w-auto sm:flex-row sm:space-y-0 sm:space-x-3">
                    <Button @click="router.visit(route('contact.create'))" class="flex w-full items-center justify-center space-x-2 sm:w-auto">
                        <Plus class="h-4 w-4" />
                        <span>Add Message</span>
                    </Button>
                </div>
            </div>

            <!-- Data Table -->
            <ServerDataTable
                :data="contacts.data"
                :columns="columns"
                :actions="actions"
                :total-records="contacts.total"
                :loading="loading"
                :current-page="contacts.current_page"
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

            <!-- Single Delete Dialog -->
            <Dialog v-model:open="deleteDialogOpen">
                <DialogContent class="sm:max-w-md">
                    <DialogHeader>
                        <DialogTitle class="flex items-center space-x-2">
                            <Trash2 class="h-5 w-5 text-red-500" />
                            <span>Delete Message</span>
                        </DialogTitle>
                        <DialogDescription> Are you sure you want to delete this message? </DialogDescription>
                    </DialogHeader>
                    <div v-if="itemToDelete" class="space-y-4">
                        <div class="rounded-lg border border-red-200 bg-red-50 p-3 dark:border-red-800 dark:bg-red-900/20">
                            <div class="text-sm text-red-700 dark:text-red-300">
                                <strong>{{ itemToDelete.name }}</strong
                                >'s message will be permanently removed.
                            </div>
                        </div>
                    </div>
                    <DialogFooter class="space-x-2">
                        <Button variant="outline" @click="deleteDialogOpen = false">Cancel</Button>
                        <Button variant="destructive" @click="confirmDelete" :loading="deleteForm.processing">
                            <Trash2 class="mr-2 h-4 w-4" />
                            Delete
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
                            <span>Delete Selected Messages</span>
                        </DialogTitle>
                        <DialogDescription> Are you sure you want to delete {{ selectedItems.length }} selected messages? </DialogDescription>
                    </DialogHeader>
                    <div class="mt-2 max-h-48 overflow-y-auto">
                        <ul class="list-disc pl-5 text-sm text-gray-600 dark:text-gray-400">
                            <li v-for="item in selectedItems" :key="item.id">{{ item.name }} ({{ item.email }})</li>
                        </ul>
                    </div>
                    <DialogFooter class="space-x-2">
                        <Button variant="outline" @click="bulkDeleteDialogOpen = false">Cancel</Button>
                        <Button variant="destructive" @click="confirmBulkDelete" :loading="deleteForm.processing">
                            <Trash2 class="mr-2 h-4 w-4" />
                            Delete All ({{ selectedItems.length }})
                        </Button>
                    </DialogFooter>
                </DialogContent>
            </Dialog>
        </div>
    </AppLayout>
</template>
