<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { Edit, Eye, Plus, Trash2 } from 'lucide-vue-next';
import { computed, ref } from 'vue';
import { route } from 'ziggy-js';

import ServerDataTable from '../../components/DataTable/ServerDataTable.vue';
import { createColumn } from '../../components/DataTable/renderers';
import { Button } from '../../components/ui/button';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '../../components/ui/dialog';
import { Input } from '../../components/ui/input';
import { useServerDataTable } from '../../composables/useServerDataTable';
import AppLayout from '../../layouts/AppLayout.vue';

import type { ServerPaginatedResponse } from '@/types/datatable';
import type { Faq } from '../../types';

defineProps<{
    faqs: ServerPaginatedResponse<Faq>;
    filters: Record<string, any>;
}>();
const columns = [
    createColumn('question', 'Question', {
        sortable: true,
        searchable: true,
        render: (value, row) => {
            const text = (row?.question || value || '').replace(/\s+/g, ' ').trim();
            const max = 50;
            return text.length > max ? text.slice(0, max) + '…' : text;
        },
    }),
    createColumn('answer', 'Answer', {
        sortable: false,
        searchable: true,
        render: (value, row) => {
            const text = (row?.answer || value || '').replace(/\s+/g, ' ').trim();
            const max = 50;
            return text.length > max ? text.slice(0, max) + '…' : text;
        },
    }),
];

const { handleSearch, handleSort, handlePageChange, handleFilter, clearFilters, refresh, loading } = useServerDataTable({
    baseRoute: route('faqs.index'),
    defaultSort: { field: 'created_at', order: 'desc' },
    defaultPerPage: 10,
    columns: columns.map((col) => ({
        key: col.key,
        sortable: col.sortable,
        searchable: col.searchable,
    })),
});

const createEditDialogOpen = ref(false);
const isEditing = ref(false);
const selectedToEdit = ref<Faq | null>(null);

const form = useForm({
    id: null as number | null,
    question: '',
    answer: '',
});

const openCreateDialog = () => {
    isEditing.value = false;
    form.reset();
    createEditDialogOpen.value = true;
};

const openEditDialog = (row: Faq) => {
    isEditing.value = true;
    selectedToEdit.value = row;
    form.id = row.id;
    form.question = row.question;
    form.answer = row.answer;
    createEditDialogOpen.value = true;
};

const submitForm = () => {
    const url = isEditing.value && form.id ? route('faqs.update', form.id) : route('faqs.store');

    if (!form.post || !form.put) {
        console.error('form.post or form.put is undefined', form);
        return;
    }

    if (isEditing.value) {
        form.put(url, {
            onSuccess: () => {
                createEditDialogOpen.value = false;
                form.reset();
                refresh();
            },
        });
    } else {
        form.post(url, {
            onSuccess: () => {
                createEditDialogOpen.value = false;
                form.reset();
                refresh();
            },
        });
    }
};

const deleteDialogOpen = ref(false);
const itemToDelete = ref<Faq | null>(null);
const deleteForm = useForm({});

const showDeleteDialog = (row: Faq) => {
    itemToDelete.value = row;
    deleteDialogOpen.value = true;
};

const confirmDelete = () => {
    if (!itemToDelete.value) return;
    deleteForm.delete(route('faqs.destroy', itemToDelete.value.id), {
        onSuccess: () => {
            deleteDialogOpen.value = false;
            refresh();
        },
    });
};

const selectedItemsForBulkDelete = ref<Faq[]>([]);
const selectedCount = computed(() => selectedItemsForBulkDelete.value.length);
const bulkDeleteDialogOpen = ref(false);

const showBulkDeleteDialog = (items: Faq[]) => {
    selectedItemsForBulkDelete.value = items;
    bulkDeleteDialogOpen.value = true;
};

const confirmBulkDelete = () => {
    const ids = selectedItemsForBulkDelete.value.map((i) => i.id);

    router.delete(route('faqs.bulk-delete'), {
        data: { ids },
        onSuccess: () => {
            bulkDeleteDialogOpen.value = false;
            refresh();
        },
        onError: () => {},
    });
};

const handleBulkAction = ({ action, selectedRows }: { action: string; selectedRows: Faq[] }) => {
    if (action === 'delete') showBulkDeleteDialog(selectedRows);
};

const actions: {
    icon: any;
    tooltip: string;
    onClick: (row: Faq) => void;
    variant?: 'outline' | 'destructive' | 'link' | 'default' | 'secondary' | 'ghost';
}[] = [
    {
        icon: Eye,
        tooltip: 'View FAQ',
        onClick: (row: Faq) => router.visit(route('faqs.show', row.id)),
    },
    {
        icon: Edit,
        variant: 'outline',
        tooltip: 'Edit FAQ',
        onClick: openEditDialog,
    },
    {
        icon: Trash2,
        variant: 'destructive',
        tooltip: 'Delete FAQ',
        onClick: showDeleteDialog,
    },
];

const bulkActions = [
    {
        label: 'Delete Selected',
        action: 'delete',
        variant: 'destructive' as const,
        icon: Trash2,
    },
];
</script>

<template>
    <Head title="FAQs" />
    <AppLayout>
        <div class="space-y-6 p-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold">FAQs</h1>
                    <p class="text-sm text-gray-500">Manage your Frequently Asked Questions</p>
                </div>
                <div class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row sm:gap-2">
                    <Button
                        variant="outline"
                        class="flex w-full items-center justify-center sm:w-auto"
                        @click="$inertia.visit(route('faqs.trashed'))"
                    >
                        <Trash2 class="mr-1 h-4 w-4" />
                        <span class="xs:inline hidden">View Trash</span>
                    </Button>
                    <Button class="flex w-full items-center justify-center sm:w-auto" @click="openCreateDialog">
                        <Plus class="mr-1 h-4 w-4" />
                        <span class="xs:inline hidden">Add FAQ</span>
                    </Button>
                </div>
            </div>

            <ServerDataTable
                :data="faqs.data"
                :columns="columns"
                :actions="actions"
                :total-records="faqs.total"
                :loading="loading"
                :current-page="faqs.current_page"
                selection-mode="multiple"
                :bulk-actions="bulkActions"
                @search="handleSearch"
                @sort="handleSort"
                @page-change="handlePageChange"
                @filter="handleFilter"
                @clear-filters="clearFilters"
                @refresh="refresh"
                @bulk-action="handleBulkAction"
                @select="selectedItemsForBulkDelete = $event"
            />
        </div>

        <!-- Create/Edit Dialog -->
        <Dialog v-model:open="createEditDialogOpen">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>{{ isEditing ? 'Edit FAQ' : 'Create FAQ' }}</DialogTitle>
                    <DialogDescription>Fill in the FAQ details below.</DialogDescription>
                </DialogHeader>

                <div class="mt-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium">Question</label>
                        <Input v-model="form.question" />
                        <div v-if="form.errors.question" class="mt-1 text-sm text-red-500">
                            {{ form.errors.question }}
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Answer</label>
                        <Input v-model="form.answer" />
                        <div v-if="form.errors.answer" class="mt-1 text-sm text-red-500">
                            {{ form.errors.answer }}
                        </div>
                    </div>
                </div>

                <DialogFooter class="mt-6">
                    <Button variant="outline" @click="createEditDialogOpen = false">Cancel</Button>
                    <Button :disabled="form.processing" @click="submitForm">
                        {{ isEditing ? 'Update' : 'Create' }}
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>

        <!-- Delete Dialog -->
        <Dialog v-model:open="deleteDialogOpen">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Delete FAQ</DialogTitle>
                    <DialogDescription>Are you sure you want to delete this FAQ?</DialogDescription>
                </DialogHeader>
                <DialogFooter>
                    <Button variant="outline" @click="deleteDialogOpen = false">Cancel</Button>
                    <Button variant="destructive" @click="confirmDelete" :disabled="deleteForm.processing"> Delete </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>

        <!-- Bulk Delete Dialog -->
        <Dialog v-model:open="bulkDeleteDialogOpen">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Delete Selected FAQs</DialogTitle>
                    <DialogDescription>Are you sure you want to delete {{ selectedCount }} selected FAQs?</DialogDescription>
                </DialogHeader>
                <DialogFooter>
                    <Button variant="outline" @click="bulkDeleteDialogOpen = false">Cancel</Button>
                    <Button variant="destructive" @click="confirmBulkDelete"> Delete Selected </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </AppLayout>
</template>
