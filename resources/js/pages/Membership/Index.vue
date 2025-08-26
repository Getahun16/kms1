<script setup lang="ts">
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import { Edit, Eye, Plus, Trash2 } from 'lucide-vue-next';
import { useToast } from 'primevue/usetoast';
import { onMounted, onUnmounted, ref } from 'vue';
import { route } from 'ziggy-js';
import ServerDataTable from '../../components/DataTable/ServerDataTable.vue';
import { CommonColumns, createColumn } from '../../components/DataTable/renderers';
import { Button } from '../../components/ui/button';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '../../components/ui/dialog';
import { useServerDataTable } from '../../composables/useServerDataTable';
import AppLayout from '../../layouts/AppLayout.vue';
import { BreadcrumbItem } from '../../types';
import { ServerPaginatedResponse } from '../../types/datatable';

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
    created_at: string;
    updated_at: string;
}

defineProps<{
    memberships: ServerPaginatedResponse<Membership>;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'System', href: route('dashboard') },
    { title: 'Memberships', href: route('membership.index') },
];

const columns = [
    CommonColumns.id(),
    createColumn('full_name', 'Full Name', {
        sortable: true,
        searchable: true,
        class: 'font-semibold',
    }),
    createColumn('email', 'Email', {
        sortable: true,
        searchable: true,
        class: 'text-gray-600 dark:text-gray-400',
    }),
    createColumn('phone_number', 'Phone', {
        sortable: false,
        searchable: true,
        class: 'text-gray-600 dark:text-gray-400',
    }),
    createColumn('gender', 'Gender', {
        sortable: true,
        searchable: false,
        class: 'text-gray-600 dark:text-gray-400',
    }),
    createColumn('date_of_birth', 'DoB', {
        sortable: true,
        searchable: false,
        class: 'text-gray-600 dark:text-gray-400',
    }),
    createColumn('occupation', 'Occupation', {
        sortable: true,
        searchable: true,
        class: 'text-gray-600 dark:text-gray-400',
    }),
    createColumn('id_type', 'ID Type', {
        sortable: true,
        searchable: false,
        class: 'text-gray-600 dark:text-gray-400',
    }),
    createColumn('id_number', 'ID Number', {
        sortable: false,
        searchable: true,
        class: 'text-gray-600 dark:text-gray-400',
    }),
    createColumn('nationality', 'Nationality', {
        sortable: true,
        searchable: true,
        class: 'text-gray-600 dark:text-gray-400',
    }),
    createColumn('city', 'City', {
        sortable: true,
        searchable: true,
        class: 'text-gray-600 dark:text-gray-400',
    }),
    CommonColumns.createdAt(),
];

const { handleSearch, handleSort, handlePageChange, handleFilter, clearFilters, refresh, loading } = useServerDataTable({
    baseRoute: route('membership.index'),
    defaultSort: { field: 'full_name', order: 'asc' },
    defaultPerPage: 10,
    columns: columns.map((col) => ({
        key: col.key,
        sortable: col.sortable,
        searchable: col.searchable,
    })),
});

const deleteDialogOpen = ref(false);
const itemToDelete = ref<Membership | null>(null);
const deleteForm = useForm({});

const showDeleteDialog = (row: Membership) => {
    itemToDelete.value = row;
    deleteDialogOpen.value = true;
};

const confirmDelete = () => {
    if (!itemToDelete.value) return;

    deleteForm.delete(route('membership.destroy', itemToDelete.value.id), {
        onBefore: () => {
            deleteDialogOpen.value = false;
            itemToDelete.value = null;
        },
        onSuccess: () => refresh(),
    });
};

const bulkDeleteDialogOpen = ref(false);
const selectedItems = ref<Membership[]>([]);

const handleBulkAction = ({ action, selectedRows }: { action: string; selectedRows: Membership[] }) => {
    if (action === 'delete') {
        selectedItems.value = selectedRows;
        bulkDeleteDialogOpen.value = true;
    }
};

const confirmBulkDelete = () => {
    const ids = selectedItems.value.map((item) => item.id);

    router.post(
        route('membership.bulk-destroy'),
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
        tooltip: 'View membership',
        onClick: (row: Membership) => {
            router.visit(route('membership.show', row.id));
        },
        class: 'text-blue-600 hover:text-blue-700 border-blue-200 hover:border-blue-300',
    },
    {
        icon: Edit,
        variant: 'outline' as const,
        tooltip: 'Edit membership',
        onClick: (row: Membership) => {
            router.visit(route('membership.edit', row.id));
        },
        class: 'text-green-600 hover:text-green-700 border-green-200 hover:border-green-300',
    },
    {
        icon: Trash2,
        variant: 'destructive' as const,
        tooltip: 'Delete membership',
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

const toast = useToast();
const page = usePage();

const showFlashToast = () => {
    const flash = page.props.flash as { success?: string; error?: string };
    if (flash.success) {
        toast.add({ severity: 'success', summary: 'Success', detail: flash.success, life: 3000 });
    }
    if (flash.error) {
        toast.add({ severity: 'error', summary: 'Error', detail: flash.error, life: 3000 });
    }
};

let removeFinishListener: (() => void) | null = null;

onMounted(() => {
    removeFinishListener = router.on('finish', showFlashToast);
});

onUnmounted(() => {
    if (removeFinishListener) removeFinishListener();
});
</script>

<template>
    <Head title="Memberships" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-6 p-6">
            <!-- Header -->
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">Memberships</h1>
                    <p class="text-sm text-gray-600 sm:text-base dark:text-gray-400">Manage all registered members.</p>
                </div>
                <div class="flex w-full items-center space-x-2 sm:w-auto sm:space-x-3">
                    <Button @click="router.visit(route('membership.create'))" class="flex w-full items-center justify-center space-x-2 sm:w-auto">
                        <Plus class="h-4 w-4" />
                        <span class="xs:inline hidden">Add Membership</span>
                        <span class="xs:hidden inline">Add</span>
                    </Button>
                </div>
            </div>

            <!-- Data Table -->
            <ServerDataTable
                :data="memberships.data"
                :columns="columns"
                :actions="actions"
                :total-records="memberships.total"
                :loading="loading"
                :current-page="memberships.current_page"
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
                            <span>Delete Membership</span>
                        </DialogTitle>
                        <DialogDescription> Are you sure you want to delete this membership? </DialogDescription>
                    </DialogHeader>
                    <div v-if="itemToDelete" class="space-y-4">
                        <div class="rounded-lg border border-red-200 bg-red-50 p-3 dark:border-red-800 dark:bg-red-900/20">
                            <div class="text-sm text-red-700 dark:text-red-300">
                                <strong>{{ itemToDelete.full_name }}</strong> will be permanently removed.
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
                            <span>Delete Selected Memberships</span>
                        </DialogTitle>
                        <DialogDescription> Are you sure you want to delete {{ selectedItems.length }} selected memberships? </DialogDescription>
                    </DialogHeader>
                    <div class="mt-2 max-h-48 overflow-y-auto">
                        <ul class="list-disc pl-5 text-sm text-gray-600 dark:text-gray-400">
                            <li v-for="item in selectedItems" :key="item.id">{{ item.full_name }}</li>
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
