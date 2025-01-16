<script setup lang="ts">
    import { Menu, MenuButton, MenuItem, MenuItems } from '@headlessui/vue';
    import { ref, onMounted } from 'vue';
    import { Calendar } from '../../../types/calendar';
    import { Link } from '@inertiajs/vue3';
    import CalendarSlideOver from './CalendarSlideOver.vue';

    const calendars = ref<Calendar[]>([]);
    const calendarSlideOver = ref<InstanceType<typeof CalendarSlideOver>>();

    onMounted(() => {
        fetchCalendars();
    });

    function fetchCalendars() {
        window.axios.get(route('calendars.index')).then((response) => {
            calendars.value = response.data;
        });
    }

    const editCalendar = (calendar: Calendar) => {
        calendarSlideOver.value?.open(calendar);
    };
</script>

<template>
    <ul role="list" class="divide-y divide-gray-100 rounded bg-white shadow">
        <li
            v-for="calendar in calendars"
            :key="calendar.id"
            class="flex items-center justify-between gap-x-6 px-4 py-5">
            <div class="min-w-0">
                <div class="flex items-start gap-x-3">
                    <p class="text-sm font-semibold leading-6 text-gray-900">{{ calendar.title }}</p>
                    <!-- <p
                        :class="[
                            statuses[project.status],
                            'mt-0.5 whitespace-nowrap rounded-md px-1.5 py-0.5 text-xs font-medium ring-1 ring-inset',
                        ]">
                        {{ project.status }}
                    </p> -->
                </div>
                <div class="mt-1 flex items-center gap-x-2 text-xs leading-5 text-gray-500">
                    <p class="whitespace-nowrap">
                        Created on <time :datetime="calendar.created_at">{{ calendar.created_at }}</time>
                    </p>
                    <svg viewBox="0 0 2 2" class="h-0.5 w-0.5 fill-current">
                        <circle cx="1" cy="1" r="1" />
                    </svg>
                    <!-- <p class="truncate">Created by {{ project.createdBy }}</p> -->
                </div>
            </div>
            <div class="flex flex-none items-center gap-x-4">
                <button
                    class="hidden rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:block"
                    @click="editCalendar(calendar)">
                    <fa-icon :icon="['far', 'edit']" />
                    <span class="sr-only">, {{ calendar.title }}</span>
                </button>
                <Link
                    as="a"
                    :href="route('calendars.show', calendar.id)"
                    class="hidden rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:block"
                    >View calendar<span class="sr-only">, {{ calendar.title }}</span></Link
                >
                <Menu as="div" class="relative flex-none">
                    <MenuButton class="-m-2.5 block p-2.5 text-gray-500 hover:text-gray-900">
                        <span class="sr-only">Open options</span>
                        <!-- <EllipsisVerticalIcon class="h-5 w-5" aria-hidden="true" /> -->
                    </MenuButton>
                    <transition
                        enter-active-class="transition ease-out duration-100"
                        enter-from-class="transform opacity-0 scale-95"
                        enter-to-class="transform opacity-100 scale-100"
                        leave-active-class="transition ease-in duration-75"
                        leave-from-class="transform opacity-100 scale-100"
                        leave-to-class="transform opacity-0 scale-95">
                        <MenuItems
                            class="absolute right-0 z-10 mt-2 w-32 origin-top-right rounded-md bg-white py-2 shadow-lg ring-1 ring-gray-900/5 focus:outline-none">
                            <MenuItem v-slot="{ active }">
                                <a
                                    href="#"
                                    :class="[
                                        active ? 'bg-gray-50' : '',
                                        'block px-3 py-1 text-sm leading-6 text-gray-900',
                                    ]"
                                    >Edit<span class="sr-only">, {{ calendar.title }}</span></a
                                >
                            </MenuItem>
                            <MenuItem v-slot="{ active }">
                                <a
                                    href="#"
                                    :class="[
                                        active ? 'bg-gray-50' : '',
                                        'block px-3 py-1 text-sm leading-6 text-gray-900',
                                    ]"
                                    >Move<span class="sr-only">, {{ calendar.title }}</span></a
                                >
                            </MenuItem>
                            <MenuItem v-slot="{ active }">
                                <a
                                    href="#"
                                    :class="[
                                        active ? 'bg-gray-50' : '',
                                        'block px-3 py-1 text-sm leading-6 text-gray-900',
                                    ]"
                                    >Delete<span class="sr-only">, {{ calendar.title }}</span></a
                                >
                            </MenuItem>
                        </MenuItems>
                    </transition>
                </Menu>
            </div>
        </li>
    </ul>
    <CalendarSlideOver ref="calendarSlideOver" @updated="fetchCalendars()" />
</template>
