<script setup lang="ts">
    import Avatar from '@components/Avatar.vue';
    import InputError from '@components/InputError.vue';
    import InputLabel from '@components/InputLabel.vue';
    import MultipleFileUpload from '@components/MultipleFileUpload.vue';
    import OrderStatusTag from '@components/OrderStatusTag.vue';
    import { useCurrency } from '@composables/useCurrency';
    import useDateFormat from '@composables/useDateFormat';
    import { useForm } from '@inertiajs/vue3';
    import { Order } from '@models/order';
    import { NButton, NInput, NInputNumber, NModal, useMessage } from 'naive-ui';
    import { computed, ref } from 'vue';

    const emit = defineEmits(['created', 'updated']);
    const isOpen = ref(false);
    const isEditMode = ref(false);
    const orderRef = ref<Order | null>(null);
    const message = useMessage();
    const { formatCurrency } = useCurrency();

    const payableAmount = computed(() => {
        return (
            (orderRef.value?.totalPrice ?? 0) + (orderRef.value?.shippingCost ?? 0) - (orderRef.value?.discount ?? 0)
        );
    });

    const form = useForm({
        shippingCost: 0,
        message: '',
        offerFiles: [],
    });

    function open(order?: Order) {
        if (order) {
            orderRef.value = order;
            isEditMode.value = true;
        }
        isOpen.value = true;
    }

    function close() {
        isOpen.value = false;
    }

    defineExpose({ isOpen, form, open, close });

    const submit = () => {
        form.post(route('orders.create-offer', orderRef.value?.id), {
            preserveScroll: true,
            onSuccess: () => {
                reset();
                emit('updated');
                message.success('Order updated successfully. Offer sent.');
            },
        });
    };

    const reset = () => {
        form.reset();
        form.clearErrors();
        isEditMode.value = false;
        orderRef.value = null;
        close();
    };
</script>

<template>
    <n-modal v-model:show="isOpen" preset="dialog" title="Dialog" transform-origin="center" @after-leave="reset()">
        <template #header>
            <span>Send Offer</span>
        </template>
        <div v-if="orderRef">
            <h3 class="font-semibold text-base">Order Details:</h3>
            <ul class="text-sm mt-2 w-2/3 gap-y-1 flex flex-col">
                <li class="grid items-center grid-cols-2">
                    <span class="col-span-1">ID:</span>
                    <span class="col-span-1 font-semibold"><small>#</small>{{ orderRef?.id }}</span>
                </li>
                <li class="grid items-center grid-cols-2">
                    <span class="col-span-1">Order Date:</span>
                    <span class="col-span-1 font-semibold">
                        <time :datetime="orderRef.orderedAt">{{ useDateFormat(orderRef.orderedAt) }}</time></span
                    >
                </li>
                <li class="grid items-center grid-cols-2">
                    <span class="col-span-1">Subtotal:</span>
                    <span class="col-span-1 font-semibold">{{ formatCurrency(orderRef.totalPrice) }}</span>
                </li>
                <li class="grid items-center grid-cols-2">
                    <span class="col-span-1">Discount:</span>
                    <span class="col-span-1 font-semibold">{{ formatCurrency(orderRef.discount ?? 0) }}</span>
                </li>
                <li class="grid items-center grid-cols-2">
                    <span class="col-span-1">Payable Amount:</span>
                    <span class="col-span-1 font-semibold">{{ formatCurrency(payableAmount) }}</span>
                </li>
                <li class="grid items-center grid-cols-2">
                    <span class="col-span-1">Status:</span>
                    <span class="col-span-1 font-semibold">
                        <OrderStatusTag :status="orderRef!.status" />
                    </span>
                </li>
            </ul>
        </div>
        <div class="mb-4 mt-6 flex flex-col" v-if="isEditMode && orderRef">
            <h3 class="font-semibold text-base">Customer:</h3>
            <div class="flex items-center gap-x-2 mt-2 mb-6">
                <Avatar :user="orderRef.user" />
                <div class="min-w-0">
                    <div class="flex items-start">
                        <p class="text-sm font-semibold leading-4 text-gray-900">{{ orderRef.user?.name }}</p>
                    </div>
                    <p class="whitespace-nowrap py-0.5 text-xs font-medium" v-if="orderRef.user?.role === 'partner'">
                        ({{ orderRef.user.organization?.name }})
                    </p>
                </div>
            </div>
        </div>
        <form class="flex flex-1 flex-col gap-y-6" @submit.prevent="submit()">
            <div>
                <InputLabel for="email" value="Shipping Cost in €" />
                <n-input-number
                    v-model:value="form.shippingCost"
                    @update-value="form.errors.shippingCost = ''"
                    placeholder="Enter Shipping Cost..." />
                <InputError class="mt-1" :message="form.errors.shippingCost" />
            </div>
            <div>
                <InputLabel
                    for="offerFiles"
                    value="Offer Files"
                    info-text="Max. 2 files and only PDF or Image files are allowed." />
                <MultipleFileUpload
                    v-model="form.offerFiles"
                    :as-button="true"
                    :max-files="2"
                    @update:modelValue="form.errors.offerFiles = ''" />
                <InputError class="mt-1" :message="form.errors.offerFiles" />
            </div>
            <div>
                <InputLabel for="message" value="Message" />
                <n-input type="textarea" v-model:value="form.message" placeholder="Enter Message..." required />
                <InputError class="mt-1" :message="form.errors.message" />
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
                <span>Send Offer</span>
            </n-button>
        </template>
    </n-modal>
</template>
