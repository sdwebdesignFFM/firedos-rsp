<script setup lang="ts">
    import DynamicTags from '@/Components/DynamicTags.vue';
    import InputError from '@/Components/InputError.vue';
    import InputLabel from '@/Components/InputLabel.vue';
    import { Folder } from '@/types/folder';
    import { Group } from '@/types/group';
    import { Share, SharePermission } from '@/types/share';
    import { User } from '@models/user';
    import { useForm } from 'laravel-precognition-vue-inertia';
    import { NButton, NInput, NModal, NPopselect, useMessage } from 'naive-ui';
    import { ref } from 'vue';

    const props = defineProps<{
        folder?: Folder;
    }>();

    const message = useMessage();
    const isShareable = ref(false);
    const showShareForm = ref(false);
    const showModal = ref(false);
    const isEditMode = ref(false);
    const folderRef = ref<Folder | null>(null);
    const users = ref<User[]>([]);
    const groups = ref<Group[]>([]);
    const permissionOptions = ref<{ value: string; label: string }[]>([
        { value: 'read', label: 'Read' },
        { value: 'write', label: 'Write' },
        { value: 'delete', label: 'Delete' },
    ]);

    let form = useForm<any>('post', route('folders.store'), {
        name: '',
        parentId: null as string | null,
        userShares: [] as Share[],
        groupShares: [] as Share[],
        permission: 'read' as SharePermission,
        message: '',
    });

    form.setValidationTimeout(300);

    defineExpose({
        showModal: (folder?: Folder) => {
            if (folder) {
                folderRef.value = folder;
                isEditMode.value = true;

                form = useForm<any>('put', route('folders.update', folder.id), {
                    name: folder.name,
                    parentId: folder.parent_id,
                    userShares: [] as Share[],
                    groupShares: [] as Share[],
                    permission: 'read' as SharePermission,
                    message: '',
                });

                form.setValidationTimeout(300);
            }
            showModal.value = true;
        },
    });

    function create(): void {
        if (props.folder) {
            // @ts-ignore
            form.parentId = props.folder.id;
        }

        form.userShares = form.userShares.map((share: Share) => {
            return {
                internal_user_id: typeof share.shared_with_id === 'number' ? share.shared_with_id : null,
                external_email: typeof share.shared_with_id === 'number' ? null : share.shared_with_id,
                permission: form.permission,
            };
        }) as unknown as Share[];

        form.groupShares = form.groupShares.map((share: Share) => {
            return { group_id: share.group_id, permission: form.permission };
        }) as Share[];

        form.submit({
            preserveScroll: true,
            onSuccess: () => {
                showModal.value = false;
                form.reset();
                message.success('Folder created successfully');
            },
        });
    }

    function update(): void {
        if (!folderRef.value || folderRef.value.name === form.name) {
            showModal.value = false;
            return;
        }

        form.put(route('folders.update', folderRef.value.id), {
            preserveScroll: true,
            onSuccess: () => {
                showModal.value = false;
                form.reset();
                message.success('Folder updated successfully');
            },
        });
    }

    const onClose = (): void => {
        form.defaults({
            name: '',
            parentId: null,
            userShares: [],
            groupShares: [],
            permission: 'read',
            message: '',
        });
        form.resetAndClearErrors();
        isEditMode.value = false;
        isShareable.value = false;
        showShareForm.value = false;
    };

    const next = (): void => {
        showShareForm.value = true;
    };

    const back = (): void => {
        showShareForm.value = false;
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
                    !form.userShares.some((share: Share) => share.id === user.id) &&
                    folderRef.value?.owner?.id !== user.id
                );
            });

            groups.value = groupResponse.data.data.filter((group: Group) => {
                return !form.groupShares.some((share: Share) => share.id === group.id);
            });
        } catch (error) {
            console.error(error);
            users.value = [];
            groups.value = [];
        }
    }, 300);

    const fetchUsers = (q = '') => {
        return window.axios.get(route('users.search.index', { q }));
    };

    const fetchGroups = (q = '') => {
        return window.axios.get(route('groups.index', { q }));
    };
</script>

<template>
    <n-modal v-model:show="showModal" preset="dialog" title="Dialog" transform-origin="center" @after-leave="onClose()">
        <template #header>
            <div v-if="showShareForm">
                <fa-icon :icon="['fas', 'fa-folders']" class="mr-2 cursor-pointer text-red-500" /> {{ form.name }}
            </div>
            <div v-if="!isEditMode && !showShareForm">Create Folder</div>
            <div v-if="isEditMode && !showShareForm">Edit Folders Name</div>
        </template>
        <div class="mt-6 flex flex-col">
            <div class="flex flex-col" v-if="!showShareForm">
                <InputLabel for="name" value="Name" :required="true" />
                <n-input
                    id="name"
                    placeholder="Please enter folder name"
                    :status="form.errors.name ? 'error' : 'success'"
                    v-model:value="form.name"
                    @update:value="
                        form.validate('name');
                        form.forgetError('name');
                    "
                    required />
                <div v-if="form.validating">Validating...</div>
                <InputError :message="form.errors.name" />
            </div>
            <fieldset class="mt-6" v-if="!isEditMode && !showShareForm">
                <legend class="sr-only">Privacy setting</legend>
                <div class="-space-y-px rounded bg-white">
                    <label
                        class="relative flex cursor-pointer rounded-tl rounded-tr border p-4 focus:outline-none"
                        :class="!isShareable ? 'z-10 border-red-200 bg-red-50' : 'border-gray-200'">
                        <input
                            type="radio"
                            name="privacy-setting"
                            v-model="isShareable"
                            :value="false"
                            class="mt-0.5 h-4 w-4 shrink-0 cursor-pointer border-gray-300 text-red-600 focus:ring-red-600 active:ring-2 active:ring-red-600 active:ring-offset-2"
                            aria-labelledby="privacy-setting-0-label"
                            aria-describedby="privacy-setting-0-description" />
                        <span class="ml-3 flex flex-col">
                            <!-- Checked: "text-red-900", Not Checked: "text-gray-900" -->
                            <span id="privacy-setting-0-label" class="block text-sm font-semibold text-gray-900"
                                >Only you</span
                            >
                            <!-- Checked: "text-red-700", Not Checked: "text-gray-500" -->
                            <span id="privacy-setting-0-description" class="block text-sm"
                                >Only you can access this folder</span
                            >
                        </span>
                    </label>
                    <label
                        class="relative flex cursor-pointer border p-4 focus:outline-none"
                        :class="isShareable ? 'z-10 border-red-200 bg-red-50' : 'border-gray-200'">
                        <input
                            type="radio"
                            name="privacy-setting"
                            v-model="isShareable"
                            :value="true"
                            class="mt-0.5 h-4 w-4 shrink-0 cursor-pointer border-gray-300 text-red-600 focus:ring-red-600 active:ring-2 active:ring-red-600 active:ring-offset-2"
                            aria-labelledby="privacy-setting-1-label"
                            aria-describedby="privacy-setting-1-description" />
                        <span class="ml-3 flex flex-col">
                            <!-- Checked: "text-red-900", Not Checked: "text-gray-900" -->
                            <span id="privacy-setting-1-label" class="block text-sm font-semibold text-gray-900"
                                >Specific people or groups</span
                            >
                            <!-- Checked: "text-indigo-700", Not Checked: "text-gray-500" -->
                            <span id="privacy-setting-1-description" class="block text-sm"
                                >Choose who to share this folder with</span
                            >
                        </span>
                    </label>
                    <!-- Checked: "z-10 border-indigo-200 bg-indigo-50", Not Checked: "border-gray-200" -->
                </div>
            </fieldset>

            <!-- ShareForm -->
            <div class="flex flex-col" v-if="showShareForm">
                <div class="flex flex-col">
                    <div class="flex items-center gap-x-3 border-b border-t border-gray-200 py-2">
                        <DynamicTags
                            v-model:userShares="form.userShares"
                            v-model:groupShares="form.groupShares"
                            :users="users"
                            :groups="groups"
                            @search="fetchUsersAndGroups" />

                        <n-popselect
                            v-model:value="form.permission"
                            :options="permissionOptions"
                            size="medium"
                            trigger="click">
                            <n-button>
                                <span>{{
                                    permissionOptions.find((permission) => permission.value === form.permission)
                                        ?.label || 'Permission'
                                }}</span>
                                <fa-icon :icon="['far', 'fa-angle-down']" class="ml-2" />
                            </n-button>
                        </n-popselect>
                    </div>
                    <InputError :message="form.errors.name" />
                </div>
                <div class="mt-6 flex flex-col">
                    <InputLabel for="message" value="Message" />
                    <n-input
                        id="message"
                        type="textarea"
                        placeholder="Add a message (optional)"
                        :status="form.errors.message ? 'error' : 'success'"
                        v-model:value="form.message"
                        required />
                    <InputError :message="form.errors.message" />
                </div>
            </div>
        </div>
        <template #action>
            <n-button @click="back()" v-if="showShareForm">
                <span>Back</span>
            </n-button>
            <n-button
                type="primary"
                :disabled="form.name === '' || form.hasErrors"
                @click="create()"
                v-if="!isEditMode && !isShareable">
                <span>Create</span>
            </n-button>

            <n-button
                type="primary"
                :disabled="form.name === '' || form.hasErrors"
                @click="next()"
                v-else-if="!isEditMode && isShareable && !showShareForm">
                <span>Next</span>
            </n-button>
            <n-button
                type="primary"
                :disabled="form.name === ''"
                @click="create()"
                v-else-if="!isEditMode && isShareable && showShareForm">
                <span>Create and Share</span>
            </n-button>
            <n-button type="primary" @click="update()" v-if="isEditMode">
                <span>Update</span>
            </n-button>
        </template>
    </n-modal>
</template>
