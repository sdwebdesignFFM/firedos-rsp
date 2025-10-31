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
    import { Dialog, DialogContent, DialogFooter, DialogHeader, DialogTitle } from '@/Components/ui/dialog';
    import { Button } from '@/Components/ui/button';
    import { Input } from '@/Components/ui/input';
    import { Textarea } from '@/Components/ui/textarea';
    import { useMessage } from 'naive-ui';
    import { computed, ref } from 'vue';

    const emit = defineEmits(['created', 'updated', 'closeSheet']);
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
                emit('closeSheet');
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
    <Dialog v-model:open="isOpen" @update:open="(open) => !open && reset()">
        <DialogContent class="max-w-2xl max-h-[90vh] overflow-y-auto">
            <DialogHeader>
                <DialogTitle>Send Offer</DialogTitle>
            </DialogHeader>

            <div v-if="orderRef" class="space-y-6">
                <div>
                    <h3 class="font-semibold text-base mb-3">Order Details:</h3>
                    <ul class="text-sm space-y-2">
                        <li class="flex justify-between">
                            <span class="text-gray-600">ID:</span>
                            <span class="font-semibold"><small>#</small>{{ orderRef?.id }}</span>
                        </li>
                        <li class="flex justify-between">
                            <span class="text-gray-600">Order Date:</span>
                            <span class="font-semibold">
                                <time :datetime="orderRef.orderedAt">{{ useDateFormat(orderRef.orderedAt) }}</time>
                            </span>
                        </li>
                        <li class="flex justify-between">
                            <span class="text-gray-600">Subtotal:</span>
                            <span class="font-semibold">{{ formatCurrency(orderRef.totalPrice) }}</span>
                        </li>
                        <li class="flex justify-between">
                            <span class="text-gray-600">Discount:</span>
                            <span class="font-semibold">{{ formatCurrency(orderRef.discount ?? 0) }}</span>
                        </li>
                        <li class="flex justify-between">
                            <span class="text-gray-600">Payable Amount:</span>
                            <span class="font-semibold">{{ formatCurrency(payableAmount) }}</span>
                        </li>
                        <li class="flex justify-between">
                            <span class="text-gray-600">Status:</span>
                            <span class="font-semibold">
                                <OrderStatusTag :status="orderRef!.status" />
                            </span>
                        </li>
                    </ul>
                </div>

                <div v-if="isEditMode && orderRef">
                    <h3 class="font-semibold text-base mb-3">Customer:</h3>
                    <div class="flex items-center gap-x-3">
                        <Avatar :user="orderRef.user" />
                        <div class="min-w-0">
                            <p class="text-sm font-semibold leading-4 text-gray-900">{{ orderRef.user?.name }}</p>
                            <p class="text-xs text-gray-500" v-if="orderRef.user?.role === 'partner'">
                                {{ orderRef.user.organization?.name }}
                            </p>
                        </div>
                    </div>
                </div>

                <form class="space-y-6" @submit.prevent="submit()">
                    <div>
                        <InputLabel for="shippingCost" value="Shipping Cost in €" />
                        <Input
                            v-model.number="form.shippingCost"
                            type="number"
                            step="0.01"
                            placeholder="Enter Shipping Cost..."
                            @input="form.errors.shippingCost = ''" />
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
                        <Textarea
                            v-model="form.message"
                            placeholder="Enter Message..."
                            required
                            rows="4"
                            @input="form.errors.message = ''" />
                        <InputError class="mt-1" :message="form.errors.message" />
                    </div>
                </form>
            </div>

            <DialogFooter>
                <Button @click="reset()" :disabled="form.processing" variant="outline">Cancel</Button>
                <Button @click="submit()" type="submit" :disabled="form.processing">
                    <span v-if="form.processing">Sending...</span>
                    <span v-else>Send Offer</span>
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
