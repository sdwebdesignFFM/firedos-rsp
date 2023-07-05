<script setup lang="ts">
import AuthenticatedLayout from '../../Layouts/AuthenticatedLayout.vue';
import { StickyNote } from '../../types/sticky-note';
import { Board } from '../../types/board';
import { BackendResource } from '../../types/backend-resource';
import { ref } from 'vue';
import SlideOver from '../../Components/SlideOver.vue';
import { Head, useForm } from '@inertiajs/vue3';
import InputLabel from '../../Components/InputLabel.vue';
import InputError from '../../Components/InputError.vue';
import RichText from '../../Components/Richtext/RichText.vue';
import ImageUpload from '../../Components/ImageUpload.vue';
import SectionHeading from '../../Layouts/SectionHeading.vue';
import News from './News/News.vue';

import { NSwitch, NRadioButton, NRadioGroup, NButton, NInput } from 'naive-ui';

const props = defineProps<{
    board: Board;
    pinnedNews: BackendResource<StickyNote[]>;
    unpinnedNews: BackendResource<StickyNote[]>;
    stickyNotes: BackendResource<StickyNote[]>;
}>();

const isOpen = ref(false);
const isEditMode = ref(false);
const colorPresets = ref<{ label: string; value: string }[]>([
    { label: 'White', value: 'bg-white' },
    { label: 'Yellow', value: 'bg-yellow-100' },
    { label: 'Green', value: 'bg-green-100' },
    { label: 'Blue', value: 'bg-blue-100' },
    { label: 'Teal', value: 'bg-teal-100' },
    { label: 'Red', value: 'bg-red-100' },
]);

const form = useForm({
    title: '',
    type: '',
    body: '',
    color: colorPresets.value[0].value,
    is_pinned: false,
    image: undefined,
});

function submit() {
    form.post(route('sticky-notes.index', props.board.id), {
        preserveScroll: true,
        onSuccess: () => {
            isOpen.value = false;
            form.reset();
        },
    });
}

function openSlideOver(type: 'news' | 'note') {
    isOpen.value = true;
    form.type = type;
}

function closeSlideOver() {
    isOpen.value = false;
    form.reset();
}

function editNews(news: StickyNote) {
    form.title = news.title;
    form.body = news.body;
    form.color = news.color;
    form.is_pinned = news.is_pinned;
    form.type = 'news';
    isEditMode.value = true;

    isOpen.value = true;
}
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Board" />
        <SlideOver :isOpen="isOpen" @close="isOpen = false">
            <template #header-title>
                <span v-if="form.type === 'news'">Create News</span>
                <span v-if="form.type === 'note'">Create Post-It</span>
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
                    <ImageUpload v-model="form.image" maxPreviewHeight="h-40" />
                    <InputError class="mt-1" :message="form.errors.image" />
                </div>
                <div>
                    <InputLabel for="body" value="Content" />
                    <RichText
                        class="mt-1 block w-full"
                        @update:model-value="form.errors.body = ''"
                        v-model="form.body"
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
                <n-button @click="closeSlideOver()" :disabled="form.processing">Cancel</n-button>
                <n-button @click="submit()" attr-type="submit" type="primary" :disabled="form.processing"
                    >Create</n-button
                >
            </template>
        </SlideOver>
        <div class="container mx-auto">
            <SectionHeading class="border-b-2 border-gray-300 pb-4" title="News">
                <n-button type="primary" @click="openSlideOver('news')">Create News</n-button>
            </SectionHeading>
            <News :pinnedNews="pinnedNews" :unpinnedNews="unpinnedNews" @edit="editNews($event)"></News>
            <SectionHeading class="mt-24 border-b-2 border-gray-300 pb-4" title="Post-Its">
                <n-button type="primary" @click="openSlideOver('note')">Create Post-It</n-button>
            </SectionHeading>
            <div
                class="row-auto grid grid-flow-dense auto-rows-auto grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4">
                <div
                    class="col-span-1 mx-auto flex h-[350px] w-full flex-col rounded shadow-sm"
                    :class="newsItem.color ?? 'bg-white'"
                    v-for="newsItem in stickyNotes.data">
                    <img
                        class="h-1/2 w-full rounded-t object-cover"
                        :src="newsItem.image_url ?? '/img/FD_placeholder.png'"
                        alt="Post-it Image" />
                    <div class="relative flex flex-1 flex-col px-4 py-5">
                        <time :datetime="newsItem.created_at_for_humans" class="text-xs text-gray-500">{{
                            newsItem.created_at_for_humans
                        }}</time>
                        <h2 class="mb-2 truncate text-lg font-bold text-gray-700">{{ newsItem.title }}</h2>
                        <p class="line-clamp-3 text-sm text-gray-600" v-html="newsItem.body"></p>
                        <a class="mt-auto cursor-pointer text-red-500 hover:underline">
                            <span>Continue reading</span>
                            <i class="far fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
