<script setup lang="ts">
    import { NInput, NButton } from 'naive-ui';
    import { useTradeShowForm } from './SharedForm';
    import InputLabel from '../../../Components/InputLabel.vue';
    import InputError from '../../../Components/InputError.vue';
    import { computed } from 'vue';

    const emit = defineEmits(['confirm', 'prev']);

    const { contactInformationForm } = useTradeShowForm();
    const canProceed = computed(
        () =>
            contactInformationForm.valid('first_name') &&
            contactInformationForm.valid('last_name') &&
            contactInformationForm.valid('email')
    );
</script>

<template>
    <div class="flex flex-col gap-y-6 px-4 pb-6 pt-10">
        <section class="grid grid-cols-12">
            <aside class="col-span-4 shrink-0">
                <h3 class="text-base font-bold">Contact Information</h3>
                <p class="mt-2 text-sm text-gray-500">Please provide your contact information.</p>
            </aside>
            <form class="col-span-8 flex flex-col gap-y-4 rounded border border-gray-200 px-4 py-6">
                <div>
                    <InputLabel value="First Name" required />
                    <n-input
                        class="mt-1"
                        v-model:value="contactInformationForm.first_name"
                        @update:value="contactInformationForm.validate('first_name')"
                        placeholder="Select an option..."
                        required />
                    <InputError :message="contactInformationForm.errors.first_name" />
                </div>
                <div>
                    <InputLabel value="Last Name" required />
                    <n-input
                        class="mt-1"
                        v-model:value="contactInformationForm.last_name"
                        @update:value="contactInformationForm.validate('last_name')"
                        placeholder="Select an option..."
                        required />
                    <InputError :message="contactInformationForm.errors.last_name" />
                </div>
                <div>
                    <InputLabel value="Email" required />
                    <n-input
                        class="mt-1"
                        v-model:value="contactInformationForm.email"
                        @update:value="contactInformationForm.validate('email')"
                        placeholder="Select an option..."
                        required />
                    <InputError :message="contactInformationForm.errors.email" />
                </div>
            </form>
        </section>
        <div class="flex items-center gap-x-3 self-end">
            <n-button @click="emit('prev')">
                <fa-icon :icon="['far', 'arrow-left']" class="mr-2" />
                <span>Previous</span>
            </n-button>
            <n-button
                :loading="contactInformationForm.processing || contactInformationForm.validating"
                type="primary"
                :disabled="
                    contactInformationForm.processing ||
                    contactInformationForm.validating ||
                    contactInformationForm.hasErrors ||
                    !contactInformationForm.isDirty ||
                    !canProceed
                "
                @click="emit('confirm')">
                <span>Confirm</span>
            </n-button>
        </div>
    </div>
</template>
