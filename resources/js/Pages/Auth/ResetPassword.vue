<script setup lang="ts">
    import GuestLayout from '@/Layouts/GuestLayout.vue';
    import InputError from '@/Components/InputError.vue';
    import InputLabel from '@/Components/InputLabel.vue';
    import PrimaryButton from '@/Components/PrimaryButton.vue';
    import TextInput from '@/Components/TextInput.vue';
    import { Head, useForm } from '@inertiajs/vue3';
    import { computed } from 'vue';

    const props = defineProps<{
        email: string;
        token: string;
    }>();

    const form = useForm({
        token: props.token,
        email: props.email,
        password: '',
        password_confirmation: '',
    });

    const hasLowercase = computed(() => /[a-z]/.test(form.password));
    const hasUppercase = computed(() => /[A-Z]/.test(form.password));
    const hasNumber = computed(() => /[0-9]/.test(form.password));
    const hasSpecialCharacter = computed(() => /[^A-Za-z0-9]/.test(form.password));
    const hasTwelveCharacters = computed(() => form.password.length >= 12);

    const submit = () => {
        form.post(route('password.store'), {
            onFinish: () => form.reset('password', 'password_confirmation'),
        });
    };
</script>

<template>
    <GuestLayout>
        <Head title="Reset Password" />

        <form @submit.prevent="submit">
            <p class="mt-1 mb-6 text-sm text-gray-600">
                Please choose a new password. Your password must be at least
                <strong :class="hasTwelveCharacters ? 'text-green-500' : 'text-red-500'">12 characters</strong> long and
                contain at least
                <strong :class="hasUppercase ? 'text-green-500' : 'text-red-500'">1 uppercase</strong> and
                <strong :class="hasLowercase ? 'text-green-500' : 'text-red-500'">1 lowercase</strong> character,<strong
                    :class="hasNumber ? 'text-green-500' : 'text-red-500'">
                    1 number</strong
                >
                and
                <strong :class="hasSpecialCharacter ? 'text-green-500' : 'text-red-500'">1 special character</strong>.
            </p>
            <div>
                <InputLabel for="email" value="Email" />

                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full"
                    v-model="form.email"
                    required
                    autofocus
                    autocomplete="username" />

                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div class="mt-4">
                <InputLabel for="password" value="Password" />

                <TextInput
                    id="password"
                    type="password"
                    class="mt-1 block w-full"
                    v-model="form.password"
                    required
                    autocomplete="new-password" />

                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <div class="mt-4">
                <InputLabel for="password_confirmation" value="Confirm Password" />

                <TextInput
                    id="password_confirmation"
                    type="password"
                    class="mt-1 block w-full"
                    v-model="form.password_confirmation"
                    required
                    autocomplete="new-password" />

                <InputError class="mt-2" :message="form.errors.password_confirmation" />
            </div>

            <div class="flex items-center justify-end mt-4">
                <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                    Reset Password
                </PrimaryButton>
            </div>
        </form>
    </GuestLayout>
</template>
