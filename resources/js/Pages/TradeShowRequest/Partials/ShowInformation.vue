<script setup lang="ts">
    import { NInput, NDatePicker, NSelect, NButton, NAvatar, NText, NPopover, NImage } from 'naive-ui';
    import type { SelectRenderLabel } from 'naive-ui';
    import { useTradeShowForm } from './SharedForm';
    import { ref, h } from 'vue';
    import InputError from '../../../Components/InputError.vue';
    import InputLabel from '../../../Components/InputLabel.vue';
    import { computed } from 'vue';
    import { TradeShowRequestMaterial } from '@models/trade-show-request-material';

    const props = defineProps<{
        tradeShowRequestMaterials: TradeShowRequestMaterial[];
    }>();

    const emit = defineEmits(['next', 'prev']);

    const { showInformationForm } = useTradeShowForm();
    const canProceed = computed(
        () =>
            showInformationForm.valid('trade_show_name') &&
            showInformationForm.valid('location') &&
            showInformationForm.valid('starts_at') &&
            showInformationForm.valid('ends_at') &&
            showInformationForm.valid('exhibits') &&
            showInformationForm.valid('shipping_method')
    );

    const dateRange = ref<[number, number]>();

    const exhibitsDetailOptions = computed(() =>
        props.tradeShowRequestMaterials
            .filter((material) => material.type === 'exhibit')
            .map((material) => ({
                label: material.name,
                value: material.id,
                materialNumber: material.material_number,
                imageUrl: material.image?.original_url,
            }))
    );

    const renderExhibitsDetailLabel: SelectRenderLabel = (option) => {
        return h(
            NPopover,
            {
                trigger: 'hover',
                placement: 'left',
            },
            {
                trigger: () =>
                    h(
                        'div',
                        {
                            style: {
                                display: 'flex',
                                alignItems: 'center',
                                cursor: 'pointer',
                            },
                        },
                        [
                            h(NAvatar, {
                                src: (option.imageUrl as string) ?? '/img/FD_placeholder.png',
                                round: false,
                                size: 'medium',
                                style: {
                                    flexShrink: 0,
                                },
                            }),
                            h(
                                'div',
                                {
                                    style: {
                                        marginLeft: '12px',
                                        padding: '4px 0',
                                    },
                                },
                                [
                                    h('div', null, [String(option.label)]),
                                    h(
                                        NText,
                                        { depth: 3, tag: 'div' },
                                        {
                                            default: () => option.materialNumber,
                                        }
                                    ),
                                ]
                            ),
                        ]
                    ),
                default: () =>
                    h(NImage, {
                        src: (option.imageUrl as string) ?? '/img/FD_placeholder.png',
                        width: 300,
                        previewDisabled: true,
                    }),
            }
        );
    };

    const shippingMethodOptions: { label: string; value: string }[] = [
        {
            label: 'Air Freight',
            value: 'air',
        },
        {
            label: 'Sea Freight',
            value: 'sea',
        },
        {
            label: 'Vehicle (organized by sales)',
            value: 'car',
        },
    ];

    const setStartAndEndDate = (range: [number, number]) => {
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
                    <InputLabel value="Trade Show Name" required />
                    <n-input
                        class="mt-1"
                        v-model:value="showInformationForm.trade_show_name"
                        placeholder="E.g. CES 2024"
                        :status="showInformationForm.errors.trade_show_name ? 'error' : 'success'"
                        @update:value="showInformationForm.validate('trade_show_name')"
                        required />
                    <InputError :message="showInformationForm.errors.trade_show_name" />
                </div>
                <div>
                    <InputLabel value="Where does the trade show take place?" required />
                    <n-input
                        class="mt-1"
                        v-model:value="showInformationForm.location"
                        :status="showInformationForm.errors.location ? 'error' : 'success'"
                        @update:value="showInformationForm.validate('location')"
                        placeholder="E.g. Las Vegas, NV"
                        required />
                    <InputError :message="showInformationForm.errors.location" />
                </div>
                <div>
                    <InputLabel value="Event Period" required />
                    <n-date-picker
                        class="mt-1 w-full"
                        v-model:value="dateRange"
                        :status="showInformationForm.errors.starts_at ? 'error' : 'success'"
                        type="daterange"
                        clearable
                        required
                        @update-value="setStartAndEndDate" />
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
                    <InputLabel value="Which exhibits will be presented?" required />
                    <n-select
                        class="mt-1"
                        :options="exhibitsDetailOptions"
                        :multiple="true"
                        v-model:value="showInformationForm.exhibits"
                        @update:value="showInformationForm.validate('exhibits')"
                        placeholder="Select an option..."
                        :render-label="renderExhibitsDetailLabel"
                        required />
                    <InputError :message="showInformationForm.errors.exhibits" />
                </div>
                <div>
                    <InputLabel value="Which tools are needed for the build-up?" />
                    <n-select
                        class="mt-1"
                        :options="[
                            { label: 'Tool case', value: 'Tool case' },
                            {
                                label: 'Consumables (punch, tacker, cleaner, wipes …)',
                                value: 'Consumables (punch, tacker, cleaner, wipes …)',
                            },
                        ]"
                        :multiple="true"
                        placeholder="Select an option..."
                        v-model:value="showInformationForm.tools"
                        @update:value="showInformationForm.validate('tools')"
                        required />
                    <InputError :message="showInformationForm.errors.tools" />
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
                    <InputLabel value="How to dispatch the exhibits?" required />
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
