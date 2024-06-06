<script setup lang="ts">
    import { NInput, NDatePicker, NSelect, NButton } from 'naive-ui';
    import { useTradeShowForm } from './SharedForm';
    import { ref } from 'vue';
    import InputError from '../../../Components/InputError.vue';
    import InputLabel from '../../../Components/InputLabel.vue';
    import { computed } from 'vue';

    const emit = defineEmits(['next', 'prev']);

    const { showInformationForm } = useTradeShowForm();
    const canProceed = computed(
        () =>
            showInformationForm.valid('trade_show_name') &&
            showInformationForm.valid('location') &&
            showInformationForm.valid('starts_at') &&
            showInformationForm.valid('ends_at') &&
            showInformationForm.valid('exhibits_details') &&
            showInformationForm.valid('shipping_method')
    );

    const dateRange = ref<[number, number]>();

    const exhibitsDetailOptions: { label: string; value: string }[] = [
        {
            label: 'FD500/1-S Demoanlage (FD0500-A07SD2L-000-01, Abmessungen: 210cmx120cmx130cm, Gewicht: 450 kg)',
            value: 'FD500/1-S Demoanlage (FD0500-A07SD2L-000-01, Abmessungen: 210cmx120cmx130cm, Gewicht: 450 kg)',
        },
        {
            label: 'FD500/1-S Schnittmodell (FD0500-A07SD1L-001-01, Abmessungen: 60cmx47cmx28cm, Gewicht: 17 kg)',
            value: 'FD500/1-S Schnittmodell (FD0500-A07SD1L-001-01, Abmessungen: 60cmx47cmx28cm, Gewicht: 17 kg)',
        },
        {
            label: 'FD1000/0,3-3(0,1-1)-F HLF/G6 "FZ1000" (FD1000-A68FD2L-000-00)',
            value: 'FD1000/0,3-3(0,1-1)-F HLF/G6 "FZ1000" (FD1000-A68FD2L-000-00)',
        },
        {
            label: 'FD2000/3-S (FD2000-A09S1DL-007-01, Abmessungen: 112cmx74cmx120cm, Gewicht: 170 kg)',
            value: 'FD2000/3-S (FD2000-A09S1DL-007-01, Abmessungen: 112cmx74cmx120cm, Gewicht: 170 kg)',
        },
        {
            label: 'FD2000/0,3(0,1)-3-F (FD2000-A15FD3L-001-01)',
            value: 'FD2000/0,3(0,1)-3-F (FD2000-A15FD3L-001-01)',
        },
        {
            label: 'FD4000/3(1)-S (FD4000-B09SD1L-002-01, Abmessungen: 225x90x178cm, Gewicht: 585 kg)',
            value: 'FD4000/3(1)-S (FD4000-B09SD1L-002-01, Abmessungen: 225x90x178cm, Gewicht: 585 kg)',
        },
        {
            label: 'FD6000/1-S (FD6000-A07SD2L-000-01)',
            value: 'FD6000/1-S (FD6000-A07SD2L-000-01)',
        },
        {
            label: 'FD6000/3-S Seawater (FD6000-B09SD1L-001-01, Abmessungen: 135cmx95cmx145cm, Gewicht: 540 kg)',
            value: 'FD6000/3-S Seawater (FD6000-B09SD1L-001-01, Abmessungen: 135cmx95cmx145cm, Gewicht: 540 kg)',
        },
        {
            label: 'FD20000/3-S (FD20000-A09SD1L-003-01)',
            value: 'FD20000/3-S (FD20000-A09SD1L-003-01)',
        },
        {
            label: 'M2-DC/MPN2-DC/SU2-DC (MO2-00017-01)',
            value: 'M2-DC/MPN2-DC/SU2-DC (MO2-00017-01)',
        },
        {
            label: 'M2-DC/AMPN2-DC/SU2-DC Orglmeister/DIAS/FGD (MO2-00054-01, Abmessungen: 120cmx80cmx160cm, Gewicht: 110-260 kg)',
            value: 'M2-DC/AMPN2-DC/SU2-DC Orglmeister/DIAS/FGD (MO2-00054-01, Abmessungen: 120cmx80cmx160cm, Gewicht: 110-260 kg)',
        },
        {
            label: 'M3-MO/AMPN4 (MO3-00036-02, Abmessungen: 112cmx72cmx115cm, Gewicht: 130 kg)',
            value: 'M3-MO/AMPN4 (MO3-00036-02, Abmessungen: 112cmx72cmx115cm, Gewicht: 130 kg)',
        },
        {
            label: 'M5-MO/MPN12 (MO5-00010-01, Abmessungen: 125cmx105cmx145cm, Gewicht: 250 kg)',
            value: 'M5-MO/MPN12 (MO5-00010-01, Abmessungen: 125cmx105cmx145cm, Gewicht: 250 kg)',
        },
        {
            label: 'Pick-Up',
            value: 'Pick-Up',
        },
    ];

    const shippingMethodOptions: { label: string; value: string }[] = [
        {
            label: 'Luftfracht',
            value: 'air',
        },
        {
            label: 'Seefracht',
            value: 'sea',
        },
        {
            label: 'Fahrzeug (organisiert Vertrieb)',
            value: 'car',
        },
    ];

    const setStartAndEndeDate = (range: [number, number]) => {
        if (range) {
            showInformationForm.starts_at = new Date(range[0]).toISOString();
            showInformationForm.ends_at = new Date(range[1]).toISOString();
        } else {
            showInformationForm.starts_at = '';
            showInformationForm.ends_at = '';
        }

        showInformationForm.validate('starts_at');
        showInformationForm.validate('ends_at');
    };
</script>

<template>
    <div class="flex flex-col gap-y-6 px-4 py-6">
        <section class="grid grid-cols-12 gap-x-4">
            <aside class="col-span-4 shrink-0">
                <h3 class="text-base font-bold">Show Details</h3>
                <p class="mt-2 text-sm text-gray-500">Please provide information about the trade show.</p>
            </aside>
            <form class="col-span-8 flex flex-col gap-y-4 rounded border border-gray-200 px-4 py-6">
                <div>
                    <InputLabel value="Trade Show Information" required />
                    <n-input
                        class="mt-1"
                        v-model:value="showInformationForm.trade_show_name"
                        placeholder="E.g. CES 2024"
                        @update:value="showInformationForm.validate('trade_show_name')"
                        required />
                    <InputError :message="showInformationForm.errors.trade_show_name" />
                </div>
                <div>
                    <InputLabel value="Location" required />
                    <n-input
                        class="mt-1"
                        v-model:value="showInformationForm.location"
                        @update:value="showInformationForm.validate('location')"
                        placeholder="E.g. Las Vegas, NV"
                        required />
                    <InputError :message="showInformationForm.errors.location" />
                </div>
                <div>
                    <InputLabel value="Start and End Date" required />
                    <n-date-picker
                        class="mt-1 w-full"
                        v-model:value="dateRange"
                        type="daterange"
                        clearable
                        required
                        @update-value="setStartAndEndeDate" />
                    <InputError :message="showInformationForm.errors.starts_at" />
                    <InputError :message="showInformationForm.errors.ends_at" />
                </div>
            </form>
        </section>

        <section class="grid grid-cols-12 gap-x-4">
            <aside class="col-span-4 shrink-0">
                <h3 class="text-base font-bold">Type of Exhibits</h3>
                <p class="mt-2 text-sm text-gray-500">Please provide information about the exhibits.</p>
            </aside>
            <form class="col-span-8 flex flex-col gap-y-4 rounded border border-gray-200 px-4 py-6">
                <div>
                    <InputLabel value="Exhibits Details" required />
                    <n-select
                        class="mt-1"
                        :options="exhibitsDetailOptions"
                        v-model:value="showInformationForm.exhibits_details"
                        @update:value="showInformationForm.validate('exhibits_details')"
                        placeholder="Select an option..."
                        required />
                    <InputError :message="showInformationForm.errors.exhibits_details" />
                </div>
                <div>
                    <InputLabel value="Tools Needed" />
                    <n-input
                        v-model:value="showInformationForm.tools_needed"
                        @update:value="showInformationForm.validate('tools_needed')"
                        placeholder="E.g. Screwdriver, Hammer etc." />
                    <InputError :message="showInformationForm.errors.tools_needed" />
                </div>
            </form>
        </section>

        <section class="grid grid-cols-12 gap-x-4">
            <aside class="col-span-4 shrink-0">
                <h3 class="text-base font-bold">Shipping Information</h3>
                <p class="mt-2 text-sm text-gray-500">Please provide information about the shipping.</p>
            </aside>
            <form class="col-span-8 flex flex-col gap-y-4 rounded border border-gray-200 px-4 py-6">
                <div>
                    <InputLabel value="Shipping Method" required />
                    <n-select
                        :options="shippingMethodOptions"
                        v-model:value="showInformationForm.shipping_method"
                        @update:value="showInformationForm.validate('shipping_method')"
                        placeholder="E.g. CES 2024"
                        required />
                    <InputError :message="showInformationForm.errors.shipping_method" />
                </div>
            </form>
        </section>
        <div class="flex self-end">
            <n-button
                :loading="showInformationForm.processing || showInformationForm.validating"
                type="primary"
                :disabled="
                    showInformationForm.processing ||
                    showInformationForm.validating ||
                    showInformationForm.hasErrors ||
                    !showInformationForm.isDirty ||
                    !canProceed
                "
                @click="emit('next')">
                <span>Proceed</span>
                <fa-icon :icon="['far', 'arrow-right']" class="ml-2" />
            </n-button>
        </div>
    </div>
</template>
