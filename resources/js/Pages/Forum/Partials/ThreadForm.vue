<script setup lang="ts">
    import { InputInst, NButton, NInput, NSelect } from 'naive-ui';
    import { onMounted } from 'vue';
    import { ref } from 'vue';
    import { ForumCategory } from '../../../types/forum-category';
    import { SelectData } from '../../../types/select-data';
    import { SelectMixedOption } from 'naive-ui/es/select/src/interface';
    import { useForm } from '@inertiajs/vue3';
    import InputError from '../../../Components/InputError.vue';
    import { watch } from 'vue';
    import { ForumThread } from '../../../types/forum-thread';
    import RichText from '../../../Components/Richtext/RichText.vue';
    import { useDraftIdGenerator } from '../../../Composables/useDraftIdGenerator';
    const props = defineProps<{
        thread?: ForumThread;
        show?: boolean;
        categories?: ForumCategory[];
        activeCategory?: ForumCategory;
    }>();
    const emit = defineEmits(['update:show', 'reply']);

    const categoryTitles = ref<SelectMixedOption[]>([]);
    const inputRef = ref<InputInst | null>(null);
    const isEditMode = ref(false);
    const { draftId, generateDraftId, deleteDraftId } = useDraftIdGenerator();

    const form = useForm({
        title: '',
        body: '',
        categoryId: null as number | null,
        draftId: '',
    });

    function submit() {
        form.draftId = draftId.value;
        if (isEditMode.value) {
            form.put(route('threads.update', props.thread?.id), {
                preserveScroll: true,
                onSuccess: () => {
                    close();
                },
            });
        } else {
            form.post(route('threads.store'), {
                preserveScroll: true,
                onSuccess: () => {
                    form.reset();
                    close();
                },
            });
        }
    }

    onMounted(() => {
        if (props.thread) {
            isEditMode.value = true;
            form.title = props.thread.title;
            form.body = props.thread.body;
            form.categoryId = props.thread.forum_category_id;
        }

        setTimeout(() => {
            inputRef.value?.focus();
        }, 1000);
        prepareCategoryTitles();
    });

    watch(
        () => [props.categories, props.show],
        () => {
            if (props.show) {
                generateDraftId();
                props.activeCategory ? (form.categoryId = props.activeCategory.id) : (form.categoryId = null);
            } else {
                deleteDraftId();
            }

            prepareCategoryTitles();
        }
    );

    function close() {
        emit('update:show', false);
    }

    function prepareCategoryTitles() {
        if (props.categories) {
            const categories: { label: string; value: number }[] = [];
            props.categories.forEach((category: ForumCategory) => {
                categories.push({
                    label: category.title,
                    value: category.id,
                });
            });

            categoryTitles.value = categories;
        }
    }
</script>

<template>
    <transition
        enter-active-class="transition ease-out duration-200"
        enter-from-class="transform opacity-0 translate-y-full"
        enter-to-class="transform opacity-100 translate-y-0"
        leave-active-class="transition ease-in duration-200"
        leave-from-class="transform opacity-100 translate-y-0"
        leave-to-class="transform opacity-0 translate-y-full">
        <div class="pointer-events-none fixed inset-0 z-50" @keydown.esc="close()" v-if="show">
            <div
                class="pointer-events-auto absolute bottom-0 left-0 right-0 mx-auto max-h-[80vh] max-w-3xl border border-gray-200 bg-white p-6 shadow-3xl">
                <header class="flex items-center justify-between border-b border-gray-200 pb-3">
                    <div class="mr-3 flex w-full items-center gap-x-6">
                        <div class="flex-1">
                            <input
                                ref="inputRef"
                                class="text-lg font-bold placeholder-gray-400 focus:ring-0"
                                :class="form.errors.title ? 'border-1 !border-red-500' : 'border-none'"
                                type="text"
                                v-model="form.title"
                                @input="form.errors.title = ''"
                                placeholder="Add a title..."
                                required />
                            <input-error class="mt-2" :message="form.errors.title" />
                        </div>
                        <div class="flex flex-1 flex-col items-end">
                            <n-select
                                class="w-56"
                                filterable
                                @update:value="form.errors.categoryId = ''"
                                v-model:value="form.categoryId"
                                :options="categoryTitles"
                                placeholder="Select a category"
                                required></n-select>
                            <input-error class="mt-2" :message="form.errors.categoryId" />
                        </div>
                    </div>
                    <button class="icon h-5 w-5 hover:bg-gray-100" @click="close()">
                        <fa-icon :icon="['far', 'fa-times']" class="text-sm" />
                    </button>
                </header>
                <section class="mt-4 overflow-y-auto border-b border-gray-200 pb-3">
                    <RichText
                        v-model="form.body"
                        :draft-id="draftId"
                        @input="form.errors.body = ''"
                        placeholder="What are your thoughts?"
                        required />
                    <input-error class="mt-2" :message="form.errors.body" />
                </section>
                <footer class="flex items-center justify-end pt-6">
                    <div class="flex items-center gap-x-3">
                        <n-button @click="close()">Cancel</n-button>
                        <n-button type="primary" :disabled="form.processing" @click="submit()" v-if="!isEditMode"
                            >Create</n-button
                        >
                        <n-button type="primary" :disabled="form.processing" @click="submit()" v-else>Update</n-button>
                    </div>
                </footer>
            </div>
        </div>
    </transition>
</template>
