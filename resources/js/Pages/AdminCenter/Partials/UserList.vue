<script setup lang="ts">
    import { Menu, MenuButton, MenuItem, MenuItems } from '@headlessui/vue';
    import { ref, onMounted } from 'vue';
    import { Link, router } from '@inertiajs/vue3';
    import { User } from '../../../types/User';
    import { NPagination, NProgress, NButton, useDialog, useMessage, NInput } from 'naive-ui';
    import useDateFormat from '../../../Composables/useDateFormat';
    import { useReadableFileSize } from '../../../Composables/useReadableFileSize';
    import UserSlideOver from './UserSlideOver.vue';
    import Avatar from '../../../Components/Avatar.vue';
    import { debounce } from 'lodash';

    const users = ref<User[]>([]);
    const page = ref(1);
    const limit = ref(7);
    const searchString = ref('');
    const itemCount = ref(0);
    const dialog = useDialog();
    const message = useMessage();
    const userSlideOver = ref<InstanceType<typeof UserSlideOver>>();

    onMounted(() => {
        fetchUsers();
    });

    function fetchUsers() {
        window.axios
            .get(
                route('users.index', {
                    limit: limit.value,
                    page: page.value,
                    withUsedStorageVolume: true,
                    q: searchString.value,
                })
            )
            .then((response) => {
                users.value = response.data.data;
                itemCount.value = response.data.meta.total;
            });
    }

    function changePage(newPage: number) {
        page.value = newPage;
        fetchUsers();
    }

    const search = debounce(() => {
        console.log('search');

        page.value = 1;
        fetchUsers();
    }, 500);

    function changeLimit(newLimit: number) {
        limit.value = newLimit;
        page.value = 1;
        fetchUsers();
    }

    function openUserSlideOver() {
        userSlideOver.value?.open();
    }

    function editUser(user: User) {
        userSlideOver.value?.open(user);
    }

    function deleteUser(user: User) {
        dialog.warning({
            title: 'Delete user',
            transformOrigin: 'center',
            content: `Are you sure you want to delete ${user.name}?`,
            positiveText: 'Delete',
            positiveButtonProps: { type: 'primary', size: 'medium' },
            negativeText: 'Cancel',
            negativeButtonProps: { type: 'tertiary', size: 'medium' },
            onPositiveClick: () => {
                router.delete(route('users.destroy', user.id), {
                    preserveScroll: true,
                    onSuccess: () => {
                        page.value = 1;
                        fetchUsers();
                        message.success('User deleted successfully.');
                    },
                });
            },
        });
    }
</script>

<template>
    <UserSlideOver ref="userSlideOver" />
    <div class="mb-4 flex items-center justify-between">
        <div class="w-96">
            <n-input v-model:value="searchString" placeholder="Search..." :clearable="true" @update-value="search">
                <template #prefix> <fa-icon :icon="['far', 'search']" /> </template>
            </n-input>
        </div>
        <n-button type="primary" @click="openUserSlideOver">Create user</n-button>
    </div>
    <ul role="list" class="divide-y divide-gray-100 rounded bg-white shadow">
        <li v-for="user in users" :key="user.id" class="flex items-center justify-between gap-x-6 px-4 py-5">
            <div class="flex items-center gap-x-4">
                <Avatar :user="user" />
                <div class="min-w-0">
                    <div class="flex items-start gap-x-3">
                        <p class="text-sm font-semibold leading-6 text-gray-900">{{ user.name }}</p>
                        <p class="mt-0.5 whitespace-nowrap px-1.5 py-0.5 text-xs font-medium">
                            {{ user.email }}
                        </p>
                    </div>
                    <div class="mt-1 flex items-center gap-x-2 text-xs leading-5 text-gray-500">
                        <p class="whitespace-nowrap">
                            Created on <time :datetime="user.created_at">{{ useDateFormat(user.created_at) }}</time>
                        </p>
                    </div>
                </div>
            </div>

            <div class="flex flex-none items-center gap-x-4">
                <p class="whitespace-nowrap">
                    Used storage volume
                    <n-progress
                        type="line"
                        :percentage="(100 / 100000000) * user.used_storage_volume"
                        :show-indicator="false" />
                    <time :datetime="user.created_at"
                        >{{ useReadableFileSize(user.used_storage_volume) }} von 100MB</time
                    >
                </p>
                <div class="ml-6 flex items-center gap-x-3">
                    <button
                        class="hidden rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:block"
                        @click="editUser(user)">
                        <fa-icon :icon="['far', 'edit']" />
                        <span class="sr-only">, {{ user.name }}</span>
                    </button>
                    <button
                        class="hidden rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:block"
                        @click="deleteUser(user)">
                        <fa-icon :icon="['far', 'trash']" />
                        <span class="sr-only">, {{ user.name }}</span>
                    </button>
                </div>
                <Menu as="div" class="relative flex-none">
                    <MenuButton class="-m-2.5 block p-2.5 text-gray-500 hover:text-gray-900">
                        <span class="sr-only">Open options</span>
                        <!-- <EllipsisVerticalIcon class="h-5 w-5" aria-hidden="true" /> -->
                    </MenuButton>
                    <transition
                        enter-active-class="transition ease-out duration-100"
                        enter-from-class="transform opacity-0 scale-95"
                        enter-to-class="transform opacity-100 scale-100"
                        leave-active-class="transition ease-in duration-75"
                        leave-from-class="transform opacity-100 scale-100"
                        leave-to-class="transform opacity-0 scale-95">
                        <MenuItems
                            class="absolute right-0 z-10 mt-2 w-32 origin-top-right rounded-md bg-white py-2 shadow-lg ring-1 ring-gray-900/5 focus:outline-none">
                            <MenuItem v-slot="{ active }">
                                <a
                                    href="#"
                                    :class="[
                                        active ? 'bg-gray-50' : '',
                                        'block px-3 py-1 text-sm leading-6 text-gray-900',
                                    ]"
                                    >Edit<span class="sr-only">, {{ user.name }}</span></a
                                >
                            </MenuItem>
                            <MenuItem v-slot="{ active }">
                                <a
                                    href="#"
                                    :class="[
                                        active ? 'bg-gray-50' : '',
                                        'block px-3 py-1 text-sm leading-6 text-gray-900',
                                    ]"
                                    >Move<span class="sr-only">, {{ user.name }}</span></a
                                >
                            </MenuItem>
                            <MenuItem v-slot="{ active }">
                                <a
                                    href="#"
                                    :class="[
                                        active ? 'bg-gray-50' : '',
                                        'block px-3 py-1 text-sm leading-6 text-gray-900',
                                    ]"
                                    >Delete<span class="sr-only">, {{ user.name }}</span></a
                                >
                            </MenuItem>
                        </MenuItems>
                    </transition>
                </Menu>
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
