<script setup lang="ts">
    import { Head, useForm } from '@inertiajs/vue3';
    import GuestLayout from '../../Layouts/GuestLayout.vue';
    import InputError from '../../Components/InputError.vue';
    import InputLabel from '../../Components/InputLabel.vue';
    import { NInput, NButton } from 'naive-ui';
    import { computed } from 'vue';
    import { upperCase } from 'lodash';

    const form = useForm({
        current_password: '',
        password: '',
        password_confirmation: '',
    });

    const hasLowercase = computed(() => /[a-z]/.test(form.password));
    const hasUppercase = computed(() => /[A-Z]/.test(form.password));
    const hasNumber = computed(() => /[0-9]/.test(form.password));
    const hasSpecialCharacter = computed(() => /[^A-Za-z0-9]/.test(form.password));
    const hasTwelveCharacters = computed(() => form.password.length >= 12);

    const submit = () => {
        form.put(route('password.update'), {
            onFinish: () => form.reset(),
        });
    };
</script>

<template>
    <GuestLayout>
        <Head title="Change Password" />

        <div class="mb-4 text-sm text-gray-600">
            Please choose a new password. Your password must be at least
            <strong :class="hasTwelveCharacters ? 'text-green-500' : 'text-red-500'">12 characters</strong> long and
            contain at least <strong :class="hasLowercase ? 'text-green-500' : 'text-red-500'">1 uppercase</strong> and
            <strong :class="hasLowercase ? 'text-green-500' : 'text-red-500'">1 lowercase</strong> character,<strong
                :class="hasNumber ? 'text-green-500' : 'text-red-500'">
                1 number</strong
            >
            and <strong :class="hasSpecialCharacter ? 'text-green-500' : 'text-red-500'">1 special character</strong>.
        </div>

        <form class="flex flex-col gap-y-4">
            <div>
                <InputLabel for="current_password" value="Current Password" />
                <n-input
                    id="current_password"
                    type="password"
                    class="mt-1 block w-full"
                    placeholder="Current Password"
                    v-model:value="form.current_password"
                    required
                    autofocus />
                <InputError class="mt-2" :message="form.errors.current_password" />
            </div>
            <div>
                <InputLabel for="password" value="New Password" />
                <n-input
                    id="password"
                    type="password"
                    class="mt-1 block w-full"
                    placeholder="Password"
                    v-model:value="form.password"
                    required
                    autofocus />
                <InputError class="mt-2" :message="form.errors.password" />
            </div>
            <div>
                <InputLabel for="password_confirmation" value="New Password Confirmation" />
                <n-input
                    id="password_confirmation"
                    type="password"
                    class="mt-1 block w-full"
                    placeholder="Password Confirmation"
                    v-model:value="form.password_confirmation"
                    required />
                <InputError class="mt-2" :message="form.errors.password_confirmation" />
            </div>

            <div class="mt-4 flex justify-end">
                <n-button type="primary" class="ml-4" :disabled="form.processing" @click="submit()"> Confirm </n-button>
            </div>
        </form>
    </GuestLayout>
</template>
