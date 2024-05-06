<script setup lang="ts">
    import { router, useForm } from '@inertiajs/vue3';
    import { ref, onMounted } from 'vue';
    import SlideOver from '@/Components/SlideOver.vue';
    import InputError from '@/Components/InputError.vue';
    import { NSelect, NButton, useDialog, useMessage, NDynamicInput, NInput, NFormItem } from 'naive-ui';
    import { watch } from 'vue';
    import { Glossary } from '@/types/glossary';
    import InputLabel from '../../../Components/InputLabel.vue';

    const glossaryId = ref<number | null>();
    const isEditMode = ref(false);
    const emit = defineEmits(['created', 'updated']);
    const isOpen = ref(false);
    const dialog = useDialog();
    const message = useMessage();
    const locales = ref([]);
    const dynamicInputRule = {
        trigger: 'input',
    };

    const form = useForm({
        glossaryId: null as number | null,
        name: '',
        source_lang: '',
        target_lang: '',
        entries: [
            {
                source: '',
                target: '',
            },
        ] as { source: string; target: string }[],
    });

    onMounted(() => {
        window.axios.get(route('locales.index')).then((response) => {
            locales.value = response.data.locales.map((language: { value: string; label: string }) => ({
                label: language.label === 'EN' ? 'en-US' : language.label,
                value: language.value === 'EN' ? 'en-US' : language.value,
            }));
        });
    });

    watch(isOpen, (value) => {
        if (value && glossaryId.value) {
            fetchGlossary();
        }
    });

    const submit = () => {
        if (isEditMode.value) {
            update();
        } else {
            create();
        }
    };

    const create = () => {
        form.post(route('glossaries.store'), {
            preserveScroll: true,
            onSuccess: () => {
                reset();
                emit('created');
                message.success('Glossary created successfully.');
            },
        });
    };

    const update = () => {
        form.put(route('glossaries.update', glossaryId.value), {
            preserveScroll: true,
            onSuccess: () => {
                reset();
                emit('updated');
                message.success('Glossary updated successfully.');
            },
        });
    };

    const open = (glossary?: Glossary) => {
        if (glossary) {
            form.name = glossary.name;
            form.source_lang = glossary.source_lang;
            form.target_lang = glossary.target_lang;
            glossaryId.value = glossary.id;
            form.glossaryId = glossary.id;
            isEditMode.value = true;
        }
        isOpen.value = true;
    };

    const close = () => {
        isOpen.value = false;
        glossaryId.value = null;
        isEditMode.value = false;
    };

    defineExpose({ isOpen, form, open, close });

    const reset = () => {
        form.reset();
        form.clearErrors();
        close();
    };

    const fetchGlossary = () => {
        window.axios
            .get(route('glossaries.show', glossaryId.value))
            .then((response) => {
                form.entries = response.data.data.entries;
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
    };

    const addEntry = () => {
        return { source_lang: '', target_lang: '' };
    };
</script>

<template>
    <SlideOver :isOpen="isOpen" @close="reset()">
        <template #header-title>
            <span v-if="isEditMode">Edit Glossary</span>
            <span v-else>Create Glossary</span>
        </template>
        <form class="flex flex-1 flex-col gap-y-6" @submit.prevent="submit()">
            <div>
                <InputLabel for="name" value="Name" />
                <n-input
                    v-model:value="form.name"
                    @update-value="form.errors.name = ''"
                    type="text"
                    placeholder="Enter Name..." />
                <InputError class="mt-1" :message="form.errors.name" />
                <!-- <country-flag class="!mb-0 !ml-0 !mr-0 !mt-0" rounded :country="'DE'" size="normal" /> -->
            </div>
            <div class="flex flex-col">
                <div class="flex items-center justify-between">
                    <div>
                        <n-select
                            filterable
                            :options="locales"
                            v-model:value="form.source_lang"
                            :disabled="isEditMode"
                            placeholder="Select the source language" />
                    </div>
                    <div>
                        <fa-icon :icon="['fas', 'arrow-right-arrow-left']" />
                    </div>
                    <div>
                        <n-select
                            filterable
                            :options="locales"
                            :disabled="isEditMode"
                            v-model:value="form.target_lang"
                            placeholder="Select the target language" />
                    </div>
                </div>
                <InputError class="mt-1" :message="form.errors.source_lang" />
            </div>
            <div>
                <InputLabel for="entries" value="Entries" />
                <n-dynamic-input
                    v-model:value="form.entries"
                    item-style="margin-bottom: 0;"
                    :on-create="addEntry"
                    #="{ index }">
                    <div style="display: flex">
                        <n-form-item
                            ignore-path-change
                            :show-label="false"
                            :path="`entries[${index}].source_lang`"
                            :rule="dynamicInputRule">
                            <n-input
                                v-model:value="form.entries[index].source"
                                placeholder="Source Language"
                                @keydown.enter.prevent />
                        </n-form-item>
                        <div style="height: 34px; line-height: 34px; margin: 0 8px">=</div>
                        <n-form-item
                            ignore-path-change
                            :show-label="false"
                            :path="`entries[${index}].target_lang`"
                            :rule="dynamicInputRule">
                            <n-input
                                v-model:value="form.entries[index].target"
                                placeholder="Translation"
                                @keydown.enter.prevent />
                        </n-form-item>
                    </div>
                </n-dynamic-input>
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
                <span v-if="isEditMode">Update</span>
                <span v-else>Create</span>
            </n-button>
        </template>
    </SlideOver>
</template>
