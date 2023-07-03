<script setup lang="ts">
import { NButton } from 'naive-ui';
const props = defineProps<{}>();
const emit = defineEmits(['reply']);
</script>

<template>
    <div class="flex flex-col gap-y-3">
        <n-button type="primary" class="w-full" :size="'large'" @click="$emit('reply')">Reply to Thread</n-button>
        <n-button class="w-full" :size="'large'" @click="$emit('reply')">Follow Thread</n-button>
    </div>
</template>
