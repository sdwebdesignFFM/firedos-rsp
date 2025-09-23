<script setup lang="ts">
    import { Deferred, Head, router } from '@inertiajs/vue3';
    import { BackendResource } from '@models/backend-resource';
    import { ERPScheduledOrder } from '@models/erp-scheduled-order';
    import { ERPProject } from '@models/erp-project';
    import { OpenQuotation } from '@models/open-quotation';
    import SectionHeading from '../../Layouts/SectionHeading.vue';
    import OpenQuotationsTable from './Partials/OpenQuotationsTable.vue';
    import ScheduledOrdersTable from './Partials/ScheduledOrdersTable.vue';
    import ERPProjectsTable from './Partials/ERPProjectsTable.vue';
    import { NSelect, SelectOption } from 'naive-ui';
    import { h, onMounted, ref } from 'vue';
    import { ErpCustomer } from '@models/erp-customer';
    import { useRole } from '@composables/useRole';
    import InputLabel from '@components/InputLabel.vue';
    import { SalesRepresentative } from '@models/sales-representative';

    const props = defineProps<{
        scheduledOrders?: BackendResource<ERPScheduledOrder[]>;
        openQuotations?: BackendResource<OpenQuotation[]>;
        erpProjects?: BackendResource<ERPProject[]>;
        salesYtd: string;
        pendingTurnover: string;
        validQuotationCount: number;
        validQuotationPossibleTurnover: string;
        salesRepresentatives: BackendResource<SalesRepresentative[]>;
        customers: BackendResource<ErpCustomer[]>;
        projectStatuses: string[];
        projectPhases: string[];
    }>();

    const selectedCustomer = ref<string | undefined>(undefined);
    const customerName = ref<string | undefined>(undefined);
    const salesRepresentativeOptions = ref<{ label: string; value: string }[]>([]);
    const selectedSalesRepresentative = ref<string | undefined>(undefined);
    const { isAdmin, isStaff } = useRole();

    const customerOptions = ref<{ id: string; name: string; label: string; value: string }[]>([]);

    onMounted(() => {
        salesRepresentativeOptions.value = props.salesRepresentatives.data.map((salesRepresentative) => ({
            label: salesRepresentative.name,
            value: salesRepresentative.id,
        }));

        setCustomerOptions();
        updateSelectedQueryParams();
    });

    const setCustomerOptions = () => {
        customerOptions.value = props.customers.data.map((customer) => ({
            id: customer.customer_id,
            name: customer.name,
            label: customer.customer_id + ' - ' + customer.name,
            value: customer.customer_id,
        }));
    };

    const renderLabel = (option: SelectOption) => {
        return h('div', { class: 'flex flex-col py-1 ' }, [
            h('span', { class: 'text-xs text-gray-500' }, option.id as string),
            h('span', {}, option.name as string),
        ]);
    };

    const handleCustomerChange = (value: string) => {
        customerName.value = props.customers.data.find((customer) => customer.customer_id === value)?.name;

        router.get(
            route('dashboard', { erpId: value, salesRepresentative: selectedSalesRepresentative.value }),
            {},
            {
                preserveState: false,
                preserveScroll: true,
            }
        );

        setCustomerOptions();
        updateSelectedQueryParams();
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

        setCustomerOptions();
        updateSelectedQueryParams();
    };

    const updateSelectedQueryParams = () => {
        if (getQueryParamsByName('salesRepresentative')) {
            selectedSalesRepresentative.value = getQueryParamsByName('salesRepresentative');
        }

        if (getQueryParamsByName('erpId')) {
            selectedCustomer.value = getQueryParamsByName('erpId');
        }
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
                        :options="customerOptions"
                        :filterable="true"
                        :clearable="true"
                        :render-label="renderLabel"
                        placeholder="Select Customer"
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

            <!-- ERP Projects Section - Admin Only -->
            <div v-if="isAdmin" class="col-span-12 mt-6">
                <Deferred data="erpProjects">
                    <template #fallback>
                        <div class="gap-4">
                            <div class="flex flex-col gap-2">
                                <h2 class="text-lg font-semibold">ERP Projects</h2>
                                <p class="text-sm text-gray-500">Overview of all projects from the ERP system.</p>
                            </div>
                            <div class="flex flex-col animate-pulse gap-px w-full mt-4">
                                <div class="w-full h-8 bg-gray-300/70 rounded-sm"></div>
                                <div class="w-full h-20 bg-gray-300/70 rounded-sm" v-for="i in 7" :key="i"></div>
                            </div>
                        </div>
                    </template>
                    <Transition name="fade">
                        <div class="gap-4">
                            <ERPProjectsTable
                                :erpProjects
                                :erpId="selectedCustomer"
                                :salesRepresentative="selectedSalesRepresentative"
                                :projectStatuses="props.projectStatuses"
                                :projectPhases="props.projectPhases" />
                        </div>
                    </Transition>
                </Deferred>
            </div>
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
