<script setup lang="ts">
    import { Menu, MenuButton, MenuItem, MenuItems } from '@headlessui/vue';
    import { ref, onMounted } from 'vue';
    import { Link, router } from '@inertiajs/vue3';
    import { NPagination, NButton, useDialog, useMessage, NInput, NSelect } from 'naive-ui';
    import useDateFormat from '../../../Composables/useDateFormat';
    import { debounce } from 'lodash';
    import StickyNoteSlideOver from '../../Boards/StickyNotes/Partials/StickyNoteSlideOver.vue';
    import { StickyNote } from '../../../types/sticky-note';
    import StickyNoteThumbnail from '../../Boards/StickyNotes/Partials/StickyNoteThumbnail.vue';
    import { Board } from '../../../types/board';
    import { watch } from 'vue';
    import { onUpdated } from 'vue';

    const boardOptions = ref<{ value: string | number; label: string }[]>([]);
    const typeOptions = ref<{ value: string | number; label: string }[]>([
        { value: 'news', label: 'News' },
        { value: 'note', label: 'Post-it' },
    ]);
    const selectedBoardId = ref<number>();
    const selectedType = ref<string>();
    const news = ref<StickyNote[]>([]);
    const page = ref(1);
    const limit = ref(7);
    const searchString = ref('');
    const itemCount = ref(0);
    const dialog = useDialog();
    const message = useMessage();
    const stickyNoteSlideOver = ref<InstanceType<typeof StickyNoteSlideOver>>();

    onMounted(() => {
        fetchBoards();
    });

    onUpdated(() => {
        console.log('updated');
    });

    function fetchBoards() {
        window.axios.get(route('boards.index')).then((response) => {
            const boards = response.data as Board[];
            boardOptions.value = boards.map((board) => {
                return {
                    value: board.id,
                    label: board.title,
                };
            });

            selectedBoardId.value = boards[0].id;
            selectedType.value = 'news';
            fetchNews(selectedBoardId.value);
        });
    }

    function fetchNews(boardId?: number) {
        window.axios
            .get(
                route('sticky-notes.index', {
                    board: boardId ?? selectedBoardId.value,
                    limit: limit.value,
                    page: page.value,
                    filter: {
                        type: selectedType.value,
                    },
                    q: searchString.value,
                })
            )
            .then((response) => {
                news.value = response.data.data;
                itemCount.value = response.data.meta.total;
            });
    }

    watch([selectedBoardId, selectedType], () => {
        if (selectedBoardId.value && selectedType.value) {
            page.value = 1;
            searchString.value = '';
            fetchNews();
        }
    });

    function changePage(newPage: number) {
        page.value = newPage;
        fetchNews();
    }

    const search = debounce(() => {
        page.value = 1;
        fetchNews();
    }, 500);

    function changeLimit(newLimit: number) {
        limit.value = newLimit;
        page.value = 1;
        fetchNews();
    }

    function openStickyNoteSlideOver() {
        stickyNoteSlideOver.value?.open(selectedType.value as 'news' | 'note');
    }

    function editStickyNote(news: StickyNote) {
        stickyNoteSlideOver.value?.edit(news);
    }

    function deleteNews(news: StickyNote) {
        dialog.warning({
            title: 'Delete News',
            transformOrigin: 'center',
            content: `Are you sure you want to delete ${news.title}?`,
            positiveText: 'Delete',
            positiveButtonProps: { type: 'primary', size: 'medium' },
            negativeText: 'Cancel',
            negativeButtonProps: { type: 'tertiary', size: 'medium' },
            onPositiveClick: () => {
                router.delete(route('sticky-notes.destroy', news.id), {
                    preserveScroll: true,
                    onSuccess: () => {
                        page.value = 1;
                        fetchNews();
                        message.success('News deleted successfully.');
                    },
                });
            },
        });
    }
</script>

<template>
    <StickyNoteSlideOver ref="stickyNoteSlideOver" :board-id="1" @updated="fetchNews()" />
    <div class="mb-4 flex items-center justify-between">
        <div class="flex items-center gap-x-6">
            <div class="w-96">
                <n-input v-model:value="searchString" placeholder="Search..." :clearable="true" @update-value="search">
                    <template #prefix> <fa-icon :icon="['far', 'search']" /> </template>
                </n-input>
            </div>
            <div class="flex w-72 items-center gap-x-2">
                Board:
                <n-select
                    v-model:value="selectedBoardId"
                    :options="boardOptions"
                    disabled
                    placeholder="Select a board" />
            </div>
            <div class="flex w-72 items-center gap-x-2">
                Type:
                <n-select v-model:value="selectedType" :options="typeOptions" placeholder="Select a type" />
            </div>
        </div>
        <n-button type="primary" @click="openStickyNoteSlideOver">
            <span v-if="selectedType === 'news'">Create News</span>
            <span v-else>Create Post-it</span>
        </n-button>
    </div>
    <ul role="list" class="divide-y divide-gray-100 rounded bg-white shadow">
        <li v-for="article in news" :key="article.id" class="flex items-center justify-between gap-x-6 px-4 py-5">
            <div class="flex items-center gap-x-4">
                <StickyNoteThumbnail :sticky-note="article" />
                <div class="min-w-0">
                    <Link :href="route('sticky-notes.show', article)" class="flex items-start gap-x-3">
                        <p class="text-sm font-semibold leading-6 text-gray-900 hover:underline">{{ article.title }}</p>
                        <p
                            class="mt-0.5 whitespace-nowrap px-1.5 py-0.5 text-xs font-medium text-red-700"
                            v-if="article.is_pinned">
                            <fa-icon class="mr-1" :icon="['fas', 'thumbtack']" />
                            (Featured News)
                        </p>
                    </Link>
                    <div class="mt-1 flex items-center gap-x-2 text-xs leading-5 text-gray-500">
                        <p class="whitespace-nowrap">
                            Created on
                            <time :datetime="article.created_at">{{ useDateFormat(article.created_at) }}</time>
                        </p>
                    </div>
                </div>
            </div>

            <div class="flex flex-none items-center gap-x-4">
                <!-- <p class="whitespace-nowrap">
                    Used storage volume
                    <n-progress
                        type="line"
                        :percentage="(100 / 100000000) * user.used_storage_volume"
                        :show-indicator="false" />
                    <time :datetime="user.created_at"
                        >{{ useReadableFileSize(user.used_storage_volume) }} von 100MB</time
                    >
                </p> -->
                <div class="ml-6 flex items-center gap-x-3">
                    <button
                        class="hidden rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:block"
                        @click="editStickyNote(article)">
                        <fa-icon :icon="['far', 'edit']" />
                        <span class="sr-only">, {{ article.title }}</span>
                    </button>
                    <button
                        class="hidden rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:block"
                        @click="deleteNews(article)">
                        <fa-icon :icon="['far', 'trash']" />
                        <span class="sr-only">, {{ article.title }}</span>
                    </button>
                </div>
                <Menu as="div" class="relative flex-none">
                    <MenuButton class="-m-2.5 block p-2.5 text-gray-500 hover:text-gray-900">
                        <span class="sr-only">Open options</span>
                        <!-- <EllipsisVerticalIcon class="h-5 w-5" aria-hidden="true" /> -->
                    </MenuButton>
                    <transition
                        enter-active-class="transition ease-out duration-100"
                        enter-from-class="transform opacity-0 scale-95"
                        enter-to-class="transform opacity-100 scale-100"
                        leave-active-class="transition ease-in duration-75"
                        leave-from-class="transform opacity-100 scale-100"
                        leave-to-class="transform opacity-0 scale-95">
                        <MenuItems
                            class="absolute right-0 z-10 mt-2 w-32 origin-top-right rounded-md bg-white py-2 shadow-lg ring-1 ring-gray-900/5 focus:outline-none">
                            <MenuItem v-slot="{ active }">
                                <a
                                    href="#"
                                    :class="[
                                        active ? 'bg-gray-50' : '',
                                        'block px-3 py-1 text-sm leading-6 text-gray-900',
                                    ]"
                                    >Edit<span class="sr-only">, {{ article.title }}</span></a
                                >
                            </MenuItem>
                            <MenuItem v-slot="{ active }">
                                <a
                                    href="#"
                                    :class="[
                                        active ? 'bg-gray-50' : '',
                                        'block px-3 py-1 text-sm leading-6 text-gray-900',
                                    ]"
                                    >Move<span class="sr-only">, {{ article.title }}</span></a
                                >
                            </MenuItem>
                            <MenuItem v-slot="{ active }">
                                <a
                                    href="#"
                                    :class="[
                                        active ? 'bg-gray-50' : '',
                                        'block px-3 py-1 text-sm leading-6 text-gray-900',
                                    ]"
                                    >Delete<span class="sr-only">, {{ article.title }}</span></a
                                >
                            </MenuItem>
                        </MenuItems>
                    </transition>
                </Menu>
            </div>
        </li>
    </ul>
    <div class="mt-6 flex justify-center">
        <n-pagination
            v-model:page="page"
            v-model:page-size="limit"
            :item-count="itemCount"
            :page-sizes="[7, 14, 21, 28]"
            show-size-picker
            @update:page="changePage"
            @update:page-size="changeLimit" />
    </div>
</template>
