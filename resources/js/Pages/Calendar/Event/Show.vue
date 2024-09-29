<script setup lang="ts">
    import { CalendarEvent } from '@models/calendar-event';
    import { Calendar } from '@models/calendar';
    import { Head, router } from '@inertiajs/vue3';
    import SectionHeading from '@layouts/SectionHeading.vue';
    import { NButton, useMessage } from 'naive-ui';
    import useDateFormat from '@composables/useDateFormat';
    import { computed } from 'vue';
    import Avatar from '@components/Avatar.vue';

    const props = defineProps<{
        calendar: Calendar;
        event: CalendarEvent;
    }>();

    const message = useMessage();

    const acceptedInvitees = computed(() => {
        return props.event.invitees?.filter((invitee) => invitee.invitation_status === 'accepted');
    });

    const approve = () => {
        router.post(
            route('calendars.events.approve', { calendar: props.calendar.id, event: props.event.id }),
            {},
            {
                onSuccess: () => {
                    message.success('Event approved successfully');
                },
            }
        );
    };

    const edit = () => {};

    const deleteEvent = () => {
        // dialog.warning({
        //     title: 'Delete Event',
        //     content: 'Are you sure you want to delete this event?',
        //     transformOrigin: 'center',
        //     positiveButtonProps: { type: 'error' },
        //     positiveText: 'Delete',
        //     onPositiveClick: () => {
        //         window.axios
        //             .delete(route('calendars.events.destroy', { calendar: props.calendar.id, event: props.event.id }))
        //             .then(() => {
        //                 router.visit(route('calendars.show', props.calendar.id));
        //                 message.success('Event deleted successfully');
        //             });
        //     },
        //     negativeText: 'Cancel',
        // });
    };

    const getInvitationStatusType = (status: string) => {
        switch (status) {
            case 'accepted':
                return 'success';
            case 'declined':
                return 'error';
            default:
                return 'warning';
        }
    };
</script>

<template>
    <Head :title="props.event.title + ' - ' + 'Event'" />
    <div class="max-w-3xl bg-white mx-auto flex mt-20 flex-col sm:px-6 lg:px-8 py-8 rounded">
        <SectionHeading class="border-b border-gray-300 pb-4" :title="event.title">
            <n-button type="primary" @click="approve()" v-if="event.approval_status === 'pending'">Approve</n-button>
        </SectionHeading>
        <div class="-mt-4 flex flex-col space-y-4">
            <div class="flex items-center space-x-2">
                <fa-icon :icon="['far', 'clock']" class="text-gray-400 w-6 shrink-0" />
                <span class="font-semibold text-gray-600">
                    <span v-if="!event.is_full_day">
                        <span
                            v-if="
                                useDateFormat(event.starts_at, 'YYYY-MM-DD') ===
                                useDateFormat(event.ends_at, 'YYYY-MM-DD')
                            ">
                            {{ useDateFormat(event.starts_at, 'dddd, MMMM DD') }} -
                            {{ useDateFormat(event.starts_at, 'HH:mm') }} to {{ useDateFormat(event.ends_at, 'HH:mm') }}
                        </span>
                        <span v-else>
                            {{ useDateFormat(event.starts_at, 'dddd, MMMM DD, HH:mm') }} to
                            <br
                                v-if="
                                    useDateFormat(event.starts_at, 'YYYY-MM-DD') !==
                                    useDateFormat(event.ends_at, 'YYYY-MM-DD')
                                " />
                            {{ useDateFormat(event.ends_at, 'dddd, MMMM DD, HH:mm') }}
                        </span>
                    </span>
                    <span v-else>
                        <span
                            v-if="
                                useDateFormat(event.starts_at, 'YYYY-MM-DD') ===
                                useDateFormat(event.ends_at, 'YYYY-MM-DD')
                            ">
                            {{ useDateFormat(event.starts_at, 'dddd, MMMM DD') }} - All Day
                        </span>
                        <span v-else>
                            {{ useDateFormat(event.starts_at, 'MMMM DD') }} -
                            <br
                                v-if="
                                    useDateFormat(event.starts_at, 'YYYY-MM-DD') !==
                                    useDateFormat(event.ends_at, 'YYYY-MM-DD')
                                " />
                            {{ useDateFormat(event.ends_at, 'MMMM DD') }}
                        </span>
                    </span>
                </span>
            </div>

            <div class="mt-4 flex items-center border-t border-gray-300 pt-3" v-if="event.creator">
                <Avatar :user="event.creator" :size="28" />
                <p class="text-sm text-gray-600 ml-2 font-semibold">
                    {{
                        event.creator.name === $page.props.auth.user.data.name
                            ? 'You have'
                            : event.creator.name + ' has'
                    }}
                    created this event.
                </p>
            </div>

            <div class="flex items-start space-x-2 border-t border-gray-300 pt-3" v-if="event.description">
                <fa-icon :icon="['far', 'subtitles']" class="mt-1 w-6 shrink-0 text-gray-400" />
                <p class="prose text-gray-600 text-sm max-w-none" v-html="event.description"></p>
            </div>

            <div class="flex items-center space-x-2 border-t border-gray-300 pt-3" v-if="event.link">
                <fa-icon :icon="['far', 'link']" class="w-6 shrink-0 text-gray-400" />
                <a :href="event.link" target="_blank" class="text-red-500 hover:underline">{{ event.link }}</a>
            </div>

            <div class="flex items-center space-x-2 border-t border-gray-300 pt-3" v-if="event.location">
                <fa-icon :icon="['far', 'location-dot']" class="w-6 shrink-0 text-gray-400" />
                <span>{{ event.location }}</span>
            </div>

            <div
                class="flex items-start space-x-2 border-t border-gray-300 pt-3"
                v-if="acceptedInvitees && acceptedInvitees?.length !== 0">
                <fa-icon :icon="['far', 'screen-users']" class="mt-1 w-6 shrink-0 text-gray-400" />
                <div class="flex flex-col">
                    <h5 class="font-semibold">{{ acceptedInvitees?.length }} invitees</h5>
                    <ul class="flex flex-wrap items-center gap-2">
                        <li v-for="invitee in acceptedInvitees" :key="invitee.id">
                            {{ invitee.name }} <span class="italic" v-if="invitee.email">({{ invitee.email }})</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</template>
