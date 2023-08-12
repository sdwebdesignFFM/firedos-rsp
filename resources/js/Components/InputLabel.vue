<script setup lang="ts">
    defineProps<{
        value?: string;
        required?: boolean;
    }>();
</script>

<template>
    <label class="block text-sm font-semibold text-gray-700">
        <span v-if="value">{{ value }}</span>
        <span v-else><slot /></span>
        <span v-if="required" class="ml-1 text-red-600">*</span>
    </label>
</template>
