<script setup lang="ts">
    import InputError from '@components/InputError.vue';
    import InputLabel from '@components/InputLabel.vue';
    import { useForm } from '@inertiajs/vue3';
    import { Order } from '@models/order';
    import { NButton, NInput, NModal, useMessage } from 'naive-ui';
    import { ref } from 'vue';

    const props = defineProps<{
        order: Order;
    }>();

    const emit = defineEmits<{}>();

    const form = useForm({
        reason: '',
    });

    const isOpen = ref(false);
    const message = useMessage();

    const open = () => {
        isOpen.value = true;
    };

    defineExpose({ open });

    const submit = () => {
        form.delete(route('orders.decline', props.order?.id), {
            preserveScroll: true,
            onSuccess: () => {
                reset();
                message.success('Offer declined successfully.');
            },
        });
    };

    const close = () => {
        isOpen.value = false;
    };

    const reset = () => {
        form.reset();
        form.clearErrors();
        close();
    };
</script>

<template>
    <n-modal
        v-model:show="isOpen"
        preset="dialog"
        title="Dialog"
        transform-origin="center"
        @after-leave="reset()"
        :auto-focus="false">
        <template #header>
            <span>Decline Offer</span>
        </template>
        <form @submit.prevent="submit()">
            <div>
                <InputLabel for="email" value="Reason" :required="true" />
                <n-input
                    :auto-focus="true"
                    type="textarea"
                    required
                    v-model:value="form.reason"
                    @update-value="form.errors.reason = ''"
                    placeholder="Enter reason..." />
                <InputError class="mt-1" :message="form.errors.reason" />
            </div>
        </form>
        <template #action>
            <n-button @click="reset()" :disabled="form.processing">Cancel</n-button>
            <n-button
                @click="submit()"
                attr-type="submit"
                type="primary"
                :disabled="form.processing"
                :loading="form.processing">
                <span>Decline</span>
            </n-button>
        </template>
    </n-modal>
</template>
