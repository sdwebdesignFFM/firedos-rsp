<script setup lang="ts">
    import AuthenticatedLayout from '../../../Layouts/AuthenticatedLayout.vue';
    import { StickyNote } from '../../../types/sticky-note';
    import { Head, Link } from '@inertiajs/vue3';
    import StickyNoteSlideOver from './Partials/StickyNoteSlideOver.vue';
    import { ref } from 'vue';
    import StickyNoteMetaMobile from './Partials/StickyNoteMetaMobile.vue';
    import StickyNoteMetaDesktop from './Partials/StickyNoteMetaDesktop.vue';
    import Comments from '../../../Components/Comment/Comments.vue';
    import { BackendResource } from '../../../types/backend-resource';

    const props = defineProps<{
        stickyNote: BackendResource<StickyNote>;
    }>();

    const stickyNoteSlideOverRef = ref<InstanceType<typeof StickyNoteSlideOver>>();
    const withTranslation = ref(true);

    function onEdit() {
        if (stickyNoteSlideOverRef.value) {
            stickyNoteSlideOverRef.value.form.id = props.stickyNote.data.id;
            stickyNoteSlideOverRef.value.form.title = props.stickyNote.data.title;
            stickyNoteSlideOverRef.value.form.body = props.stickyNote.data.body;
            stickyNoteSlideOverRef.value.form.color = props.stickyNote.data.color;
            stickyNoteSlideOverRef.value.form.is_pinned = props.stickyNote.data.is_pinned;
            stickyNoteSlideOverRef.value.form.type = props.stickyNote.data.type;
            stickyNoteSlideOverRef.value.form.locale = props.stickyNote.data.locale;
            stickyNoteSlideOverRef.value.isEditMode = true;

            stickyNoteSlideOverRef.value.isOpenRef = true;
        }
    }

    function toggleTranslation() {
        withTranslation.value = !withTranslation.value;
    }
</script>

<template>
    <AuthenticatedLayout>
        <Head :title="stickyNote.data.title" />
        <StickyNoteSlideOver ref="stickyNoteSlideOverRef" :boardId="stickyNote.data.board_id" />
        <main class="flex-1">
            <div class="py-8 xl:py-10">
                <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8 xl:grid xl:max-w-5xl xl:grid-cols-3">
                    <div class="xl:col-span-2 xl:border-r xl:border-gray-200 xl:pr-8">
                        <div>
                            <div>
                                <div
                                    class="relative md:flex md:items-center md:justify-between md:space-x-4 xl:border-b xl:pb-6">
                                    <div class="w-full">
                                        <Link
                                            as="div"
                                            :href="route('boards.show', stickyNote.data.board_id)"
                                            class="absolute -left-3 -top-8 cursor-pointer rounded px-3 py-1 text-red-500 hover:bg-gray-200">
                                            <fa-icon :icon="['far', 'fa-arrow-left']" />
                                            Back to board
                                        </Link>
                                        <div
                                            class="my-2 flex w-full items-center rounded border border-gray-200 bg-gray-50 px-4 py-3 text-xs"
                                            v-if="stickyNote.data.translations?.length !== 0">
                                            <fa-icon :icon="['far', 'fa-info-circle']" class="mr-2" />
                                            <div>
                                                <span>The content of this post was translated.</span>
                                                <button
                                                    class="ml-1 font-semibold hover:underline"
                                                    @click="toggleTranslation()">
                                                    <span v-if="withTranslation">See original</span>
                                                    <span v-else>See translation</span>
                                                </button>
                                            </div>
                                        </div>
                                        <h1 class="text-3xl font-bold text-gray-700">
                                            {{
                                                withTranslation
                                                    ? stickyNote.data.translations?.find((t) => t.field === 'title')
                                                          ?.content ?? stickyNote.data.title
                                                    : stickyNote.data.title
                                            }}
                                        </h1>
                                        <p class="mt-2 text-sm text-gray-500">
                                            created by
                                            {{ ' ' }}
                                            <a href="#" class="font-medium text-gray-900">{{
                                                stickyNote.data.user?.name
                                            }}</a>
                                            {{ ' ' }}
                                            in
                                            {{ ' ' }}
                                            <a href="#" class="font-medium text-gray-900">Customer Portal</a>
                                        </p>
                                    </div>
                                </div>
                                <StickyNoteMetaMobile :sticky-note="stickyNote.data" @edit="onEdit" />
                                <div class="py-3 xl:pb-0 xl:pt-6">
                                    <img
                                        :src="stickyNote.data.image_url || '/img/FD_placeholder.png'"
                                        class="mb-6 aspect-[16/9] h-52 w-full rounded bg-gray-100 object-cover sm:aspect-[2/1] lg:aspect-[3/2]"
                                        alt="" />
                                    <h2 class="sr-only">Description</h2>
                                    <div
                                        class="prose max-w-none"
                                        v-html="
                                            withTranslation
                                                ? stickyNote.data.translations?.find((t) => t.field === 'body')
                                                      ?.content ?? stickyNote.data.body
                                                : stickyNote.data.body
                                        "></div>
                                </div>
                            </div>
                        </div>
                        <section aria-labelledby="activity-title" class="mt-8 xl:mt-10">
                            <div>
                                <div class="divide-y divide-gray-200">
                                    <div class="pt-6">
                                        <div class="mt-6">
                                            <Comments
                                                :comments="stickyNote.data.comments"
                                                :toRoute="route('sticky-notes.comments.store', stickyNote.data)" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                    <StickyNoteMetaDesktop :sticky-note="stickyNote.data" @edit="onEdit" />
                </div>
            </div>
        </main>
    </AuthenticatedLayout>
</template>
