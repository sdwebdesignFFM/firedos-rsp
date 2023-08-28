<script setup lang="ts">
    import { onMounted, ref } from 'vue';
    import dayjs from 'dayjs';
    import { Calendar } from '../../types/calendar';
    import { CalendarEvent } from '../../types/calendar-event';
    import { Day } from '../../types/day';
    import AuthenticatedLayout from '../../Layouts/AuthenticatedLayout.vue';
    import { Head } from '@inertiajs/vue3';
    import CalendarHeader from './Partials/CalendarHeader.vue';
    import { NPopover } from 'naive-ui';
    import useDateFormat from '../../Composables/useDateFormat';

    const props = defineProps<{
        calendar: Calendar;
        events: CalendarEvent[];
        date: string;
    }>();

    onMounted(() => {
        if (props.date !== undefined) {
            dateInstance.value = dayjs(props.date);
            const year = dateInstance.value.year();
            const month = dateInstance.value.month() + 1;
            prepareDaysForMonthView(year, month);
        }
    });

    const dateInstance = ref<any>(null);
    const days = ref<Day[]>([]);
    const selectedDay = days.value.find((day) => day.isSelected);
    const showPopover = ref<number | null>(null);
    const calendarHeader = ref<InstanceType<typeof CalendarHeader> | null>(null);

    function prepareDaysForMonthView(year: number, month: number) {
        const firstDayOfMonth = dayjs(`${year}-${month}-01`);
        let cursor = firstDayOfMonth.startOf('week');

        for (let i = 0; i < 42; i++) {
            const dayEvents = props.events?.filter((event) => dayjs(event.starts_at).isSame(cursor, 'day')) ?? [];

            days.value.push({
                date: cursor,
                isToday: cursor.isSame(dayjs(), 'day'),
                isCurrentMonth: cursor.isSame(firstDayOfMonth, 'month'),
                isSelected: cursor.isSame(selectedDay, 'day'),
                events: dayEvents,
            });
            cursor = cursor.add(1, 'day');
        }
    }

    function openPopover(eventId: number) {
        showPopover.value = eventId;
    }

    function closePopover() {
        showPopover.value = null;
    }

    function editEvent(event: CalendarEvent) {
        calendarHeader.value?.editEvent(event);
        closePopover();
    }

    function deleteEvent(event: CalendarEvent) {
        console.log(event);
        closePopover();
    }
</script>

<template>
    <AuthenticatedLayout>
        <Head :title="'Calendar: ' + dateInstance?.format('MMMM YYYY')" />
        <CalendarHeader ref="calendarHeader" :calendar="calendar" :current-view="'monthly'" :selectedStartDate="date" />
        <div class="lg:flex lg:h-full lg:flex-col">
            <div class="shadow ring-1 ring-black ring-opacity-5 lg:flex lg:flex-auto lg:flex-col">
                <div
                    class="grid grid-cols-7 gap-px border-b border-gray-300 bg-gray-200 text-center text-xs font-semibold leading-6 text-gray-700 lg:flex-none">
                    <div class="bg-white py-2">M<span class="sr-only sm:not-sr-only">on</span></div>
                    <div class="bg-white py-2">T<span class="sr-only sm:not-sr-only">ue</span></div>
                    <div class="bg-white py-2">W<span class="sr-only sm:not-sr-only">ed</span></div>
                    <div class="bg-white py-2">T<span class="sr-only sm:not-sr-only">hu</span></div>
                    <div class="bg-white py-2">F<span class="sr-only sm:not-sr-only">ri</span></div>
                    <div class="bg-white py-2">S<span class="sr-only sm:not-sr-only">at</span></div>
                    <div class="bg-white py-2">S<span class="sr-only sm:not-sr-only">un</span></div>
                </div>
                <div class="flex bg-gray-200 text-xs leading-6 text-gray-700 lg:flex-auto">
                    <div class="hidden w-full lg:grid lg:grid-cols-7 lg:grid-rows-6 lg:gap-px">
                        <div
                            v-for="(day, index) in days"
                            :key="index"
                            :class="[
                                day.isCurrentMonth ? 'bg-white' : 'bg-gray-50 text-gray-500',
                                'relative px-3 py-2',
                            ]">
                            <time
                                :datetime="day.date.format('YYYY-MM-DD')"
                                :class="
                                    day.isToday
                                        ? 'flex h-6 w-6 items-center justify-center rounded-full bg-indigo-600 font-semibold text-white'
                                        : undefined
                                "
                                >{{ day.date?.format('YYYY-MM-DD')?.split('-')?.pop()?.replace(/^0/, '') }}</time
                            >
                            <ol v-if="day.events.length > 0" class="mt-2">
                                <li v-for="event in day.events.slice(0, 3)" :key="event.id">
                                    <n-popover
                                        placement="right"
                                        trigger="manual"
                                        class="w-full max-w-md"
                                        :show="showPopover === event.id"
                                        @clickoutside="showPopover = null">
                                        <template #trigger>
                                            <button
                                                class="group -ml-1 flex w-full rounded px-1 text-left hover:bg-gray-50 focus:bg-gray-100 focus:ring-1 focus:ring-gray-200"
                                                @click="openPopover(event.id)">
                                                <p
                                                    class="flex-auto truncate font-semibold text-gray-900 group-hover:text-indigo-600">
                                                    {{ event.title }}
                                                </p>
                                            </button>
                                        </template>
                                        <template #header>
                                            <div class="flex w-full items-center justify-end gap-x-2 text-sm">
                                                <button
                                                    class="icon h-5 w-5 hover:bg-gray-100"
                                                    @click="editEvent(event)">
                                                    <fa-icon :icon="['far', 'edit']" class="text-gray-400" />
                                                </button>
                                                <button
                                                    class="icon h-5 w-5 hover:bg-gray-100"
                                                    @click="deleteEvent(event)">
                                                    <fa-icon :icon="['far', 'trash']" class="text-gray-400" />
                                                </button>
                                                <button class="icon h-5 w-5 hover:bg-gray-100" @click="closePopover()">
                                                    <fa-icon :icon="['far', 'times']" class="text-gray-400" />
                                                </button>
                                            </div>
                                        </template>
                                        <div class="flex flex-col">
                                            <h2 class="text-lg font-bold text-gray-800">{{ event.title }}</h2>
                                            <span class="font-semibold text-gray-600"
                                                >{{ useDateFormat(event.starts_at, 'dddd, MMMM DD') }} -
                                                {{ useDateFormat(event.starts_at, 'HH:mm') }} to
                                                {{ useDateFormat(event.ends_at, 'HH:mm') }}</span
                                            >
                                            <p class="mt-6 text-gray-600" v-if="event.description">
                                                {{ event.description }}
                                            </p>
                                            <a :href="event.link" class="mt-6" v-if="event.link"></a>
                                            <p class="mt-6" v-if="event.location">{{ event.location }}</p>
                                        </div>
                                    </n-popover>
                                </li>
                                <li v-if="day.events.length > 2" class="text-gray-500">
                                    + {{ day.events.length - 2 }} more
                                </li>
                            </ol>
                        </div>
                    </div>
                    <div class="isolate grid w-full grid-cols-7 grid-rows-6 gap-px lg:hidden">
                        <button
                            v-for="(day, index) in days"
                            :key="index"
                            type="button"
                            :class="[
                                day.isCurrentMonth ? 'bg-white' : 'bg-gray-50',
                                (day.isSelected || day.isToday) && 'font-semibold',
                                day.isSelected && 'text-white',
                                !day.isSelected && day.isToday && 'text-indigo-600',
                                !day.isSelected && day.isCurrentMonth && !day.isToday && 'text-gray-900',
                                !day.isSelected && !day.isCurrentMonth && !day.isToday && 'text-gray-500',
                                'flex h-14 flex-col px-3 py-2 hover:bg-gray-100 focus:z-10',
                            ]">
                            <time
                                :datetime="day.date.format('YYYY-MM-DD')"
                                :class="[
                                    day.isSelected && 'flex h-6 w-6 items-center justify-center rounded-full',
                                    day.isSelected && day.isToday && 'bg-indigo-600',
                                    day.isSelected && !day.isToday && 'bg-gray-900',
                                    'ml-auto',
                                ]"
                                >{{ day.date.format('YYYY-MM-DD').split('-').pop().replace(/^0/, '') }}</time
                            >
                            <span class="sr-only">{{ day.events.length }} events</span>
                            <span v-if="day.events.length > 0" class="-mx-0.5 mt-auto flex flex-wrap-reverse">
                                <span
                                    v-for="event in day.events"
                                    :key="event.id"
                                    class="mx-0.5 mb-1 h-1.5 w-1.5 rounded-full bg-gray-400" />
                            </span>
                        </button>
                    </div>
                </div>
            </div>
            <div v-if="selectedDay?.events.length !== 0" class="px-4 py-10 sm:px-6 lg:hidden">
                <ol
                    class="divide-y divide-gray-100 overflow-hidden rounded-lg bg-white text-sm shadow ring-1 ring-black ring-opacity-5">
                    <li
                        v-for="event in selectedDay?.events"
                        :key="event.id"
                        class="group flex p-4 pr-6 focus-within:bg-gray-50 hover:bg-gray-50">
                        <div class="flex-auto">
                            <p class="font-semibold text-gray-900">{{ event.title }}</p>
                            <time :datetime="event.datetime" class="mt-2 flex items-center text-gray-700">
                                <fa-icon :icon="['far', 'clock']" class="mr-2 h-5 w-5 text-gray-400" />
                                {{ event.time }}
                            </time>
                        </div>
                        <a
                            :href="event.href"
                            class="ml-6 flex-none self-center rounded-md bg-white px-3 py-2 font-semibold text-gray-900 opacity-0 shadow-sm ring-1 ring-inset ring-gray-300 hover:ring-gray-400 focus:opacity-100 group-hover:opacity-100"
                            >Edit<span class="sr-only">, {{ event.title }}</span></a
                        >
                    </li>
                </ol>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
