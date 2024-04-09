<script setup lang="ts">
    import { Group } from '@/types/group';
    import { debounce } from 'lodash';
    import { ref, onMounted } from 'vue';
    import { NButton, NInput, NPagination, useDialog, useMessage } from 'naive-ui';
    import { router } from '@inertiajs/vue3';
    import GroupSlideOver from './GroupSlideOver.vue';

    const groups = ref<Group[]>([]);
    const itemCount = ref(0);
    const dialog = useDialog();
    const message = useMessage();
    const page = ref(1);
    const limit = ref(7);
    const searchString = ref('');
    const groupSlideOver = ref<InstanceType<typeof GroupSlideOver>>();

    onMounted(() => {
        fetchGroups();
    });

    const fetchGroups = () => {
        window.axios
            .get(
                route('groups.index', {
                    limit: limit.value,
                    page: page.value,
                    withUsedStorageVolume: true,
                    q: searchString.value,
                })
            )
            .then((response) => {
                groups.value = response.data.data;
                itemCount.value = response.data.meta.total;
            });
    };

    const changePage = (newPage: number) => {
        page.value = newPage;
        fetchGroups();
    };

    const search = debounce(() => {
        page.value = 1;
        fetchGroups();
    }, 500);

    const changeLimit = (newLimit: number) => {
        limit.value = newLimit;
        page.value = 1;
        fetchGroups();
    };

    const openGroupSlideOver = () => {
        groupSlideOver.value?.open();
    };

    const editGroup = (group: Group) => {
        groupSlideOver.value?.open(group);
    };

    const deleteGroup = (group: Group) => {
        dialog.warning({
            title: 'Delete user',
            transformOrigin: 'center',
            content: `Are you sure you want to delete ${group.name}? Users in this group will loose access to assigned resources.`,
            positiveText: 'Delete',
            positiveButtonProps: { type: 'primary', size: 'medium' },
            negativeText: 'Cancel',
            negativeButtonProps: { type: 'tertiary', size: 'medium' },
            onPositiveClick: () => {
                router.delete(route('groups.destroy', group.id), {
                    preserveScroll: true,
                    onSuccess: () => {
                        refetchGroups();
                        message.success('User deleted successfully.');
                    },
                });
            },
        });
    };

    function refetchGroups(shouldResetPage = false) {
        if (shouldResetPage) {
            page.value = 1;
        }

        fetchGroups();
    }
</script>

<template>
    <GroupSlideOver ref="groupSlideOver" @created="refetchGroups(true)" @updated="refetchGroups()" />
    <div class="mb-4 flex items-center justify-between">
        <div class="w-96">
            <n-input v-model:value="searchString" placeholder="Search..." :clearable="true" @update-value="search">
                <template #prefix> <fa-icon :icon="['far', 'search']" /> </template>
            </n-input>
        </div>
        <n-button type="primary" @click="openGroupSlideOver">Create Group</n-button>
    </div>
    <ul role="list" class="divide-y divide-gray-100 rounded bg-white shadow">
        <li v-for="group in groups" :key="group.id" class="flex items-center justify-between gap-x-6 px-4 py-5">
            <div class="flex items-center gap-x-4">
                <div class="min-w-0">
                    <div class="flex items-start gap-x-3">
                        <p class="text-sm font-semibold leading-6 text-gray-900">{{ group.name }}</p>
                        <p class="mt-0.5 whitespace-nowrap px-1.5 py-0.5 text-xs font-medium">
                            ({{ group.users_count }} users)
                        </p>
                    </div>
                    <!-- <div class="mt-1 flex items-center gap-x-2 text-xs leading-5 text-gray-500">
                        <p class="whitespace-nowrap">
                            Created on <time :datetime="group.created_at">{{ useDateFormat(group.created_at) }}</time>
                        </p>
                        <p class="whitespace-nowrap">
                            {{ group.email }}
                        </p>
                    </div> -->
                </div>
            </div>
            <div class="flex flex-none items-center gap-x-4">
                <!-- <div>
                    <RoleTag :role="group.role" />
                </div> -->
                <div class="ml-6 flex items-center gap-x-3">
                    <button
                        class="hidden rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:block"
                        @click="editGroup(group)">
                        <fa-icon :icon="['far', 'edit']" />
                        <span class="sr-only">, {{ group.name }}</span>
                    </button>
                    <button
                        class="hidden rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:block"
                        @click="deleteGroup(group)">
                        <fa-icon :icon="['far', 'trash']" />
                        <span class="sr-only">, {{ group.name }}</span>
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
