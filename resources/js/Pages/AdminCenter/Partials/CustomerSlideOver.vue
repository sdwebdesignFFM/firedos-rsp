<script setup lang="ts">
    import { useForm } from '@inertiajs/vue3';
    import { onMounted } from 'vue';
    import { ref } from 'vue';
    import SlideOver from '../../../Components/SlideOver.vue';
    import InputError from '../../../Components/InputError.vue';
    import { ErpCustomer } from '../../../types/erp-customer';
    import { NSelect, NButton, useDialog, useMessage, SelectOption, SelectGroupOption } from 'naive-ui';
    import { watch } from 'vue';

    const emit = defineEmits(['created', 'updated']);
    const isOpen = ref(false);
    const dialog = useDialog();
    const message = useMessage();
    const customerOptions = ref<Array<SelectOption | SelectGroupOption>>([]);

    const form = useForm({
        customerId: '',
    });

    onMounted(() => {
        fetchCustomers();
    });

    watch(isOpen, (value) => {
        if (value) {
            fetchCustomers();
        }
    });

    function submit() {
        form.post(route('organizations.store'), {
            preserveScroll: true,
            onSuccess: () => {
                reset();
                emit('created');
                message.success('Organization created successfully.');
            },
        });
    }

    function open() {
        isOpen.value = true;
    }

    function close() {
        isOpen.value = false;
    }

    defineExpose({ isOpen, form, open, close });

    function reset() {
        form.reset();
        form.clearErrors();
        close();
    }

    function fetchCustomers() {
        window.axios
            .get(route('erp.customers.index'))
            .then((response) => {
                customerOptions.value = transformCustomerOptions(response.data.data);
            })
            .catch((error) => {
                dialog.error({
                    transformOrigin: 'center',
                    title: 'Error',
                    content: error.response.data.message + 'Please try again later.',
                    positiveButtonProps: { type: 'primary', size: 'medium' },
                    positiveText: 'OK',
                });
            });
    }

    function transformCustomerOptions(customers: ErpCustomer[]) {
        const customerOptions = customers.map((customer: ErpCustomer) => {
            return {
                label: customer.company_name,
                value: customer.id,
                disabled: customer.is_active,
            };
        });

        return [
            {
                label: 'Available',
                type: 'group',
                key: 'inactive',
                children: customerOptions.filter((customer) => !customer.disabled),
            },
            {
                label: 'Already in use',
                type: 'group',
                key: 'active',
                children: customerOptions.filter((customer) => customer.disabled),
            },
        ];
    }
</script>

<template>
    <SlideOver :isOpen="isOpen" @close="reset()">
        <template #header-title>
            <span>Select Customer from the ERP system</span>
        </template>
        <form class="flex flex-1 flex-col gap-y-6" @submit.prevent="submit()">
            <div>
                <n-select
                    filterable
                    :options="customerOptions"
                    v-model:value="form.customerId"
                    placeholder="Select a customer from the ERP system" />
                <InputError class="mt-1" :message="form.errors.customerId" />
            </div>
        </form>

        <template #footer>
            <n-button @click="reset()" :disabled="form.processing">Cancel</n-button>
            <n-button
                @click="submit()"
                attr-type="submit"
                type="primary"
                :disabled="form.processing"
                :loading="form.processing">
                <span>Add</span>
            </n-button>
        </template>
    </SlideOver>
</template>
