<script setup lang="ts">
import { NButton } from 'naive-ui';
const props = defineProps<{}>();
const emit = defineEmits(['reply']);
</script>

<template>
    <n-button :size="'large'" @click="$emit('reply')">Reply to Thread</n-button>
</template>
