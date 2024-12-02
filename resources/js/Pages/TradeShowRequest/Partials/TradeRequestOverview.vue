<script setup lang="ts">
    import { NButton } from 'naive-ui';
    import { useTradeShowForm } from './SharedForm';
    import dayjs from 'dayjs';
    import { TradeShowRequestMaterial } from '@models/trade-show-request-material';
    const emit = defineEmits(['confirm', 'prev']);

    const props = defineProps<{
        tradeShowRequestMaterials: TradeShowRequestMaterial[];
    }>();

    const { showInformationForm, marketingMaterialForm, contactInformationForm } = useTradeShowForm();

    const getMaterial = (id: number) => {
        return props.tradeShowRequestMaterials.find((material) => material.id === id);
    };
</script>

<template>
    <div class="flex flex-col gap-y-6 px-4 pb-6 pt-10">
        <!-- Contact Information -->
        <section class="pb-10 border-b border-gray-200">
            <h2 class="font-semibold text-lg">Contact Information</h2>
            <ul class="mt-4 w-1/2 flex flex-col gap-y-1">
                <li class="grid grid-cols-2">
                    <span class="font-semibold col-span-1">First Name:</span>
                    <span>{{ contactInformationForm.first_name }}</span>
                </li>
                <li class="grid grid-cols-2">
                    <span class="font-semibold col-span-1">Last Name:</span> {{ contactInformationForm.last_name }}
                </li>
                <li class="grid grid-cols-2">
                    <span class="font-semibold col-span-1">Email:</span> {{ contactInformationForm.email }}
                </li>
            </ul>
        </section>

        <!-- Show Information -->
        <section class="pb-10 border-b border-gray-200">
            <h2 class="font-semibold text-lg">Show Information</h2>
            <ul class="mt-4 w-1/2 flex flex-col gap-y-1">
                <li class="grid grid-cols-2">
                    <span class="font-semibold col-span-1">Trade Show name:</span>
                    <span>{{ showInformationForm.trade_show_name }}</span>
                </li>
                <li class="grid grid-cols-2">
                    <span class="font-semibold col-span-1">Location:</span> {{ showInformationForm.location }}
                </li>
                <li class="grid grid-cols-2">
                    <span class="font-semibold col-span-1">Event Period:</span>
                    {{ dayjs(showInformationForm.starts_at).format('YYYY-MM-DD') }} -
                    {{ dayjs(showInformationForm.ends_at).format('YYYY-MM-DD') }}
                </li>
                <li class="grid grid-cols-2">
                    <span class="font-semibold col-span-1">Present Exhibits:</span>
                    <ul class="flex flex-col list-disc gap-y-2">
                        <li v-for="exhibit in showInformationForm.exhibits">
                            {{ getMaterial(exhibit)?.name }}
                        </li>
                    </ul>
                </li>
                <li class="grid grid-cols-2">
                    <span class="font-semibold col-span-1">Tools Needed:</span>
                    <ul class="flex flex-col gap-y-2 list-disc">
                        <li v-for="tool in showInformationForm.tools">{{ tool }}</li>
                    </ul>
                </li>
                <li class="grid grid-cols-2">
                    <span class="font-semibold col-span-1">Shipping Method:</span>
                    {{ showInformationForm.shipping_method }}
                </li>
            </ul>
        </section>

        <!-- Marketing Materials -->
        <section class="pb-10 border-b border-gray-200">
            <h2 class="font-semibold text-lg">Marketing Materials</h2>
            <ul class="mt-4 w-1/2 flex flex-col gap-y-4">
                <li class="grid grid-cols-2">
                    <span class="font-semibold col-span-1">Banners:</span>
                    <ul class="flex flex-col gap-y-2">
                        <li v-for="banner in marketingMaterialForm.banners" :key="banner.id" class="flex flex-col">
                            <span>
                                <strong>{{ banner.quantity }}x</strong> {{ getMaterial(banner.id)?.name }}
                            </span>
                            <span>({{ getMaterial(banner.id)?.material_number }})</span>
                        </li>
                    </ul>
                </li>
                <li class="grid grid-cols-2">
                    <span class="font-semibold col-span-1">Roll-Ups:</span>
                    <ul class="flex flex-col gap-y-2">
                        <li v-for="rollup in marketingMaterialForm.rollups" :key="rollup.id" class="flex flex-col">
                            <span>
                                <strong>{{ rollup.quantity }}x</strong> {{ getMaterial(rollup.id)?.name }}
                            </span>
                            <span>({{ getMaterial(rollup.id)?.material_number }})</span>
                        </li>
                    </ul>
                </li>
                <li class="grid grid-cols-2">
                    <span class="font-semibold col-span-1">Brochures:</span>
                    <ul class="flex flex-col gap-y-2">
                        <li
                            v-for="brochure in marketingMaterialForm.brochures"
                            :key="brochure.id"
                            class="flex flex-col">
                            <span>
                                <strong>{{ brochure.quantity }}x</strong> {{ getMaterial(brochure.id)?.name }}
                            </span>
                            <span>({{ getMaterial(brochure.id)?.material_number }})</span>
                        </li>
                    </ul>
                </li>
                <li class="grid grid-cols-2">
                    <span class="font-semibold col-span-1">Brochure Stand needed:</span>
                    <span>{{ marketingMaterialForm.brochure_stand_needed ? 'Yes' : 'No' }}</span>
                </li>
                <li class="grid grid-cols-2">
                    <span class="font-semibold col-span-1">Flyers:</span>
                    <ul class="flex flex-col gap-y-2">
                        <li v-for="flyer in marketingMaterialForm.flyers" :key="flyer.id" class="flex flex-col">
                            <span>
                                <strong>{{ flyer.quantity }}x</strong> {{ getMaterial(flyer.id)?.name }}
                            </span>
                            <span>({{ getMaterial(flyer.id)?.material_number }})</span>
                        </li>
                    </ul>
                </li>
                <li class="grid grid-cols-2">
                    <span class="font-semibold col-span-1">Giveaways:</span>
                    <ul class="flex flex-col gap-y-2">
                        <li
                            v-for="giveaway in marketingMaterialForm.giveaways"
                            :key="giveaway.id"
                            class="flex flex-col">
                            <span>
                                <strong>{{ giveaway.quantity }}x</strong> {{ getMaterial(giveaway.id)?.name }}
                            </span>
                            <span>({{ getMaterial(giveaway.id)?.material_number }})</span>
                        </li>
                    </ul>
                </li>
                <li class="grid grid-cols-2">
                    <span class="font-semibold col-span-1">Data Sheet Stands:</span>
                    <ul>
                        <li>
                            <span
                                ><strong>{{ marketingMaterialForm.data_sheet_stands_quantity }}x</strong> Data Sheet
                                Stands</span
                            >
                        </li>
                    </ul>
                </li>
                <li class="grid grid-cols-2">
                    <span class="font-semibold col-span-1">Additional Equipment:</span>
                    <span>{{ marketingMaterialForm.additional_equipment }}</span>
                </li>
                <li class="grid grid-cols-2">
                    <span class="font-semibold col-span-1">Exhibitor Pass Names:</span>
                    <ul>
                        <li
                            v-for="(exhibitor_pass_name, index) in marketingMaterialForm.exhibitor_pass_names"
                            :key="index">
                            <span>{{ exhibitor_pass_name.name }} ({{ exhibitor_pass_name.email }})</span>
                        </li>
                    </ul>
                </li>
                <li class="grid grid-cols-2">
                    <span class="font-semibold col-span-1">Parking Tickets Quantity:</span>
                    <span>{{ marketingMaterialForm.parking_tickets_quantity }}</span>
                </li>
            </ul>
        </section>

        <div class="flex items-center gap-x-3 self-end">
            <n-button @click="emit('prev')">
                <fa-icon :icon="['far', 'arrow-left']" class="mr-2" />
                <span>Previous</span>
            </n-button>
            <n-button type="primary" @click="emit('confirm')">
                <span>Confirm</span>
            </n-button>
        </div>
    </div>
</template>
