<script setup lang="ts">
import AuthenticatedLayout from '../../Layouts/AuthenticatedLayout.vue';
import { StickyNote } from '../../types/sticky-note';
import { BackendResource } from '../../types/backend-resource';
import PrimaryButton from '../../Components/PrimaryButton.vue';
import { ref } from 'vue';
import SlideOver from '../../Components/SlideOver.vue';
import { useForm } from '@inertiajs/vue3';
import InputLabel from '../../Components/InputLabel.vue';
import TextInput from '../../Components/TextInput.vue';
import InputError from '../../Components/InputError.vue';
import RichText from '../../Components/Richtext/RichText.vue';
import ImageUpload from '../../Components/ImageUpload.vue';
import ComboBox from '../../Components/ComboBox.vue';

const props = defineProps<{
    news: BackendResource<StickyNote[]>;
    stickyNotes: BackendResource<StickyNote[]>;
}>();

const isOpen = ref(false);

const form = useForm({
    title: '',
    type: '',
    body: '',
    image: null,
});
</script>

<template>
    <AuthenticatedLayout>
        <SlideOver :isOpen="isOpen" @close="isOpen = false">
            <form class="flex flex-col gap-y-6" @submit.prevent="form.post('sticky-notes')">
                <div>
                    <ComboBox
                        v-model="form.type"
                        label="Type"
                        :items="[
                            { name: 'news', id: 1 },
                            { name: 'announcement', id: 2 },
                        ]" />
                    <InputError class="mt-2" :message="form.errors.type" />
                </div>
                <div>
                    <InputLabel for="title" value="Title" />
                    <TextInput
                        id="title"
                        type="text"
                        class="mt-1 block w-full"
                        v-model="form.title"
                        required
                        autocomplete="title" />
                    <InputError class="mt-2" :message="form.errors.title" />
                </div>
                <div>
                    <InputLabel for="image" value="Image" />
                    <ImageUpload v-model="form.image" maxPreviewHeight="h-40" />
                </div>
                <div>
                    <InputLabel for="body" value="Content" />
                    <RichText class="mt-1 block w-full" v-model="form.body" required />
                    <InputError class="mt-2" :message="form.errors.title" />
                </div>
                <PrimaryButton class="mt-auto" type="submit"> Create News </PrimaryButton>
            </form>
        </SlideOver>
        <div class="mb-8 md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
                    News
                </h2>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0">
                <PrimaryButton @click="isOpen = true"> Create News </PrimaryButton>
            </div>
        </div>
        <div class="bg-white py-24 sm:py-32">
            <div class="mx-auto grid max-w-2xl grid-cols-1 gap-x-8 gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-3">
                <article
                    v-for="newsItem in news.data"
                    :key="newsItem.id"
                    class="flex flex-col items-start justify-between">
                    <div class="relative w-full">
                        <img
                            :src="newsItem.image_url"
                            alt=""
                            class="aspect-[16/9] w-full rounded-2xl bg-gray-100 object-cover sm:aspect-[2/1] lg:aspect-[3/2]" />
                        <div class="absolute inset-0 rounded-2xl ring-1 ring-inset ring-gray-900/10" />
                    </div>
                    <div class="max-w-xl">
                        <div class="mt-8 flex items-center gap-x-4 text-xs">
                            <!-- <time :datetime="newsItem.datetime" class="text-gray-500">{{ newsItem.created_at }}</time>
                            <a
                                :href="newsItem?.category?.href"
                                class="relative z-10 rounded-full bg-gray-50 px-3 py-1.5 font-medium text-gray-600 hover:bg-gray-100"
                                >{{ newsItem?.category?.title }}</a
                            > -->
                        </div>
                        <div class="group relative">
                            <h3 class="mt-3 text-lg font-semibold leading-6 text-gray-900 group-hover:text-gray-600">
                                <!-- <a :href="newsItem.href">
                                    <span class="absolute inset-0" />
                                    {{ newsItem.title }}
                                </a> -->
                            </h3>
                            <p class="mt-5 line-clamp-3 text-sm leading-6 text-gray-600">
                                {{ newsItem.body }}
                            </p>
                        </div>
                        <div class="relative mt-8 flex items-center gap-x-4">
                            <!-- <img :src="newsItem?.author?.imageUrl" alt="" class="h-10 w-10 rounded-full bg-gray-100" /> -->
                            <div class="text-sm leading-6">
                                <p class="font-semibold text-gray-900">
                                    <!-- <a :href="newsItem?.author?.href">
                                        <span class="absolute inset-0" />
                                        {{ newsItem.user?.name }}
                                    </a> -->
                                </p>
                                <!-- <p class="text-gray-600">{{ newsItem?.author?.role }}</p> -->
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
