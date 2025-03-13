<script setup lang="ts">
    import { Head, Link, router, WhenVisible } from '@inertiajs/vue3';
    import dayjs from 'dayjs';
    import { NTooltip, useDialog, useMessage } from 'naive-ui';
    import { computed, onMounted, ref } from 'vue';
    import { BackendResource } from '../../types/backend-resource';
    import { Calendar } from '../../types/calendar';
    import { CalendarEvent } from '../../types/calendar-event';
    import { Day } from '../../types/day';
    import CalendarHeader from './Partials/CalendarHeader.vue';
    import EventSlideOver from './Partials/EventSlideOver.vue';
    import UpcomingEventItem from './Partials/UpcomingEventItem.vue';
    const props = defineProps<{
        calendar: Calendar;
        monthlyEvents: CalendarEvent[];
        upcomingEvents: BackendResource<CalendarEvent[]>;
        upcomingEventsMeta: any;
        date: string;
        selectedMonth: string | null;
    }>();
    console.log(props.upcomingEvents, props.upcomingEventsMeta);
    const dateInstance = ref<any>(null);
    const days = ref<Day[]>([]);
    const eventSlideOver = ref<InstanceType<typeof EventSlideOver>>();
    const dialog = useDialog();
    const message = useMessage();

    const hasEnded = computed(() => {
        return props.upcomingEventsMeta.current_page >= props.upcomingEventsMeta.last_page;
    });

    onMounted(() => {
        if (props.date !== undefined) {
            dateInstance.value = dayjs(props.selectedMonth ?? props.date);
            const year = dateInstance.value.year();
            const month = dateInstance.value.month() + 1;
            prepareDaysForMonthView(year, month);
        }
    });

    const prepareDaysForMonthView = (year: number, month: number) => {
        const firstDayOfMonth = dayjs(`${year}-${month}-01`);
        let cursor = firstDayOfMonth.startOf('week');

        for (let i = 0; i < 42; i++) {
            const dayEvents =
                props.monthlyEvents.filter((event) => {
                    const dates = [];
                    const startDate = dayjs(event.starts_at);
                    const endDate = dayjs(event.ends_at);

                    let currentDate = startDate.clone();
                    while (currentDate.isBefore(endDate)) {
                        dates.push(currentDate);
                        currentDate = currentDate.add(1, 'day');
                    }

                    return dates.some((date) => date.isSame(cursor, 'day'));
                }) ?? [];

            days.value.push({
                date: cursor,
                isToday: cursor.isSame(dayjs(), 'day'),
                isCurrentMonth: cursor.isSame(firstDayOfMonth, 'month'),
                // isSelected: cursor.isSame(selectedDay.value, 'day'),
                isSelected: false,
                events: dayEvents,
            });

            cursor = cursor.add(1, 'day');
        }
    };

    const nextMonth = () => {
        const nextMonth = dateInstance.value.add(1, 'month');
        days.value = [];
        dateInstance.value = nextMonth;
        revisitRoute();
    };

    const previousMonth = () => {
        const previousMonth = dateInstance.value.subtract(1, 'month');
        days.value = [];
        dateInstance.value = previousMonth;
        revisitRoute();
    };

    const deleteEvent = (event: CalendarEvent) => {
        dialog.warning({
            title: 'Delete Event',
            content: 'Are you sure you want to delete this event?',
            transformOrigin: 'center',
            positiveButtonProps: { type: 'error' },
            positiveText: 'Delete',
            onPositiveClick: () => {
                window.axios
                    .delete(route('calendars.events.destroy', { calendar: event.calendar_id, event: event.id }))
                    .then(() => {
                        message.success('Event deleted successfully');
                        refreshPage();
                    });
            },
            negativeText: 'Cancel',
        });
    };

    const onEditEvent = (event: CalendarEvent) => {
        eventSlideOver.value?.open(event);
    };

    function revisitRoute() {
        router.visit(route('calendars.show', props.calendar.id), {
            only: ['monthlyEvents', 'selectedMonth'],
            data: { selectedMonth: dateInstance.value.format('YYYY-MM-DD') },
        });
    }

    const refreshPage = () => {
        router.visit(route('calendars.show', props.calendar.id), {
            data: { selectedMonth: dateInstance.value.format('YYYY-MM-DD') },
        });
    };
</script>

<template>
    <Head :title="'Calendar: ' + dateInstance?.format('MMMM D, YYYY')" />
    <div class="container mx-auto flex flex-col sm:px-6 lg:px-8">
        <CalendarHeader :calendar="calendar" :current-view="'upcoming'" />
        <div class="mt-6 px-5">
            <h2 class="text-base font-semibold leading-6 text-gray-900">Upcoming events</h2>
            <div class="lg:grid lg:grid-cols-12 lg:gap-x-16">
                <div class="mt-10 text-center lg:col-start-8 lg:col-end-13 lg:row-start-1 lg:mt-9 xl:col-start-9">
                    <div class="flex items-center text-gray-900">
                        <button
                            type="button"
                            class="-m-1.5 flex flex-none items-center justify-center p-1.5 text-gray-400 hover:text-gray-500"
                            @click="previousMonth()">
                            <span class="sr-only">Previous month</span>
                            <fa-icon :icon="['far', 'chevron-left']" class="h-5 w-5" />
                        </button>
                        <div class="flex-auto text-sm font-semibold">
                            <span class="">{{ dateInstance?.format('MMMM YYYY') }}</span>
                        </div>
                        <button
                            type="button"
                            class="-m-1.5 flex flex-none items-center justify-center p-1.5 text-gray-400 hover:text-gray-500"
                            @click="nextMonth()">
                            <span class="sr-only">Next month</span>
                            <fa-icon :icon="['far', 'chevron-right']" class="h-5 w-5" />
                        </button>
                    </div>
                    <div class="mt-6 grid grid-cols-7 text-xs leading-6 text-gray-500">
                        <div>M</div>
                        <div>T</div>
                        <div>W</div>
                        <div>T</div>
                        <div>F</div>
                        <div>S</div>
                        <div>S</div>
                    </div>
                    <div
                        class="isolate mt-2 grid grid-cols-7 gap-px rounded-lg bg-gray-200 text-sm shadow ring-1 ring-gray-200">
                        <Link
                            as="button"
                            :href="
                                route('calendars.view.index', {
                                    calendar: calendar.id,
                                    viewType: 'weekly',
                                    date: day.date.format('YYYY-MM-DD'),
                                })
                            "
                            v-for="(day, dayIdx) in days"
                            :key="day.date.format('YYYY-MM-DD')"
                            type="button"
                            :class="[
                                'relative hover:bg-gray-100 focus:z-10',
                                day.isCurrentMonth ? 'bg-white' : 'bg-gray-50',
                                (day.isSelected || day.isToday) && 'font-semibold',
                                day.isSelected && 'text-white',
                                !day.isSelected && day.isCurrentMonth && !day.isToday && 'text-gray-900',
                                !day.isSelected && !day.isCurrentMonth && !day.isToday && 'text-gray-400',
                                day.isToday && !day.isSelected && '!bg-red-50 text-red-600',
                                dayIdx === 0 && 'rounded-tl-lg',
                                dayIdx === 6 && 'rounded-tr-lg',
                                dayIdx === days.length - 7 && 'rounded-bl-lg',
                                dayIdx === days.length - 1 && 'rounded-br-lg',
                            ]"
                            prefetch="click">
                            <n-tooltip trigger="hover" :disabled="day.events.length === 0">
                                <template #trigger>
                                    <div class="py-1.5">
                                        <div class="absolute left-1.5 top-1.5 flex w-full flex-wrap gap-0.5">
                                            <span
                                                class="h-1 w-1 rounded-full bg-red-500"
                                                v-for="event in day.events"></span>
                                        </div>
                                        <time
                                            :datetime="day.date.format('YYYY-MM-DD')"
                                            :class="[
                                                'mx-auto flex h-7 w-7 items-center justify-center rounded-full',
                                                day.isSelected && day.isToday && 'bg-indigo-600',
                                                day.isSelected && !day.isToday && 'bg-gray-900',
                                            ]"
                                            >{{
                                                day.date.format('YYYY-MM-DD').split('-').pop()?.replace(/^0/, '')
                                            }}</time
                                        >
                                    </div>
                                </template>
                                <div>
                                    <ul class="flex flex-col divide-y divide-gray-100">
                                        <li v-for="event in day.events">
                                            <small
                                                ><time :datetime="event.starts_at"
                                                    >{{ dayjs(event.starts_at).format('hh:mm') }}:</time
                                                ></small
                                            >
                                            {{ event.title }}
                                        </li>
                                    </ul>
                                </div>
                            </n-tooltip>
                        </Link>
                    </div>
                </div>
                <ol class="mt-4 divide-y divide-gray-100 text-sm leading-6 lg:col-span-7 xl:col-span-8">
                    <UpcomingEventItem
                        v-for="event in upcomingEvents.data"
                        :key="event.id"
                        :event
                        :calendar
                        @edit="onEditEvent"
                        @delete="deleteEvent"
                        @refreshPage="refreshPage" />
                    <WhenVisible
                        :params="{
                            preserveUrl: true,
                            only: ['upcomingEvents', 'upcomingEventsMeta'],
                            data: {
                                page: upcomingEventsMeta.current_page + 1,
                            },
                        }"
                        :always="hasEnded">
                        <template #fallback>
                            <div>Loading...</div>
                        </template>
                    </WhenVisible>
                    <li class="py-6 text-center italic" v-if="upcomingEvents.data.length === 0">No upcoming events.</li>
                </ol>
            </div>
        </div>
    </div>
    <event-slide-over
        ref="eventSlideOver"
        :calendar="calendar"
        :currentDate="new Date().toDateString()"
        @created="refreshPage"
        @updated="refreshPage" />
</template>
