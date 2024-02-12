<script setup lang="ts">
    import PrimaryButton from '@/Components/PrimaryButton.vue';
    import { useForm, usePage } from '@inertiajs/vue3';
    import Avatar from '../../../Components/Avatar.vue';
    import { ref } from 'vue';

    const form = useForm({
        avatar: undefined as File | null | undefined,
    });

    const page = usePage();
    const preview = ref<string | null | ArrayBuffer | undefined>('');

    const updateAvatar = () => {
        form.post(route('user.avatar.store', page.props.auth.user.data.id), {
            preserveScroll: true,
            onSuccess: () => {
                form.reset();
                preview.value = '';
            },
            onError: () => {},
        });
    };

    const onInput = (event: Event) => {
        const file = (event.target as HTMLInputElement).files?.[0];

        if (file) {
            const reader = new FileReader();

            reader.onload = (e) => {
                // preview as url
                preview.value = URL.createObjectURL(file);
            };

            reader.readAsDataURL(file);
        }
        form.avatar = file;
    };
</script>

<template>
    <section>
        <header>
            <h2 class="text-lg font-medium text-gray-900">Update Avatar</h2>

            <p class="mt-1 text-sm text-gray-600">
                Your current avatar is shown in the top right of your profile page and beside your posts throughout the
                community.
            </p>
        </header>

        <form @submit.prevent="updateAvatar" class="mt-6 space-y-6">
            <div class="flex items-center">
                <Avatar :user="$page.props.auth.user.data" :preview="preview" class="h-16 w-16" />
                <label
                    for="file-upload"
                    class="ml-2 cursor-pointer rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                    <span>Change</span>
                    <input
                        id="file-upload"
                        @input="onInput"
                        name="file-upload"
                        type="file"
                        accept="image/*"
                        class="sr-only" />
                </label>
            </div>
            <progress v-if="form.progress" :value="form.progress.percentage" max="100">
                {{ form.progress.percentage }}%
            </progress>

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
