<script setup lang="ts">
    import { NInput } from 'naive-ui';
    import { useTradeShowForm } from './SharedForm';
    const emit = defineEmits<{}>();

    const { typeOfExhibitForm } = useTradeShowForm();
</script>

<template>
    <form action="">
        Step2
        <n-input v-model="typeOfExhibitForm.exhibits_details" />
    </form>
</template>
