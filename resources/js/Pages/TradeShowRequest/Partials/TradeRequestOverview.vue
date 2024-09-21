<script setup lang="ts">
    import { NButton } from 'naive-ui';
    import { useTradeShowForm } from './SharedForm';
    import dayjs from 'dayjs';
    const emit = defineEmits(['confirm', 'prev']);

    const { showInformationForm, marketingMaterialForm, contactInformationForm } = useTradeShowForm();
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
                        <li v-for="exhibit in showInformationForm.exhibits_details">
                            {{ exhibit }}
                        </li>
                    </ul>
                </li>
                <li class="grid grid-cols-2">
                    <span class="font-semibold col-span-1">Tools Needed:</span>
                    {{ showInformationForm.tools_needed }}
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
                    <ul>
                        <li v-for="banner in marketingMaterialForm.banners" :key="banner.type">
                            <span
                                ><strong>x{{ banner.quantity }}</strong> {{ banner.type }}</span
                            >
                        </li>
                    </ul>
                </li>
                <li class="grid grid-cols-2">
                    <span class="font-semibold col-span-1">Roll-Ups:</span>
                    <ul>
                        <li v-for="rollup in marketingMaterialForm.rollups" :key="rollup.type">
                            <span
                                ><strong>x{{ rollup.quantity }}</strong> {{ rollup.type }}</span
                            >
                        </li>
                    </ul>
                </li>
                <li class="grid grid-cols-2">
                    <span class="font-semibold col-span-1">Brochures:</span>
                    <ul>
                        <li v-for="brochure in marketingMaterialForm.brochures" :key="brochure.type">
                            <span
                                ><strong>x{{ brochure.quantity }}</strong> {{ brochure.type }}</span
                            >
                        </li>
                    </ul>
                </li>
                <li class="grid grid-cols-2">
                    <span class="font-semibold col-span-1">Brochure Stand needed:</span>
                    <span>{{ marketingMaterialForm.brochure_stand_needed ? 'Yes' : 'No' }}</span>
                </li>
                <li class="grid grid-cols-2">
                    <span class="font-semibold col-span-1">Flyers:</span>
                    <ul>
                        <li v-for="flyer in marketingMaterialForm.flyers" :key="flyer.type">
                            <span
                                ><strong>x{{ flyer.quantity }}</strong> {{ flyer.type }}</span
                            >
                        </li>
                    </ul>
                </li>
                <li class="grid grid-cols-2">
                    <span class="font-semibold col-span-1">Giveaways:</span>
                    <ul>
                        <li v-for="giveaway in marketingMaterialForm.giveaways" :key="giveaway.type">
                            <span
                                ><strong>x{{ giveaway.quantity }}</strong> {{ giveaway.type }}</span
                            >
                        </li>
                    </ul>
                </li>
                <li class="grid grid-cols-2">
                    <span class="font-semibold col-span-1">Documentation Stands:</span>
                    <ul>
                        <li
                            v-for="documentation_stand in marketingMaterialForm.documentation_stands"
                            :key="documentation_stand.type">
                            <span
                                ><strong>x{{ documentation_stand.quantity }}</strong>
                                {{ documentation_stand.type }}</span
                            >
                        </li>
                    </ul>
                </li>
                <li class="grid grid-cols-2">
                    <span class="font-semibold col-span-1">Table Cloth Quantity:</span>
                    <span>{{ marketingMaterialForm.table_cloth_quantity }}</span>
                </li>
                <li class="grid grid-cols-2">
                    <span class="font-semibold col-span-1">Additional Equipment:</span>
                    <span>{{ marketingMaterialForm.additional_equipment }}</span>
                </li>
                <li class="grid grid-cols-2">
                    <span class="font-semibold col-span-1">Exhibitor Pass Names:</span>
                    <ul>
                        <li
                            v-for="exhibitor_pass_name in marketingMaterialForm.exhibitor_pass_names"
                            :key="exhibitor_pass_name">
                            <span>{{ exhibitor_pass_name }}</span>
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
