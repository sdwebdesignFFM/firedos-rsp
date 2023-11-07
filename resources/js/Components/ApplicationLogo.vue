<script setup lang="ts">
    const props = defineProps<{
        size?: 'sm' | 'md' | 'lg';
    }>();
</script>

<template>
    <figure>
        <img src="/img/logo.svg" alt="" :class="size === 'sm' ? 'h-6' : 'h-8'" />
        <!-- <span class="text-xs text-gray-100">Partner Information System</span> -->
    </figure>
</template>
