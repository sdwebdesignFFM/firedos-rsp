<script setup lang="ts">
    import GuestLayout from '../../../Layouts/GuestLayout.vue';
    import { Invitation } from '@/types/invitation';
    import { Head } from '@inertiajs/vue3';
    import { NTag } from 'naive-ui';

    const props = defineProps<{
        invitation: Invitation;
    }>();
</script>

<template>
    <GuestLayout>
        <Head :title="'Invitation Status for: ' + invitation.event?.title" />
        <div class="mb-4 flex items-center justify-between">
            <h2 class="flex flex-col font-semibold">
                <span class="text-sm text-gray-500">Invitation Status for:</span>
                <span class="text-xl">{{ invitation.event?.title }}</span>
            </h2>
            <n-tag v-if="invitation.invitation_status === 'accepted'" type="success">Accepted</n-tag>
            <n-tag v-else-if="invitation.invitation_status === 'declined'" type="error">Declined</n-tag>
            <n-tag v-else type="warning">Pending</n-tag>
        </div>
        <div v-if="invitation.invitation_status === 'accepted'">
            <p class="text-sm font-semibold">Thank you for accepting the invitation</p>
            <p>We are looking forward to seeing you at the event</p>
        </div>
        <div v-else-if="invitation.invitation_status === 'declined'">
            <p class="text-sm font-semibold">We are sorry to hear that you have declined the invitation</p>
            <p>We hope to see you at the next event</p>
        </div>
        <div v-else>
            <p class="text-sm font-semibold">You have not responded to the invitation</p>
        </div>
    </GuestLayout>
</template>
