<script setup lang="ts">
import { NCarousel } from 'naive-ui';
import { BackendResource } from '../../../types/backend-resource';
import { StickyNote } from '../../../types/sticky-note';
const props = defineProps<{
    news: BackendResource<StickyNote[]>;
}>();
const emit = defineEmits<{}>();
</script>

<template>
    <div class="pb-4 sm:pb-6">
        <div>
            <n-carousel :slides-per-view="4" :loop="false" :space-between="32">
                <article
                    v-for="newsItem in news.data"
                    :key="newsItem.id"
                    class="flex flex-col items-start justify-between">
                    <div class="relative w-full">
                        <img
                            :src="newsItem.image_url"
                            alt=""
                            class="aspect-[16/9] h-32 w-full bg-gray-100 object-cover sm:aspect-[2/1] lg:aspect-[3/2]" />
                        <div class="absolute inset-0 ring-1 ring-inset ring-gray-900/10" />
                    </div>
                    <div class="max-w-xl">
                        <div class="mt-4 flex items-center gap-x-4 text-xs">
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
                            <h3 class="mt-3 text-lg font-semibold leading-6 text-gray-900 group-hover:text-gray-600">
                                <a class="uppercase">
                                    <span class="absolute inset-0" />
                                    {{ newsItem.title }}
                                </a>
                            </h3>
                            <p class="mt-5 line-clamp-2 text-sm leading-6 text-gray-600" v-html="newsItem.body"></p>
                        </div>
                        <div class="relative mt-8 flex items-center gap-x-4">
                            <!-- <img :src="newsItem?.author?.imageUrl" alt="" class="h-10 w-10 rounded-full bg-gray-100" /> -->
                            <div class="text-sm leading-6">
                                <p class="font-semibold text-gray-900">
                                    <a>
                                        <span class="absolute inset-0" />
                                        {{ newsItem.user?.name }}
                                    </a>
                                </p>
                                <!-- <p class="text-gray-600">{{ newsItem?.author?.role }}</p> -->
                            </div>
                        </div>
                    </div>
                </article>
            </n-carousel>
        </div>
    </div>
</template>
