<script setup lang="ts">
    import { NSteps, NStep, StepsProps, useDialog } from 'naive-ui';
    import { onMounted, ref } from 'vue';
    import ShowInformation from './Partials/ShowInformation.vue';
    import MarketingMaterials from './Partials/MarketingMaterials.vue';
    import ContactInformation from './Partials/ContactInformation.vue';
    import TradeRequestOverview from './Partials/TradeRequestOverview.vue';
    import { Head, useForm } from '@inertiajs/vue3';
    import { useTradeShowForm } from './Partials/SharedForm';
    import SectionHeading from '../../Layouts/SectionHeading.vue';
    import { TradeShowRequestMaterial } from '@models/trade-show-request-material';

    const currentStatusRef = ref<StepsProps['status']>('process');
    const currentStep = ref(1);
    const steps = [ShowInformation, MarketingMaterials, ContactInformation, TradeRequestOverview];
    const form = useForm({});
    const dialog = useDialog();
    const { showInformationForm, marketingMaterialForm, contactInformationForm } = useTradeShowForm();
    const tradeShowRequestMaterials = ref<TradeShowRequestMaterial[]>([]);

    onMounted(() => {
        fetchTradeShowRequestMaterials();
    });

    const nextStep = () => {
        if (currentStep.value < steps.length) {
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
                ...marketingMaterialForm.data(),
                ...contactInformationForm.data(),
            };
        }).post(route('trade-show-request.store'), {
            onSuccess: () => {
                showSuccessDialog();
            },
        });
    };

    const showSuccessDialog = () => {
        dialog.success({
            title: 'Trade Show Request Submitted',
            content: 'Your trade show request has been submitted successfully.',
            onAfterLeave() {
                showInformationForm.reset();
                marketingMaterialForm.reset();
                contactInformationForm.reset();

                currentStep.value = 1;
            },
            positiveText: 'Close',
            positiveButtonProps: {
                type: 'primary',
                size: 'medium',
            },
        });
    };

    const fetchTradeShowRequestMaterials = () => {
        window.axios.get(route('trade-show-request-materials.index', { limit: 0 })).then((response) => {
            tradeShowRequestMaterials.value = response.data.data;
        });
    };
</script>

<template>
    <Head title="Trade Show Form" />
    <div class="mx-auto mb-14 max-w-6xl">
        <SectionHeading class="w-full shrink-0 border-b border-gray-200 pb-4" title="Trade Show Form" />
        <div class="flex flex-col rounded bg-white pt-6 shadow">
            <n-steps class="border-b border-gray-200 pl-6 pb-6" :current="currentStep" :status="currentStatusRef">
                <n-step title="Show Information" description="Please provide information about the trade show." />
                <n-step title="Type of Exhibits" description="Please provide information about the exhibits." />
                <n-step title="Contact Information" description="Please provide your contact information." />
                <n-step class="flex-0" title="Overview" description="Review your trade show request." />
            </n-steps>
            <component
                class="px-6"
                :is="steps[currentStep - 1]"
                :trade-show-request-materials="tradeShowRequestMaterials"
                @next="nextStep"
                @prev="prevStep"
                @confirm="submitForm" />
        </div>
    </div>
</template>
