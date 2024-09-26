<script setup lang="ts">
    import useDateFormat from '@composables/useDateFormat';
    import { useRole } from '@composables/useRole';
    import { usePage } from '@inertiajs/vue3';
    import { Calendar } from '@models/calendar';
    import { CalendarEvent } from '@models/calendar-event';
    import EventPopover from './EventPopover.vue';

    const props = defineProps<{
        event: CalendarEvent;
        calendar: Calendar;
    }>();

    const emit = defineEmits(['edit', 'delete']);
    const page = usePage();
    const { isAdmin } = useRole();
</script>

<template>
    <EventPopover
        as="li"
        :calendar="calendar"
        :event="event"
        @edit="$emit('edit', event)"
        @delete="$emit('delete', event)">
        <div
            class="group hover:bg-gray-50 cursor-pointer relative my-2 flex space-x-6 rounded bg-white px-6 py-5 shadow-sm items-start">
            <div
                class="flex h-[4.5rem] w-[4.5rem] shrink-0 flex-col items-center justify-center rounded bg-red-500 text-2xl font-bold text-white">
                {{ useDateFormat(event.starts_at, 'DD') }}
                <span class="text-xs">{{ useDateFormat(event.starts_at, 'MMMM') }}</span>
            </div>
            <div class="flex-auto overflow-hidden">
                <h3 class="pr-10 text-base font-bold text-gray-900 xl:pr-0">{{ event.title }}</h3>
                <dl class="mt-2 flex flex-col flex-wrap text-gray-500">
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

                    <div class="mt-2 flex shrink-0 items-start space-x-3" v-if="event.location">
                        <dt class="mt-0.5">
                            <span class="sr-only">Location</span>
                            <fa-icon :icon="['fas', 'map-marker-alt']" class="h-5 w-5 text-gray-400" />
                        </dt>
                        <dd class="line-clamp-2">{{ event.location }}</dd>
                    </div>
                    <div class="mt-2 flex shrink-0 items-start space-x-3 w-full" v-if="event.link">
                        <dt class="mt-0.5">
                            <span class="sr-only">Link</span>
                            <fa-icon :icon="['far', 'link']" class="h-5 w-5 text-gray-400" />
                        </dt>
                        <dd>
                            <a :href="event.link" class="truncate text-red-700 hover:underline" target="_blank">{{
                                event.link
                            }}</a>
                        </dd>
                    </div>
                </dl>
            </div>
        </div>
    </EventPopover>
</template>
