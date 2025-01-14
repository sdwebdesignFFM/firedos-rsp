<script setup lang="ts">
    import { NButton, NSelect, useMessage } from 'naive-ui';
    import InputError from '../../../Components/InputError.vue';
    import InputLabel from '../../../Components/InputLabel.vue';
    import SlideOver from '../../../Components/SlideOver.vue';
    import { Calendar } from '../../../types/calendar';
    import { useForm } from '@inertiajs/vue3';
    import { onMounted, ref } from 'vue';
    import { Group } from '@models/group';

    const emit = defineEmits(['updated']);

    const form = useForm({
        groupIds: [] as number[],
    });

    const message = useMessage();
    const isOpen = ref(false);
    const calendarRef = ref<Calendar | null>(null);
    const groups = ref<{ value: number; label: string }[]>([]);

    onMounted(() => {
        fetchGroups();
    });

    const open = (calendar: Calendar) => {
        calendarRef.value = calendar;
        form.groupIds = calendar.groups?.map((group) => group.id) || [];
        console.log(calendar);
        isOpen.value = true;
    };

    const close = () => {
        isOpen.value = false;
    };

    defineExpose({ isOpen, open, close });

    const update = () => {
        form.patch(route('calendars.update', calendarRef.value?.id), {
            preserveScroll: true,
            preserveState: true,
            onSuccess: () => {
                message.success('Calendar updated successfully');
                emit('updated');
                reset();
            },
        });
    };

    const reset = () => {
        form.reset();
        close();
    };

    const fetchGroups = () => {
        window.axios.get(route('groups.index')).then((response) => {
            groups.value = response.data.data.map((group: Group) => {
                return { value: group.id, label: group.name };
            });
        });
    };
</script>

<template>
    <SlideOver :isOpen="isOpen" @close="reset()">
        <template #header-title>
            <span>Update Calendar</span>
        </template>

        <form class="flex flex-1 flex-col gap-y-6" @submit.prevent="update()">
            <div>
                <InputLabel for="title" value="Title" />
                <n-select
                    v-model:value="form.groupIds"
                    :options="groups"
                    filterable
                    multiple
                    placeholder="Select Groups" />
                <InputError class="mt-1" :message="form.errors.groupIds" />
            </div>
        </form>

        <template #footer>
            <n-button @click="reset()" :disabled="form.processing">Cancel</n-button>
            <n-button
                @click="update()"
                attr-type="submit"
                type="primary"
                :disabled="form.processing"
                :loading="form.processing">
                Update
            </n-button>
        </template>
    </SlideOver>
</template>
