<script setup lang="ts">
import AuthenticatedLayout from '../../Layouts/AuthenticatedLayout.vue';
import { StickyNote } from '../../types/sticky-note';
import { Board } from '../../types/board';
import { BackendResource } from '../../types/backend-resource';
import { ref } from 'vue';
import SlideOver from '../../Components/SlideOver.vue';
import { useForm } from '@inertiajs/vue3';
import InputLabel from '../../Components/InputLabel.vue';
import InputError from '../../Components/InputError.vue';
import RichText from '../../Components/Richtext/RichText.vue';
import ImageUpload from '../../Components/ImageUpload.vue';
import SectionHeading from '../../Layouts/SectionHeading.vue';
import News from './News/News.vue';
import StickyNotesGrid from './StickyNotes/StickyNotesGrid.vue';

import { NSelect, NButton, NInput } from 'naive-ui';

const props = defineProps<{
    board: Board;
    news: BackendResource<StickyNote[]>;
    stickyNotes: BackendResource<StickyNote[]>;
}>();

const isOpen = ref(false);

const form = useForm({
    title: '',
    type: '',
    body: '',
    image: undefined,
});

function submit() {
    form.post('/boards/' + props.board.id + '/sticky-notes', {
        onSuccess: () => {
            isOpen.value = false;
            form.reset();
        },
    });
}
</script>

<template>
    <AuthenticatedLayout>
        <SlideOver :isOpen="isOpen" @close="isOpen = false">
            <template #header-title> Create News/PostIt </template>
            <form class="flex flex-1 flex-col gap-y-6" @submit.prevent="submit()">
                <div>
                    <InputLabel for="type" value="Type" />
                    <n-select
                        v-model:value="form.type"
                        filterable
                        id="type"
                        :placeholder="'Please select a type'"
                        :options="[
                            { label: 'News', value: 'news' },
                            { label: 'Post-It', value: 'note' },
                        ]" />

                    <InputError class="mt-2" :message="form.errors.type" />
                </div>
                <div>
                    <InputLabel for="title" value="Title" />
                    <n-input v-model:value="form.title" type="text" placeholder="Basic Input" />
                    <InputError class="mt-2" :message="form.errors.title" />
                </div>
                <div>
                    <InputLabel for="image" value="Image" />
                    <ImageUpload v-model="form.image" maxPreviewHeight="h-40" />
                    <InputError class="mt-2" :message="form.errors.image" />
                </div>
                <div>
                    <InputLabel for="body" value="Content" />
                    <RichText class="mt-1 block w-full" v-model="form.body" required />
                    <InputError class="mt-2" :message="form.errors.title" />
                </div>
                <!-- <PrimaryButton class="mt-auto" type="submit" :disabled="form.processing"> Create News </PrimaryButton> -->
            </form>
            <template #footer>
                <n-button
                    @click="submit()"
                    attr-type="submit"
                    type="primary"
                    class="mt-auto"
                    :disabled="form.processing"
                    >Create News</n-button
                >
            </template>
        </SlideOver>
        <SectionHeading title="News">
            <n-button @click="isOpen = true">Create News/PostIt</n-button>
        </SectionHeading>

        <News :news="news"></News>
        <SectionHeading title="Post-Its"> </SectionHeading>

        <News :news="stickyNotes"></News>
        <div class="grid grid-cols-5 gap-x-8">
            <div class="col-span-4 flex flex-col">
                <SectionHeading title="Post-Its"> </SectionHeading>
                <StickyNotesGrid :stickyNotes="stickyNotes"></StickyNotesGrid>
            </div>
            <div class="col-span-1 flex flex-col">
                <SectionHeading title="Favorites"> </SectionHeading>
                <StickyNotesGrid :stickyNotes="stickyNotes" :span="1"></StickyNotesGrid>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
