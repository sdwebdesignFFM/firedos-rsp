<script setup lang="ts">
    import { Deferred, Head, router, usePage } from '@inertiajs/vue3';
    import { BackendResource } from '@models/backend-resource';
    import { ERPScheduledOrder } from '@models/erp-scheduled-order';
    import { OpenQuotation } from '@models/open-quotation';
    import SectionHeading from '../../Layouts/SectionHeading.vue';
    import OpenQuotationsTable from './Partials/OpenQuotationsTable.vue';
    import ScheduledOrdersTable from './Partials/ScheduledOrdersTable.vue';
    import { NSelect, SelectOption } from 'naive-ui';
    import { computed, h, onMounted, ref } from 'vue';
    import { ErpCustomer } from '@models/erp-customer';
    import { useRole } from '@composables/useRole';
    import InputLabel from '@components/InputLabel.vue';
    import { SalesRepresentative } from '@models/sales-representative';

    const props = defineProps<{
        scheduledOrders?: BackendResource<ERPScheduledOrder[]>;
        openQuotations?: BackendResource<OpenQuotation[]>;
        salesYtd: string;
        pendingTurnover: string;
        validQuotationCount: number;
        validQuotationPossibleTurnover: string;
        salesRepresentatives: BackendResource<SalesRepresentative[]>;
    }>();

    const selectedCustomer = ref<string | undefined>(undefined);
    const customersRef = ref<{ label: string; value: string }[]>([]);
    const customerName = ref<string | undefined>(undefined);
    const salesRepresentativeOptions = ref<{ label: string; value: string }[]>([]);
    const selectedSalesRepresentative = ref<string | undefined>(undefined);
    const { isAdmin, isStaff } = useRole();

    const customers = computed(() => {
        // With name and id as label
        return customersRef.value.map((customer) => ({
            id: customer.value,
            name: customer.label,
            label: customer.value + ' - ' + customer.label,
            value: customer.value,
        }));
    });

    onMounted(() => {
        salesRepresentativeOptions.value = props.salesRepresentatives.data.map((salesRepresentative) => ({
            label: salesRepresentative.name,
            value: salesRepresentative.id,
        }));

        if (getQueryParamsByName('salesRepresentative')) {
            selectedSalesRepresentative.value = getQueryParamsByName('salesRepresentative');
        }
    });

    const renderLabel = (option: SelectOption) => {
        return h('div', { class: 'flex flex-col py-1 ' }, [
            h('span', { class: 'text-xs text-gray-500' }, option.id as string),
            h('span', {}, option.name as string),
        ]);
    };

    const fetchCustomers = () => {
        window.axios.get(route('erp.customers.index')).then((response) => {
            console.log(response.data.data);
            customersRef.value = response.data.data
                .filter((customer: ErpCustomer) => {
                    console.log(customer.sales_department, getQueryParamsByName('salesRepresentative'));
                    return (
                        customer.sales_department &&
                        customer.sales_department === getQueryParamsByName('salesRepresentative')
                    );
                })
                .map((customer: ErpCustomer) => ({
                    label: customer.name,
                    value: customer.customer_id,
                }));

            if (getQueryParamsByName('erpId')) {
                selectedCustomer.value = getQueryParamsByName('erpId');
                customerName.value = customersRef.value.find(
                    (customer) => customer.value === selectedCustomer.value
                )?.label;
            }
        });
    };

    const handleCustomerChange = (value: string) => {
        customerName.value = customersRef.value.find((customer) => customer.value === value)?.label;

        router.get(
            route('dashboard', { erpId: value }),
            {},
            {
                preserveState: false,
                preserveScroll: true,
            }
        );
    };

    const handleSalesRepresentativeChange = (value: string) => {
        router.get(
            route('dashboard', { salesRepresentative: value, erpId: selectedCustomer.value }),
            {},
            {
                preserveState: false,
                preserveScroll: true,
            }
        );
    };

    const getQueryParamsByName = (name: string) => {
        const url = new URL(window.location.href);
        return url.searchParams.get(name) ?? undefined;
    };
</script>

<template>
    <Head title="Dashboard" />

    <div class="container mx-auto sm:px-6 lg:px-8 pb-12">
        <SectionHeading class="w-full shrink-0 border-b border-gray-200 pb-4" title="Dashboard">
            <div class="flex gap-2 items-center">
                <div class="w-96 flex-col flex gap-1" v-if="isAdmin || isStaff">
                    <InputLabel for="Sales representative" value="Sales representative" />
                    <n-select
                        v-model:value="selectedSalesRepresentative"
                        :options="salesRepresentativeOptions"
                        :filterable="true"
                        :clearable="true"
                        placeholder="Select Sales Representative"
                        @update:value="handleSalesRepresentativeChange" />
                </div>
                <div class="w-80 flex-col flex gap-1" v-if="isAdmin || isStaff">
                    <InputLabel for="customer" value="Customer" />
                    <n-select
                        v-model:value="selectedCustomer"
                        :options="customers"
                        :filterable="true"
                        :clearable="true"
                        :render-label="renderLabel"
                        placeholder="Select Customer"
                        @vue:mounted="fetchCustomers"
                        @update:value="handleCustomerChange" />
                </div>
            </div>
        </SectionHeading>
        <h2 v-if="selectedCustomer" class="col-span-12 text-2xl font-semibold">
            {{ customerName }}
        </h2>
        <div class="grid grid-cols-12 gap-10">
            <div class="col-span-12">
                <dl class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-3">
                    <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
                        <dt class="truncate text-sm font-medium text-gray-500">Sales YTD</dt>
                        <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">
                            {{ salesYtd }}
                        </dd>
                        <dt class="uppercase text-sm font-medium text-gray-500 mt-2 text-yellow-500">Pending</dt>
                        <dd class="text-xl font-semibold tracking-tight text-gray-500 italic">
                            {{ pendingTurnover }}
                        </dd>
                    </div>
                    <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
                        <dt class="truncate text-sm font-medium text-gray-500">Open Quotations</dt>
                        <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">
                            {{ validQuotationCount }}
                        </dd>
                        <dt class="uppercase text-sm font-medium text-gray-500 mt-2 text-yellow-500">
                            Possible Turnover
                        </dt>
                        <dd class="text-xl font-semibold tracking-tight text-gray-500 italic">
                            {{ validQuotationPossibleTurnover }}
                        </dd>
                    </div>
                </dl>
            </div>
            <!-- <div class="col-span-4">
                <DonutChart index="name" :category="'total'" :data="data" :type="'pie'" />
            </div> -->
            <Deferred data="scheduledOrders">
                <template #fallback>
                    <div class="col-span-6 gap-4">
                        <div class="flex flex-col gap-2">
                            <h2 class="text-lg font-semibold">Scheduled Orders</h2>
                            <p class="text-sm text-gray-500">
                                This table shows all scheduled orders that are ready to be shipped.
                            </p>
                        </div>
                        <div class="flex flex-col animate-pulse gap-px w-full mt-4">
                            <div class="w-full h-8 bg-gray-300/70 rounded-sm"></div>
                            <div class="w-full h-20 bg-gray-300/70 rounded-sm" v-for="i in 5" :key="i"></div>
                        </div>
                    </div>
                </template>
                <Transition name="fade">
                    <div class="col-span-6 gap-4">
                        <ScheduledOrdersTable
                            :scheduledOrders
                            :erpId="selectedCustomer"
                            :salesRepresentative="selectedSalesRepresentative" />
                    </div>
                </Transition>
            </Deferred>
            <Deferred data="openQuotations">
                <template #fallback>
                    <div class="col-span-6 gap-4">
                        <div class="flex flex-col gap-2">
                            <h2 class="text-lg font-semibold">Open Quotations</h2>
                            <p class="text-sm text-gray-500">This table shows all open quotations.</p>
                        </div>
                        <div class="flex flex-col animate-pulse gap-px w-full mt-4">
                            <div class="w-full h-8 bg-gray-300/70 rounded-sm"></div>
                            <div class="w-full h-20 bg-gray-300/70 rounded-sm" v-for="i in 5" :key="i"></div>
                        </div>
                    </div>
                </template>
                <Transition name="fade">
                    <div class="col-span-6 gap-4">
                        <OpenQuotationsTable
                            :openQuotations
                            :erpId="selectedCustomer"
                            :salesRepresentative="selectedSalesRepresentative" />
                    </div>
                </Transition>
            </Deferred>
        </div>
    </div>
</template>

<style>
    .fade-enter-active,
    .fade-leave-active {
        transition: opacity 0.3s ease;
    }

    .fade-enter-from,
    .fade-leave-to {
        opacity: 0;
    }
</style>
