<script setup lang="ts">
import { BackendResource } from '../../../../types/backend-resource';
import { StickyNote } from '../../../../types/sticky-note';

const props = defineProps<{
    stickyNotes: BackendResource<StickyNote[]>;
    span?: number;
}>();
const emit = defineEmits<{}>();
</script>

<template>
    <div
        class="mx-auto grid max-w-2xl auto-rows-fr gap-8 lg:mx-0 lg:max-w-none"
        :class="span ? '' : 'grid-cols-1 lg:grid-cols-2'">
        <article
            v-for="note in stickyNotes.data"
            :key="note.id"
            class="relative isolate flex flex-col justify-end overflow-hidden rounded-tr-2xl bg-yellow-200 px-8 pb-8 pt-80 sm:pt-48 lg:pt-80">
            <img :src="note.image_url" alt="" class="absolute inset-0 -z-10 h-full w-full object-cover" />
            <div class="absolute inset-0 -z-10 bg-gradient-to-t from-gray-900 via-gray-900/40" />
            <div class="absolute inset-0 -z-10 rounded-tr-2xl ring-1 ring-inset ring-gray-900/10" />

            <div class="flex flex-wrap items-center gap-y-1 overflow-hidden text-sm leading-6 text-gray-300">
                <time :datetime="note.created_at_for_humans" class="mr-8">{{ note.created_at_for_humans }}</time>
                <div class="-ml-4 flex items-center gap-x-4">
                    <svg viewBox="0 0 2 2" class="-ml-0.5 h-0.5 w-0.5 flex-none fill-white/50">
                        <circle cx="1" cy="1" r="1" />
                    </svg>
                    <div class="flex gap-x-2.5">
                        <!-- <img
                                :src="post.author.imageUrl"
                                alt=""
                                class="h-6 w-6 flex-none rounded-full bg-white/10" /> -->
                        {{ note.user?.name }}
                    </div>
                </div>
            </div>
            <h3 class="mt-3 text-lg font-semibold leading-6 text-white">
                <a>
                    <span class="absolute inset-0" />
                    {{ note.title }}
                </a>
            </h3>
        </article>
    </div>
</template>
