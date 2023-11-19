<script setup lang="ts">
    import { Calendar, CalendarViewType } from '../../../types/calendar';
    import { ref, onMounted } from 'vue';
    import dayjs from 'dayjs';
    import { NPopselect, NButton, NButtonGroup } from 'naive-ui';
    import { router } from '@inertiajs/vue3';
    import EventSlideOver from './EventSlideOver.vue';
    import { CalendarEvent } from '../../../types/calendar-event';

    const props = defineProps<{
        calendar: Calendar;
        currentView: CalendarViewType;
        selectedStartDate: string;
    }>();

    const eventSlideOver = ref<InstanceType<typeof EventSlideOver>>();
    const today = ref(new Date());
    const currentView = ref<CalendarViewType>(props.currentView);
    const date = ref<any>(null);
    const options = [
        { label: 'Upcoming Events', value: 'upcoming' },
        { label: 'Week View', value: 'weekly' },
        { label: 'Month View', value: 'monthly' },
    ];

    onMounted(() => {
        if (props.selectedStartDate !== undefined) {
            date.value = dayjs(props.selectedStartDate);
        }
    });

    function setToToday() {
        date.value = dayjs(today.value);
        changeView(currentView.value);
    }

    function previous() {
        switch (currentView.value) {
            case 'weekly':
                date.value = date.value.subtract(1, 'week');
                break;
            case 'monthly':
                date.value = date.value.subtract(1, 'month');
                break;
            case 'daily':
                date.value = date.value.subtract(1, 'day');
                break;
            default:
                break;
        }

        changeView(currentView.value);
    }

    function next() {
        switch (currentView.value) {
            case 'weekly':
                date.value = date.value.add(1, 'week');
                break;
            case 'monthly':
                date.value = date.value.add(1, 'month');
                break;
            case 'daily':
                date.value = date.value.add(1, 'day');
                break;
            default:
                break;
        }

        changeView(currentView.value);
    }

    function changeView(view: CalendarViewType) {
        switch (view) {
            case 'weekly':
                router.get(
                    route('calendars.week.index', {
                        calendar: props.calendar.id,
                        year: date.value.format('YYYY'),
                        month: date.value.format('M'),
                        day: date.value.format('D'),
                    }),
                    {},
                    {
                        preserveScroll: true,
                    }
                );
                break;
            case 'monthly':
                router.get(
                    route('calendars.month.index', {
                        calendar: props.calendar.id,
                        year: date.value.format('YYYY'),
                        month: date.value.format('M'),
                        day: date.value.format('D'),
                    }),
                    {},
                    {
                        preserveScroll: true,
                    }
                );
                break;
            case 'upcoming':
                router.get(
                    route('calendars.show', {
                        calendar: props.calendar.id,
                    }),
                    {},
                    {
                        preserveScroll: true,
                    }
                );
                break;
            case 'list':
                break;
            default:
                break;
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
            <time datetime="2022-01" v-if="currentView === 'monthly'">{{ date?.format('MMMM YYYY') }}</time>
            <time datetime="2022-01" v-if="currentView === 'upcoming'">{{ date?.format('MMMM D, YYYY') }}</time>
            <time datetime="2022-01" v-if="currentView === 'weekly'">
                Calendar Week {{ date?.week() }}
                <small>
                    (from {{ date?.startOf('week')?.format('YYYY/MM/DD') }} -
                    {{ date?.endOf('week')?.format('YYYY/MM/DD') }})
                </small>
            </time>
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
                <div class="ml-6 h-6 w-px bg-gray-300" />
                <n-button type="primary" @click="createEvent()">Add Event</n-button>
            </div>
            <!-- <Menu as="div" class="relative ml-6 md:hidden">
                <MenuButton
                    class="-mx-2 flex items-center rounded-full border border-transparent p-2 text-gray-400 hover:text-gray-500">
                    <span class="sr-only">Open menu</span>
                    <fa-icon :icon="['fas', 'ellipsis-v']" class="h-5 w-5" />
                </MenuButton>

                <transition
                    enter-active-class="transition ease-out duration-100"
                    enter-from-class="transform opacity-0 scale-95"
                    enter-to-class="transform opacity-100 scale-100"
                    leave-active-class="transition ease-in duration-75"
                    leave-from-class="transform opacity-100 scale-100"
                    leave-to-class="transform opacity-0 scale-95">
                    <MenuItems
                        class="absolute right-0 z-10 mt-3 w-36 origin-top-right divide-y divide-gray-100 overflow-hidden rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                        <div class="py-1">
                            <MenuItem v-slot="{ active }">
                                <a
                                    href="#"
                                    :class="[
                                        active ? 'bg-gray-100 text-gray-900' : 'text-gray-700',
                                        'block px-4 py-2 text-sm',
                                    ]"
                                    >Create event</a
                                >
                            </MenuItem>
                        </div>
                        <div class="py-1">
                            <MenuItem v-slot="{ active }">
                                <a
                                    href="#"
                                    :class="[
                                        active ? 'bg-gray-100 text-gray-900' : 'text-gray-700',
                                        'block px-4 py-2 text-sm',
                                    ]"
                                    >Go to today</a
                                >
                            </MenuItem>
                        </div>
                        <div class="py-1">
                            <MenuItem v-slot="{ active }">
                                <a
                                    href="#"
                                    :class="[
                                        active ? 'bg-gray-100 text-gray-900' : 'text-gray-700',
                                        'block px-4 py-2 text-sm',
                                    ]"
                                    >Day view</a
                                >
                            </MenuItem>
                            <MenuItem v-slot="{ active }">
                                <a
                                    href="#"
                                    :class="[
                                        active ? 'bg-gray-100 text-gray-900' : 'text-gray-700',
                                        'block px-4 py-2 text-sm',
                                    ]"
                                    >Week view</a
                                >
                            </MenuItem>
                            <MenuItem v-slot="{ active }">
                                <a
                                    href="#"
                                    :class="[
                                        active ? 'bg-gray-100 text-gray-900' : 'text-gray-700',
                                        'block px-4 py-2 text-sm',
                                    ]"
                                    >Month view</a
                                >
                            </MenuItem>
                            <MenuItem v-slot="{ active }">
                                <a
                                    href="#"
                                    :class="[
                                        active ? 'bg-gray-100 text-gray-900' : 'text-gray-700',
                                        'block px-4 py-2 text-sm',
                                    ]"
                                    >Year view</a
                                >
                            </MenuItem>
                        </div>
                    </MenuItems>
                </transition>
            </Menu> -->
        </div>
    </header>
    <event-slide-over ref="eventSlideOver" :calendar="calendar" :currentDate="selectedStartDate" />
</template>
