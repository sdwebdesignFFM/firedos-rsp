<script setup lang="ts">
    import { router } from '@inertiajs/vue3';
    import { User } from '@models/user';
    import { debounce } from 'lodash';
    import { NButton, NInput, NPagination, NProgress, NTag, useDialog, useMessage } from 'naive-ui';
    import { onMounted, ref } from 'vue';
    import Avatar from '@/Components/Avatar.vue';
    import RoleTag from '@/Components/RoleTag.vue';
    import OnlineIndicator from '@/Components/OnlineIndicator.vue';
    import useDateFormat from '@/Composables/useDateFormat';
    import { useReadableFileSize } from '@/Composables/useReadableFileSize';
    import { useOnlineUsers } from '@/Composables/useOnlineUsers';
    import UserSlideOver from './UserSlideOver.vue';

    const users = ref<User[]>([]);
    const page = ref(1);
    const limit = ref(7);
    const searchString = ref('');
    const itemCount = ref(0);
    const dialog = useDialog();
    const message = useMessage();
    const userSlideOver = ref<InstanceType<typeof UserSlideOver>>();

    // Initialize online users tracking (only for admins)
    const { isUserOnline, onlineUsers } = useOnlineUsers();

    onMounted(() => {
        fetchUsers();
    });

    const fetchUsers = () => {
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
    };

    function changePage(newPage: number) {
        page.value = newPage;
        fetchUsers();
    }

    const search = debounce(() => {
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
                        refetchUsers();
                        message.success('User deleted successfully.');
                    },
                });
            },
        });
    }

    function refetchUsers(shouldResetPage = false) {
        if (shouldResetPage) {
            page.value = 1;
        }

        fetchUsers();
    }
</script>

<template>
    <UserSlideOver ref="userSlideOver" @created="refetchUsers(true)" @updated="refetchUsers()" />
    <div class="mb-4 flex items-center justify-between">
        <div class="w-96">
            <n-input v-model:value="searchString" placeholder="Search..." :clearable="true" @update-value="search">
                <template #prefix> <fa-icon :icon="['far', 'search']" /> </template>
            </n-input>
        </div>
        <n-button type="primary" @click="openUserSlideOver">Create User</n-button>
    </div>
    <ul role="list" class="divide-y divide-gray-100 rounded bg-white shadow">
        <li class="grid items-center grid-cols-12 gap-x-6 px-4 py-2 bg-gray-50">
            <div class="col-span-7 font-semibold uppercase text-xs">Name</div>
            <div class="col-span-2 font-semibold uppercase text-xs">Role</div>
            <div class="col-span-2 font-semibold uppercase text-xs">Used Storage</div>
            <div class="col-span-1 font-semibold uppercase text-xs text-right">Actions</div>
        </li>
        <li v-for="user in users" :key="user.id" class="grid items-center grid-cols-12 gap-x-6 px-4 py-4">
            <div class="flex items-center gap-x-4 col-span-7">
                <div class="relative">
                    <Avatar :user="user" />
                    <OnlineIndicator
                        :is-online="isUserOnline(user.id)"
                        :last-activity-at="user.last_activity_at"
                        size="size-3"
                        class="absolute bottom-1.5 -right-0.5" />
                </div>
                <div class="min-w-0">
                    <div class="flex items-start gap-x-3">
                        <p class="text-sm font-semibold leading-6 text-gray-900">{{ user.name }}</p>
                        <p
                            class="mt-0.5 whitespace-nowrap px-1.5 py-0.5 text-xs font-medium"
                            v-if="user.role === 'partner'">
                            ({{ user.organization?.name }})
                        </p>
                    </div>
                    <div
                        class="mt-1 flex items-center gap-x-2 text-xs leading-5 text-gray-500 divide-x divide-gray-300">
                        <p class="whitespace-nowrap">
                            Created on <time :datetime="user.created_at">{{ useDateFormat(user.created_at) }}</time>
                        </p>
                        <p class="whitespace-nowrap pl-2">
                            {{ user.email }}
                        </p>
                        <p class="whitespace-nowrap pl-2">
                            <OnlineIndicator
                                :is-online="isUserOnline(user.id)"
                                :last-activity-at="user.last_activity_at || user.last_login_at"
                                size="size-2.5"
                                :show-text="true" />
                        </p>
                        <p class="whitespace-nowrap pl-2">
                            <span class="mr-1">GDPR accepted:</span>
                            <span v-if="user.gdpr_accepted_at">{{ user.gdpr_accepted_at }}</span>
                            <span class="italic" v-else>Not accepted</span>
                        </p>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-x-2 col-span-2">
                <n-tag type="info" size="small" v-if="user.has_pending_invitation">Pending Invite</n-tag>
                <RoleTag :role="user.role" />
            </div>
            <div class="whitespace-nowrap col-span-2">
                Used storage volume
                <n-progress
                    type="line"
                    :percentage="(100 / 100000000) * user.used_storage_volume"
                    :show-indicator="false" />
                <time :datetime="user.created_at">{{ useReadableFileSize(user.used_storage_volume) }} von 100MB</time>
            </div>
            <div class="flex flex-none items-center gap-x-4 col-span-1 justify-end">
                <div class="flex items-center gap-x-3">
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
