<script setup lang="ts">
    import { useForm } from '@inertiajs/vue3';
    import { Survey } from '@models/survey';
    import { NButton, NDatePicker, NInput, NInputNumber, NSelect, NSwitch, useMessage } from 'naive-ui';
    import { computed, onMounted, ref, watch } from 'vue';
    import InputError from '@components/InputError.vue';
    import InputLabel from '@components/InputLabel.vue';
    import SlideOver from '@components/SlideOver.vue';

    const emit = defineEmits(['created', 'updated']);
    const isOpen = ref(false);
    const isEditMode = ref(false);
    const surveyRef = ref<Survey | null>(null);
    const message = useMessage();

    const userOptions = ref<{ label: string; value: number }[]>([]);
    const groupOptions = ref<{ label: string; value: number }[]>([]);
    const organizationOptions = ref<{ label: string; value: number }[]>([]);

    // Separate refs for date pickers and selects (useForm doesn't work well with n-date-picker and n-select multiple)
    const startsAt = ref<number | null>(null);
    const endsAt = ref<number | null>(null);
    const targetUsers = ref<number[]>([]);
    const targetGroups = ref<number[]>([]);
    const targetOrganizations = ref<number[]>([]);

    const form = useForm<any>({
        title: '',
        description: '',
        forms_url: '',
        max_displays: 3,
        is_active: true,
    });

    const hasTargets = computed(() => {
        return targetUsers.value.length > 0 || targetGroups.value.length > 0 || targetOrganizations.value.length > 0;
    });

    const canSubmit = computed(() => {
        return hasTargets.value && startsAt.value && endsAt.value;
    });

    function open(survey?: Survey) {
        fetchUsers();
        fetchGroups();
        fetchOrganizations();

        if (survey) {
            surveyRef.value = survey;
            form.title = survey.title;
            form.description = survey.description || '';
            form.forms_url = survey.forms_url;
            startsAt.value = new Date(survey.starts_at).getTime();
            endsAt.value = new Date(survey.ends_at).getTime();
            form.max_displays = survey.max_displays;
            form.is_active = survey.is_active;

            // Extract targets by type
            targetUsers.value =
                survey.targets
                    ?.filter((t) => t.targetable_type === 'User')
                    .map((t) => parseInt(t.targetable_id)) ?? [];
            targetGroups.value =
                survey.targets
                    ?.filter((t) => t.targetable_type === 'Group')
                    .map((t) => parseInt(t.targetable_id)) ?? [];
            targetOrganizations.value =
                survey.targets
                    ?.filter((t) => t.targetable_type === 'Organization')
                    .map((t) => parseInt(t.targetable_id)) ?? [];

            isEditMode.value = true;
        }
        isOpen.value = true;
    }

    function close() {
        isOpen.value = false;
    }

    defineExpose({ isOpen, form, open, close });

    onMounted(() => {
        fetchUsers();
        fetchGroups();
        fetchOrganizations();
    });

    function fetchUsers() {
        window.axios.get(route('users.index', { limit: 1000 })).then((response) => {
            console.log('Users loaded:', response.data.data.length);
            userOptions.value = response.data.data.map((user: any) => ({
                label: `${user.name} (${user.email})`,
                value: user.id,
            }));
        }).catch((error) => {
            console.error('Failed to load users:', error);
        });
    }

    function fetchGroups() {
        window.axios.get(route('groups.index')).then((response) => {
            console.log('Groups loaded:', response.data.data.length);
            groupOptions.value = response.data.data.map((group: any) => ({
                label: group.name,
                value: group.id,
            }));
        }).catch((error) => {
            console.error('Failed to load groups:', error);
        });
    }

    function fetchOrganizations() {
        window.axios.get(route('organizations.index')).then((response) => {
            console.log('Organizations loaded:', response.data.data.length);
            organizationOptions.value = response.data.data.map((organization: any) => ({
                label: organization.name,
                value: organization.id,
            }));
        }).catch((error) => {
            console.error('Failed to load organizations:', error);
        });
    }

    function submit() {
        // Convert timestamps to ISO strings and include target arrays
        const payload = {
            ...form.data(),
            starts_at: startsAt.value ? new Date(startsAt.value).toISOString() : null,
            ends_at: endsAt.value ? new Date(endsAt.value).toISOString() : null,
            target_users: targetUsers.value,
            target_groups: targetGroups.value,
            target_organizations: targetOrganizations.value,
        };

        if (!isEditMode.value) {
            create(payload);
        } else {
            update(payload);
        }
    }

    function create(payload: any) {
        form.processing = true;
        window.axios
            .post(route('surveys.store'), payload)
            .then(() => {
                reset();
                emit('created');
                message.success('Survey created successfully.');
            })
            .catch((error: any) => {
                if (error.response?.status === 422) {
                    Object.assign(form.errors, error.response.data.errors);
                } else {
                    message.error('An error occurred while creating the survey.');
                }
            })
            .finally(() => {
                form.processing = false;
            });
    }

    function update(payload: any) {
        form.processing = true;
        window.axios
            .put(route('surveys.update', surveyRef.value?.id), payload)
            .then(() => {
                reset();
                emit('updated');
                message.success('Survey updated successfully.');
            })
            .catch((error: any) => {
                if (error.response?.status === 422) {
                    Object.assign(form.errors, error.response.data.errors);
                } else {
                    message.error('An error occurred while updating the survey.');
                }
            })
            .finally(() => {
                form.processing = false;
            });
    }

    function reset() {
        form.reset();
        form.clearErrors();
        startsAt.value = null;
        endsAt.value = null;
        targetUsers.value = [];
        targetGroups.value = [];
        targetOrganizations.value = [];
        isEditMode.value = false;
        surveyRef.value = null;
        close();
    }
</script>

<template>
    <SlideOver :isOpen="isOpen" @close="reset()">
        <template #header-title>
            <span v-if="!isEditMode">Create Survey</span>
            <span v-else>Update Survey</span>
        </template>

        <form class="flex flex-1 flex-col gap-y-6" @submit.prevent="submit()">
            <div>
                <InputLabel for="title" value="Title" :required="true" />
                <n-input
                    v-model:value="form.title"
                    @update-value="form.errors.title = ''"
                    type="text"
                    placeholder="Enter survey title..." />
                <InputError class="mt-1" :message="form.errors.title" />
            </div>

            <div>
                <InputLabel for="description" value="Description (shown in popup)" />
                <n-input
                    v-model:value="form.description"
                    @update-value="form.errors.description = ''"
                    type="textarea"
                    :rows="3"
                    placeholder="Enter description for the popup..." />
                <InputError class="mt-1" :message="form.errors.description" />
            </div>

            <div>
                <InputLabel for="forms_url" value="Microsoft Forms URL" :required="true" />
                <n-input
                    v-model:value="form.forms_url"
                    @update-value="form.errors.forms_url = ''"
                    type="text"
                    placeholder="https://forms.office.com/..." />
                <InputError class="mt-1" :message="form.errors.forms_url" />
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <InputLabel for="starts_at" value="Start Date" :required="true" />
                    <n-date-picker
                        v-model:value="startsAt"
                        type="datetime"
                        clearable
                        class="w-full"
                        placeholder="Select start date..." />
                    <InputError class="mt-1" :message="form.errors.starts_at" />
                </div>

                <div>
                    <InputLabel for="ends_at" value="End Date" :required="true" />
                    <n-date-picker
                        v-model:value="endsAt"
                        type="datetime"
                        clearable
                        class="w-full"
                        placeholder="Select end date..." />
                    <InputError class="mt-1" :message="form.errors.ends_at" />
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <InputLabel for="max_displays" value="Max Displays per User" />
                    <n-input-number
                        v-model:value="form.max_displays"
                        :min="1"
                        :max="10"
                        placeholder="3" />
                    <InputError class="mt-1" :message="form.errors.max_displays" />
                </div>

                <div>
                    <InputLabel for="is_active" value="Active" />
                    <div class="mt-2">
                        <n-switch v-model:value="form.is_active" />
                    </div>
                    <InputError class="mt-1" :message="form.errors.is_active" />
                </div>
            </div>

            <div class="border-t pt-6">
                <h3 class="text-sm font-medium text-gray-900 mb-4">Target Audience</h3>
                <p class="text-xs text-gray-500 mb-4">
                    Select users, groups, or organizations that should see this survey. Users will be deduplicated
                    automatically.
                </p>

                <div class="space-y-4">
                    <div>
                        <InputLabel for="target_users" value="Users" />
                        <n-select
                            v-model:value="targetUsers"
                            :options="userOptions"
                            multiple
                            filterable
                            placeholder="Select users..."
                            clearable />
                        <InputError class="mt-1" :message="form.errors.target_users" />
                    </div>

                    <div>
                        <InputLabel for="target_groups" value="Groups" />
                        <n-select
                            v-model:value="targetGroups"
                            :options="groupOptions"
                            multiple
                            filterable
                            placeholder="Select groups..."
                            clearable />
                        <InputError class="mt-1" :message="form.errors.target_groups" />
                    </div>

                    <div>
                        <InputLabel for="target_organizations" value="Organizations" />
                        <n-select
                            v-model:value="targetOrganizations"
                            :options="organizationOptions"
                            multiple
                            filterable
                            placeholder="Select organizations..."
                            clearable />
                        <InputError class="mt-1" :message="form.errors.target_organizations" />
                    </div>
                </div>

                <p v-if="!hasTargets" class="text-xs text-amber-600 mt-2">
                    Please select at least one target (user, group, or organization).
                </p>
            </div>
        </form>

        <template #footer>
            <n-button @click="reset()" :disabled="form.processing">Cancel</n-button>
            <n-button
                @click="submit()"
                attr-type="submit"
                type="primary"
                :disabled="form.processing || !canSubmit"
                :loading="form.processing">
                <span v-if="!isEditMode">Create</span>
                <span v-else>Update</span>
            </n-button>
        </template>
    </SlideOver>
</template>
