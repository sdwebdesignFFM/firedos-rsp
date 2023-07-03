<script setup lang="ts">
import { InputInst, NButton, NInput, NSelect } from 'naive-ui';
import { onMounted } from 'vue';
import { ref } from 'vue';
import { ForumCategory } from '../../types/forum-category';
import { SelectData } from '../../types/select-data';
const props = defineProps<{
    show?: boolean;
    asNewThread?: boolean;
    categories?: ForumCategory[];
}>();
const emit = defineEmits(['update:show', 'reply']);

const body = ref('');
const title = ref('');
const selectedCategory = ref(undefined);
const categoryTitles = ref<SelectData[]>([]);
const inputRef = ref<InputInst | null>(null);

function submit() {
    if (props.asNewThread) {
        emit('reply', {
            title: title.value,
            body: body.value,
            categoryId: selectedCategory.value,
        });
        title.value = '';
        selectedCategory.value = undefined;
    } else {
        emit('reply', body.value);
    }
    body.value = '';
    emit('update:show', false);
}

onMounted(() => {
    setTimeout(() => {
        inputRef.value?.focus();
    }, 1000);
    prepareCategoryTitles();
});

function close() {
    emit('update:show', false);
}

function prepareCategoryTitles() {
    if (props.categories) {
        props.categories.forEach((category: ForumCategory) => {
            categoryTitles.value.push({
                label: category.title,
                value: category.id,
            });
        });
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
                    <div class="mr-3 flex w-full items-center gap-x-6" v-if="asNewThread">
                        <n-input v-model:value="title" placeholder="Add a title" required></n-input>
                        <n-select
                            v-model:value="selectedCategory"
                            :options="categoryTitles"
                            placeholder="Select a category"
                            required></n-select>
                    </div>
                    <div class="flex items-center" v-if="!asNewThread">
                        <i class="far fa-share mr-2 rotate-180"></i>
                        <h2 class="text-sm font-semibold">Reply to Post</h2>
                    </div>
                    <button class="icon h-5 w-5 hover:bg-gray-100" @click="close()">
                        <i class="far fa-times text-sm"></i>
                    </button>
                </header>
                <section class="mt-4 border-b border-gray-200 pb-3">
                    <n-input
                        ref="inputRef"
                        @keydown.esc="close()"
                        v-model:value="body"
                        type="textarea"
                        placeholder="What are your thoughts?"
                        required
                        :autosize="{
                            minRows: 5,
                            maxRows: 10,
                        }"></n-input>
                </section>
                <footer class="flex items-center justify-end pt-6">
                    <div class="flex items-center gap-x-3">
                        <n-button @click="close()">Cancel</n-button>
                        <n-button type="primary" @click="submit()">Reply</n-button>
                    </div>
                </footer>
            </div>
        </div>
    </transition>
</template>
