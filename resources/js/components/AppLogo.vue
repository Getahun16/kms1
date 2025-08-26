<script setup lang="ts">
defineProps<{
    contentManagementLogo: string;
}>();
</script>

<template>
    <div class="flex items-center pb-2">
        <div class="flex aspect-square size-8 items-center justify-center overflow-hidden rounded-full">
            <img src="/images/img.png" alt="Content Management Logo" class="h-full w-full object-cover" />
        </div>
        <div class="ml-1 grid flex-1 text-left text-sm">
            <span class="mb-0.5 truncate leading-tight font-semibold">EKA</span>
        </div>
    </div>
</template>
