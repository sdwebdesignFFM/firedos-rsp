<script setup lang="ts">
    import { NInput } from 'naive-ui';
    import { useTradeShowForm } from './SharedForm';
    const emit = defineEmits<{}>();

    const { marketingMaterials } = useTradeShowForm();
</script>

<template>
    <form action="">
        Step2
        <n-input v-model="marketingMaterials.exhibits_details" />
    </form>
</template>
