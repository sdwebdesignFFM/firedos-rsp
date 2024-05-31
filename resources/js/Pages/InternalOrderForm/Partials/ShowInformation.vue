<script setup lang="ts">
    import { NInput, NFormItem, NDatePicker, NSelect } from 'naive-ui';
    import { useTradeShowForm } from './SharedForm';

    const emit = defineEmits<{}>();

    const { showInformationForm } = useTradeShowForm();
</script>

<template>
    <div class="flex flex-col gap-y-6 px-4 py-6">
        <section class="grid grid-cols-12">
            <aside class="col-span-4 shrink-0">
                <h3 class="text-base font-bold">Show Details</h3>
                <p class="mt-2 text-sm text-gray-500">Please provide information about the trade show.</p>
            </aside>
            <form class="col-span-8 flex flex-col rounded border border-gray-200 px-4 py-6">
                <n-form-item label="Trade Show Name" path="showInformationForm.trade_show_name">
                    <n-input v-model:value="showInformationForm.trade_show_name" placeholder="E.g. CES 2024" />
                </n-form-item>
                <n-form-item label="Location" path="showInformationForm.location">
                    <n-input v-model:value="showInformationForm.location" placeholder="E.g. Las Vegas, NV" />
                </n-form-item>
                <n-form-item label="Start and End Date" path="showInformationForm.starts_at">
                    <n-date-picker
                        class="w-full"
                        v-model:value="showInformationForm.starts_at"
                        type="daterange"
                        clearable />
                </n-form-item>
            </form>
        </section>

        <section class="grid grid-cols-12">
            <aside class="col-span-4 shrink-0">
                <h3 class="text-base font-bold">Type of Exhibits</h3>
                <p class="mt-2 text-sm text-gray-500">Please provide information about the exhibits.</p>
            </aside>
            <form class="col-span-8 flex flex-col rounded border border-gray-200 px-4 py-6">
                <n-form-item label="Trade Show Name" path="showInformationForm.exhibits_details">
                    <n-input v-model:value="showInformationForm.exhibits_details" placeholder="E.g. CES 2024" />
                </n-form-item>
                <n-form-item label="Tools Needed" path="showInformationForm.tools_needed">
                    <n-input
                        v-model:value="showInformationForm.tools_needed"
                        placeholder="E.g. Screwdriver, Hammer etc." />
                </n-form-item>
            </form>
        </section>

        <section class="grid grid-cols-12">
            <aside class="col-span-4 shrink-0">
                <h3 class="text-base font-bold">Shipping Information</h3>
                <p class="mt-2 text-sm text-gray-500">Please provide information about the shipping.</p>
            </aside>
            <form class="col-span-8 flex flex-col rounded border border-gray-200 px-4 py-6">
                <n-form-item label="Trade Show Name" path="showInformationForm.shipping_method">
                    <n-input v-model:value="showInformationForm.shipping_method" placeholder="E.g. CES 2024" />
                </n-form-item>
            </form>
        </section>
    </div>
</template>
