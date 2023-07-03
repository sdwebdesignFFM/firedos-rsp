<script setup lang="ts">
import { NButton } from 'naive-ui';
const props = defineProps<{}>();
const emit = defineEmits(['create']);
</script>

<template>
    <n-button :size="'large'" @click="$emit('create')">New Discussion</n-button>
</template>
