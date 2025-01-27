<script setup lang="ts">
    import InputError from '@components/InputError.vue';
    import InputLabel from '@components/InputLabel.vue';
    import { useForm } from '@inertiajs/vue3';
    import { TradeShowRequestMaterial } from '@models/trade-show-request-material';
    import { ref } from 'vue';
    import { NButton, NModal, NInput, NSelect, useMessage } from 'naive-ui';
    import { SelectMixedOption } from 'naive-ui/es/select/src/interface';
    import ImageGalleryUpload from '@components/ImageGalleryUpload.vue';

    const isOpen = ref(false);
    const isEditMode = ref(false);
    const message = useMessage();
    const tradeShowRequestMaterialRef = ref<TradeShowRequestMaterial | null>(null);

    const types = ref<SelectMixedOption[]>([
        { label: 'Exhibit', value: 'exhibit' },
        { label: 'Banner', value: 'banner' },
        { label: 'Roll-Up', value: 'roll-up' },
        { label: 'Brochure', value: 'brochure' },
        { label: 'Flyer', value: 'flyer' },
        { label: 'Giveaway', value: 'giveaway' },
        { label: 'Further Equipment', value: 'further_equipment' },
    ]);
    const emit = defineEmits(['created', 'updated']);

    const form = useForm({
        name: '',
        type: '',
        material_number: '',
        temporary_image: undefined,
    });

    const open = (tradeShowRequestMaterial?: TradeShowRequestMaterial) => {
        if (tradeShowRequestMaterial) {
            tradeShowRequestMaterialRef.value = tradeShowRequestMaterial;
            form.name = tradeShowRequestMaterial.name;
            form.type = tradeShowRequestMaterial.type;
            form.material_number = tradeShowRequestMaterial.material_number;

            isEditMode.value = true;
        }
        isOpen.value = true;
    };

    const close = () => {
        isOpen.value = false;
        reset();
    };

    defineExpose({ isOpen, open, close });

    const create = () => {
        form.post(route('trade-show-request-materials.store'), {
            onSuccess: () => {
                emit('created');
                message.success('Trade show request material created successfully.');
                close();
            },
        });
    };

    const update = () => {
        form.put(route('trade-show-request-materials.update', tradeShowRequestMaterialRef.value?.id), {
            onSuccess: () => {
                emit('updated');
                message.success('Trade show request material updated successfully.');
                close();
            },
        });
    };

    const submit = () => {
        isEditMode.value ? update() : create();
    };

    const reset = () => {
        form.reset();
        form.clearErrors();
        isEditMode.value = false;
    };

    const createTemporaryMedia = () => {
        window.axios.post(route('temporary-media.store'));
    };
</script>

<template>
    <n-modal v-model:show="isOpen" preset="dialog" title="Dialog" transform-origin="center" @after-leave="reset()">
        <template #header>
            <span v-if="!tradeShowRequestMaterialRef">Create New Material</span>
            <span v-if="tradeShowRequestMaterialRef">Update Material</span>
        </template>
        <form class="flex flex-1 flex-col gap-y-6" @submit.prevent="submit()">
            <div>
                <InputLabel for="type" value="Type" :required="true" />
                <n-select v-model:value="form.type" placeholder="Select Type..." :options="types" required />
                <InputError class="mt-1" :message="form.errors.type" />
            </div>
            <div>
                <InputLabel for="name" value="Name" :required="true" />
                <n-input v-model:value="form.name" placeholder="Enter Name..." required />
                <InputError class="mt-1" :message="form.errors.name" />
            </div>
            <div>
                <InputLabel for="materialNumber" value="Material Number" :required="true" />
                <n-input v-model:value="form.material_number" placeholder="Enter Material Number..." required />
                <InputError class="mt-1" :message="form.errors.material_number" />
            </div>
            <div>
                <InputLabel for="image" value="Image" :required="true" />
                <ImageGalleryUpload
                    :images="tradeShowRequestMaterialRef?.image"
                    v-model:temporary-images="form.temporary_image" />
                <InputError class="mt-1" :message="form.errors.temporary_image" />
            </div>
        </form>

        <template #action>
            <n-button @click="close()" :disabled="form.processing">Cancel</n-button>
            <n-button
                @click="submit()"
                attr-type="submit"
                type="primary"
                :disabled="form.processing"
                :loading="form.processing">
                <span v-if="!tradeShowRequestMaterialRef">Create</span>
                <span v-if="tradeShowRequestMaterialRef">Update</span>
            </n-button>
        </template>
    </n-modal>
</template>
