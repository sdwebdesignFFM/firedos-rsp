<script setup lang="ts">
    import { useForm } from '@inertiajs/vue3';
    import { Calendar } from '../../../types/calendar';
    import SlideOver from '../../../Components/SlideOver.vue';
    import { CalendarEvent } from '../../../types/calendar-event';
    import { onMounted, ref } from 'vue';
    import { NButton, NInput, NDatePicker } from 'naive-ui';
    import InputLabel from '../../../Components/InputLabel.vue';
    import InputError from '../../../Components/InputError.vue';
    import RichText from '../../../Components/Richtext/RichText.vue';
    import { watch } from 'vue';

    const props = defineProps<{
        calendar: Calendar;
        isEditMode?: boolean;
    }>();

    const isOpen = ref(false);
    const event = ref<CalendarEvent | null>(null);
    const range = ref<[number, number] | null>(null);
    const form = useForm({
        title: '',
        description: '',
        type: 'default',
        starts_at: '',
        ends_at: '',
        location: '',
        link: '',
        reminder_time_in_minutes: null,
    });

    function open() {
        isOpen.value = true;
    }

    function close() {
        isOpen.value = false;
    }

    defineExpose({ isOpen, form, event, open, close });

    onMounted(() => {
        if (event.value) {
            form.title = event.value.title;
            form.description = event.value.description ?? '';
            form.type = event.value.type;
            form.starts_at = event.value.starts_at;
            form.ends_at = event.value.ends_at;
            form.location = event.value.location ?? '';
            form.link = event.value.link ?? '';
            form.reminder_time_in_minutes = event.value.reminder_time_in_minutes;
        }
    });

    // watch range and update form.starts_at and form.ends_at to ISO string
    watch(
        () => range.value,
        (range) => {
            if (range) {
                form.starts_at = new Date(range[0]).toISOString();
                form.ends_at = new Date(range[1]).toISOString();
            }
        }
    );

    function submit() {
        if (!props.isEditMode) {
            create();
        } else {
            update();
        }
    }

    function create() {
        form.post(route('calendars.events.store', props.calendar.id), {
            preserveScroll: true,
            onSuccess: () => {
                close();
            },
        });
    }

    function update() {
        form.put(route('calendars.events.update', [props.calendar.id]), {
            preserveScroll: true,
            onSuccess: () => {
                close();
            },
        });
    }

    function reset() {
        form.reset();
        close();
    }
</script>

<template>
    <SlideOver :isOpen="isOpen" @close="reset()">
        <template #header-title>
            <span v-if="!isEditMode">Create Event</span>
            <span v-else>Update Event</span>
        </template>

        <form class="flex flex-1 flex-col gap-y-6" @submit.prevent="submit()">
            <div>
                <InputLabel for="title" value="Title" />
                <n-input
                    v-model:value="form.title"
                    @update-value="form.errors.title = ''"
                    type="text"
                    placeholder="Enter Title..." />
                <InputError class="mt-1" :message="form.errors.title" />
            </div>
            <div>
                <InputLabel for="range" value="Date and Time" />
                <n-date-picker
                    v-model:value="range"
                    type="datetimerange"
                    :first-day-of-week="0"
                    :shortcuts="{ Today: () => new Date().getTime() }"
                    clearable />
                <div class="mt-1 grid grid-cols-2">
                    <InputError class="col-span-1" :message="form.errors.starts_at" />
                    <InputError class="col-span-1" :message="form.errors.ends_at" />
                </div>
            </div>
            <div>
                <InputLabel for="location" value="Location" optional />
                <n-input
                    v-model:value="form.location"
                    @update-value="form.errors.location = ''"
                    type="text"
                    placeholder="Enter Location..." />
                <InputError class="mt-1" :message="form.errors.location" />
            </div>
            <div>
                <InputLabel for="link" value="Link" optional />
                <n-input
                    v-model:value="form.link"
                    @update-value="form.errors.link = ''"
                    type="text"
                    placeholder="Enter link..." />
                <InputError class="mt-1" :message="form.errors.link" />
            </div>
            <div>
                <InputLabel for="description" value="Description" />
                <RichText
                    class="mt-1 block w-full"
                    @update:model-value="form.errors.description = ''"
                    v-model="form.description"
                    required />
                <InputError class="mt-1" :message="form.errors.description" />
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
