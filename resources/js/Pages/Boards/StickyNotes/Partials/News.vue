<script setup lang="ts">
    import { Link } from '@inertiajs/vue3';
    import { BackendResource } from '../../../../types/backend-resource';
    import { StickyNote } from '../../../../types/sticky-note';
    import { NTag, NDropdown, NEmpty, NButton } from 'naive-ui';
    const props = defineProps<{
        pinnedNews: BackendResource<StickyNote[]>;
        unpinnedNews: BackendResource<StickyNote[]>;
    }>();

    const emit = defineEmits(['edit', 'create']);

    function handleSelect(news: StickyNote) {
        emit('edit', news);
    }
</script>

<template>
    <div class="pb-4 sm:pb-6">
        <div
            class="grid grid-flow-dense grid-cols-1 justify-center gap-y-8 xl:grid-cols-12 xl:gap-x-8"
            v-if="pinnedNews.data.length !== 0 || unpinnedNews.data.length !== 0">
            <div class="col-span-1 flex flex-col flex-wrap gap-8 md:flex-row xl:col-span-8">
                <!-- Featured News -->
                <article
                    v-for="newsItem in pinnedNews.data"
                    :key="newsItem.id"
                    class="group flex flex-col items-start"
                    :class="pinnedNews.data.length === 1 ? 'w-1/2' : 'flex-1'">
                    <Link
                        as="div"
                        :href="route('sticky-notes.show', newsItem.id)"
                        class="relative w-full cursor-pointer"
                        prefetch>
                        <img
                            :src="newsItem.image_url || '/img/FD_placeholder.png'"
                            alt=""
                            class="aspect-[16/9] h-52 w-full rounded bg-gray-100 object-cover sm:aspect-[2/1] lg:aspect-[3/2]" />
                        <div class="absolute inset-0 ring-1 ring-inset ring-gray-900/10" />
                    </Link>
                    <div class="flex h-52 w-full max-w-xl flex-1 flex-col">
                        <div class="mt-4 flex items-center gap-x-4 text-xs">
                            <span class="text-xs text-gray-500 uppercase">Featured</span>
                            <div class="ml-auto flex items-center gap-x-2 text-sm">
                                <n-dropdown
                                    trigger="click"
                                    :show-arrow="true"
                                    :options="[{ label: 'Edit', key: newsItem.id }]"
                                    @select="handleSelect(newsItem)"
                                    v-if="$can('edit news')">
                                    <button class="icon h-6 w-6 rounded hover:bg-gray-200">
                                        <fa-icon :icon="['far', 'fa-ellipsis']" />
                                    </button>
                                </n-dropdown>
                            </div>
                            <!-- <a
                                        :href="newsItem?.category?.href"
                                        class="relative z-10 rounded-full bg-gray-50 px-3 py-1.5 font-medium text-gray-600 hover:bg-gray-100"
                                        >{{ newsItem?.category?.title }}</a
                                    > -->
                        </div>
                        <div class="group relative">
                            <Link
                                as="h3"
                                :href="route('sticky-notes.show', newsItem.id)"
                                class="line-clamp-2 cursor-pointer text-2xl font-bold leading-8 text-gray-700 hover:underline group-hover:text-gray-600"
                                prefetch>
                                <a class="">
                                    {{
                                        newsItem.translations?.find((t) => t.field === 'title')?.content ??
                                        newsItem.title
                                    }}
                                </a>
                            </Link>
                            <p
                                class="mt-2 line-clamp-3 text-sm leading-6 text-gray-600"
                                v-html="
                                    newsItem.translations?.find((t) => t.field === 'body')?.content ?? newsItem.body
                                "></p>
                        </div>
                        <div class="relative mt-auto flex items-center gap-x-4">
                            <!-- <img :src="newsItem?.author?.imageUrl" alt="" class="h-10 w-10 rounded-full bg-gray-100" /> -->
                            <div class="text-sm leading-6">
                                <Link
                                    as="a"
                                    :href="route('sticky-notes.show', newsItem.id)"
                                    class="cursor-pointer text-red-500 hover:underline"
                                    prefetch>
                                    <span>Continue reading</span>
                                    <fa-icon :icon="['far', 'fa-arrow-right']" class="ml-2" />
                                </Link>
                                <!-- <p class="text-gray-600">{{ newsItem?.author?.role }}</p> -->
                            </div>
                        </div>
                    </div>
                </article>
            </div>
            <!-- UnFeatured News -->
            <div
                class="col-span-4 flex flex-col gap-y-8"
                :class="unpinnedNews.data.length === 3 ? 'justify-between' : 'justify-start'">
                <article v-for="newsItem in unpinnedNews.data">
                    <div class="xl:max-w-xl">
                        <div class="flex items-center gap-x-4 text-xs">
                            <time :datetime="newsItem.created_at_for_humans" class="text-gray-500">{{
                                newsItem.created_at_for_humans
                            }}</time>
                            <!-- <a
                                    :href="newsItem?.category?.href"
                                    class="relative z-10 rounded-full bg-gray-50 px-3 py-1.5 font-medium text-gray-600 hover:bg-gray-100"
                                    >{{ newsItem?.category?.title }}</a
                                > -->
                        </div>
                        <div class="group relative">
                            <Link
                                as="h3"
                                :href="route('sticky-notes.show', newsItem.id)"
                                class="mt-1 cursor-pointer text-xl font-bold leading-6 text-gray-900 hover:underline group-hover:text-gray-600"
                                prefetch>
                                <a class="">
                                    {{
                                        newsItem.translations?.find((t) => t.field === 'title')?.content ??
                                        newsItem.title
                                    }}
                                </a>
                            </Link>
                            <p
                                class="mt-3 line-clamp-2 text-sm leading-6 text-gray-600"
                                v-html="
                                    newsItem.translations?.find((t) => t.field === 'body')?.content ?? newsItem.body
                                "></p>
                        </div>
                        <div class="relative mt-2 flex items-center gap-x-4">
                            <!-- <img :src="newsItem?.author?.imageUrl" alt="" class="h-10 w-10 rounded-full bg-gray-100" /> -->
                            <div class="text-sm leading-6">
                                <Link
                                    as="a"
                                    :href="route('sticky-notes.show', newsItem.id)"
                                    class="cursor-pointer text-red-500 hover:underline"
                                    prefetch>
                                    <span>Continue reading</span>
                                    <fa-icon :icon="['far', 'fa-arrow-right']" class="ml-2" />
                                </Link>
                                <!-- <p class="text-gray-600">{{ newsItem?.author?.role }}</p> -->
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        </div>
        <n-empty
            class="rounded bg-white py-16 shadow-sm"
            size="large"
            :show-description="false"
            v-if="pinnedNews.data.length === 0 && unpinnedNews.data.length === 0">
            <template #icon>
                <fa-icon :icon="['fal', 'fa-newspaper']" class="text-gray-500" />
            </template>
            <template #extra>
                <div class="flex flex-col">
                    <span class="mb-2 text-gray-500">No news yet</span>
                    <n-button size="small" @click="$emit('create')" v-if="$can('create news')">
                        Create Something New
                    </n-button>
                </div>
            </template>
        </n-empty>
    </div>
</template>
