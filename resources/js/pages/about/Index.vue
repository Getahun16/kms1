<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { Edit, Plus, Trash2 } from 'lucide-vue-next';

import { ref } from 'vue';
import { route } from 'ziggy-js';

import ServerDataTable from '@/components/DataTable/ServerDataTable.vue';
import { createColumn, renderImage } from '@/components/DataTable/renderers';
import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { useServerDataTable } from '@/composables/useServerDataTable';
import AppLayout from '@/layouts/AppLayout.vue';
import FileUpload from 'primevue/fileupload';
import Textarea from 'primevue/textarea';

import type { About } from '@/types';
import type { ServerPaginatedResponse } from '@/types/datatable';

defineProps<{
    abouts: ServerPaginatedResponse<About>;
    filters: Record<string, any>;
}>();

const columns = [
    createColumn('content', 'Content', {
        searchable: true,
        render: (value) => (value && value.length > 50 ? value.slice(0, 50) + '...' : value),
    }),
    createColumn('image', 'Image', {
        sortable: false,
        searchable: false,
        render: (value) => {
            if (!value) return '';
            const imageUrl = value.startsWith('http') ? value : `/storage/${value}`;
            return renderImage(imageUrl, 'about image', 40);
        },
        class: 'text-center',
        headerClass: 'text-center',
    }),
];

const { handleSearch, handleSort, handlePageChange, handleFilter, clearFilters, refresh, loading } = useServerDataTable({
    baseRoute: route('about.index'),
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
const selectedToEdit = ref<About | null>(null);
const previewImage = ref<string | null>(null); // ✅ Keep type strict

const form = useForm<{
    id: number | null;
    content: string;
    image: File | null;
}>({
    id: null,
    content: '',
    image: null,
});

const openCreateDialog = () => {
    isEditing.value = false;
    selectedToEdit.value = null;
    previewImage.value = null;

    form.id = null;
    form.content = '';
    form.image = null;

    form.clearErrors();
    createEditDialogOpen.value = true;
};

const openEditDialog = (row: About) => {
    isEditing.value = true;
    selectedToEdit.value = row;

    form.id = row.id;
    form.content = row.content;
    form.image = null;

    form.clearErrors();
    previewImage.value = row.image ?? null;
    createEditDialogOpen.value = true;
};

const submitForm = () => {
    if (isEditing.value && !form.id) {
        console.error('Missing ID for update.');
        return;
    }

    const url = isEditing.value ? route('about.update', form.id!) : route('about.store');

    form.transform((data) => {
        const formData = new FormData();
        formData.append('content', data.content || '');
        if (data.image) {
            formData.append('image', data.image);
        }
        if (isEditing.value) {
            formData.append('_method', 'PUT');
        }
        return formData;
    });

    const options = {
        forceFormData: true,
        onSuccess: () => {
            createEditDialogOpen.value = false;
            form.reset();
            previewImage.value = null;
            refresh();
        },
    };

    if (isEditing.value) {
        form.submit('post', url, options);
    } else {
        form.post(url, options);
    }
};

const deleteDialogOpen = ref(false);
const itemToDelete = ref<About | null>(null);
const deleteForm = useForm({});

const showDeleteDialog = (row: About) => {
    itemToDelete.value = row;
    deleteDialogOpen.value = true;
};

const confirmDelete = () => {
    if (!itemToDelete.value) return;
    deleteForm.delete(route('about.destroy', itemToDelete.value.id), {
        onSuccess: () => {
            deleteDialogOpen.value = false;
            refresh();
        },
    });
};

const actions = [
    {
        icon: Edit,
        variant: 'outline' as const,
        tooltip: 'Edit',
        onClick: openEditDialog,
    },
    {
        icon: Trash2,
        variant: 'destructive' as const,
        tooltip: 'Delete',
        onClick: showDeleteDialog,
    },
];

const onFileSelect = (event: any) => {
    const files = event.files;
    if (files && files.length > 0) {
        const file = files[0];
        form.image = file;

        const reader = new FileReader();
        reader.onload = (e) => {
            const result = e.target?.result;
            previewImage.value = typeof result === 'string' ? result : null; // ✅ Type-safe assignment
        };
        reader.readAsDataURL(file);
    }
};

const onFileClear = () => {
    form.image = null;
    previewImage.value = null;
};

const removeImage = () => {
    form.image = null;
    previewImage.value = null;
    const fileInput = document.querySelector('input[type="file"]') as HTMLInputElement;
    if (fileInput) {
        fileInput.value = '';
    }
};
</script>

<template>
    <Head title="Abouts" />
    <AppLayout>
        <div class="space-y-6 p-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold">Abouts</h1>
                    <p class="text-sm text-gray-500">Manage about content</p>
                </div>
                <div class="flex justify-end">
                    <Button @click="openCreateDialog" class="w-full sm:w-auto"> <Plus class="mr-1 h-4 w-4" /> Add About </Button>
                </div>
            </div>

            <ServerDataTable
                :data="abouts.data"
                :columns="columns"
                :actions="actions"
                :total-records="abouts.total"
                :loading="loading"
                :current-page="abouts.current_page"
                @search="handleSearch"
                @sort="handleSort"
                @page-change="handlePageChange"
                @filter="handleFilter"
                @clear-filters="clearFilters"
                @refresh="refresh"
            />
        </div>

        <!-- Create/Edit Dialog -->
        <Dialog v-model:open="createEditDialogOpen">
            <DialogContent class="max-h-[90vh] max-w-md overflow-y-auto sm:max-w-lg md:max-w-xl lg:max-w-2xl">
                <DialogHeader>
                    <DialogTitle>{{ isEditing ? 'Edit About' : 'Create About' }}</DialogTitle>
                    <DialogDescription>Fill in the about information.</DialogDescription>
                </DialogHeader>

                <div class="mt-4 space-y-4">
                    <!-- Content Field -->
                    <div>
                        <label class="block text-sm font-medium">Content</label>
                        <div class="relative">
                            <Textarea
                                v-model="form.content"
                                :autoResize="false"
                                rows="5"
                                class="max-h-32 min-h-[100px] w-full resize-none overflow-y-auto sm:max-h-40 sm:min-h-[120px]"
                                style="max-height: 128px; min-height: 100px"
                            />
                        </div>
                        <div v-if="form.errors.content" class="mt-1 text-sm text-red-500">
                            {{ form.errors.content }}
                        </div>
                    </div>

                    <!-- Image Upload & Preview -->
                    <div>
                        <label class="mb-2 block text-sm font-medium">Image</label>
                        <div class="flex flex-col gap-3 sm:flex-row sm:justify-start">
                            <!-- Upload Button Section -->
                            <div class="flex-1">
                                <FileUpload
                                    mode="basic"
                                    accept="image/*"
                                    customUpload
                                    auto
                                    :chooseLabel="'Choose Image'"
                                    @select="onFileSelect"
                                    @clear="onFileClear"
                                />
                                <div v-if="form.errors.image" class="mt-1 text-sm text-red-500">
                                    {{ form.errors.image }}
                                </div>
                            </div>

                            <!-- Photo Preview Section -->
                            <div v-if="previewImage" class="flex-shrink-0 self-center sm:self-start">
                                <div class="relative">
                                    <img
                                        :src="previewImage"
                                        class="h-20 w-20 rounded border object-cover sm:h-24 sm:w-24"
                                        alt="Selected photo preview"
                                    />
                                    <Button variant="outline" size="sm" class="mt-2 w-full text-xs" @click="removeImage"> Remove </Button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <DialogFooter class="mt-6 flex flex-col gap-2 sm:flex-row sm:justify-end">
                    <Button
                        variant="outline"
                        class="w-full sm:w-auto"
                        @click="
                            () => {
                                createEditDialogOpen = false;
                                previewImage.value = null;
                                form.reset();
                                form.clearErrors();
                            }
                        "
                    >
                        Cancel
                    </Button>

                    <Button :disabled="form.processing" class="w-full sm:w-auto" @click="submitForm">
                        {{ isEditing ? 'Update' : 'Create' }}
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>

        <!-- Delete Dialog -->
        <Dialog v-model:open="deleteDialogOpen">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Delete About</DialogTitle>
                    <DialogDescription>Are you sure you want to delete this record?</DialogDescription>
                </DialogHeader>
                <DialogFooter>
                    <Button variant="outline" @click="deleteDialogOpen = false">Cancel</Button>
                    <Button variant="destructive" @click="confirmDelete" :disabled="deleteForm.processing"> Delete </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </AppLayout>
</template>
