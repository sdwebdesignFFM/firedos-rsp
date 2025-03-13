<script setup lang="ts">
    import { useForm } from '@inertiajs/vue3';
    import { Group } from '@models/group';
    import { User } from '@models/user';
    import { unionBy } from 'lodash';
    import { NButton, NInput, NSelect, useDialog } from 'naive-ui';
    import { onMounted, ref } from 'vue';
    import InputError from '../../../Components/InputError.vue';
    import InputLabel from '../../../Components/InputLabel.vue';
    import SlideOver from '../../../Components/SlideOver.vue';

    const emit = defineEmits(['created', 'updated']);
    const isOpen = ref(false);
    const isEditMode = ref(false);
    const groupRef = ref<Group | null>(null);
    const dialog = useDialog();
    const users = ref<{ label: string; value: number }[]>([]);

    // TODO: temp fix for Partial<Group> & { userIds: number[] } type: https://github.com/inertiajs/inertia/pull/2181
    const form = useForm<any>({
        id: undefined,
        name: '',
        userIds: [],
    });

    function open(group?: Group) {
        if (group) {
            form.id = group?.id;
            form.name = group?.name;
            form.userIds = group?.users?.map((user) => user.id) ?? [];
            users.value =
                group?.users?.map((user) => ({
                    label: user.name + ' (' + user.email + ')',
                    value: user.id,
                })) ?? [];
            groupRef.value = group;
            isEditMode.value = true;
        }
        fetchUsers();
        isOpen.value = true;
    }

    function close() {
        isOpen.value = false;
    }

    defineExpose({ isOpen, form, open, close });

    onMounted(() => {});

    const fetchUsers = (q?: string) => {
        window.axios.get(route('users.index', { q })).then((response: any) => {
            users.value = unionBy(
                users.value,
                response.data.data.map((user: User) => ({
                    label: user.name + ' (' + user.email + ')',
                    value: user.id,
                })),
                'value'
            );
        });
    };

    const submit = () => {
        if (!isEditMode.value) {
            create();
        } else {
            update();
        }
    };

    const create = () => {
        form.post(route('groups.store'), {
            preserveScroll: true,
            onSuccess: () => {
                reset();
                emit('created');
            },
        });
    };

    const update = () => {
        form.put(route('groups.update', form.id), {
            preserveScroll: true,
            onSuccess: () => {
                reset();
                emit('updated');
            },
        });
    };

    const reset = () => {
        form.reset();
        form.clearErrors();
        isEditMode.value = false;
        groupRef.value = null;
        close();
    };
</script>

<template>
    <SlideOver :isOpen="isOpen" @close="reset()">
        <template #header-title>
            <span v-if="!isEditMode">Create Group</span>
            <span v-else>Update Group</span>
        </template>
        <div class="mb-4 flex items-center gap-x-4" v-if="isEditMode && groupRef">
            <!-- <p class="whitespace-nowrap">
                Used storage volume
                <n-progress
                    type="line"
                    :percentage="(100 / 100000000) * groupRef.used_storage_volume"
                    :show-indicator="false" />
                <time :datetime="groupRef.created_at"
                    >{{ useReadableFileSize(groupRef.used_storage_volume) }} von 100MB</time
                >
            </p> -->
        </div>
        <form class="flex flex-1 flex-col gap-y-6" @submit.prevent="submit()">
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
                <InputLabel for="users" value="Assigned Users" />
                <n-select
                    :options="users"
                    :on-search="fetchUsers"
                    filterable
                    :multiple="true"
                    v-model:value="form.userIds"
                    placeholder="Select Users..."
                    required />
                <InputError class="mt-1" :message="form.errors.users" />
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
@models/user
