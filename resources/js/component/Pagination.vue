<template>
    <div v-if="totalPages > 1" class="flex justify-center space-x-2 mt-6">
        <button
            @click="prev"
            :disabled="page === 1"
            class="px-3 py-1 rounded-lg border disabled:opacity-50"
        >
            Prev
        </button>
        <span class="px-2 py-1">Page {{ page }} of {{ totalPages }}</span>
        <button
            @click="next"
            :disabled="page === totalPages"
            class="px-3 py-1 rounded-lg border disabled:opacity-50"
        >
            Next
        </button>
    </div>
</template>

<script setup>
import { computed } from "vue";

const props = defineProps({
    page: Number,
    total: Number,
    perPage: Number,
});
const emit = defineEmits(["update:page"]);

const totalPages = computed(() => Math.ceil(props.total / props.perPage));

const prev = () => {
    if (props.page > 1) emit("update:page", props.page - 1);
};
const next = () => {
    if (props.page < totalPages.value) emit("update:page", props.page + 1);
};
</script>
