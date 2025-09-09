<script setup lang="ts">
    import { StickyNote } from '../../types/sticky-note';
    import { Board } from '../../types/board';
    import { BackendResource } from '../../types/backend-resource';
    import { ref } from 'vue';
    import { Head, Link, usePage } from '@inertiajs/vue3';
    import SectionHeading from '../../Layouts/SectionHeading.vue';
    import News from './StickyNotes/Partials/News.vue';
    import StickyNoteSlideOver from './StickyNotes/Partials/StickyNoteSlideOver.vue';
    import { useInfiniteScroll } from '@/Composables/useInfiniteScroll';

    import { NButton, NTooltip } from 'naive-ui';

    const props = defineProps<{
        board: Board;
        pinnedNews: BackendResource<StickyNote[]>;
        unpinnedNews: BackendResource<StickyNote[]>;
    }>();

    const stickyNoteSlideOverRef = ref<InstanceType<typeof StickyNoteSlideOver>>();
    const currentFilter = ref<'latest' | 'oldest' | 'likedByMe'>('latest');
    const page = usePage();

    const loadingTrigger = ref(null);
    const { items, canLoadMoreItems, resetInfiniteScroll } = useInfiniteScroll(
        route('sticky-notes.index', {
            board: props.board,
            'filter[type]': 'note',
            'filter[pinnedFirst]': 1,
            sort: '-created_at',
        }),
        loadingTrigger
    );

    function openSlideOver(type: 'news' | 'note') {
        if (stickyNoteSlideOverRef.value) {
            stickyNoteSlideOverRef.value.form.type = type;
            stickyNoteSlideOverRef.value.isOpenRef = true;
        }
    }

    function editNews(news: StickyNote) {
        if (stickyNoteSlideOverRef.value) {
            stickyNoteSlideOverRef.value.edit(news);
        }
    }

    function togglePin(stickyNote: StickyNote) {
        if (!stickyNote.is_pinned) {
            window.axios.post(route('pinned-sticky-notes.store', stickyNote.id)).then(() => {
                stickyNote.is_pinned = true;
                sortItemsByPinnedFirst();
            });
        } else {
            window.axios.delete(route('pinned-sticky-notes.destroy', stickyNote.id)).then(() => {
                stickyNote.is_pinned = false;
                sortItemsByPinnedFirst();
            });
        }
    }

    function toggleLike(stickyNote: StickyNote) {
        if (!stickyNote.likes?.some((like) => like.user_id === page.props.auth.user.data.id)) {
            window.axios
                .post(
                    route('sticky-notes.likes.store', stickyNote.id),
                    {},
                    {
                        headers: {
                            'X-No-Redirect': true,
                        },
                    }
                )
                .then((like) => {
                    stickyNote.likes?.push(like.data);
                });
        } else {
            const like = stickyNote.likes?.find((like) => like.user_id === page.props.auth.user.data.id);
            window.axios
                .delete(route('likes.destroy', like?.id), {
                    headers: {
                        'X-No-Redirect': true,
                    },
                })
                .then(() => {
                    stickyNote.likes = stickyNote.likes?.filter(
                        (like) => like.user_id !== page.props.auth.user.data.id
                    );
                });
        }
    }

    function sortItemsByPinnedFirst() {
        items.value.sort((a, b) => {
            if (a.is_pinned && !b.is_pinned) {
                return -1;
            }
            if (!a.is_pinned && b.is_pinned) {
                return 1;
            }
            return b.created_at.localeCompare(a.created_at);
        });
    }

    function filterBy(type: 'latest' | 'oldest' | 'likedByMe') {
        currentFilter.value = type;
        const query: { [key: string]: any } = {
            board: props.board,
            'filter[type]': 'note',
            'filter[pinnedFirst]': 1,
        };

        if (type === 'latest') {
            query.sort = '-created_at';
        }

        if (type === 'oldest') {
            query.sort = 'created_at';
        }

        if (type === 'likedByMe') {
            query['filter[likedByMe]'] = 1;
        }

        resetInfiniteScroll(route('sticky-notes.index', query));
    }

    function resetInfiniteScrollAfterCreatingNewStickyNote(type: 'note' | 'news') {
        if (type === 'news') {
            return;
        }
        filterBy('latest');
    }
</script>

<template>
    <Head title="Board" />
    <StickyNoteSlideOver
        ref="stickyNoteSlideOverRef"
        :boardId="board.id"
        @created="resetInfiniteScrollAfterCreatingNewStickyNote" />
    <div class="container mx-auto sm:px-6 lg:px-8 pb-6">
        <SectionHeading class="border-b border-gray-300 pb-4" title="News">
            <div class="flex items-center gap-2">
                <Link :href="route('boards.news-archive', board.id)">
                    <n-button>
                        <template #icon>
                            <fa-icon :icon="['far', 'fa-archive']" />
                        </template>
                        Archive
                    </n-button>
                </Link>
                <n-button type="primary" @click="openSlideOver('news')" v-if="$can('create news')">Create News</n-button>
            </div>
        </SectionHeading>
        <News
            :pinnedNews="pinnedNews"
            :unpinnedNews="unpinnedNews"
            @edit="editNews($event)"
            @create="openSlideOver('news')">
        </News>
        <SectionHeading class="mt-24 border-b border-gray-300 pb-4" title="Post-Its">
            <template #filter>
                <div class="flex items-center gap-x-3 border-l border-gray-400 pl-3">
                    <button
                        class="rounded border border-gray-400 px-2 py-0.5 text-xs font-semibold transition-colors duration-150 ease-in-out"
                        :class="
                            currentFilter === 'latest'
                                ? 'bg-gray-700 text-white'
                                : 'border-dashed hover:bg-gray-500 hover:text-gray-100'
                        "
                        @click="filterBy('latest')">
                        Latest
                    </button>
                    <button
                        class="rounded border border-gray-400 px-2 py-0.5 text-xs font-semibold transition-colors duration-150 ease-in-out"
                        :class="
                            currentFilter === 'oldest'
                                ? 'bg-gray-700 text-white'
                                : 'border-dashed hover:bg-gray-500 hover:text-gray-100'
                        "
                        @click="filterBy('oldest')">
                        Oldest
                    </button>
                    <button
                        class="rounded border border-gray-400 px-2 py-0.5 text-xs font-semibold transition-colors duration-150 ease-in-out"
                        :class="
                            currentFilter === 'likedByMe'
                                ? 'bg-gray-700 text-white'
                                : 'border-dashed hover:bg-gray-500 hover:text-gray-100'
                        "
                        @click="filterBy('likedByMe')">
                        <fa-icon :icon="['fas', 'fa-star']" class="text-yellow-500" />
                        My Favorites
                    </button>
                </div>
            </template>
            <n-button type="primary" @click="openSlideOver('note')" v-if="$can('create notes')"
                >Create Post-It</n-button
            >
        </SectionHeading>
        <div
            class="row-auto grid grid-flow-dense auto-rows-auto grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4">
            <div
                class="relative col-span-1 mx-auto flex h-[400px] w-full flex-col rounded shadow-sm"
                :class="stickyNote.color ?? 'bg-white'"
                v-for="stickyNote in items as StickyNote[]">
                <Link
                    as="img"
                    :href="route('sticky-notes.show', stickyNote.id)"
                    class="h-1/2 w-full shrink-0 cursor-pointer rounded-t border-b border-gray-100 object-cover"
                    :src="stickyNote.image_url ?? '/img/FD_placeholder.png'"
                    alt="Post-it Image"
                    prefetch />
                <div class="relative flex flex-1 flex-col px-4 py-5">
                    <time :datetime="stickyNote.created_at_for_humans" class="text-xs text-gray-500">{{
                        stickyNote.created_at_for_humans
                    }}</time>
                    <div class="flex items-center">
                        <Link
                            as="h2"
                            :href="route('sticky-notes.show', stickyNote.id)"
                            class="mb-2 line-clamp-2 cursor-pointer text-lg font-bold text-gray-700 hover:underline"
                            prefetch>
                            {{ stickyNote.translations?.find((t) => t.field === 'title')?.content ?? stickyNote.title }}
                        </Link>
                        <div class="absolute right-2 top-2 flex items-center rounded-tr px-2 py-1">
                            <n-tooltip>
                                <template #trigger>
                                    <button
                                        class="icon group h-6 w-6 rounded hover:bg-gray-100"
                                        @click="toggleLike(stickyNote)">
                                        <span
                                            v-if="
                                                stickyNote.likes?.some(
                                                    (like) => like.user_id === $page.props.auth.user.data.id
                                                )
                                            ">
                                            <fa-icon :icon="['fas', 'fa-star']" class="text-yellow-500" />
                                        </span>
                                        <span v-else
                                            ><fa-icon
                                                :icon="['far', 'fa-star']"
                                                class="text-yellow-500 group-hover:text-red-500"
                                        /></span>
                                    </button>
                                </template>
                                <span v-if="stickyNote.is_pinned">My Favorite</span>
                                <span v-else>Mark as favorite</span>
                            </n-tooltip>
                            <n-tooltip v-if="$can('edit news')">
                                <template #trigger>
                                    <button
                                        class="icon group h-6 w-6 rounded hover:bg-gray-100"
                                        @click="togglePin(stickyNote)">
                                        <span v-if="stickyNote.is_pinned"
                                            ><fa-icon :icon="['fas', 'fa-thumbtack']" class="text-red-500"
                                        /></span>
                                        <span v-else
                                            ><fa-icon
                                                :icon="['fas', 'fa-thumbtack']"
                                                class="text-gray-500 group-hover:text-red-500"
                                        /></span>
                                    </button>
                                </template>
                                <span v-if="stickyNote.is_pinned">Pinned</span>
                                <span v-else>Keep this post-it on top</span>
                            </n-tooltip>
                            <n-tooltip v-if="!$can('edit news') && stickyNote.is_pinned">
                                <template #trigger>
                                    <div class="icon group h-6 w-6 rounded hover:bg-gray-100">
                                        <span>
                                            <fa-icon :icon="['fas', 'fa-thumbtack']" class="text-red-500" />
                                        </span>
                                    </div>
                                </template>
                                <span>Pinned</span>
                            </n-tooltip>
                        </div>
                    </div>
                    <p
                        class="line-clamp-3 text-sm text-gray-600"
                        v-html="
                            stickyNote.translations?.find((t) => t.field === 'body')?.content ?? stickyNote.body
                        "></p>
                    <Link
                        :href="route('sticky-notes.show', stickyNote.id)"
                        class="mt-auto cursor-pointer text-red-500 hover:underline"
                        prefetch>
                        <span>Continue reading</span>
                        <fa-icon :icon="['far', 'fa-arrow-right']" class="ml-2" />
                    </Link>
                </div>
            </div>
        </div>
        <div ref="loadingTrigger"></div>
        <div class="mt-12 flex items-center justify-center" v-if="!canLoadMoreItems && items.length !== 0">
            <span class="text-gray-500 italic">No more post-its to show</span>
        </div>
    </div>
</template>
