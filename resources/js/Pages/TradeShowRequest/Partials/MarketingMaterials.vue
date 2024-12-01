<script setup lang="ts">
    import {
        NInput,
        NButton,
        NSelect,
        NInputNumber,
        NCheckbox,
        SelectRenderLabel,
        NAvatar,
        NText,
        NImage,
        NPopover,
    } from 'naive-ui';
    import { useTradeShowForm } from './SharedForm';
    import InputLabel from '../../../Components/InputLabel.vue';
    import InputError from '../../../Components/InputError.vue';
    import { h } from 'vue';
    import { Step } from '@tiptap/pm/transform';
    const emit = defineEmits(['next', 'prev']);

    const { marketingMaterialForm } = useTradeShowForm();

    const bannerTypeOptions: { label: string; value: string; materialNumber?: string; imageUrl?: string }[] = [
        {
            label: 'Stationary Proportioners',
            value: 'Stationary Proportioners',
            materialNumber: 'MART-001',
            imageUrl: '/img/trade_show/banners/stationary_proportioners.png',
        },
        {
            label: 'Firefighter',
            value: 'Firefighter',
            materialNumber: 'MART-002',
            imageUrl: '/img/trade_show/banners/firefighter.png',
        },
        {
            label: 'Monitor',
            value: 'Monitor',
            materialNumber: 'MART-003',
            imageUrl: '/img/trade_show/banners/monitor.png',
        },
        {
            label: 'Trailer',
            value: 'Trailer',
            materialNumber: 'MART-004',
            imageUrl: '/img/trade_show/banners/trailer.png',
        },
        {
            label: 'DZ1000 Wildfire',
            value: 'DZ1000 Wildfire',
            materialNumber: 'MART-006',
            imageUrl: '/img/trade_show/banners/wildfire.png',
        },
    ];

    const renderBannerTypeLabel: SelectRenderLabel = (option) => {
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

    const rollupTypeOptions: { label: string; value: string; materialNumber?: string; imageUrl?: string }[] = [
        {
            label: 'DZ1000',
            value: 'DZ1000',
            materialNumber: 'MART-007',
            imageUrl: '/img/trade_show/rollups/dz1000.png',
        },
        {
            label: 'Monitor',
            value: 'Monitor',
            materialNumber: 'MART-008',
            imageUrl: '/img/trade_show/rollups/monitor.png',
        },
        {
            label: 'Proportioner',
            value: 'Proportioner',
            materialNumber: 'MART-009',
            imageUrl: '/img/trade_show/rollups/proportioner.png',
        },
        {
            label: 'Trailer',
            value: 'Trailer',
            materialNumber: 'MART-010',
            imageUrl: '/img/trade_show/rollups/trailer.png',
        },
        {
            label: 'Firefighter',
            value: 'Firefighter',
            materialNumber: 'MART-011',
            imageUrl: '/img/trade_show/rollups/firefighter.png',
        },
        {
            label: 'Bypass English',
            value: 'Bypass English',
            materialNumber: 'MART-012',
            imageUrl: '/img/trade_show/rollups/bypass.png',
        },
        {
            label: 'Working principle Stationary Proportioner German',
            value: 'Working principle Stationary Proportioner German',
            materialNumber: 'MART-013',
            imageUrl: '/img/trade_show/rollups/working_principle.png',
        },
        {
            label: 'Working principle Stationary Proportioner English',
            value: 'Working principle Stationary Proportioner English',
            materialNumber: 'MART-014',
            imageUrl: '/img/trade_show/rollups/working_principle_en.png',
        },
        {
            label: 'Benefits Stationary Proportioner German',
            value: 'Benefits Stationary Proportioner German',
            materialNumber: 'MART-015',
            imageUrl: '/img/trade_show/rollups/benefits.png',
        },
        {
            label: 'Benefits Stationary Proportioner English',
            value: 'Benefits Stationary Proportioner English',
            materialNumber: 'MART-016',
            imageUrl: '/img/trade_show/rollups/benefits_en.png',
        },
        {
            label: 'Working principle Proportioner for Firefighters German',
            value: 'Working principle Proportioner for Firefighters German',
            materialNumber: 'MART-017',
            imageUrl: '/img/trade_show/rollups/principle_firefighter.png',
        },
        {
            label: 'Working principle Proportioner for Firefighters English',
            value: 'Working principle Proportioner for Firefighters English',
            materialNumber: 'MART-018',
            imageUrl: '/img/trade_show/rollups/principle_firefighter_en.png',
        },
        {
            label: 'Benefits Proportioner for Firefighters German',
            value: 'Benefits Proportioner for Firefighters German',
            materialNumber: 'MART-019',
            imageUrl: '/img/trade_show/rollups/benefits_firefighter.png',
        },
        {
            label: 'Benefits Proportioner for Firefighters English',
            value: 'Benefits Proportioner for Firefighters English',
            materialNumber: 'MART-020',
            imageUrl: '/img/trade_show/rollups/benefits_firefighter_en.png',
        },
        {
            label: 'Indoor',
            value: 'Indoor',
        },
    ];

    const renderRollupTypeLabel: SelectRenderLabel = (option) => {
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

    const brochureTypeOptions: { label: string; value: string; materialNumber?: string; imageUrl?: string }[] = [
        {
            label: 'Stationary Proportioners German',
            value: 'Stationary Proportioners German',
            materialNumber: 'PRPE-001-DE',
            imageUrl: '/img/trade_show/brochures/stationary_prop.png',
        },
        {
            label: 'Stationary Proportioners English',
            value: 'Stationary Proportioners English',
            materialNumber: 'PRPE-001-EN',
            imageUrl: '/img/trade_show/brochures/stationary_prop_en.png',
        },
        {
            label: 'Monitors German',
            value: 'Monitors German',
            materialNumber: 'PRPE-037-EN',
            imageUrl: '/img/trade_show/brochures/monitors.png',
        },
        {
            label: 'Monitors English',
            value: 'Monitors English',
            materialNumber: 'PRPE-037-EN',
            imageUrl: '/img/trade_show/brochures/monitors_en.png',
        },
        {
            label: 'Early Fire Detection German',
            value: 'Early Fire Detection German',
            materialNumber: 'PRPE-044-EN ',
        },
        {
            label: 'Early Fire Detection English',
            value: 'Early Fire Detection English',
            materialNumber: 'PRPE-044-EN',
        },
        {
            label: 'Image brochure German',
            value: 'Image brochure German',
            materialNumber: 'PRPE-038-DE',
            imageUrl: '/img/trade_show/brochures/image_brochures.png',
        },
        {
            label: 'Image brochure English',
            value: 'Image brochure English',
            materialNumber: 'PRPE-038-EN',
            imageUrl: '/img/trade_show/brochures/image_brochures_en.png',
        },
        {
            label: 'Brochure Firefighters German',
            value: 'Brochure Firefighters German',
            materialNumber: 'PRPE-002-DE',
            imageUrl: '/img/trade_show/brochures/firefighter.png',
        },
        {
            label: 'Brochure Firefighters English',
            value: 'Brochure Firefighters English',
            materialNumber: 'PRPE-002-EN',
            imageUrl: '/img/trade_show/brochures/firefighter_en.png',
        },
    ];

    const renderBrochureTypeLabel: SelectRenderLabel = (option) => {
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

    const flyerTypeOptions: { label: string; value: string; materialNumber?: string; imageUrl?: string }[] = [
        {
            label: 'DZ German',
            value: 'DZ German',
            materialNumber: 'PRPE-040-DE',
            imageUrl: '/img/trade_show/flyers/dz.png',
        },
        {
            label: 'DZ English',
            value: 'DZ English',
            materialNumber: 'PRPE-040-EN',
            imageUrl: '/img/trade_show/flyers/dz_en.png',
        },
        {
            label: 'ECO German',
            value: 'ECO German',
            materialNumber: 'PRPE-043-DE',
            imageUrl: '/img/trade_show/flyers/eco.png',
        },
        {
            label: 'ECO English',
            value: 'ECO English',
            materialNumber: 'PRPE-043-EN',
            imageUrl: '/img/trade_show/flyers/eco_en.png',
        },
        {
            label: 'Smart Proportioners German',
            value: 'Smart Proportioners German',
            materialNumber: 'PRPE-041-DE',
            imageUrl: '/img/trade_show/flyers/smart.png',
        },
        {
            label: 'Smart Proportioners English',
            value: 'Smart Proportioners English',
            materialNumber: 'PRPE-041-EN',
            imageUrl: '/img/trade_show/flyers/smart_en.png',
        },
    ];

    const renderFlyerTypeLabel: SelectRenderLabel = (option) => {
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

    const giveawayTypeOptions: { label: string; value: string; materialNumber?: string; imageUrl?: string }[] = [
        {
            label: 'Glass cube',
            value: 'Glass cube',
            materialNumber: 'MART-022',
            imageUrl: '/img/trade_show/giveaways/cube.jpg',
        },
        {
            label: 'First aid kit',
            value: 'First aid kit',
            materialNumber: 'MART-023',
            imageUrl: '/img/trade_show/giveaways/aid_kit.png',
        },
        {
            label: 'Bags',
            value: 'Bags',
            materialNumber: 'MART-024',
            imageUrl: '/img/trade_show/giveaways/bag.png',
        },
        {
            label: 'Pens',
            value: 'Pens',
            materialNumber: 'MART-025',
            imageUrl: '/img/trade_show/giveaways/pen.png',
        },
        {
            label: 'Thermo mug',
            value: 'Thermo mug',
            materialNumber: 'MART-026',
            imageUrl: '/img/trade_show/giveaways/thermo.png',
        },
        {
            label: 'Cups',
            value: 'Cups',
            materialNumber: 'MART-027',
            imageUrl: '/img/trade_show/giveaways/cup.png',
        },
        {
            label: 'Charging cable',
            value: 'Charging cable',
            materialNumber: 'MART-034',
            imageUrl: '/img/trade_show/giveaways/cable.png',
        },
        {
            label: 'Caps',
            value: 'Caps',
            materialNumber: 'MART-036',
            imageUrl: '/img/trade_show/giveaways/cap.png',
        },
    ];

    const renderGiveawayTypeLabel: SelectRenderLabel = (option) => {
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

    const documentationStandTypeOptions: { label: string; value: string }[] = [
        {
            label: 'Tent',
            value: 'Tent',
        },
        {
            label: 'Lightbox small',
            value: 'Lightbox small',
        },
        {
            label: 'Lightbox big',
            value: 'Lightbox big',
        },
        {
            label: 'Tablecloth',
            value: 'Tablecloth',
        },
    ];

    const tableClothesOptions: { label: string; value: string }[] = [
        {
            label: 'No',
            value: 'No',
        },
        {
            label: '1',
            value: '1',
        },
        {
            label: '2',
            value: '2',
        },
    ];

    const addExhibitorPass = () => {
        marketingMaterialForm.exhibitor_pass_names.push({ name: '', email: '' });
    };

    const removeExhibitorPass = (index: number) => {
        marketingMaterialForm.exhibitor_pass_names.splice(index, 1);
    };

    const getStep = (type: string) => {
        const stepTypes10 = ['Kappen', 'Tassen', 'Ladekabel', 'Glasquader', 'Thermobecher', 'Erste-Hilfe-Set'];
        const stepTypes50 = ['Kulis', 'Taschen'];

        if (stepTypes10.includes(type)) return 10;
        if (stepTypes50.includes(type)) return 50;

        return 1;
    };

    const adjustStep = (type: string) => {
        // // adjust the correct step for the quantity input
        // // e.g. if the input is 2 for Kulis, the step should be 50
        // console.log(type, getStep(type));
        // marketingMaterialForm.giveaways.forEach((giveaway: any) => {
        //     console.log(giveaway);
        //     if (giveaway.type === type) {
        //         giveaway.quantity = Math.ceil(giveaway.quantity / getStep(type)) * getStep(type);
        //     }
        // });
    };
</script>

<template>
    <div class="flex flex-col gap-y-10 px-4 pb-6 pt-10">
        <!-- Banners -->
        <section class="grid grid-cols-12 gap-x-4 pb-6">
            <aside class="col-span-4 shrink-0">
                <h3 class="text-base font-bold">Banners</h3>
                <p class="mt-2 text-sm text-gray-500">Please provide the types and quantities of banners needed.</p>
            </aside>
            <form class="col-span-8 flex flex-col gap-y-6 rounded border border-gray-200 px-4 py-6">
                <div
                    class="grid grid-cols-12 items-end gap-x-4"
                    v-for="(banner, index) in marketingMaterialForm.banners"
                    :key="index">
                    <div class="col-span-8 flex flex-col">
                        <InputLabel value="Banner Type" />
                        <n-select
                            :options="
                                bannerTypeOptions.filter(
                                    (option) => !marketingMaterialForm.banners.some((b: any) => b.type === option.value)
                                )
                            "
                            placeholder="Select a banner type..."
                            v-model:value="marketingMaterialForm.banners[index].type"
                            :render-label="renderBannerTypeLabel" />
                        <InputError :message="(marketingMaterialForm.errors as any)['banners.' + index + '.type']" />
                    </div>
                    <div class="col-span-2 flex flex-col">
                        <InputLabel value="Count (max. 2)" />
                        <n-input-number
                            :min="0"
                            :max="2"
                            :disabled="!marketingMaterialForm.banners[index].type"
                            v-model:value="marketingMaterialForm.banners[index].quantity" />
                        <InputError
                            :message="(marketingMaterialForm.errors as any)['banners.' + index + '.quantity']" />
                    </div>
                    <n-button class="col-span-2" @click="marketingMaterialForm.banners.splice(index, 1)">
                        <fa-icon class="mr-2" :icon="['far', 'trash-alt']" />
                        Remove
                    </n-button>
                </div>
                <div class="col-span-12 flex justify-center">
                    <n-button
                        @click="marketingMaterialForm.banners.push({ type: '', quantity: 1 })"
                        v-if="marketingMaterialForm.banners.length !== bannerTypeOptions.length">
                        <fa-icon class="mr-2" :icon="['far', 'plus']" />
                        <span v-if="marketingMaterialForm.banners.length === 0">Add Banner</span>
                        <span v-else>Add Another Banner</span>
                    </n-button>
                </div>
            </form>
        </section>

        <!-- Roll-Ups -->
        <section class="grid grid-cols-12 gap-x-4">
            <aside class="col-span-4 shrink-0">
                <h3 class="text-base font-bold">Roll-Ups</h3>
                <p class="mt-2 text-sm text-gray-500">Please provide the types and quantities of roll-ups needed.</p>
            </aside>
            <form class="col-span-8 flex flex-col gap-y-6 rounded border border-gray-200 px-4 py-6">
                <div
                    class="grid grid-cols-12 items-end gap-x-4"
                    v-for="(rollup, index) in marketingMaterialForm.rollups"
                    :key="index">
                    <div class="col-span-8 flex flex-col">
                        <InputLabel value="Roll-Up Type" />
                        <n-select
                            :options="
                                rollupTypeOptions.filter(
                                    (option) => !marketingMaterialForm.rollups.some((r: any) => r.type === option.value)
                                )
                            "
                            v-model:value="marketingMaterialForm.rollups[index].type"
                            placeholder="Select a roll-up type..."
                            :render-label="renderRollupTypeLabel" />
                        <InputError :message="(marketingMaterialForm.errors as any)['rollups.' + index + '.type']" />
                    </div>
                    <div class="col-span-2 flex flex-col">
                        <InputLabel value="Count (max. 1)" />
                        <n-input-number
                            :min="1"
                            :max="1"
                            :disabled="!marketingMaterialForm.rollups[index].type"
                            v-model:value="marketingMaterialForm.rollups[index].quantity" />
                        <InputError
                            :message="(marketingMaterialForm.errors as any)['rollups.' + index + '.quantity']" />
                    </div>
                    <n-button class="col-span-2" @click="marketingMaterialForm.rollups.splice(index, 1)">
                        <fa-icon class="mr-2" :icon="['far', 'trash-alt']" />
                        Remove
                    </n-button>
                </div>
                <div class="col-span-12 flex justify-center">
                    <n-button
                        @click="marketingMaterialForm.rollups.push({ type: '', quantity: 1 })"
                        v-if="marketingMaterialForm.rollups.length !== bannerTypeOptions.length">
                        <fa-icon class="mr-2" :icon="['far', 'plus']" />
                        <span v-if="marketingMaterialForm.rollups.length === 0">Add Roll-Up</span>
                        <span v-else>Add Another Roll-Up</span>
                    </n-button>
                </div>
            </form>
        </section>

        <!-- Brochures -->
        <section class="grid grid-cols-12 gap-x-4">
            <aside class="col-span-4 shrink-0">
                <h3 class="text-base font-bold">Brochures</h3>
                <p class="mt-2 text-sm text-gray-500">Please provide the types and quantities of brochures needed.</p>
            </aside>
            <form class="col-span-8 flex flex-col gap-y-6 rounded border border-gray-200 px-4 py-6">
                <div v-if="marketingMaterialForm.brochures.length > 0">
                    <n-checkbox class="mt-2" v-model:checked="marketingMaterialForm.brochure_stand_needed">
                        <span class="text-sm font-semibold">Brochure Stand Needed?</span>
                    </n-checkbox>
                </div>
                <div
                    class="grid grid-cols-12 items-end gap-x-4"
                    v-for="(brochure, index) in marketingMaterialForm.brochures"
                    :key="index">
                    <div class="col-span-8 flex flex-col">
                        <InputLabel value="Brochure Type" />
                        <n-select
                            :options="
                                brochureTypeOptions.filter(
                                    (option) =>
                                        !marketingMaterialForm.brochures.some((b: any) => b.type === option.value)
                                )
                            "
                            placeholder="Select a brochure type..."
                            v-model:value="marketingMaterialForm.brochures[index].type"
                            :render-label="renderBrochureTypeLabel" />
                        <InputError :message="(marketingMaterialForm.errors as any)['brochures.' + index + '.type']" />
                    </div>
                    <div class="col-span-2 flex flex-col">
                        <InputLabel value="1 package = 40 pieces" />
                        <n-input-number
                            :min="0"
                            :disabled="!marketingMaterialForm.brochures[index].type"
                            v-model:value="marketingMaterialForm.brochures[index].quantity" />
                        <InputError
                            :message="(marketingMaterialForm.errors as any)['brochures.' + index + '.quantity']" />
                    </div>
                    <n-button class="col-span-2" @click="marketingMaterialForm.brochures.splice(index, 1)">
                        <fa-icon class="mr-2" :icon="['far', 'trash-alt']" />
                        Remove
                    </n-button>
                </div>
                <div class="col-span-12 flex justify-center">
                    <n-button
                        @click="marketingMaterialForm.brochures.push({ type: '', quantity: 1 })"
                        v-if="marketingMaterialForm.brochures.length !== bannerTypeOptions.length">
                        <fa-icon class="mr-2" :icon="['far', 'plus']" />
                        <span v-if="marketingMaterialForm.brochures.length === 0">Add Brochure</span>
                        <span v-else>Add Another Brochure</span>
                    </n-button>
                </div>
            </form>
        </section>

        <!-- Flyers -->
        <section class="grid grid-cols-12 gap-x-4">
            <aside class="col-span-4 shrink-0">
                <h3 class="text-base font-bold">Flyers</h3>
                <p class="mt-2 text-sm text-gray-500">Please provide the types and quantities of flyers needed.</p>
            </aside>
            <form class="col-span-8 flex flex-col gap-y-6 rounded border border-gray-200 px-4 py-6">
                <div
                    class="grid grid-cols-12 items-end gap-x-4"
                    v-for="(flyer, index) in marketingMaterialForm.flyers"
                    :key="index">
                    <div class="col-span-8 flex flex-col">
                        <InputLabel value="Flyer Type" />
                        <n-select
                            :options="
                                flyerTypeOptions.filter(
                                    (option) => !marketingMaterialForm.flyers.some((b: any) => b.type === option.value)
                                )
                            "
                            placeholder="Select a flyer type..."
                            v-model:value="marketingMaterialForm.flyers[index].type"
                            :render-label="renderFlyerTypeLabel" />
                        <InputError :message="(marketingMaterialForm.errors as any)['flyers.' + index + '.type']" />
                    </div>
                    <div class="col-span-2 flex flex-col">
                        <InputLabel value="1 package = 300 pieces" />
                        <n-input-number
                            :min="0"
                            :disabled="!marketingMaterialForm.flyers[index].type"
                            v-model:value="marketingMaterialForm.flyers[index].quantity" />
                        <InputError :message="(marketingMaterialForm.errors as any)['flyers.' + index + '.quantity']" />
                    </div>
                    <n-button class="col-span-2" @click="marketingMaterialForm.flyers.splice(index, 1)">
                        <fa-icon class="mr-2" :icon="['far', 'trash-alt']" />
                        Remove
                    </n-button>
                </div>
                <div class="col-span-12 flex justify-center">
                    <n-button
                        @click="marketingMaterialForm.flyers.push({ type: '', quantity: 1 })"
                        v-if="marketingMaterialForm.flyers.length !== bannerTypeOptions.length">
                        <fa-icon class="mr-2" :icon="['far', 'plus']" />
                        <span v-if="marketingMaterialForm.flyers.length === 0">Add Flyer</span>
                        <span v-else>Add Another Flyer</span>
                    </n-button>
                </div>
            </form>
        </section>

        <!-- Giveaways -->
        <section class="grid grid-cols-12 gap-x-4">
            <aside class="col-span-4 shrink-0">
                <h3 class="text-base font-bold">Giveaways</h3>
                <p class="mt-2 text-sm text-gray-500">Please provide the types and quantities of giveaways needed.</p>
            </aside>
            <form class="col-span-8 flex flex-col gap-y-6 rounded border border-gray-200 px-4 py-6">
                <div
                    class="grid grid-cols-12 items-end gap-x-4"
                    v-for="(giveaway, index) in marketingMaterialForm.giveaways"
                    :key="index">
                    <div class="col-span-8 flex flex-col">
                        <InputLabel value="Giveaway Type" />
                        <n-select
                            :options="
                                giveawayTypeOptions.filter(
                                    (option) =>
                                        !marketingMaterialForm.giveaways.some((b: any) => b.type === option.value)
                                )
                            "
                            v-model:value="marketingMaterialForm.giveaways[index].type"
                            :render-label="renderGiveawayTypeLabel" />
                        <InputError :message="(marketingMaterialForm.errors as any)['giveaways.' + index + '.type']" />
                    </div>
                    <div class="col-span-2 flex flex-col">
                        <InputLabel value="Count" />
                        <n-input-number
                            :min="0"
                            :step="getStep(marketingMaterialForm.giveaways[index].type)"
                            :disabled="!marketingMaterialForm.giveaways[index].type"
                            v-model:value="marketingMaterialForm.giveaways[index].quantity"
                            @update-value="adjustStep(giveaway.type)" />
                        <InputError
                            :message="(marketingMaterialForm.errors as any)['giveaways.' + index + '.quantity']" />
                    </div>
                    <n-button class="col-span-2" @click="marketingMaterialForm.giveaways.splice(index, 1)">
                        <fa-icon class="mr-2" :icon="['far', 'trash-alt']" />
                        Remove
                    </n-button>
                </div>
                <div class="col-span-12 flex justify-center">
                    <n-button
                        @click="marketingMaterialForm.giveaways.push({ type: '', quantity: 1 })"
                        v-if="marketingMaterialForm.giveaways.length !== bannerTypeOptions.length">
                        <fa-icon class="mr-2" :icon="['far', 'plus']" />
                        <span v-if="marketingMaterialForm.giveaways.length === 0">Add Giveaway</span>
                        <span v-else>Add Another Giveaway</span>
                    </n-button>
                </div>
            </form>
        </section>

        <!-- Data sheet holder -->
        <section class="grid grid-cols-12 gap-x-4 gap-y-8">
            <aside class="col-span-4 shrink-0">
                <h3 class="text-base font-bold">Data Sheet Stands</h3>
                <p class="mt-2 text-sm text-gray-500">How many data sheet stands are needed?</p>
            </aside>
            <div class="col-span-8 flex flex-col gap-y-6 rounded border border-gray-200 px-4 py-6">
                <div class="col-span-12 flex flex-col">
                    <InputLabel value="Data Sheet Stands Quantity" />
                    <n-input-number :min="0" v-model:value="marketingMaterialForm.data_sheet_stands_quantity" />
                    <InputError :message="marketingMaterialForm.errors.data_sheet_stands_quantity" />
                </div>
            </div>
        </section>

        <!-- Further equipment -->
        <section class="grid grid-cols-12 gap-x-4 gap-y-8">
            <aside class="col-span-4 shrink-0">
                <h3 class="text-base font-bold">Further equipment</h3>
                <p class="mt-2 text-sm text-gray-500"></p>
            </aside>
            <div class="col-span-8 flex flex-col gap-y-6 rounded border border-gray-200 px-4 py-6">
                <div class="flex flex-col">
                    <InputLabel value="Further equipment" />
                    <n-input type="textarea" :rows="5" v-model:value="marketingMaterialForm.additional_equipment" />
                    <InputError :message="marketingMaterialForm.errors.additional_equipment" />
                </div>
            </div>
        </section>

        <!-- Exhibitor Pass Names -->
        <section class="grid grid-cols-12 gap-x-4 gap-y-8">
            <aside class="col-span-4 shrink-0">
                <h3 class="text-base font-bold">Exhibitor Passes</h3>
                <p class="mt-2 text-sm text-gray-500">Who needs an exhibitor passport?</p>
            </aside>
            <div class="col-span-8 flex flex-col gap-y-6 rounded border border-gray-200 px-4 py-6">
                <div
                    class="col-span-6 flex flex-col"
                    v-for="(exhibitor_pass, index) in marketingMaterialForm.exhibitor_pass_names"
                    :key="index">
                    <div class="flex items-center gap-x-3">
                        <div class="flex-1">
                            <n-input
                                placeholder="Name"
                                v-model:value="marketingMaterialForm.exhibitor_pass_names[index].name" />
                        </div>
                        <div class="flex-1">
                            <n-input
                                placeholder="Email"
                                v-model:value="marketingMaterialForm.exhibitor_pass_names[index].email" />
                        </div>
                        <div class="shrink-0">
                            <n-button @click="removeExhibitorPass(index)">
                                <fa-icon class="mr-2" :icon="['far', 'trash-alt']" />
                                Remove
                            </n-button>
                        </div>
                    </div>
                    <InputError :message="marketingMaterialForm.errors.exhibitor_pass_names?.[index]" />
                </div>
                <div class="col-span-12 flex justify-center">
                    <n-button @click="addExhibitorPass()">
                        <fa-icon class="mr-2" :icon="['far', 'plus']" />
                        Add Exhibitor Pass
                    </n-button>
                </div>
            </div>
        </section>

        <!-- Parking Tickets Quantity -->
        <section class="grid grid-cols-12 gap-x-4 gap-y-8">
            <aside class="col-span-4 shrink-0">
                <h3 class="text-base font-bold">Parking Tickets Quantity</h3>
                <p class="mt-2 text-sm text-gray-500">How many parking tickets are needed?</p>
            </aside>
            <div class="col-span-8 flex flex-col gap-y-6 rounded border border-gray-200 px-4 py-6">
                <div class="col-span-12 flex flex-col">
                    <InputLabel value="Parking Tickets Quantity" />
                    <n-input-number :min="0" v-model:value="marketingMaterialForm.parking_tickets_quantity" />
                    <InputError :message="marketingMaterialForm.errors.parking_tickets_quantity" />
                </div>
            </div>
        </section>

        <div class="flex items-center gap-x-3 self-end">
            <n-button @click="emit('prev')">
                <fa-icon :icon="['far', 'arrow-left']" class="mr-2" />
                <span>Previous</span>
            </n-button>
            <n-button
                type="primary"
                :disabled="marketingMaterialForm.processing || marketingMaterialForm.hasErrors"
                @click="emit('next')">
                <span>Proceed</span>
                <fa-icon :icon="['far', 'arrow-right']" class="ml-2" />
            </n-button>
        </div>
    </div>
</template>
