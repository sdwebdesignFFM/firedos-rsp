<script setup lang="ts">
    import { router, useForm } from '@inertiajs/vue3';
    import { User } from '@models/user';
    import { NButton, NInput, NProgress, NSelect, useDialog, useMessage } from 'naive-ui';
    import { onMounted, ref } from 'vue';
    import Avatar from '../../../Components/Avatar.vue';
    import InputError from '../../../Components/InputError.vue';
    import InputLabel from '../../../Components/InputLabel.vue';
    import SlideOver from '../../../Components/SlideOver.vue';
    import { useReadableFileSize } from '../../../Composables/useReadableFileSize';

    const emit = defineEmits(['created', 'updated']);
    const isOpen = ref(false);
    const isEditMode = ref(false);
    const userRef = ref<User | null>(null);
    const dialog = useDialog();
    const message = useMessage();
    const groups = ref<{ label: string; value: number }[]>([]);
    const roleOptions = ref<{ label: string; value: string }[]>([
        { label: 'Admin', value: 'admin' },
        { label: 'Staff', value: 'staff' },
        { label: 'Partner', value: 'partner' },
    ]);
    const organizationOptions = ref<{ label: string; value: number }[]>([]);

    // TODO: temp fix for Partial<User> & { groupIds: number[] } type: https://github.com/inertiajs/inertia/pull/2181
    const form = useForm<any>({
        id: undefined,
        name: '',
        email: '',
        groupIds: [],
        organization_id: undefined,
        role: undefined,
    });

    function open(user?: User) {
        fetchGroups();
        if (user) {
            form.id = user?.id;
            form.name = user?.name;
            form.email = user?.email;
            form.role = user?.role;
            form.groupIds = user?.groups?.map((group) => group.id) ?? [];
            form.organization_id = user?.organization_id;
            userRef.value = user;
            isEditMode.value = true;
        }
        isOpen.value = true;
    }

    function close() {
        isOpen.value = false;
    }

    defineExpose({ isOpen, form, open, close });

    onMounted(() => {
        fetchOrganizations();
    });

    function fetchOrganizations() {
        window.axios.get(route('organizations.index')).then((response) => {
            organizationOptions.value = response.data.data.map((organization: any) => ({
                label: organization.name,
                value: organization.id,
            }));
        });
    }

    function submit() {
        if (form.role !== 'partner' && form.organization_id) {
            form.organization_id = undefined;
        }

        if (!isEditMode.value) {
            create();
        } else {
            update();
        }
    }

    function create() {
        form.post(route('users.store'), {
            preserveScroll: true,
            onSuccess: () => {
                reset();
                emit('created');
                message.success('User created successfully.');
            },
        });
    }

    function update() {
        form.put(route('users.update', form.id), {
            preserveScroll: true,
            onSuccess: () => {
                reset();
                emit('updated');
                message.success('User updated successfully.');
            },
        });
    }

    function resetPassword(user: User | null) {
        dialog.warning({
            title: 'Reset password',
            transformOrigin: 'center',
            content: `Are you sure you want to send a password reset link to ${form.email}?`,
            positiveText: 'Send',
            positiveButtonProps: { type: 'primary', size: 'medium' },
            negativeText: 'Cancel',
            negativeButtonProps: { type: 'tertiary', size: 'medium' },
            onPositiveClick: () => {
                router.post(
                    route('users.reset-password', user?.id),
                    {},
                    {
                        preserveScroll: true,
                        onSuccess: () => {
                            reset();
                        },
                    }
                );
            },
        });
    }

    const fetchGroups = () => {
        window.axios.get(route('groups.index')).then((response) => {
            groups.value = response.data.data.map((group: any) => ({
                label: group.name,
                value: group.id,
            }));
        });
    };

    function reset() {
        form.reset();
        form.clearErrors();
        isEditMode.value = false;
        userRef.value = null;
        close();
    }
</script>

<template>
    <SlideOver :isOpen="isOpen" @close="reset()">
        <template #header-title>
            <span v-if="!isEditMode">Create User</span>
            <span v-else>Update User</span>
        </template>
        <div class="text-xs text-gray-500 mb-2">
            <span class="font-semibold mr-1">Last Login:</span>
            <span v-if="userRef?.last_login_at_diff">{{ userRef.last_login_at_diff }}</span>
            <span class="italic" v-else>No login yet</span>
        </div>
        <div class="mb-4 flex items-center gap-x-4" v-if="isEditMode && userRef">
            <Avatar :user="userRef" />
            <p class="whitespace-nowrap">
                Used storage volume
                <n-progress
                    type="line"
                    :percentage="(100 / 100000000) * userRef.used_storage_volume"
                    :show-indicator="false" />
                <time :datetime="userRef.created_at"
                    >{{ useReadableFileSize(userRef.used_storage_volume) }} von 100MB</time
                >
            </p>
        </div>
        <form class="flex flex-1 flex-col gap-y-6" @submit.prevent="submit()">
            <div>
                <InputLabel for="email" value="E-Mail" />
                <n-input
                    v-model:value="form.email"
                    @update-value="form.errors.email = ''"
                    type="text"
                    placeholder="Enter Email..." />
                <InputError class="mt-1" :message="form.errors.email" />
            </div>
            <div>
                <InputLabel for="name" value="Name" />
                <n-input
                    v-model:value="form.name"
                    @update-value="form.errors.name = ''"
                    type="text"
                    placeholder="Enter Name..." />
                <InputError class="mt-1" :message="form.errors.name" />
            </div>
            <div>
                <InputLabel for="role" value="Role" />
                <n-select :options="roleOptions" v-model:value="form.role" placeholder="Select Role..." required />
                <InputError class="mt-1" :message="form.errors.role" />
            </div>
            <div>
                <InputLabel for="groups" value="Groups" />
                <n-select :options="groups" multiple v-model:value="form.groupIds" placeholder="Select Group..." />
                <InputError class="mt-1" :message="form.errors.role" />
            </div>
            <div v-if="form.role === 'partner'">
                <InputLabel for="organization" value="Organization" />
                <n-select
                    :options="organizationOptions"
                    filterable
                    v-model:value="form.organization_id"
                    placeholder="Select Organization..."
                    required />
                <InputError class="mt-1" :message="form.errors.organization_id" />
            </div>
            <div v-if="isEditMode">
                <button class="text-sm text-gray-700 hover:underline" @click="resetPassword(userRef)">
                    <fa-icon class="mr-2" :icon="['far', 'key']" />
                    <span>Send Password Reset Link</span>
                </button>
            </div>
        </form>

        <template #footer>
            <n-button @click="reset()" :disabled="form.processing">Cancel</n-button>
            <n-button
                @click="submit()"
                attr-type="submit"
                type="primary"
                :disabled="form.processing"
                :loading="form.processing">
                <span v-if="!isEditMode">Create</span>
                <span v-else>Update</span>
            </n-button>
        </template>
    </SlideOver>
</template>
../../../types/user
