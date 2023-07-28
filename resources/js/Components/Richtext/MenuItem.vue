<script setup lang="ts">
    // TODO: correct types
    const props = defineProps<{
        icon?: string;
        title?: string;
        action?: () => void | any;
        isActive?: () => boolean | any;
    }>();
    const emit = defineEmits<{}>();
</script>

<template>
    <button
        type="button"
        class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-md text-gray-500 first:rounded-tl-md last:rounded-br-md hover:bg-gray-100"
        :class="{ 'is-active': isActive ? isActive() : null }"
        @click="action"
        :title="title">
        <fa-icon :icon="['fas', icon]" />
    </button>
</template>
