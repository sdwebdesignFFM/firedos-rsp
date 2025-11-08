<script setup lang="ts">
    import { Invitation } from '@/types/invitation';
    import { Head, useForm } from '@inertiajs/vue3';
    import { NTag } from 'naive-ui';
    import { onMounted, ref } from 'vue';
    import GuestLayout from '../../../Layouts/GuestLayout.vue';

    const props = defineProps<{
        invitation: Invitation;
    }>();

    const form = useForm({
        status: '',
    });

    const signature = ref<string | undefined | null>(null);
    const expiration = ref<string | undefined | null>(null);

    onMounted(() => {
        signature.value = new URLSearchParams(window.location.search).get('signature');
        expiration.value = new URLSearchParams(window.location.search).get('expires');
    });

    const submit = (status: 'accepted' | 'declined') => {
        form.status = status;

        form.patch(
            route('invitations.update', {
                invitation: props.invitation,
                expires: expiration.value,
                signature: signature.value,
            })
        );
    };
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
            <p class="text-sm font-semibold">You have not responded to the invitation yet</p>
        </div>
        <div
            class="flex items-center justify-center gap-x-3 mt-6 pb-2"
            v-if="invitation.invitation_status === 'pending'">
            <button
                class="px-4 rounded bg-green-100 text-green-900 py-1.5 font-semibold shadow hover:opacity-85 focus:ring-1 focus:ring-green-500 focus:outline-none"
                @click="submit('accepted')">
                Accept
            </button>
            <button
                class="px-4 rounded bg-red-100 text-red-900 py-1.5 font-semibold shadow hover:opacity-85 focus:ring-1 focus:ring-red-500 focus:outline-none"
                @click="submit('declined')">
                Decline
            </button>
        </div>
        <div
            class="flex items-center justify-center gap-x-3 mt-6 pb-2"
            v-else-if="invitation.invitation_status === 'accepted'">
            <button
                class="px-4 rounded bg-red-100 text-red-900 py-1.5 font-semibold shadow hover:opacity-85 focus:ring-1 focus:ring-red-500 focus:outline-none"
                @click="submit('declined')">
                Change to Declined
            </button>
        </div>
        <div
            class="flex items-center justify-center gap-x-3 mt-6 pb-2"
            v-else-if="invitation.invitation_status === 'declined'">
            <button
                class="px-4 rounded bg-green-100 text-green-900 py-1.5 font-semibold shadow hover:opacity-85 focus:ring-1 focus:ring-green-500 focus:outline-none"
                @click="submit('accepted')">
                Change to Accepted
            </button>
        </div>
    </GuestLayout>
</template>
