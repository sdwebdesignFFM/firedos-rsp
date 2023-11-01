<script setup lang="ts">
    import { Head } from '@inertiajs/vue3';
    import AuthenticatedLayout from '../../Layouts/AuthenticatedLayout.vue';
    import CalendarHeader from './Partials/CalendarHeader.vue';
    import { Calendar } from '../../types/calendar';
    import { CalendarEvent } from '../../types/calendar-event';
    import EventPopover from '../Folders/Partials/EventPopover.vue';
    import { ref, onMounted } from 'vue';
    import dayjs from 'dayjs';
    import { Day } from '../../types/day';
    import useDateFormat from '../../Composables/useDateFormat';

    const props = defineProps<{
        calendar: Calendar;
        events: CalendarEvent[];
        date: string;
    }>();

    const dateInstance = ref<any>(null);
    const container = ref<HTMLElement | null>(null);
    const containerNav = ref<HTMLElement | null>(null);
    const containerOffset = ref<HTMLElement | null>(null);
    const weekDays = ref<Day[]>([]);
    const calendarHeader = ref<InstanceType<typeof CalendarHeader> | null>(null);

    onMounted(() => {
        if (props.date !== undefined) {
            dateInstance.value = dayjs(props.date);
            prepareWeek();
        }

        // Set the container scroll position based on the current time.
        const currentMinute = new Date().getHours() * 60;
        if (container.value && containerNav.value && containerOffset.value) {
            container.value.scrollTop =
                ((container.value.scrollHeight - containerNav.value.offsetHeight - containerOffset.value.offsetHeight) *
                    currentMinute) /
                1440;
        }
    });

    function prepareWeek(): void {
        const week: Day[] = [];
        const startOfWeek = dateInstance.value.startOf('week');
        const endOfWeek = dateInstance.value.endOf('week');

        let day = startOfWeek;

        while (day <= endOfWeek) {
            const dayEvents = props.events.filter((event) => {
                return day.isSame(event.starts_at, 'day');
            });

            week.push({
                date: day,
                isCurrentMonth: day.isSame(dateInstance.value, 'month'),
                isToday: day.isSame(dayjs(), 'day'),
                isSelected: day.isSame(dateInstance.value, 'day'),
                events: dayEvents,
            });
            day = day.add(1, 'day');
        }
        weekDays.value = week;
    }

    function getRowStart(timestamp: string) {
        const date = new Date(timestamp);
        return date.getHours() * 12 + Math.floor(date.getMinutes() / 5) + 2;
    }

    function getRowSpan(starts_at: string, ends_at: string) {
        const startDate = new Date(starts_at) as any;
        const endDate = new Date(ends_at) as any;
        return Math.ceil((endDate - startDate) / (1000 * 60 * 5));
    }

    function getColStart(timestamp: string): string {
        return `col-start-${weekDays.value.findIndex((d) => d.date.isSame(dayjs(timestamp), 'day')) + 1}`;
    }

    function openEditEventSlideOver(event: CalendarEvent) {
        calendarHeader.value?.editEvent(event);
    }
</script>

<template>
    <AuthenticatedLayout>
        <Head :title="'Calendar Week: ' + dateInstance?.week() + ' - ' + dateInstance?.year()" />
        <div class="container mx-auto flex h-full flex-col pb-12 sm:px-6 lg:px-8">
            <CalendarHeader
                ref="calendarHeader"
                :calendar="calendar"
                :current-view="'weekly'"
                :selectedStartDate="date" />
            <div class="max-h-full flex-1">
                <div class="flex h-full flex-col">
                    <div ref="container" class="isolate flex flex-auto flex-col overflow-auto bg-white">
                        <div style="width: 165%" class="flex max-w-full flex-none flex-col sm:max-w-none md:max-w-full">
                            <div
                                ref="containerNav"
                                class="sticky top-0 z-30 flex-none bg-white shadow ring-1 ring-black ring-opacity-5 sm:pr-8">
                                <div class="grid grid-cols-7 text-sm leading-6 text-gray-500 sm:hidden">
                                    <button
                                        type="button"
                                        class="flex flex-col items-center pb-3 pt-2"
                                        v-for="day in weekDays">
                                        M
                                        <span
                                            class="mt-1 flex h-8 w-8 items-center justify-center font-semibold text-gray-900"
                                            >10</span
                                        >
                                    </button>
                                    <button type="button" class="flex flex-col items-center pb-3 pt-2">
                                        T
                                        <span
                                            class="mt-1 flex h-8 w-8 items-center justify-center font-semibold text-gray-900"
                                            >11</span
                                        >
                                    </button>
                                    <button type="button" class="flex flex-col items-center pb-3 pt-2">
                                        W
                                        <span
                                            class="mt-1 flex h-8 w-8 items-center justify-center rounded-full bg-indigo-600 font-semibold text-white"
                                            >12</span
                                        >
                                    </button>
                                    <button type="button" class="flex flex-col items-center pb-3 pt-2">
                                        T
                                        <span
                                            class="mt-1 flex h-8 w-8 items-center justify-center font-semibold text-gray-900"
                                            >13</span
                                        >
                                    </button>
                                    <button type="button" class="flex flex-col items-center pb-3 pt-2">
                                        F
                                        <span
                                            class="mt-1 flex h-8 w-8 items-center justify-center font-semibold text-gray-900"
                                            >14</span
                                        >
                                    </button>
                                    <button type="button" class="flex flex-col items-center pb-3 pt-2">
                                        S
                                        <span
                                            class="mt-1 flex h-8 w-8 items-center justify-center font-semibold text-gray-900"
                                            >15</span
                                        >
                                    </button>
                                    <button type="button" class="flex flex-col items-center pb-3 pt-2">
                                        S
                                        <span
                                            class="mt-1 flex h-8 w-8 items-center justify-center font-semibold text-gray-900"
                                            >16</span
                                        >
                                    </button>
                                </div>
                                <div
                                    class="-mr-px hidden grid-cols-7 divide-x divide-gray-100 border-r border-gray-100 text-sm leading-6 text-gray-500 sm:grid">
                                    <div class="col-end-1 w-14" />
                                    <div class="flex items-center justify-center py-3" v-for="day in weekDays">
                                        <span :class="day.isToday ? 'flex items-baseline' : ''">
                                            {{ day.date.format('ddd') }}
                                            <span
                                                class="items-center justify-center font-semibold"
                                                :class="
                                                    day.isToday
                                                        ? 'ml-1.5 flex h-8 w-8 rounded-full bg-red-500 text-white'
                                                        : 'text-gray-900'
                                                ">
                                                {{ day.date.format('D') }}
                                            </span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-auto">
                                <div class="sticky left-0 z-10 w-14 flex-none bg-white ring-1 ring-gray-100" />
                                <div class="grid flex-auto grid-cols-1 grid-rows-1">
                                    <!-- Horizontal lines -->
                                    <div
                                        class="col-start-1 col-end-2 row-start-1 grid divide-y divide-gray-100"
                                        style="grid-template-rows: repeat(48, minmax(3.5rem, 1fr))">
                                        <div ref="containerOffset" class="row-end-1 h-7" />
                                        <div>
                                            <div
                                                class="sticky left-0 z-20 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">
                                                12AM
                                            </div>
                                        </div>
                                        <div />
                                        <div>
                                            <div
                                                class="sticky left-0 z-20 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">
                                                1AM
                                            </div>
                                        </div>
                                        <div />
                                        <div>
                                            <div
                                                class="sticky left-0 z-20 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">
                                                2AM
                                            </div>
                                        </div>
                                        <div />
                                        <div>
                                            <div
                                                class="sticky left-0 z-20 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">
                                                3AM
                                            </div>
                                        </div>
                                        <div />
                                        <div>
                                            <div
                                                class="sticky left-0 z-20 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">
                                                4AM
                                            </div>
                                        </div>
                                        <div />
                                        <div>
                                            <div
                                                class="sticky left-0 z-20 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">
                                                5AM
                                            </div>
                                        </div>
                                        <div />
                                        <div>
                                            <div
                                                class="sticky left-0 z-20 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">
                                                6AM
                                            </div>
                                        </div>
                                        <div />
                                        <div>
                                            <div
                                                class="sticky left-0 z-20 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">
                                                7AM
                                            </div>
                                        </div>
                                        <div />
                                        <div>
                                            <div
                                                class="sticky left-0 z-20 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">
                                                8AM
                                            </div>
                                        </div>
                                        <div />
                                        <div>
                                            <div
                                                class="sticky left-0 z-20 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">
                                                9AM
                                            </div>
                                        </div>
                                        <div />
                                        <div>
                                            <div
                                                class="sticky left-0 z-20 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">
                                                10AM
                                            </div>
                                        </div>
                                        <div />
                                        <div>
                                            <div
                                                class="sticky left-0 z-20 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">
                                                11AM
                                            </div>
                                        </div>
                                        <div />
                                        <div>
                                            <div
                                                class="sticky left-0 z-20 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">
                                                12PM
                                            </div>
                                        </div>
                                        <div />
                                        <div>
                                            <div
                                                class="sticky left-0 z-20 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">
                                                1PM
                                            </div>
                                        </div>
                                        <div />
                                        <div>
                                            <div
                                                class="sticky left-0 z-20 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">
                                                2PM
                                            </div>
                                        </div>
                                        <div />
                                        <div>
                                            <div
                                                class="sticky left-0 z-20 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">
                                                3PM
                                            </div>
                                        </div>
                                        <div />
                                        <div>
                                            <div
                                                class="sticky left-0 z-20 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">
                                                4PM
                                            </div>
                                        </div>
                                        <div />
                                        <div>
                                            <div
                                                class="sticky left-0 z-20 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">
                                                5PM
                                            </div>
                                        </div>
                                        <div />
                                        <div>
                                            <div
                                                class="sticky left-0 z-20 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">
                                                6PM
                                            </div>
                                        </div>
                                        <div />
                                        <div>
                                            <div
                                                class="sticky left-0 z-20 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">
                                                7PM
                                            </div>
                                        </div>
                                        <div />
                                        <div>
                                            <div
                                                class="sticky left-0 z-20 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">
                                                8PM
                                            </div>
                                        </div>
                                        <div />
                                        <div>
                                            <div
                                                class="sticky left-0 z-20 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">
                                                9PM
                                            </div>
                                        </div>
                                        <div />
                                        <div>
                                            <div
                                                class="sticky left-0 z-20 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">
                                                10PM
                                            </div>
                                        </div>
                                        <div />
                                        <div>
                                            <div
                                                class="sticky left-0 z-20 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">
                                                11PM
                                            </div>
                                        </div>
                                        <div />
                                    </div>
                                    <!-- Vertical lines -->
                                    <div
                                        class="col-start-1 col-end-2 row-start-1 hidden grid-cols-7 grid-rows-1 divide-x divide-gray-100 sm:grid sm:grid-cols-7">
                                        <div class="col-start-1 row-span-full" />
                                        <div class="col-start-2 row-span-full" />
                                        <div class="col-start-3 row-span-full" />
                                        <div class="col-start-4 row-span-full" />
                                        <div class="col-start-5 row-span-full" />
                                        <div class="col-start-6 row-span-full" />
                                        <div class="col-start-7 row-span-full" />
                                        <div class="col-start-8 row-span-full w-8" />
                                    </div>
                                    <!-- Events -->
                                    <ol
                                        class="col-start-1 col-end-2 row-start-1 grid grid-cols-1 sm:grid-cols-7 sm:pr-8"
                                        style="grid-template-rows: 1.75rem repeat(288, minmax(0, 1fr)) auto">
                                        <li
                                            class="relative mt-px flex"
                                            :class="'sm:' + getColStart(event.starts_at)"
                                            :style="
                                                'grid-row: ' +
                                                getRowStart(event.starts_at) +
                                                ' / span ' +
                                                getRowSpan(event.starts_at, event.ends_at)
                                            "
                                            v-for="event in events">
                                            <EventPopover
                                                :calendar="calendar"
                                                :event="event"
                                                @edit="openEditEventSlideOver(event)">
                                                <a
                                                    href="#"
                                                    class="group absolute inset-1 flex flex-col overflow-y-auto rounded-lg bg-red-50 p-2 text-xs leading-5 hover:bg-red-100">
                                                    <p class="order-1 font-semibold text-red-700">{{ event.title }}</p>
                                                    <p class="text-red-500 group-hover:text-red-700">
                                                        <time datetime="2022-01-12T06:00">
                                                            {{ useDateFormat(event.starts_at, 'HH:mm') }} to
                                                            {{ useDateFormat(event.ends_at, 'HH:mm') }}
                                                        </time>
                                                    </p>
                                                </a>
                                            </EventPopover>
                                        </li>
                                        <!-- <li class="relative mt-px flex sm:col-start-3" style="grid-row: 92 / span 30">
                                            <a
                                                href="#"
                                                class="group absolute inset-1 flex flex-col overflow-y-auto rounded-lg bg-pink-50 p-2 text-xs leading-5 hover:bg-pink-100">
                                                <p class="order-1 font-semibold text-pink-700">Flight to Paris</p>
                                                <p class="text-pink-500 group-hover:text-pink-700">
                                                    <time datetime="2022-01-12T07:30">7:30 AM</time>
                                                </p>
                                            </a>
                                        </li>
                                        <li
                                            class="relative mt-px hidden sm:col-start-6 sm:flex"
                                            style="grid-row: 122 / span 24">
                                            <a
                                                href="#"
                                                class="group absolute inset-1 flex flex-col overflow-y-auto rounded-lg bg-gray-100 p-2 text-xs leading-5 hover:bg-gray-200">
                                                <p class="order-1 font-semibold text-gray-700">
                                                    Meeting with design team at Disney
                                                </p>
                                                <p class="text-gray-500 group-hover:text-gray-700">
                                                    <time datetime="2022-01-15T10:00">10:00 AM</time>
                                                </p>
                                            </a>
                                        </li> -->
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
