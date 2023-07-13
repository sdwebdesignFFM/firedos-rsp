<script setup lang="ts">
import AuthenticatedLayout from '../../Layouts/AuthenticatedLayout.vue';
import { StickyNote } from '../../types/sticky-note';
import { Board } from '../../types/board';
import { BackendResource } from '../../types/backend-resource';
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import SectionHeading from '../../Layouts/SectionHeading.vue';
import News from './StickyNotes/Partials/News.vue';
import EditStickyNote from './StickyNotes/Partials/EditStickyNote.vue';

import { NButton, NTooltip } from 'naive-ui';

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

function togglePin(stickyNote: StickyNote) {
    if (!stickyNote.is_pinned) {
        router.post(
            route('pinned-sticky-notes.store', stickyNote),
            {},
            {
                preserveScroll: true,
            }
        );
    } else {
        router.delete(route('pinned-sticky-notes.destroy', stickyNote), {
            preserveScroll: true,
        });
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
                    class="relative col-span-1 mx-auto flex h-[400px] w-full flex-col rounded shadow-sm"
                    :class="stickyNote.color ?? 'bg-white'"
                    v-for="stickyNote in stickyNotes.data">
                    <Link
                        as="img"
                        :href="route('sticky-notes.show', stickyNote.id)"
                        class="h-1/2 w-full shrink-0 cursor-pointer rounded-t border-b border-gray-100 object-cover"
                        :src="stickyNote.image_url ?? '/img/FD_placeholder.png'"
                        alt="Post-it Image" />
                    <div class="relative flex flex-1 flex-col px-4 py-5">
                        <time :datetime="stickyNote.created_at_for_humans" class="text-xs text-gray-500">{{
                            stickyNote.created_at_for_humans
                        }}</time>
                        <div class="flex items-center">
                            <Link
                                as="h2"
                                :href="route('sticky-notes.show', stickyNote.id)"
                                class="mb-2 line-clamp-2 cursor-pointer text-lg font-bold text-gray-700 hover:underline">
                                {{ stickyNote.title }}
                            </Link>
                            <div class="absolute right-2 top-2 z-10 rounded-tr px-2 py-1">
                                <n-tooltip>
                                    <template #trigger>
                                        <button
                                            class="icon group h-6 w-6 rounded hover:bg-gray-100"
                                            @click="togglePin(stickyNote)">
                                            <span v-if="stickyNote.is_pinned"
                                                ><i class="fas fa-thumbtack text-red-500"></i
                                            ></span>
                                            <span v-else
                                                ><i class="fas fa-thumbtack text-gray-500 group-hover:text-red-500"></i
                                            ></span>
                                        </button>
                                    </template>
                                    <span v-if="stickyNote.is_pinned">Pinned</span>
                                    <span v-else>Keep this post-it on top</span>
                                </n-tooltip>
                            </div>
                        </div>
                        <p class="line-clamp-3 text-sm text-gray-600" v-html="stickyNote.body"></p>
                        <Link
                            :href="route('sticky-notes.show', stickyNote.id)"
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
