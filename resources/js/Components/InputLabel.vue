<script setup lang="ts">
    defineProps<{
        value?: string;
        required?: boolean;
        optional?: boolean;
        infoText?: string;
    }>();
</script>

<template>
    <label class="block text-sm font-semibold text-gray-700">
        <span v-if="value">{{ value }} <small class="text-gray-400" v-if="optional">(optional)</small></span>
        <span v-else><slot /></span>
        <span v-if="required" class="ml-1 text-red-600">*</span>
        <small v-if="infoText" class="ml-1 text-gray-400">{{ infoText }}</small>
    </label>
</template>
