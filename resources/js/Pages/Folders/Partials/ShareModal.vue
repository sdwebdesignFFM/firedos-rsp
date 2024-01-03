<script setup lang="ts">
    import { ref } from 'vue';
    import { NModal, NPopselect, NButton, NInput } from 'naive-ui';
    import { useForm } from '@inertiajs/vue3';
    import { Folder } from '../../../types/folder';
    import { File } from '../../../types/file';
    import { ExternalUser } from '../../../types/external-user';
    import DynamicTags from '../../../Components/DynamicTags.vue';
    import { User } from '../../../types/User';
    import InputLabel from '../../../Components/InputLabel.vue';
    import InputError from '../../../Components/InputError.vue';
    import Avatar from '../../../Components/Avatar.vue';
    import { Share } from '../../../types/share';
    import { watch } from 'vue';

    const isFile = ref(false);
    const fileOrFolderRef = ref<File | Folder | null>(null);
    const showModal = ref(false);
    const newShareForm = useForm({
        message: '',
        shareWithUsers: [] as Share[],
        permission: 'read',
    });
    const updatedShareForm = useForm({
        shareWithUsers: [] as {
            id: number;
            permission: string;
            internal_user_id?: number;
            external_email?: string;
            shared_with_user?: User;
            external_user?: ExternalUser;
        }[],
    });
    const users = ref<User[]>([]);
    const isEditMode = ref(false);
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
            updatedShareForm.shareWithUsers = fileOrFolder.shares.map((share) => {
                return {
                    id: share.id,
                    permission: share.permission,
                    internal_user_id: share.shared_with_user?.id,
                    external_email: share.shared_with_external_user?.email,
                    shared_with_user: share.shared_with_user,
                    external_user: share.shared_with_external_user,
                };
            });
            showModal.value = true;
        },
    });

    watch(
        () => newShareForm.shareWithUsers,
        () => {
            if (newShareForm.shareWithUsers.length !== 0) {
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

    const fetchUsers = window._.debounce((q = '') => {
        if (q === '' || q.length < 2) {
            return [];
        } else {
            window.axios
                .get(route('users.search.index', { q }))
                .then((response) => {
                    users.value = response.data.data.filter((user: User) => {
                        return (
                            !updatedShareForm.shareWithUsers.some((share) => share.id === user.id) &&
                            fileOrFolderRef.value?.owner?.id !== user.id
                        );
                    });
                })
                .catch((error) => {
                    console.log(error);
                });
        }
    }, 300);

    function resetNewShareForm() {
        newShareForm.reset();
        newShareForm.clearErrors();
        isEditMode.value = true;
    }

    function mergeShares(data: { message: string; shareWithUsers: Share[]; permission: string }) {
        const mergedShares = [
            ...updatedShareForm.shareWithUsers.map((share) => {
                return {
                    internal_user_id: share.internal_user_id,
                    external_email: share.external_email,
                    permission: share.permission,
                };
            }),
            ...data.shareWithUsers.map((share) => {
                return {
                    internal_user_id: typeof share.id === 'number' ? share.id : null,
                    external_email: typeof share.id === 'number' ? null : share.id,
                    permission: data.permission,
                };
            }),
        ];

        return {
            message: data.message,
            shareWithUsers: mergedShares,
        };
    }

    function removeShare(share: { id: number; permission: string }, selection: string) {
        if (selection === 'remove') {
            const index = updatedShareForm.shareWithUsers.findIndex((s) => s.id === share.id);
            updatedShareForm.shareWithUsers.splice(index, 1);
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
                    v-model="newShareForm.shareWithUsers"
                    bind-label="email"
                    bind-value="id"
                    :items="users"
                    @search="fetchUsers" />
            </div>
            <!-- Share List -->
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
                    <li
                        class="flex items-center px-6 py-2 hover:bg-gray-100"
                        v-for="share in updatedShareForm.shareWithUsers">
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
                </ul>
            </div>
            <!-- New Share -->
            <div class="flex flex-col" v-else>
                <div class="flex flex-col">
                    <div class="flex items-center gap-x-3 border-b border-t border-gray-200 py-2">
                        <DynamicTags
                            v-model="newShareForm.shareWithUsers"
                            bind-label="email"
                            bind-value="id"
                            :items="users"
                            @search="fetchUsers" />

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
