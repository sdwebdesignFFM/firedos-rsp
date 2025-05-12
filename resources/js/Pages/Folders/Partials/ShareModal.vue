<script setup lang="ts">
    import Avatar from '@/Components/Avatar.vue';
    import DynamicTags from '@/Components/DynamicTags.vue';
    import InputError from '@/Components/InputError.vue';
    import InputLabel from '@/Components/InputLabel.vue';
    import { ExternalUser } from '@/types/external-user';
    import { File } from '@/types/file';
    import { Folder } from '@/types/folder';
    import { Group } from '@/types/group';
    import { Share, SharePermission } from '@/types/share';
    import { useForm } from '@inertiajs/vue3';
    import { User } from '@models/user';
    import { NButton, NInput, NModal, NPopselect, useMessage } from 'naive-ui';
    import { computed, ref, watch } from 'vue';

    const users = ref<User[]>([]);
    const groups = ref<Group[]>([]);
    const fileOrFolderRef = ref<File | Folder | null>(null);
    const isFile = ref(false);
    const showModal = ref(false);
    const isEditMode = ref(false);
    const message = useMessage();

    const filteredUsers = computed(() => {
        return users.value.filter((user) => {
            return !updatedShareForm.userShares.some((share) => share.internal_user_id === user.id);
        });
    });

    const filteredGroups = computed(() => {
        return groups.value.filter((group) => {
            return !updatedShareForm.groupShares.some((share) => share.group_id === group.id);
        });
    });

    // TODO: temp fix for Share[] type: https://github.com/inertiajs/inertia/pull/2181
    const newShareForm = useForm({
        message: '',
        userShares: [] as any[],
        groupShares: [] as any[],
        permission: 'read',
    });

    // TODO: temp fix for Share[] type: https://github.com/inertiajs/inertia/pull/2181
    const updatedShareForm = useForm({
        userShares: [] as {
            id: number;
            permission: SharePermission;
            internal_user_id?: number;
            external_email?: string;
            shared_with_user?: User;
            external_user?: ExternalUser;
        }[] as any[],
        groupShares: [] as {
            id: number;
            permission: SharePermission;
            group_id?: number;
            shared_with_group?: Group;
        }[] as any[],
    });

    const permissionOptions = ref<{ value: string; label: string }[]>([
        { value: 'read', label: 'Read' },
        { value: 'write', label: 'Write' },
        { value: 'delete', label: 'Delete' },
        { value: 'remove', label: 'Remove Permission' },
    ]);

    defineExpose({
        showModal: (fileOrFolder?: File | Folder) => {
            if (!fileOrFolder) {
                return;
            }

            if ('folder_id' in fileOrFolder) {
                isFile.value = true;
            }

            fileOrFolderRef.value = fileOrFolder;
            isEditMode.value = true;
            updatedShareForm.userShares = fileOrFolder.shares
                .filter((share) => !share.group_id)
                .map((share) => {
                    return {
                        id: share.id,
                        permission: share.permission,
                        internal_user_id: share.shared_with_user?.id,
                        external_email: share.shared_with_external_user?.email,
                        shared_with_user: share.shared_with_user,
                        external_user: share.shared_with_external_user,
                    };
                });

            updatedShareForm.groupShares = fileOrFolder.shares
                .filter((share) => share.group_id)
                .map((share) => {
                    return {
                        id: share.id,
                        permission: share.permission,
                        group_id: share.group_id,
                        shared_with_group: share.shared_with_group,
                    };
                });

            showModal.value = true;
        },
    });

    watch(
        () => [newShareForm.userShares, newShareForm.groupShares],
        () => {
            if (newShareForm.userShares.length !== 0 || newShareForm.groupShares.length !== 0) {
                isEditMode.value = false;
            }
        }
    );

    function create(): void {
        newShareForm
            .transform((data) => {
                return mergeShares(data);
            })
            .post(route((isFile.value ? 'files' : 'folders') + '.shares.upsert', fileOrFolderRef.value?.id), {
                preserveScroll: true,
                onSuccess: () => {
                    showModal.value = false;
                    message.success(isFile.value ? 'File shared successfully' : 'Folder shared successfully');
                    newShareForm.reset();
                },
            });
    }

    function update(): void {
        updatedShareForm.post(
            route((isFile.value ? 'files' : 'folders') + '.shares.upsert', fileOrFolderRef.value?.id),
            {
                preserveScroll: true,
                onSuccess: () => {
                    showModal.value = false;
                    message.success(
                        isFile.value ? 'Updated file share successfully' : 'Updated folder share successfully'
                    );
                    updatedShareForm.reset();
                },
            }
        );
    }

    function onClose() {
        newShareForm.reset();
        newShareForm.clearErrors();
        updatedShareForm.reset();
        updatedShareForm.clearErrors();
        isEditMode.value = false;
        fileOrFolderRef.value = null;
    }

    const fetchUsers = (q = '') => {
        return window.axios.get(route('users.search.index', { q }));
    };

    const fetchGroups = (q = '') => {
        return window.axios.get(route('groups.index', { q }));
    };

    const fetchUsersAndGroups = window._.debounce(async (q = '') => {
        if (q === '' || q.length < 2) {
            users.value = [];
            groups.value = [];
            return;
        }

        try {
            const userPromise = fetchUsers(q);
            const groupPromise = fetchGroups(q);

            const [userResponse, groupResponse] = await Promise.all([userPromise, groupPromise]);

            users.value = userResponse.data.data.filter((user: User) => {
                return (
                    !updatedShareForm.userShares.some((share) => share.id === user.id) &&
                    fileOrFolderRef.value?.owner?.id !== user.id
                );
            });

            groups.value = groupResponse.data.data.filter((group: Group) => {
                return !updatedShareForm.groupShares.some((share) => share.id === group.id);
            });
        } catch (error) {
            console.error(error);
            users.value = [];
            groups.value = [];
        }
    }, 300);

    function resetNewShareForm() {
        newShareForm.reset();
        newShareForm.clearErrors();
        isEditMode.value = true;
    }

    function mergeShares(data: { message: string; userShares: Share[]; groupShares: Share[]; permission: string }) {
        const mergedShares = [
            ...updatedShareForm.userShares.map((share) => {
                return {
                    internal_user_id: share.internal_user_id,
                    external_email: share.external_email,
                    permission: share.permission,
                };
            }),
            ...data.userShares.map((share) => {
                // If the share is an external user, the id will be the email
                return {
                    internal_user_id: typeof share.shared_with_id === 'number' ? share.shared_with_id : null,
                    external_email: typeof share.shared_with_id === 'number' ? null : share.shared_with_id,
                    permission: data.permission,
                };
            }),
        ];

        const mergedGroupShares = [
            ...updatedShareForm.groupShares.map((share) => {
                return {
                    group_id: share.group_id,
                    permission: share.permission,
                };
            }),
            ...data.groupShares.map((share) => {
                // If the share is an external user, the id will be the email
                return {
                    group_id: share.group_id,
                    permission: data.permission,
                };
            }),
        ];

        return {
            message: data.message,
            userShares: mergedShares,
            groupShares: mergedGroupShares,
        };
    }

    function removeShare(share: { id: number; permission: string }, selection: string) {
        if (selection === 'remove') {
            const index = updatedShareForm.userShares.findIndex((s) => s.id === share.id);
            updatedShareForm.userShares.splice(index, 1);
        }
    }

    function removeGroupShare(groupShare: { id: number; permission: string }, selection: string) {
        if (selection === 'remove') {
            const index = updatedShareForm.groupShares.findIndex((s) => s.id === groupShare.id);
            updatedShareForm.groupShares.splice(index, 1);
        }
    }
</script>

<template>
    <n-modal v-model:show="showModal" preset="dialog" title="Dialog" transform-origin="center" @after-leave="onClose()">
        <template #header>
            <fa-icon :icon="['fas', 'fa-folders']" class="mr-2 cursor-pointer text-red-500" v-if="!isFile" />
            Share {{ fileOrFolderRef?.name }}
        </template>
        <div class="mt-6 flex flex-col">
            <div class="mb-6 flex items-center gap-x-3 border-b border-gray-200 py-2" v-if="isEditMode">
                <DynamicTags
                    v-model:userShares="newShareForm.userShares"
                    v-model:groupShares="newShareForm.groupShares"
                    :users="filteredUsers"
                    :groups="filteredGroups"
                    @search="fetchUsersAndGroups" />
            </div>
            <!-- Share List -->
            <!-- UserShare -->
            <div class="mb-6" v-if="isEditMode">
                <h2 class="mb-2 text-base font-semibold text-gray-800">People with access:</h2>
                <ul class="-mx-6">
                    <li class="flex items-center px-6 py-2 hover:bg-gray-100">
                        <Avatar :size="42" :user="fileOrFolderRef?.owner" class="mr-2" />
                        <div class="flex flex-col leading-4">
                            <span class="font-semibold">
                                {{ fileOrFolderRef?.owner?.name }}
                            </span>
                            <span>
                                {{ fileOrFolderRef?.owner?.email }}
                            </span>
                        </div>
                        <span class="ml-auto text-gray-500">Owner</span>
                    </li>
                    <template v-if="fileOrFolderRef?.can_write_by_user || fileOrFolderRef?.can_delete_by_user">
                        <li
                            class="flex items-center px-6 py-2 hover:bg-gray-100"
                            v-for="share in updatedShareForm.userShares">
                            <Avatar :size="42" :user="share.shared_with_user" class="mr-2" />
                            <div class="flex flex-col leading-4">
                                <span class="font-semibold">
                                    {{ share.shared_with_user?.name ?? '[External User]' }}
                                </span>
                                <span>
                                    {{ share.shared_with_user?.email ?? share.external_user?.email }}
                                </span>
                            </div>

                            <!-- Permission -->
                            <n-popselect
                                v-model:value="share.permission"
                                @update-value="removeShare(share, $event)"
                                :options="permissionOptions"
                                size="medium"
                                trigger="click">
                                <n-button class="!ml-auto">
                                    <span>{{
                                        permissionOptions.find((permission) => permission.value === share.permission)
                                            ?.label || 'Permission'
                                    }}</span>
                                    <fa-icon :icon="['far', 'fa-angle-down']" class="ml-2" />
                                </n-button>
                            </n-popselect>
                        </li>
                    </template>
                </ul>

                <!-- GroupShare -->
                <template v-if="fileOrFolderRef?.can_write_by_user || fileOrFolderRef?.can_delete_by_user">
                    <div class="flex flex-col" v-if="updatedShareForm.groupShares.length">
                        <h2 class="mb-2 mt-4 text-base font-semibold text-gray-800">Groups with access:</h2>
                        <ul class="-mx-6">
                            <li
                                class="flex items-center px-6 py-2 hover:bg-gray-100"
                                v-for="groupShare in updatedShareForm.groupShares">
                                <Avatar :size="42" class="mr-2" />
                                <div class="flex flex-col leading-4">
                                    <span class="font-semibold">
                                        {{ groupShare.shared_with_group?.name }}
                                    </span>
                                </div>

                                <!-- Permission -->
                                <n-popselect
                                    v-model:value="groupShare.permission"
                                    @update-value="removeGroupShare(groupShare, $event)"
                                    :options="permissionOptions"
                                    size="medium"
                                    trigger="click">
                                    <n-button class="!ml-auto">
                                        <span>{{
                                            permissionOptions.find(
                                                (permission) => permission.value === groupShare.permission
                                            )?.label || 'Permission'
                                        }}</span>
                                        <fa-icon :icon="['far', 'fa-angle-down']" class="ml-2" />
                                    </n-button>
                                </n-popselect>
                            </li>
                        </ul>
                    </div>
                </template>
            </div>
            <!-- New Share -->
            <div class="flex flex-col" v-else>
                <div class="flex flex-col">
                    <div class="flex items-center gap-x-3 border-b border-t border-gray-200 py-2">
                        <DynamicTags
                            v-model:userShares="newShareForm.userShares"
                            v-model:groupShares="newShareForm.groupShares"
                            :users="filteredUsers"
                            :groups="filteredGroups"
                            @search="fetchUsersAndGroups" />

                        <!-- Permission -->
                        <n-popselect
                            v-model:value="newShareForm.permission"
                            :options="permissionOptions"
                            size="medium"
                            trigger="click">
                            <n-button>
                                <span>{{
                                    permissionOptions.find((permission) => permission.value === newShareForm.permission)
                                        ?.label || 'Permission'
                                }}</span>
                                <fa-icon :icon="['far', 'fa-angle-down']" class="ml-2" />
                            </n-button>
                        </n-popselect>
                    </div>
                </div>
                <div class="mt-6 flex flex-col">
                    <InputLabel for="message" value="Message" />
                    <n-input
                        id="name"
                        type="textarea"
                        placeholder="Add a message (optional)"
                        :status="newShareForm.errors.message ? 'error' : 'success'"
                        v-model:value="newShareForm.message"
                        required />
                    <InputError :message="newShareForm.errors.message" />
                </div>
            </div>
        </div>
        <template #action>
            <n-button @click="resetNewShareForm()" v-if="!isEditMode">
                <span>Back</span>
            </n-button>
            <n-button type="primary" @click="create()" v-if="!isEditMode">
                <span>Share</span>
            </n-button>
            <n-button type="primary" @click="update()" v-else>
                <span>Update</span>
            </n-button>
        </template>
    </n-modal>
</template>
@models/user
