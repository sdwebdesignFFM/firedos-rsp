<script setup lang="ts">
    import { ref } from 'vue';
    import { OpenQuotation } from '@models/open-quotation';
    import { NModal, NButton } from 'naive-ui';

    const showModal = ref(false);
    const quotationRef = ref<OpenQuotation | null>(null);

    defineExpose({
        openModal: (quotation: OpenQuotation) => {
            quotationRef.value = quotation;
            showModal.value = true;
        },
    });

    const onClose = () => {
        quotationRef.value = null;
    };
</script>

<template>
    <n-modal
        v-model:show="showModal"
        preset="dialog"
        title="Quotation Details"
        transform-origin="center"
        @after-leave="onClose()">
        <template #header>
            <fa-icon :icon="['far', 'fa-info-circle']" class="mr-2 cursor-pointer text-gray-500" />
            Quotation Details
        </template>
        <div class="lg:col-start-3 lg:row-end-1 pt-6 max-w-xl">
            <h2 class="sr-only">Summary</h2>
            <div class="">
                <dl class="flex flex-wrap">
                    <div class="flex-auto">
                        <dt class="text-sm font-semibold leading-6 text-gray-900">Amount</dt>
                        <dd class="mt-1 text-base font-semibold leading-6 text-gray-900">
                            {{ quotationRef?.gross_amount }}
                        </dd>
                    </div>
                    <div class="mt-6 flex w-full flex-none gap-x-4 border-t border-gray-900/5 pt-6">
                        <dt class="flex-none w-20">
                            <span class="sr-only">Client</span>
                            Customer:
                        </dt>
                        <dd class="text-sm font-semibold leading-6 text-gray-900">
                            {{ quotationRef?.customer_name }}
                        </dd>
                    </div>
                    <div class="mt-4 flex w-full flex-none gap-x-4">
                        <dt class="flex-none w-20">Valid From:</dt>
                        <dd class="text-sm leading-6 text-gray-500 font-semibold">
                            {{ quotationRef?.valid_from }}
                        </dd>
                    </div>
                    <div class="mt-4 flex w-full flex-none gap-x-4">
                        <dt class="flex-none w-20">
                            <span class="sr-only">Status</span>
                            Valid Until:
                        </dt>
                        <dd class="text-sm leading-6 text-gray-500 font-semibold">
                            {{ quotationRef?.valid_until }} ({{ quotationRef?.valid_until_for_humans }})
                        </dd>
                    </div>
                </dl>
                <h2 class="text-base font-semibold gap-x-4 text-gray-900 mt-6 flex items-center">
                    <span class="shrink-0">Items</span>
                    <span class="h-px w-full flex-1 bg-gray-200"></span>
                </h2>
                <dl class="h-[500px] flex flex-wrap gap-y-4 mt-6 overflow-y-auto pr-4 content-baseline">
                    <div class="flex w-full flex-none gap-x-4" v-for="item in quotationRef?.items">
                        <div class="flex flex-col w-7 shrink-0">
                            <span> {{ item.quantity }}x </span>
                            <span class="text-xs text-gray-500"> ({{ item.quantity_unit }}) </span>
                        </div>
                        <div class="flex flex-col mr-2">
                            <dt class="flex-none text-sm font-semibold">
                                <span class="sr-only">Client</span>
                                {{ item.material_code }}
                            </dt>
                            <dd class="text-sm font-medium leading-6 text-gray-900">{{ item.material_description }}</dd>
                        </div>
                        <div class="ml-auto shrink-0">
                            <span class="text-sm font-semibold leading-6 text-gray-900">
                                {{ item.gross_amount }}
                            </span>
                        </div>
                    </div>
                </dl>
                <!-- <div class="mt-6 border-t border-gray-900/5 py-6">
                    <a href="#" class="text-sm font-semibold leading-6 text-gray-900"
                        >Download receipt <span aria-hidden="true">&rarr;</span></a
                    >
                </div> -->
            </div>
        </div>
        <template #action>
            <n-button type="primary" @click="showModal = false">
                <span>Close</span>
            </n-button>
        </template>
    </n-modal>
</template>
