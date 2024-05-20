<script setup lang="ts">
    import dayjs from 'dayjs';
    import { Calendar } from '../../types/calendar';
    import { CalendarEvent } from '../../types/calendar-event';
    import { ref, onMounted } from 'vue';
    import { Head, Link, router } from '@inertiajs/vue3';
    import CalendarHeader from './Partials/CalendarHeader.vue';
    import { Day } from '../../types/day';
    import { computed } from 'vue';
    import useDateFormat from '../../Composables/useDateFormat';
    import { NTooltip, NButton, NDropdown, useDialog, useMessage } from 'naive-ui';
    import EventSlideOver from './Partials/EventSlideOver.vue';

    const props = defineProps<{
        calendar: Calendar;
        monthlyEvents: CalendarEvent[];
        upcomingEvents: CalendarEvent[];
        date: string;
        selectedMonth: string | null;
    }>();

    const dialog = useDialog();
    const message = useMessage();
    const dateInstance = ref<any>(null);
    const days = ref<Day[]>([]);
    const selectedDay = computed(() => {
        return days.value.find((day) => day.isSelected);
    });
    const eventSlideOver = ref<InstanceType<typeof EventSlideOver>>();

    onMounted(() => {
        if (props.date !== undefined) {
            dateInstance.value = dayjs(props.selectedMonth ?? props.date);
            const year = dateInstance.value.year();
            const month = dateInstance.value.month() + 1;
            prepareDaysForMonthView(year, month);
        }
    });

    function prepareDaysForMonthView(year: number, month: number) {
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
    }

    function nextMonth() {
        const nextMonth = dateInstance.value.add(1, 'month');
        days.value = [];
        dateInstance.value = nextMonth;
        revisitRoute();
    }

    function previousMonth() {
        const previousMonth = dateInstance.value.subtract(1, 'month');
        days.value = [];
        dateInstance.value = previousMonth;
        revisitRoute();
    }

    function revisitRoute() {
        router.visit(route('calendars.show', props.calendar.id), {
            only: ['monthlyEvents', 'selectedMonth'],
            data: { selectedMonth: dateInstance.value.format('YYYY-MM-DD') },
        });
    }

    const handleSelect = (key: string, event: CalendarEvent) => {
        if (key === 'edit') {
            eventSlideOver.value?.open(event);
        } else if (key === 'delete') {
            deleteEvent(event);
        }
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
                    .delete(route('calendars.events.destroy', { calendar: props.calendar.id, event: event.id }))
                    .then(() => {
                        message.success('Event deleted successfully');
                        refreshPage();
                    });
            },
            negativeText: 'Cancel',
        });
    };

    const refreshPage = () => {
        console.log('Refreshing page');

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
                                day.isToday && !day.isSelected && 'text-red-600',
                                dayIdx === 0 && 'rounded-tl-lg',
                                dayIdx === 6 && 'rounded-tr-lg',
                                dayIdx === days.length - 7 && 'rounded-bl-lg',
                                dayIdx === days.length - 1 && 'rounded-br-lg',
                            ]">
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
                    <li
                        v-for="event in upcomingEvents"
                        :key="event.id"
                        class="group relative my-2 flex space-x-6 rounded bg-white px-6 py-5 shadow-sm"
                        :class="event.invitees?.length === 0 ? 'items-center' : 'items-start'">
                        <div
                            class="flex h-[4.5rem] w-[4.5rem] shrink-0 flex-col items-center justify-center rounded bg-red-500 text-2xl font-bold text-white">
                            {{ useDateFormat(event.starts_at, 'DD') }}
                            <span class="text-xs">{{ useDateFormat(event.starts_at, 'MMMM') }}</span>
                        </div>
                        <div class="flex-auto pr-14">
                            <h3 class="pr-10 text-base font-semibold text-gray-900 xl:pr-0">{{ event.title }}</h3>
                            <dl class="mt-2 flex flex-col overflow-hidden text-gray-500 xl:flex-row">
                                <div class="flex shrink-0 items-start">
                                    <dt class="mt-0.5">
                                        <span class="sr-only">Date</span>
                                        <fa-icon :icon="['far', 'calendar']" class="h-5 w-5 text-gray-400" />
                                    </dt>
                                    <dd class="ml-2">
                                        <time :datetime="event.starts_at"
                                            >{{ useDateFormat(event.starts_at, 'dddd, MMMM DD') }} at
                                            {{ useDateFormat(event.starts_at, 'HH:mm') }}</time
                                        >
                                    </dd>
                                </div>

                                <div
                                    class="mt-2 flex shrink-0 items-start space-x-3 xl:ml-3.5 xl:mt-0 xl:border-l xl:border-gray-400 xl:border-opacity-50 xl:pl-3.5"
                                    v-if="event.location">
                                    <dt class="mt-0.5">
                                        <span class="sr-only">Location</span>
                                        <fa-icon :icon="['fas', 'map-marker-alt']" class="h-5 w-5 text-gray-400" />
                                    </dt>
                                    <dd class="line-clamp-2">{{ event.location }}</dd>
                                </div>
                                <div
                                    class="mt-2 flex shrink-0 items-start space-x-3 xl:ml-3.5 xl:mt-0 xl:border-l xl:border-gray-400 xl:border-opacity-50 xl:pl-3.5"
                                    v-if="event.link">
                                    <dt class="mt-0.5">
                                        <span class="sr-only">Link</span>
                                        <fa-icon :icon="['far', 'link']" class="h-5 w-5 text-gray-400" />
                                    </dt>
                                    <dd>
                                        <a
                                            :href="event.link"
                                            class="truncate text-red-700 hover:underline"
                                            target="_blank"
                                            >{{ event.link }}</a
                                        >
                                    </dd>
                                </div>
                            </dl>
                            <div
                                class="mt-2 flex items-start space-x-3"
                                v-if="event.invitees && event.invitees?.length !== 0">
                                <dt class="mt-0.5">
                                    <span class="sr-only">Participants</span>
                                    <fa-icon :icon="['far', 'screen-users']" class="h-5 w-5 text-gray-400" />
                                </dt>
                                <dd>
                                    <ul class="flex flex-wrap items-center gap-2">
                                        <li v-for="invitee of event.invitees">
                                            {{ invitee.name }}
                                            <span class="italic" v-if="invitee.email">({{ invitee.email }})</span>
                                        </li>
                                    </ul>
                                </dd>
                            </div>
                        </div>
                        <div class="absolute right-4 hidden text-sm focus-within:flex group-hover:flex">
                            <n-dropdown
                                trigger="click"
                                :show-arrow="true"
                                :options="[
                                    { label: 'Edit', key: 'edit' },
                                    { label: 'Delete', key: 'delete' },
                                ]"
                                @select="handleSelect($event, event)">
                                <n-button class="invisible focus:visible group-hover:visible">
                                    <fa-icon :icon="['far', 'ellipsis']" class="text-gray-400" />
                                </n-button>
                            </n-dropdown>
                        </div>
                    </li>
                    <li class="py-6 text-center italic" v-if="upcomingEvents.length === 0">No upcoming events.</li>
                </ol>
            </div>
        </div>
    </div>
    <event-slide-over
        ref="eventSlideOver"
        :calendar="calendar"
        :currentDate="new Date().toDateString()"
        @createdd="refreshPage"
        @updated="refreshPage" />
</template>
