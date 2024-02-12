<script setup lang="ts">
    import SectionHeading from '../../Layouts/SectionHeading.vue';
    import DeleteUserForm from './Partials/DeleteUserForm.vue';
    import UpdateAvatarForm from './Partials/UpdateAvatarForm.vue';
    import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
    import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
    import { Head } from '@inertiajs/vue3';

    defineProps<{
        mustVerifyEmail?: boolean;
        status?: string;
    }>();
</script>

<template>
    <Head title="Profile" />

    <div class="pb-12">
        <div class="mx-auto max-w-5xl space-y-6 sm:px-6 lg:px-8">
            <SectionHeading class="w-full shrink-0 border-b border-gray-200 pb-4" title="Profile Settings" />
            <div class="bg-white p-4 shadow sm:rounded-lg sm:p-8">
                <UpdateProfileInformationForm :must-verify-email="mustVerifyEmail" :status="status" class="max-w-xl" />
            </div>

            <div class="bg-white p-4 shadow sm:rounded-lg sm:p-8">
                <UpdateAvatarForm class="max-w-xl" />
            </div>

            <div class="bg-white p-4 shadow sm:rounded-lg sm:p-8">
                <UpdatePasswordForm class="max-w-xl" />
            </div>

            <div class="bg-white p-4 shadow sm:rounded-lg sm:p-8">
                <DeleteUserForm class="max-w-xl" />
            </div>
        </div>
    </div>
</template>
