<script setup lang="ts">
    import { debounce } from 'lodash';
    import { NButton, NInput, NPagination, useDialog, useMessage } from 'naive-ui';
    import { onMounted, ref } from 'vue';
    import useDateFormat from '../../../Composables/useDateFormat';
    import { Organization } from '../../../types/organization';
    import CustomerSlideOver from './CustomerSlideOver.vue';

    const organizations = ref<Organization[]>([]);
    const page = ref(1);
    const limit = ref(7);
    const searchString = ref('');
    const itemCount = ref(0);
    const customerSlideOver = ref<InstanceType<typeof CustomerSlideOver> | null>(null);

    const dialog = useDialog();
    const message = useMessage();

    onMounted(() => {
        fetchOrganizations();
    });

    function fetchOrganizations() {
        window.axios
            .get(
                route('organizations.index', {
                    limit: limit.value,
                    page: page.value,
                    withUsedStorageVolume: true,
                    q: searchString.value,
                })
            )
            .then((response) => {
                organizations.value = response.data.data;
                itemCount.value = response.data.meta.total;
            });
    }

    function changePage(newPage: number) {
        page.value = newPage;
        fetchOrganizations();
    }

    const search = debounce(() => {
        page.value = 1;
        fetchOrganizations();
    }, 500);

    function changeLimit(newLimit: number) {
        limit.value = newLimit;
        page.value = 1;
        fetchOrganizations();
    }

    function openCustomerSlideOver() {
        customerSlideOver.value?.open();
    }

    function refetchOrganizations(shouldResetPage = false) {
        if (shouldResetPage) {
            page.value = 1;
        }
        fetchOrganizations();
    }

    const deleteOrganization = (organization: Organization) => {
        dialog.error({
            title: 'Delete Organization',
            transformOrigin: 'center',
            content: `Are you sure you want to delete ${organization.name}?`,
            positiveText: 'Delete',
            negativeText: 'Cancel',
            onPositiveClick: () => {
                window.axios.delete(route('organizations.destroy', organization.id)).then(() => {
                    refetchOrganizations();
                    message.success('Organization deleted successfully');
                });
            },
        });
    };
</script>

<template>
    <CustomerSlideOver
        ref="customerSlideOver"
        @created="refetchOrganizations(true)"
        @updated="refetchOrganizations()" />
    <div class="mb-4 flex items-center justify-between">
        <div class="w-96">
            <n-input v-model:value="searchString" placeholder="Search..." :clearable="true" @update-value="search">
                <template #prefix> <fa-icon :icon="['far', 'search']" /> </template>
            </n-input>
        </div>
        <n-button type="primary" @click="openCustomerSlideOver()">Add Organization</n-button>
    </div>
    <ul role="list" class="divide-y divide-gray-100 rounded bg-white shadow">
        <li
            v-for="organization in organizations"
            :key="organization.id"
            class="flex items-center justify-between gap-x-6 px-4 py-5">
            <div class="flex items-center gap-x-4">
                <!-- <Avatar :user="organization" /> -->
                <div class="min-w-0">
                    <div class="flex items-start gap-x-3">
                        <p class="text-sm font-semibold leading-6 text-gray-900">
                            {{ organization.name }}
                            <small v-if="organization.erp_id">(#{{ organization.erp_id }})</small>
                        </p>
                        <!-- <p class="mt-0.5 whitespace-nowrap px-1.5 py-0.5 text-xs font-medium">
                            {{ organization.email }}
                        </p> -->
                    </div>
                    <div class="mt-1 flex items-center gap-x-2 text-xs leading-5 text-gray-500">
                        <p class="whitespace-nowrap">
                            Created on
                            <time :datetime="organization.created_at">{{
                                useDateFormat(organization.created_at)
                            }}</time>
                        </p>
                    </div>
                </div>
            </div>
            <div class="flex flex-none items-center gap-x-4">
                <div class="ml-6 flex items-center gap-x-3">
                    <!-- <button
                        class="hidden rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:block"
                        @click="editUser(organization)">
                        <fa-icon :icon="['far', 'edit']" />
                        <span class="sr-only">, {{ organization.name }}</span>
                    </button> -->
                    <button
                        class="hidden rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:block"
                        @click="deleteOrganization(organization)"
                        v-if="organization.users?.length === 0">
                        <fa-icon :icon="['far', 'trash']" />
                        <span class="sr-only">, {{ organization.name }}</span>
                    </button>
                </div>
            </div>
        </li>
    </ul>
    <div class="mt-6 flex justify-center">
        <n-pagination
            v-model:page="page"
            v-model:page-size="limit"
            :item-count="itemCount"
            :page-sizes="[7, 14, 21, 28]"
            show-size-picker
            @update:page="changePage"
            @update:page-size="changeLimit" />
    </div>
</template>
