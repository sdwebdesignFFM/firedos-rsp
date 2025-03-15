<script setup lang="ts">
    import { router, useForm } from '@inertiajs/vue3';
    import SlideOver from '../../../../Components/SlideOver.vue';
    import InputError from '../../../../Components/InputError.vue';
    import ImageUpload from '../../../../Components/ImageUpload.vue';
    import InputLabel from '../../../../Components/InputLabel.vue';
    import RichText from '../../../../Components/Richtext/RichText.vue';
    import { NSwitch, NRadioButton, NRadioGroup, NButton, NInput, useDialog } from 'naive-ui';
    import { ref } from 'vue';
    import { StickyNote } from '../../../../types/sticky-note';
    import LocaleSelect from './LocaleSelect.vue';

    const props = defineProps<{
        boardId: number;
    }>();
    const emit = defineEmits(['created', 'updated']);

    const isOpenRef = ref(false);
    const isEditMode = ref(false);
    const dialog = useDialog();

    const colorPresets = ref<{ label: string; value: string }[]>([
        { label: 'White', value: 'bg-white' },
        { label: 'Yellow', value: 'bg-yellow-100' },
        { label: 'Green', value: 'bg-green-100' },
        { label: 'Blue', value: 'bg-blue-100' },
        { label: 'Teal', value: 'bg-teal-100' },
        { label: 'Red', value: 'bg-red-100' },
    ]);

    const form = useForm({
        id: NaN,
        title: '',
        type: '',
        body: '',
        color: colorPresets.value[0].value,
        is_pinned: false as boolean,
        image_url: '',
        locale: '',
        image: undefined,
    });

    defineExpose({ submit, isOpenRef, isEditMode, open, edit, form });

    function submit() {
        if (isEditMode.value) {
            router.post(
                route('sticky-notes.update', form.id),
                {
                    // Method spoofing see: https://inertiajs.com/file-uploads
                    _method: 'put',
                    title: form.title,
                    body: form.body,
                    color: form.color,
                    is_pinned: form.is_pinned,
                    image: form.image,
                    locale: form.locale,
                },
                {
                    onBefore: () => {
                        dialog.info({
                            transformOrigin: 'center',
                            closable: false,
                            title: 'Updating Post',
                            content: 'This can take a while. We need to translate your text into other languages.',
                        });
                        form.processing = true;
                    },
                    preserveScroll: true,
                    onSuccess: () => {
                        dialog.destroyAll();
                        emit('updated', form.type);
                        form.processing = false;
                        form.errors = {};
                        reset();
                    },
                    onError: (e) => {
                        Object.entries(e).forEach(([key, value]) => {
                            form.errors[key as keyof typeof form.errors] = value;
                        });
                        form.processing = false;
                    },
                }
            );
        } else {
            form.post(route('sticky-notes.store', props.boardId), {
                preserveScroll: true,
                onBefore: () => {
                    dialog.info({
                        transformOrigin: 'center',
                        closable: false,
                        title: 'Creating Post',
                        content: 'This can take a while. We need to translate your text into other languages.',
                    });
                },
                onSuccess: () => {
                    dialog.destroyAll();
                    emit('created', form.type);
                    reset();
                },
            });
        }
    }

    function open(type: 'news' | 'note') {
        form.type = type;
        isOpenRef.value = true;
    }

    function edit(stickyNote: StickyNote) {
        form.id = stickyNote.id;
        form.title = stickyNote.title;
        form.body = stickyNote.body;
        form.color = stickyNote.color;
        form.locale = stickyNote.locale;
        form.is_pinned = stickyNote.is_pinned;
        form.type = 'news';
        form.image_url = stickyNote.image_url;
        isEditMode.value = true;

        isOpenRef.value = true;
    }

    function reset() {
        isOpenRef.value = false;
        isEditMode.value = false;
        form.reset();
    }

    function showModal() {}

    function hideModal() {}
</script>

<template>
    <SlideOver :isOpen="isOpenRef" @close="reset()">
        <template #header-title>
            <span v-if="form.type === 'news' && !isEditMode">Create News</span>
            <span v-if="form.type === 'news' && isEditMode">Update News</span>
            <span v-if="form.type === 'note' && !isEditMode">Create Post-It</span>
            <span v-if="form.type === 'note' && isEditMode">Update Post-It</span>
        </template>
        <form class="flex flex-1 flex-col gap-y-6" @submit.prevent="submit()">
            <div>
                <InputLabel for="title" value="Title" />
                <n-input
                    v-model:value="form.title"
                    @update-value="form.errors.title = ''"
                    type="text"
                    placeholder="Enter Title..." />
                <InputError class="mt-1" :message="form.errors.title" />
            </div>
            <div>
                <InputLabel for="image" value="Image" />
                <ImageUpload v-model="form.image" :imageUrl="form.image_url" maxPreviewHeight="h-52" />
                <InputError class="mt-1" :message="form.errors.image" />
            </div>
            <div>
                <LocaleSelect
                    v-model="form.locale"
                    label="In which language do you want to write?"
                    message="We will automatically translate your text into other languages. (This can take a while)" />
                <InputError class="mt-1" :message="form.errors.locale" />
            </div>
            <div>
                <InputLabel for="body" value="Content" />
                <RichText
                    class="mt-1 block w-full"
                    @update:model-value="form.errors.body = ''"
                    v-model="form.body"
                    :with-border="true"
                    :max-height="'max-h-96'"
                    required />
                <InputError class="mt-1" :message="form.errors.body" />
            </div>
            <div v-if="form.type === 'note'">
                <InputLabel for="body" value="Background Color" />
                <n-radio-group v-model:value="form.color" name="radiobuttongroup1">
                    <n-radio-button
                        size="large"
                        :class="preset.value"
                        v-for="preset in colorPresets"
                        :key="preset.value"
                        :value="preset.value"
                        :label="preset.label" />
                </n-radio-group>
                <InputError class="mt-1" :message="form.errors.color" />
            </div>
            <div v-if="form.type === 'news'">
                <InputLabel for="body" value="Featured News" />
                <p class="text-xs text-gray-500">
                    Featured news will be displayed on the top left of the news section.
                </p>
                <n-switch class="mt-2" :round="false" v-model:value="form.is_pinned" name="switch1" />
                <InputError class="mt-1" :message="form.errors.color" />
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
                <span v-if="!isEditMode">Create</span>
                <span v-else>Update</span>
            </n-button>
        </template>
    </SlideOver>
</template>
