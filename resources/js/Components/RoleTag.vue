<script setup lang="ts">
    import { Role } from '../types/role';
    import { NTag } from 'naive-ui';

    const props = defineProps<{
        role: Role;
    }>();
    const emit = defineEmits<{}>();
</script>

<template>
    <NTag
        class="font-semibold capitalize"
        size="small"
        :color="{ color: '#e30613', textColor: '#ffffff', borderColor: '#e30613' }"
        v-if="role === 'admin'">
        {{ props.role }}
    </NTag>

    <NTag
        class="font-semibold capitalize"
        size="small"
        :color="{ color: '#d10512', textColor: '#f2f2f2', borderColor: '#d10512' }"
        v-if="role === 'staff'">
        {{ props.role }}
    </NTag>

    <NTag
        class="font-semibold capitalize"
        size="small"
        :color="{ color: '#BBB', textColor: '#555', borderColor: '#555' }"
        v-if="role === 'partner'">
        {{ props.role }}
    </NTag>
</template>
