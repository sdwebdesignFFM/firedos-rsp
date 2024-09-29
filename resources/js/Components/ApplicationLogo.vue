<script setup lang="ts">
    const props = defineProps<{
        size?: 'sm' | 'lg';
        center?: boolean;
    }>();
</script>

<template>
    <figure :class="props.center ? 'flex justify-center' : ''">
        <img src="/img/Logo_Insight_FD.png" alt="" :class="size === 'sm' ? 'h-6' : 'h-12'" />
        <!-- <span class="text-xs text-gray-100">Partner Information System</span> -->
    </figure>
</template>
