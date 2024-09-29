<script setup lang="ts">
    import { CalendarOptions, EventChangeArg, EventInput } from '@fullcalendar/core/index.js';
    import deLocale from '@fullcalendar/core/locales/de';
    import enLocale from '@fullcalendar/core/locales/en-gb';
    import esLocale from '@fullcalendar/core/locales/es';
    import frLocale from '@fullcalendar/core/locales/fr';
    import dayGridPlugin from '@fullcalendar/daygrid';
    import interactionPlugin from '@fullcalendar/interaction';
    import timeGridPlugin from '@fullcalendar/timegrid';
    import FullCalendar from '@fullcalendar/vue3';
    import { Head } from '@inertiajs/vue3';
    import dayjs from 'dayjs';
    import { useMessage } from 'naive-ui';
    import { computed, ref } from 'vue';
    import { BackendResource } from '../../types/backend-resource';
    import { Calendar, CalendarViewType } from '../../types/calendar';
    import { CalendarEvent } from '../../types/calendar-event';
    import CalendarHeader from './Partials/CalendarHeader.vue';
    import EventPopover from './Partials/EventPopover.vue';

    const props = defineProps<{
        calendar: Calendar;
        viewType: CalendarViewType;
    }>();

    const fullCalendarViewType = computed(() => {
        switch (props.viewType) {
            case 'weekly':
                return 'timeGridWeek';
            case 'monthly':
                return 'dayGridMonth';
            default:
                return 'dayGridMonth';
        }
    });

    const calendarRef = ref<InstanceType<typeof FullCalendar>>();
    const calendarHeader = ref<InstanceType<typeof CalendarHeader> | null>(null);
    const headerTitle = ref<string>('');
    const message = useMessage();

    const startDate = () => {
        const urlParams = new URLSearchParams(window.location.search);
        const startsAt = urlParams.get('date');
        return startsAt ? startsAt : undefined;
    };

    const calendarOptions = ref<CalendarOptions>({
        height: '100%',
        initialDate: startDate(),
        locales: [enLocale, deLocale, esLocale, frLocale],
        locale: 'de',
        editable: true,
        eventDurationEditable: true,
        eventChange: (info) => {
            updateEvent(info);
        },
        plugins: [dayGridPlugin, timeGridPlugin, interactionPlugin],
        initialView: fullCalendarViewType.value,
        nowIndicator: true,
        weekNumbers: true,
        selectable: true,

        headerToolbar: false,
        datesSet: (dateInfo) => {
            headerTitle.value = dateInfo.view.title;
        },
        events: async function (fetchInfo, successCallback, failureCallback) {
            const startsAt = dayjs(fetchInfo.startStr).format('YYYY-MM-DD HH:mm:ss');
            const endsAt = dayjs(fetchInfo.endStr).format('YYYY-MM-DD HH:mm:ss');
            const { data } = await window.axios.get<BackendResource<CalendarEvent[]>>(
                route('calendars.events.index', props.calendar.id),
                {
                    params: {
                        startsAt,
                        endsAt,
                    },
                }
            );

            updateURL(startsAt);
            calendarRef.value?.getApi().removeAllEvents();
            successCallback(transformEvents(data.data));
        },
    });

    const transformEvents = (events: CalendarEvent[]): EventInput[] => {
        return events.map((event) => {
            return {
                id: event.id.toString(),
                allDay: event.is_full_day,
                title: event.title,
                start: event.starts_at,
                end: event.ends_at,
                interactive: true,
                extendedProps: event,
                // if not approved, the event should be striped
                classNames: event.approval_status === 'approved' ? '' : 'bg-gradient-to-r from-gray-700 to-gray-900',
            };
        });
    };

    const updateEvent = (event: EventChangeArg) => {
        const calendarEvent = event.event.extendedProps as CalendarEvent;
        const newStartAt = dayjs(event.event.start).utc().format('YYYY-MM-DD HH:mm:ss');
        const newEndAt = dayjs(event.event.end).utc().format('YYYY-MM-DD HH:mm:ss');
        const selectedParticipants = calendarEvent.invitees?.map((invitee) => invitee.email) || [];
        const newEvent = { ...calendarEvent, starts_at: newStartAt, ends_at: newEndAt, selectedParticipants };
        window.axios
            .put<
                BackendResource<CalendarEvent>
            >(route('calendars.events.update', { calendar: props.calendar.id, event: newEvent.id }), newEvent)
            .then((response) => {
                calendarRef.value?.getApi().getEventById(newEvent.id.toString())?.remove();
                calendarRef.value?.getApi().addEvent({
                    id: response.data.data.id.toString(),
                    allDay: response.data.data.is_full_day,
                    title: response.data.data.title,
                    start: response.data.data.starts_at,
                    end: response.data.data.ends_at,
                    interactive: true,
                    extendedProps: response.data.data,
                    classNames:
                        response.data.data.approval_status === 'approved'
                            ? ''
                            : 'bg-gradient-to-r from-gray-700 to-gray-900',
                });
                message.success('Event updated successfully');
            });
    };

    const updateURL = (startsAt: string) => {
        const url = new URL(window.location.href);
        url.searchParams.set('date', dayjs(startsAt).format('YYYY-MM-DD'));
        window.history.pushState({}, '', url.toString());
    };

    const onEditEvent = (event: CalendarEvent) => {
        calendarHeader.value?.editEvent(event);
    };

    const onDeleteEvent = (event: CalendarEvent) => {
        calendarRef.value?.getApi().getEventById(event.id.toString())?.remove();
    };

    const onApproveEvent = (event: CalendarEvent) => {
        calendarRef.value?.getApi().getEventById(event.id.toString())?.remove();
        calendarRef.value?.getApi().addEvent({
            id: event.id.toString(),
            title: event.title,
            start: event.starts_at,
            end: event.ends_at,
            allDay: event.is_full_day,
            interactive: true,
            extendedProps: event,
            classNames: event.approval_status === 'approved' ? '' : 'bg-gradient-to-r from-gray-700 to-gray-900',
        });
    };
</script>

<template>
    <Head :title="props.calendar.title + ' - ' + 'Calendar'" />
    <div class="container mx-auto flex h-full flex-col sm:px-6 lg:px-8">
        <CalendarHeader
            ref="calendarHeader"
            :calendar="calendar"
            :current-view="viewType"
            :calendar-ref="calendarRef"
            :header-title="headerTitle" />
        <FullCalendar ref="calendarRef" class="bg-white" :options="calendarOptions as any">
            <template v-slot:eventContent="arg">
                <EventPopover
                    as="div"
                    :is-full-height="true"
                    :calendar="calendar"
                    :event="arg.event.extendedProps"
                    @edit="onEditEvent"
                    @delete="onDeleteEvent"
                    @approve="onApproveEvent">
                    <button class="fc-event-main-frame group flex h-full w-full items-baseline rounded text-left">
                        <span class="fc-daygrid-event-dot border-red-400" v-if="viewType !== 'weekly'"></span>
                        <span
                            class="fc-event-time"
                            :class="{ 'text-white': arg.event.extendedProps.approval_status !== 'approved' }">
                            {{ arg.timeText }}
                        </span>
                        <div class="fc-event-title-container overflow-hidden">
                            <div
                                class="fc-event-title fc-sticky"
                                :class="{ 'text-white': arg.event.extendedProps.approval_status !== 'approved' }">
                                {{ arg.event.title }}
                            </div>
                        </div>
                    </button>
                </EventPopover>
            </template>
        </FullCalendar>
    </div>
</template>
