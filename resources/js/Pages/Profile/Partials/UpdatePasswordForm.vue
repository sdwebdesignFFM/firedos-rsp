<script setup lang="ts">
    import InputError from '@/Components/InputError.vue';
    import InputLabel from '@/Components/InputLabel.vue';
    import PrimaryButton from '@/Components/PrimaryButton.vue';
    import TextInput from '@/Components/TextInput.vue';
    import { useForm } from '@inertiajs/vue3';
    import { ref, computed } from 'vue';

    const passwordInput = ref<HTMLInputElement | null>(null);
    const currentPasswordInput = ref<HTMLInputElement | null>(null);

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

    const updatePassword = () => {
        form.put(route('password.update'), {
            preserveScroll: true,
            onSuccess: () => form.reset(),
            onError: () => {
                if (form.errors.password) {
                    form.reset('password', 'password_confirmation');
                    passwordInput.value?.focus();
                }
                if (form.errors.current_password) {
                    form.reset('current_password');
                    currentPasswordInput.value?.focus();
                }
            },
        });
    };
</script>

<template>
    <section>
        <header>
            <h2 class="text-lg font-medium text-gray-900">Update Password</h2>

            <p class="mt-1 text-sm text-gray-600">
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
        </header>

        <form @submit.prevent="updatePassword" class="mt-6 space-y-6">
            <div>
                <InputLabel for="current_password" value="Current Password" />

                <TextInput
                    id="current_password"
                    ref="currentPasswordInput"
                    v-model="form.current_password"
                    type="password"
                    class="mt-1 block w-full"
                    autocomplete="current-password" />

                <InputError :message="form.errors.current_password" class="mt-2" />
            </div>

            <div>
                <InputLabel for="password" value="New Password" />

                <TextInput
                    id="password"
                    ref="passwordInput"
                    v-model="form.password"
                    type="password"
                    class="mt-1 block w-full"
                    autocomplete="new-password" />

                <InputError :message="form.errors.password" class="mt-2" />
            </div>

            <div>
                <InputLabel for="password_confirmation" value="Confirm Password" />

                <TextInput
                    id="password_confirmation"
                    v-model="form.password_confirmation"
                    type="password"
                    class="mt-1 block w-full"
                    autocomplete="new-password" />

                <InputError :message="form.errors.password_confirmation" class="mt-2" />
            </div>

            <div class="flex items-center gap-4">
                <PrimaryButton :disabled="form.processing">Save</PrimaryButton>

                <Transition
                    enter-from-class="opacity-0"
                    leave-to-class="opacity-0"
                    enter-active-class="transition ease-in-out">
                    <p v-if="form.recentlySuccessful" class="text-sm text-gray-600">Saved.</p>
                </Transition>
            </div>
        </form>
    </section>
</template>
