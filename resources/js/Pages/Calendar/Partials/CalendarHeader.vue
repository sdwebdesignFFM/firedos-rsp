<script setup lang="ts">
    import FullCalendarComponent from '@fullcalendar/vue3';
    import { router, usePage } from '@inertiajs/vue3';
    import dayjs from 'dayjs';
    import { NButton, NButtonGroup, NPopselect } from 'naive-ui';
    import { computed, ref } from 'vue';
    import { Calendar, CalendarViewType } from '../../../types/calendar';
    import { CalendarEvent } from '../../../types/calendar-event';
    import EventSlideOver from './EventSlideOver.vue';

    const props = defineProps<{
        calendar: Calendar;
        currentView: CalendarViewType;
        calendarRef?: InstanceType<typeof FullCalendarComponent>;
        headerTitle?: string;
    }>();

    const page = usePage();
    const eventSlideOver = ref<InstanceType<typeof EventSlideOver>>();
    const currentView = ref<CalendarViewType>(props.currentView);
    const options = [
        { label: 'Upcoming Events', value: 'upcoming' },
        { label: 'Week View', value: 'weekly' },
        { label: 'Month View', value: 'monthly' },
    ];

    const canCreateOrEditEventsAsPartner = computed(() => {
        return (
            (page.props.auth.user.data.role === 'partner' && props.calendar.type !== 'fair') ||
            page.props.auth.user.data.role !== 'partner'
        );
    });

    function setToToday() {
        props.calendarRef?.getApi().today();
    }

    function previous() {
        props.calendarRef?.getApi().prev();
    }

    function next() {
        props.calendarRef?.getApi().next();
    }

    function changeView(view: CalendarViewType) {
        if (view === 'upcoming') {
            router.get(
                route('calendars.show', {
                    calendar: props.calendar.id,
                }),
                {},
                {
                    preserveScroll: true,
                }
            );
        } else {
            router.get(
                route('calendars.view.index', {
                    calendar: props.calendar.id,
                    viewType: view,
                    date: dayjs(props.calendarRef?.getApi().view.currentStart).format('YYYY-MM-DD'),
                }),
                {},
                {
                    preserveScroll: true,
                }
            );
        }
    }

    function createEvent() {
        eventSlideOver.value?.open();
    }

    function editEvent(event: CalendarEvent) {
        eventSlideOver.value?.open(event);
    }

    defineExpose({ createEvent, editEvent });
</script>

<template>
    <header class="flex items-center justify-between border-b border-gray-200 px-2 pb-4 lg:flex-none">
        <h1 class="flex items-center text-base font-semibold leading-6 text-gray-900">
            <span class="text-xl font-bold tracking-tight">{{ calendar.title }}</span>
            <span class="mx-2 text-base font-semibold">-</span>
            {{ headerTitle ?? dayjs().format('MMMM DD, YYYY') }}
        </h1>
        <div class="flex items-center">
            <div class="relative flex items-center md:items-stretch" v-if="currentView !== 'upcoming'">
                <div class="pointer-events-none absolute inset-0 rounded-md" aria-hidden="true" />
                <n-button-group class="bg-white">
                    <n-button ghost @click="previous()">
                        <fa-icon :icon="['far', 'fa-angle-left']" />
                    </n-button>
                    <n-button ghost @click="setToToday()"> Today </n-button>
                    <n-button ghost @click="next()">
                        <fa-icon :icon="['far', 'fa-angle-right']" />
                    </n-button>
                </n-button-group>
            </div>
            <div class="hidden md:ml-4 md:flex md:items-center">
                <n-popselect v-model:value="currentView" @update-value="changeView" :options="options">
                    <n-button ghost>
                        <span>{{ options.find((option) => currentView === option.value)?.label || 'View' }}</span>
                        <fa-icon class="ml-2" :icon="['far', 'angle-down']" />
                    </n-button>
                </n-popselect>
                <div class="ml-6 h-6 w-px bg-gray-300" v-if="$can('create events') && canCreateOrEditEventsAsPartner" />
                <n-button
                    type="primary"
                    @click="createEvent()"
                    v-if="$can('create events') && canCreateOrEditEventsAsPartner"
                    >Add Event</n-button
                >
            </div>
        </div>
    </header>
    <event-slide-over
        ref="eventSlideOver"
        :calendar="calendar"
        :currentDate="new Date().toDateString()"
        :calendar-ref="calendarRef" />
</template>
