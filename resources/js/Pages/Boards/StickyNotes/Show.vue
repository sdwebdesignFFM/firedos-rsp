<script setup lang="ts">
import AuthenticatedLayout from '../../../Layouts/AuthenticatedLayout.vue';
import { StickyNote } from '../../../types/sticky-note';
import { NButton } from 'naive-ui';
import { Head, Link } from '@inertiajs/vue3';
import EditStickyNote from './Partials/EditStickyNote.vue';
import { ref } from 'vue';
import StickyNoteMetaMobile from './Partials/StickyNoteMetaMobile.vue';
import StickyNoteMetaDesktop from './Partials/StickyNoteMetaDesktop.vue';

const props = defineProps<{
    stickyNote: StickyNote;
}>();

const editStickyNoteRef = ref<InstanceType<typeof EditStickyNote>>();

function onEdit() {
    if (editStickyNoteRef.value) {
        editStickyNoteRef.value.form.id = props.stickyNote.id;
        editStickyNoteRef.value.form.title = props.stickyNote.title;
        editStickyNoteRef.value.form.body = props.stickyNote.body;
        editStickyNoteRef.value.form.color = props.stickyNote.color;
        editStickyNoteRef.value.form.is_pinned = props.stickyNote.is_pinned;
        editStickyNoteRef.value.form.type = props.stickyNote.type;
        editStickyNoteRef.value.isEditMode = true;

        editStickyNoteRef.value.isOpenRef = true;
    }
}
</script>

<template>
    <AuthenticatedLayout>
        <Head :title="stickyNote.title" />
        <EditStickyNote ref="editStickyNoteRef" :boardId="stickyNote.board_id" />
        <main class="flex-1">
            <div class="py-8 xl:py-10">
                <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8 xl:grid xl:max-w-5xl xl:grid-cols-3">
                    <div class="xl:col-span-2 xl:border-r xl:border-gray-200 xl:pr-8">
                        <div>
                            <div>
                                <div
                                    class="relative md:flex md:items-center md:justify-between md:space-x-4 xl:border-b xl:pb-6">
                                    <div>
                                        <Link
                                            as="div"
                                            :href="route('boards.show', stickyNote.board_id)"
                                            class="absolute -left-3 -top-8 cursor-pointer rounded px-3 py-1 text-red-500 hover:bg-gray-200">
                                            <i class="far fa-arrow-left"></i>
                                            Back to board
                                        </Link>
                                        <h1 class="text-3xl font-bold text-gray-700">{{ stickyNote.title }}</h1>
                                        <p class="mt-2 text-sm text-gray-500">
                                            created by
                                            {{ ' ' }}
                                            <a href="#" class="font-medium text-gray-900">{{
                                                stickyNote.user?.name
                                            }}</a>
                                            {{ ' ' }}
                                            in
                                            {{ ' ' }}
                                            <a href="#" class="font-medium text-gray-900">Customer Portal</a>
                                        </p>
                                    </div>
                                </div>
                                <StickyNoteMetaMobile :sticky-note="stickyNote" @edit="onEdit" />
                                <div class="py-3 xl:pb-0 xl:pt-6">
                                    <img
                                        :src="stickyNote.image_url || '/img/FD_placeholder.png'"
                                        class="mb-6 aspect-[16/9] h-52 w-full rounded bg-gray-100 object-cover sm:aspect-[2/1] lg:aspect-[3/2]"
                                        alt="" />
                                    <h2 class="sr-only">Description</h2>
                                    <div class="prose max-w-none" v-html="stickyNote.body"></div>
                                </div>
                            </div>
                        </div>
                        <section aria-labelledby="activity-title" class="mt-8 xl:mt-10">
                            <div>
                                <div class="divide-y divide-gray-200">
                                    <div class="pt-6">
                                        <div class="mt-6">
                                            <div class="flex space-x-3">
                                                <div class="flex-shrink-0">
                                                    <div class="relative">
                                                        <img
                                                            class="flex h-10 w-10 items-center justify-center rounded-full bg-gray-400 ring-8 ring-white"
                                                            src="https://images.unsplash.com/photo-1517365830460-955ce3ccd263?ixlib=rb-=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=8&w=256&h=256&q=80"
                                                            alt="" />

                                                        <span
                                                            class="absolute -bottom-0.5 -right-1 rounded-tl bg-white px-0.5 py-px">
                                                            <i class="far fa-comments text-gray-400"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="min-w-0 flex-1">
                                                    <form action="#">
                                                        <div>
                                                            <label for="comment" class="sr-only">Comment</label>
                                                            <textarea
                                                                id="comment"
                                                                name="comment"
                                                                rows="3"
                                                                class="block w-full rounded-md border-0 py-1.5 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-gray-900 sm:text-sm sm:leading-6"
                                                                placeholder="Leave a comment" />
                                                        </div>
                                                        <div class="mt-6 flex items-center justify-end space-x-4">
                                                            <n-button type="primary">Comment</n-button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                    <StickyNoteMetaDesktop :sticky-note="stickyNote" @edit="onEdit" />
                </div>
            </div>
        </main>
    </AuthenticatedLayout>
</template>
