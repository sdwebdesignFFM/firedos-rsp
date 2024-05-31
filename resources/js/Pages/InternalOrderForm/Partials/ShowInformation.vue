<script setup lang="ts">
    import { NInput } from 'naive-ui';
    import { useTradeShowForm } from './SharedForm';

    const emit = defineEmits<{}>();

    const { showInformationForm } = useTradeShowForm();
</script>

<template>
    <form>
        <n-input v-model:value="showInformationForm.trade_show_name" />
    </form>
</template>
