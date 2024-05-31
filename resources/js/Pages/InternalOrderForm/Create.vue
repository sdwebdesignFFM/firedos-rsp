<script setup lang="ts">
    import { NSteps, NStep, StepsProps } from 'naive-ui';
    import { ref } from 'vue';
    import ShowInformation from './Partials/ShowInformation.vue';
    import TypeOfExhibits from './Partials/TypeOfExhibits.vue';
    import ShippingInformation from './Partials/ShippingInformation.vue';
    import { useForm } from '@inertiajs/vue3';
    import { useTradeShowForm } from './Partials/SharedForm';

    const currentStatusRef = ref<StepsProps['status']>('process');
    const currentStep = ref(1);
    const steps = [ShowInformation, TypeOfExhibits, ShippingInformation];
    const form = useForm({});
    const { showInformationForm, typeOfExhibitForm } = useTradeShowForm();

    const nextStep = () => {
        if (currentStep.value < steps.length - 1) {
            currentStep.value++;
        }
    };

    const prevStep = () => {
        if (currentStep.value > 0) {
            currentStep.value--;
        }
    };

    const submitForm = () => {
        form.transform((data) => {
            return {
                ...data,
                ...showInformationForm.data(),
                ...typeOfExhibitForm.data(),
            };
        }).post(route('trade-show-request.store'));
    };
</script>

<template>
    <div class="mx-auto flex max-w-6xl flex-col">
        <n-steps v-model:current="currentStep" :status="currentStatusRef">
            <n-step title="Show Information" description="Please provide information about the trade show." />
            <n-step title="Type of Exhibits" description="Please provide information about the exhibits." />
            <n-step title="Shipping Information" description="Please provide information about the shipping." />
        </n-steps>
        <component class="mt-10" :is="steps[currentStep - 1]" @next="nextStep" @prev="prevStep" />
        <button @click="submitForm()">Au</button>
    </div>
</template>
