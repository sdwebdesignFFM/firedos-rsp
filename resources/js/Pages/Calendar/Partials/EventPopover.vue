<script setup lang="ts">
    import { useRole } from '@composables/useRole';
    import { usePage } from '@inertiajs/vue3';
    import { NPopover, useDialog, useMessage, NButton } from 'naive-ui';
    import { computed, ref } from 'vue';
    import useDateFormat from '../../../Composables/useDateFormat';
    import { Calendar } from '@models/calendar';
    import { CalendarEvent } from '@models/calendar-event';
    import Avatar from '@components/Avatar.vue';

    const props = defineProps<{
        calendar: Calendar;
        event: CalendarEvent;
        as?: string;
        isFullHeight?: boolean;
    }>();
    const emit = defineEmits(['edit', 'delete', 'approve']);

    const dialog = useDialog();
    const message = useMessage();
    const showPopover = ref<number | null>(null);
    const page = usePage();
    const { isAdmin } = useRole();

    const canModify = computed(() => {
        return isAdmin.value || page.props.auth.user.data.id === props.event?.user_id;
    });

    const acceptedInvitees = computed(() => {
        return props.event.invitees?.filter((invitee) => invitee.invitation_status === 'accepted');
    });

    const openPopover = (eventId: number) => {
        showPopover.value = eventId;
    };

    const closePopover = () => {
        showPopover.value = null;
    };

    const editEvent = (event: CalendarEvent) => {
        emit('edit', event);
        closePopover();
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
                        closePopover();
                        message.success('Event deleted successfully');
                        emit('delete', event);
                    });
            },
            negativeText: 'Cancel',
        });
    };

    const approveEvent = (event: CalendarEvent) => {
        window.axios
            .post(route('calendars.events.approve', { calendar: props.calendar.id, event: event.id }))
            .then(() => {
                closePopover();
                message.success('Event approved successfully');
                emit('approve', event);
            });
    };
</script>

<template>
    <n-popover
        placement="right"
        trigger="manual"
        class="w-full max-w-md"
        header-style="padding: 0;"
        :show="showPopover === event.id"
        @clickoutside="showPopover = null">
        <template #trigger>
            <component :is="as" class="w-full px-1" :class="{ 'h-full': isFullHeight }" @click="openPopover(event.id)">
                <slot />
            </component>
        </template>
        <template #header>
            <div class="flex w-full items-center justify-end gap-x-2 rounded-t bg-gray-600 px-2 py-1.5 text-sm">
                <button class="icon h-5 w-5 hover:bg-gray-500" @click="editEvent(event)" v-if="canModify ?? false">
                    <fa-icon :icon="['far', 'edit']" class="text-gray-100" />
                </button>
                <button class="icon h-5 w-5 hover:bg-gray-500" @click="deleteEvent(event)" v-if="canModify ?? false">
                    <fa-icon :icon="['far', 'trash']" class="text-gray-100" />
                </button>
                <button class="icon h-5 w-5 hover:bg-gray-500" @click="closePopover()">
                    <fa-icon :icon="['far', 'times']" class="text-gray-100" />
                </button>
            </div>
        </template>
        <div class="flex flex-col p-2">
            <div class="mb-4" v-if="isAdmin && event.approval_status === 'pending'">
                <n-button type="primary" size="small" @click="approveEvent(event)"> Approve Event </n-button>
            </div>
            <div class="flex items-center mb-2">
                <div class="flex w-6 mr-2 justify-center">
                    <span class="size-5 bg-red-500"></span>
                </div>
                <h2 class="text-lg font-bold text-gray-800">
                    {{ event.title }}
                    <small class="text-gray-500 font-medium" v-if="event.approval_status !== 'approved'">
                        - (Waiting for approval)</small
                    >
                </h2>
            </div>
            <div class="flex items-center">
                <fa-icon :icon="['far', 'clock']" class="mr-2 mt-1 w-6 shrink-0 text-gray-600" />
                <div v-if="!event.is_full_day">
                    <span
                        class="font-semibold text-gray-600"
                        v-if="
                            useDateFormat(event.starts_at, 'YYYY-MM-DD') === useDateFormat(event.ends_at, 'YYYY-MM-DD')
                        "
                        >{{ useDateFormat(event.starts_at, 'dddd, MMMM DD') }} -
                        {{ useDateFormat(event.starts_at, 'HH:mm') }} to
                        {{ useDateFormat(event.ends_at, 'HH:mm') }}</span
                    >
                    <span class="font-semibold text-gray-600" v-else
                        >{{ useDateFormat(event.starts_at, 'dddd, MMMM DD, HH:mm') }} to
                        <br v-if="useDateFormat(event.starts_at, 'HH:mm') !== useDateFormat(event.ends_at, 'HH:mm')" />
                        {{ useDateFormat(event.ends_at, 'dddd, MMMM DD, HH:mm') }}</span
                    >
                </div>
                <div v-else>
                    <span
                        class="font-semibold text-gray-600"
                        v-if="
                            useDateFormat(event.starts_at, 'YYYY-MM-DD') === useDateFormat(event.ends_at, 'YYYY-MM-DD')
                        "
                        >{{ useDateFormat(event.starts_at, 'dddd, MMMM DD') }} - All Day</span
                    >
                    <span class="font-semibold text-gray-600" v-else
                        >{{ useDateFormat(event.starts_at, 'MMMM DD') }} -
                        <br
                            v-if="
                                useDateFormat(event.starts_at, 'YYYY-MM-DD') !==
                                useDateFormat(event.ends_at, 'YYYY-MM-DD')
                            " />
                        {{ useDateFormat(event.ends_at, 'MMMM DD') }}</span
                    >
                </div>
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
            <div class="mt-4 flex items-start border-t border-gray-300 pt-3" v-if="event.description">
                <fa-icon :icon="['far', 'subtitles']" class="mr-2 mt-1 w-6 shrink-0 text-gray-600" />
                <p class="prose text-sm text-gray-600" v-html="event.description"></p>
            </div>
            <div class="mt-4 flex items-start border-t border-gray-300 pt-3" v-if="event.link">
                <fa-icon :icon="['far', 'link']" class="mr-2 mt-1 w-6 shrink-0 text-gray-600" />
                <a :href="event.link" target="_blank" class="text-red-500 hover:underline">{{ event.link }}</a>
            </div>
            <div class="mt-4 flex items-start border-t border-gray-300 pt-3" v-if="event.location">
                <fa-icon :icon="['far', 'location-dot']" class="mr-2 mt-1 w-6 shrink-0 text-gray-600" />
                {{ event.location }}
            </div>
            <div class="mt-4 flex border-t border-gray-300 pt-3" v-if="acceptedInvitees?.length !== 0">
                <fa-icon :icon="['far', 'screen-users']" class="mr-2 mt-1 w-6 shrink-0 text-gray-600" />
                <div class="flex flex-col items-start">
                    <h5 class="font-semibold">{{ acceptedInvitees?.length }} invitees accepted</h5>
                    <ul class="flex flex-wrap items-center gap-2">
                        <li v-for="invitee in acceptedInvitees" :key="invitee.id">
                            {{ invitee.name }} <span class="italic" v-if="invitee.email">({{ invitee.email }})</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </n-popover>
</template>
