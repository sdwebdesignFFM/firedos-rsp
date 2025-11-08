<script setup lang="ts">
    import FullCalendarComponent from '@fullcalendar/vue3';
    import { useForm, usePage } from '@inertiajs/vue3';
    import { Invitee } from '@models/invitee';
    import { User } from '@models/user';
    import dayjs from 'dayjs';
    import {
        NButton,
        NDatePicker,
        NInput,
        NSelect,
        NSwitch,
        NTag,
        NTimePicker,
        SelectRenderTag,
        useMessage,
    } from 'naive-ui';
    import { computed, h, onMounted, ref, watch } from 'vue';
    import InputError from '../../../Components/InputError.vue';
    import InputLabel from '../../../Components/InputLabel.vue';
    import RichText from '../../../Components/Richtext/RichText.vue';
    import SlideOver from '../../../Components/SlideOver.vue';
    import { BackendResource } from '../../../types/backend-resource';
    import { Calendar } from '../../../types/calendar';
    import { CalendarEvent } from '../../../types/calendar-event';
    import { Group } from '../../../types/group';
    import { Timezone } from '@models/timezone';

    const props = defineProps<{
        calendar: Calendar;
        calendarRef?: InstanceType<typeof FullCalendarComponent>;
        currentDate: string;
    }>();

    const emit = defineEmits(['created', 'updated']);
    const page = usePage();

    onMounted(() => {
        fetchParticipants();
        fetchGroups();
        fetchTimezones();
    });

    const message = useMessage();
    const isOpen = ref(false);
    const isEditMode = ref(false);
    const event = ref<CalendarEvent | null>(null);

    const userTimezone = computed(() => {
        return page.props.auth?.user?.data?.timezone || null;
    });

    const startDate = ref<number | null>(null);
    const startTime = ref<number | null>(null);

    const endDate = ref<number | null>(null);
    const endTime = ref<number | null>(null);

    const participants = ref<{ value: string; label: string }[]>([]);
    const groups = ref<{ value: number; label: string }[]>([]);
    const invitees = ref<Invitee[]>([]);
    const timezoneOptions = ref<Timezone[]>([]);

    const acceptedInvitees = computed(() => {
        return invitees.value.filter((invitee) => invitee.invitation_status === 'accepted');
    });

    const form = useForm({
        id: null as number | null,
        title: '',
        description: '',
        type: 'default',
        selectedParticipants: [] as string[],
        selectedGroups: [] as number[],
        starts_at: '',
        ends_at: '',
        is_full_day: false as boolean,
        location: '',
        link: '',
        reminder_time_in_minutes: null as number | null,
        timezone: userTimezone.value,
    });

    const fetchParticipants = window._.debounce((query?: string) => {
        window.axios.get(route('users.index', { q: query ?? '' })).then((response) => {
            const fetchedUsers = response.data.data.filter((user: User) => {
                return !participants.value.some((participant) => participant.value === user.email);
            });

            participants.value = [
                ...fetchedUsers.map((user: User) => {
                    return {
                        value: user.email,
                        label: user.name + ' <' + user.email + '>',
                        type: getInvitationStatusFromUser(user),
                    };
                }),
                ...participants.value,
            ];
        });
    }, 300);

    const getInvitationStatusFromUser = (use: User) => {
        if (!invitees.value) {
            return 'warning';
        }

        const invitee = invitees.value.find((invitee) => invitee.email === use.email);

        if (!invitee) {
            return 'warning';
        }

        switch (invitee.invitation_status) {
            case 'accepted':
                return 'success';
            case 'declined':
                return 'error';
            case 'pending':
                return 'warning';
            default:
                return 'default';
        }
    };

    const fetchGroups = (query?: string) => {
        window.axios.get(route('groups.index')).then((response) => {
            groups.value = response.data.data.map((group: Group) => {
                return { value: group.id, label: group.name };
            });
        });
    };

    const fetchTimezones = () => {
        window.axios.get(route('timezones.index')).then((response) => {
            timezoneOptions.value = response.data;
        });
    };

    function open(event?: CalendarEvent) {
        if (event) {
            form.id = event.id;
            form.title = event.title;
            form.description = event.description ?? '';
            form.type = event.type;
            form.starts_at = event.starts_at;
            form.ends_at = event.is_full_day
                ? dayjs(event.ends_at).subtract(1, 'day').format('YYYY-MM-DD')
                : event.ends_at;
            form.is_full_day = event.is_full_day;
            form.location = event.location ?? '';
            form.link = event.link ?? '';
            form.selectedParticipants = event.invitees?.map((participant) => participant.email) ?? [];
            form.reminder_time_in_minutes = event.reminder_time_in_minutes;
            form.timezone = event.timezone ?? null;
            isEditMode.value = true;
            startDate.value = dayjs(event.starts_at).valueOf();
            startTime.value = dayjs(event.starts_at).valueOf();
            endDate.value = dayjs(form.ends_at).valueOf();
            endTime.value = dayjs(form.ends_at).valueOf();
            invitees.value = event.invitees ?? [];
        }
        isOpen.value = true;
    }

    function close() {
        isOpen.value = false;
    }

    defineExpose({ isOpen, form, event, open, close });

    onMounted(() => {
        setDefaultDateSelection();
    });

    watch(
        () => [startDate.value, startTime.value, endDate.value, endTime.value],
        ([newStartDate, newStartTime, newEndDate, newEndTime], [oldStartDate]) => {
            // Check if startDate has changed, and update endDate accordingly if the endDate is before the new startDate
            if (newStartDate !== oldStartDate && newEndDate && dayjs(newEndDate).isBefore(newStartDate)) {
                endDate.value = newStartDate;
            }

            // Existing logic to update form.starts_at
            if (newStartDate && newStartTime) {
                form.starts_at = dayjs(newStartDate)
                    .hour(dayjs(newStartTime).hour())
                    .minute(dayjs(newStartTime).minute())
                    .format('YYYY-MM-DD HH:mm:ss');
            }

            // Updated logic to handle form.ends_at, taking into account the new endDate logic
            if (newEndTime) {
                form.ends_at = dayjs(endDate.value) // This now uses the potentially updated endDate
                    .hour(dayjs(newEndTime).hour())
                    .minute(dayjs(newEndTime).minute())
                    .format('YYYY-MM-DD HH:mm:ss');
            }
        },
        { deep: true } // Use deep watcher if necessary, especially for detecting changes in arrays or objects
    );

    function submit() {
        if (!isEditMode.value) {
            create();
        } else {
            update();
        }
    }

    function create() {
        if (form.processing) {
            return;
        }

        form.processing = true;
        form.clearErrors();

        window.axios
            .post<BackendResource<CalendarEvent>>(route('calendars.events.store', props.calendar.id), form.data())
            .then((response) => {
                props.calendarRef?.getApi().addEvent({
                    id: response.data.data.id.toString(),
                    allDay: response.data.data.is_full_day,
                    title: response.data.data.title,
                    start: response.data.data.starts_at,
                    end: response.data.data.ends_at,
                    interactive: true,
                    extendedProps: response.data.data,
                });
                reset();
                message.success('Event created successfully');
                emit('created');
            })
            .catch((error) => {
                if (error.response.data.errors) {
                    for (const key in error.response.data.errors) {
                        form.setError(key as any, error.response.data.errors[key][0]);
                    }
                }
            })
            .finally(() => {
                form.processing = false;
            });
    }

    function update() {
        if (form.processing) {
            return;
        }

        form.processing = true;
        form.clearErrors();

        window.axios
            .put<
                BackendResource<CalendarEvent>
            >(route('calendars.events.update', { calendar: props.calendar.id, event: form.id! }), form.data())
            .then((response) => {
                props.calendarRef?.getApi().getEventById(response.data.data.id.toString())?.remove();
                props.calendarRef?.getApi().addEvent({
                    id: response.data.data.id.toString(),
                    title: response.data.data.title,
                    start: response.data.data.starts_at,
                    end: response.data.data.ends_at,
                    allDay: response.data.data.is_full_day,
                    interactive: true,
                    extendedProps: response.data.data,
                });
                reset();
                message.success('Event updated successfully');
                emit('updated');
            })
            .catch((error) => {
                if (error.response.data.errors) {
                    for (const key in error.response.data.errors) {
                        form.setError(key as any, error.response.data.errors[key][0]);
                    }
                }
            })
            .finally(() => {
                form.processing = false;
            });
    }

    function setDefaultDateSelection() {
        if (props.currentDate) {
            startDate.value = dayjs(props.currentDate).valueOf();
            endDate.value = dayjs(props.currentDate).valueOf();

            const now = dayjs();
            const currentStartTime = dayjs(now)
                .minute(Math.ceil(now.minute() / 30) * 30)
                .valueOf();

            startTime.value = currentStartTime;
            endTime.value = dayjs(currentStartTime).add(30, 'minute').valueOf();
        }
    }

    function reset() {
        form.reset();
        form.timezone = userTimezone.value; // Set timezone back to user's default
        event.value = null;
        isEditMode.value = false;
        setDefaultDateSelection();
        close();
    }

    const renderParticipants: SelectRenderTag = ({ option, handleClose }) => {
        console.log(option);

        return h(
            NTag,
            {
                type: option.type as 'success' | 'warning' | 'error',
                closable: true,
                onMousedown: (e: FocusEvent) => {
                    e.preventDefault();
                },
                onClose: (e: MouseEvent) => {
                    e.stopPropagation();
                    handleClose();
                },
            },
            { default: () => option.label }
        );
    };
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
                    required
                    placeholder="Enter Title..." />
                <InputError class="mt-1" :message="form.errors.title" />
            </div>
            <div class="flex items-center">
                <n-switch v-model:value="form.is_full_day" @update-value="form.errors.is_full_day = ''" class="mr-2" />
                <InputLabel for="is_full_day" value="All Day Event" />
            </div>
            <div>
                <InputLabel for="range" value="Date and Time" />
                <div class="grid grid-cols-12 gap-x-3">
                    <n-date-picker
                        class="col-span-3"
                        v-model:value="startDate"
                        type="date"
                        :first-day-of-week="0"
                        :shortcuts="{ Today: () => new Date().getTime() }"
                        @update-value="
                            form.errors.starts_at = '';
                            form.errors.ends_at = '';
                        "
                        clearable />
                    <div class="col-span-2 flex items-center gap-x-1" :class="{ 'opacity-0': form.is_full_day }">
                        <n-time-picker
                            class="border-none p-0"
                            v-model:value="startTime"
                            type="time"
                            format="H:mm"
                            :minutes="15"
                            clearable />
                    </div>
                    <span class="col-span-2 flex items-center justify-center">
                        <fa-icon :icon="['far', 'long-arrow-alt-right']" class="text-gray-600" />
                    </span>
                    <div class="col-span-2 flex items-center gap-x-1" :class="{ 'opacity-0': form.is_full_day }">
                        <n-time-picker
                            class="border-none p-0"
                            v-model:value="endTime"
                            type="time"
                            format="H:mm"
                            :minutes="15"
                            clearable />
                    </div>
                    <n-date-picker
                        class="col-span-3"
                        v-model:value="endDate"
                        @update-value="
                            form.errors.starts_at = '';
                            form.errors.ends_at = '';
                        "
                        type="date"
                        :first-day-of-week="0"
                        :shortcuts="{ Today: () => new Date().getTime() }"
                        clearable />
                </div>
                <div class="mt-1 grid grid-cols-2">
                    <InputError class="col-span-1" :message="form.errors.starts_at" />
                    <InputError class="col-span-1" :message="form.errors.ends_at" />
                </div>
            </div>
            <div>
                <InputLabel for="timezone" value="Timezone" :optional="true" />
                <n-select
                    v-model:value="form.timezone"
                    :options="timezoneOptions"
                    filterable
                    clearable
                    :placeholder="userTimezone ? `My timezone (${userTimezone})` : 'Select timezone'" />
                <InputError class="mt-1" :message="form.errors.timezone" />
            </div>
            <div>
                <InputLabel for="range" value="Participants" :optional="true" />
                <n-select
                    v-model:value="form.selectedParticipants"
                    :options="participants"
                    tag
                    filterable
                    multiple
                    @search="fetchParticipants"
                    :render-tag="renderParticipants"
                    placeholder="Input, press enter to create participant" />
                <InputError
                    class="mt-1"
                    :message="(form.errors as any)['selectedParticipants.' + index]"
                    v-for="(_, index) in form.selectedParticipants" />
            </div>
            <div>
                <InputLabel for="range" value="Groups" :optional="true" />
                <n-select
                    v-model:value="form.selectedGroups"
                    :options="groups"
                    filterable
                    multiple
                    @search="fetchGroups"
                    placeholder="Select Groups" />
                <InputError
                    class="mt-1"
                    :message="(form.errors as any)['selectedParticipants.' + index]"
                    v-for="(_, index) in form.selectedParticipants" />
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
                    placeholder="e.g. https://example.com" />
                <InputError class="mt-1" :message="form.errors.link" />
            </div>
            <div>
                <InputLabel for="description" value="Description" />
                <RichText
                    class="mt-1 block w-full"
                    @update:model-value="form.errors.description = ''"
                    v-model="form.description"
                    :with-border="true"
                    :max-height="'max-h-96'"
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
