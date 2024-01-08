<script setup lang="ts">
    import { TemporaryMedia } from '../types/temporary-media';
    import { Media } from '../types/media';
    import { computed, ref } from 'vue';
    import { uniqueId } from 'lodash';

    const props = defineProps<{
        // Existing images
        images?: Media | Media[];
        // Generated temp images
        temporaryImages?: Media | Media[];
        // Removed image ids
        removedImageIds?: number[];

        maxImages?: number;
        imageWidthClass?: string;
        imageHeightClass?: string;
    }>();
    const emit = defineEmits(['update:temporaryImages', 'update:removedImageIds']);

    // Variables
    const imageVM = ref<Media | Media[] | undefined>(props.images);

    // Computed
    const isSingleMediaMode = computed(() => !Array.isArray(imageVM.value));
    const allImages = computed(() => {
        if (!isSingleMediaMode.value) {
            return [...(imageVM.value as Media[]), ...(props.temporaryImages as Media[])];
        } else {
            return (imageVM.value as Media) ?? (props.temporaryImages as Media);
        }
    });

    const id = uniqueId('image-gallery-upload-');

    // Functions
    const createTemporaryImage = (file: File) => {
        const formData = new FormData();
        formData.append('image', file);

        window.axios.post(route('temporary-media.store'), formData).then((response) => {
            const temporaryMedia = response.data.data as TemporaryMedia;
            if (!temporaryMedia.media?.[0]) {
                return;
            }
            if (isSingleMediaMode.value) {
                emit('update:temporaryImages', temporaryMedia.media[0]);
            } else {
                emit('update:temporaryImages', [...(props.temporaryImages as Media[]), temporaryMedia.media[0]]);
            }
        });
    };

    const handleFileChange = (event: Event) => {
        const file = (event.target as HTMLInputElement).files?.[0];
        if (file) {
            createTemporaryImage(file);
        }
    };

    const removeImage = (id: number) => {
        if (isSingleMediaMode.value) {
            imageVM.value = undefined;
            emit('update:removedImageIds', [id]);
        } else {
            imageVM.value = (imageVM.value as Media[]).filter((file) => file.id !== id);
            emit('update:removedImageIds', [...(props.removedImageIds ?? []), id]);
        }
    };
</script>

<template>
    <ul class="flex flex-wrap gap-2">
        <li
            class="group relative border border-gray-300 bg-gray-50"
            :class="[imageWidthClass ?? 'w-24', imageHeightClass ?? 'h-24']"
            v-if="isSingleMediaMode && allImages">
            <span
                class="absolute inset-0 flex items-center justify-center bg-gray-200/90 opacity-0 transition-all duration-150 ease-in-out group-hover:opacity-100">
                <button
                    type="button"
                    class="icon h-6 w-6 rounded hover:bg-gray-300"
                    @click="removeImage((allImages as Media).id)">
                    <fa-icon :icon="['far', 'times']" class="text-lg text-gray-900" />
                </button>
            </span>
            <img
                :src="(allImages as Media).original_url"
                class="object-contain"
                :class="[imageWidthClass ?? 'w-24', imageHeightClass ?? 'h-24']" />
        </li>
        <template v-else>
            <li
                class="group relative border border-gray-300 bg-gray-50"
                :class="[imageWidthClass ?? 'w-24', imageHeightClass ?? 'h-24']"
                v-for="file in allImages as Media[]"
                :key="file.id">
                <span
                    class="absolute inset-0 flex items-center justify-center bg-gray-200/90 opacity-0 transition-all duration-150 ease-in-out group-hover:opacity-100">
                    <button type="button" class="icon h-6 w-6 rounded hover:bg-gray-300" @click="removeImage(file.id)">
                        <fa-icon :icon="['far', 'times']" class="text-lg text-gray-900" />
                    </button>
                </span>
                <img
                    :src="file.original_url"
                    class="object-contain"
                    :class="[imageWidthClass ?? 'w-24', imageHeightClass ?? 'h-24']" />
            </li>
        </template>
        <li
            v-if="
                (!isSingleMediaMode && (images as Media[]).length < (maxImages ?? 10)) ||
                (isSingleMediaMode && !allImages)
            ">
            <label
                :for="id"
                class="flex cursor-pointer select-none flex-col items-center justify-center rounded border border-dashed border-gray-300 bg-gray-50 transition duration-300 ease-in-out hover:border-gray-300 hover:bg-gray-100"
                :class="[imageWidthClass ?? 'w-24', imageHeightClass ?? 'h-24']">
                <div class="flex flex-col items-center">
                    <span class="text-3xl font-semibold leading-4">+</span>
                    <span class="text-sm">Upload</span>
                </div>
            </label>
            <input :id="id" accept="image/*" type="file" class="hidden" @change="handleFileChange" />
        </li>
    </ul>
</template>
