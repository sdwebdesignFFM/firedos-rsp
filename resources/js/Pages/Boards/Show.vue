<script setup lang="ts">
import AuthenticatedLayout from '../../Layouts/AuthenticatedLayout.vue';
import { StickyNote } from '../../types/sticky-note';
import { Board } from '../../types/board';
import { BackendResource } from '../../types/backend-resource';
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import SectionHeading from '../../Layouts/SectionHeading.vue';
import News from './StickyNotes/Partials/News.vue';
import EditStickyNote from './StickyNotes/Partials/EditStickyNote.vue';

import { NButton } from 'naive-ui';

const props = defineProps<{
    board: Board;
    pinnedNews: BackendResource<StickyNote[]>;
    unpinnedNews: BackendResource<StickyNote[]>;
    stickyNotes: BackendResource<StickyNote[]>;
}>();

const editStickyNoteRef = ref<InstanceType<typeof EditStickyNote>>();

function openSlideOver(type: 'news' | 'note') {
    if (editStickyNoteRef.value) {
        editStickyNoteRef.value.form.type = type;
        editStickyNoteRef.value.isOpenRef = true;
    }
}

function editNews(news: StickyNote) {
    if (editStickyNoteRef.value) {
        editStickyNoteRef.value.form.id = news.id;
        editStickyNoteRef.value.form.title = news.title;
        editStickyNoteRef.value.form.body = news.body;
        editStickyNoteRef.value.form.color = news.color;
        editStickyNoteRef.value.form.is_pinned = news.is_pinned;
        editStickyNoteRef.value.form.type = 'news';
        editStickyNoteRef.value.isEditMode = true;

        editStickyNoteRef.value.isOpenRef = true;
    }
}
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Board" />
        <EditStickyNote ref="editStickyNoteRef" :boardId="board.id" />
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
                    <Link
                        as="img"
                        :href="route('sticky-notes.show', newsItem.id)"
                        class="h-1/2 w-full cursor-pointer rounded-t object-cover"
                        :src="newsItem.image_url ?? '/img/FD_placeholder.png'"
                        alt="Post-it Image" />
                    <div class="relative flex flex-1 flex-col px-4 py-5">
                        <time :datetime="newsItem.created_at_for_humans" class="text-xs text-gray-500">{{
                            newsItem.created_at_for_humans
                        }}</time>
                        <Link
                            :href="route('sticky-notes.show', newsItem.id)"
                            class="mb-2 truncate text-lg font-bold text-gray-700 hover:underline"
                            >{{ newsItem.title }}</Link
                        >
                        <p class="line-clamp-3 text-sm text-gray-600" v-html="newsItem.body"></p>
                        <Link
                            :href="route('sticky-notes.show', newsItem.id)"
                            class="mt-auto cursor-pointer text-red-500 hover:underline">
                            <span>Continue reading</span>
                            <i class="far fa-arrow-right ml-2"></i>
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
