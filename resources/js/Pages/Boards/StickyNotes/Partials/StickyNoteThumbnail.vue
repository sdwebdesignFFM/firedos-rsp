<script setup lang="ts">
    import { Link } from '@inertiajs/vue3';
    import { StickyNote } from '../../../../types/sticky-note';

    const props = defineProps<{
        stickyNote: StickyNote;
        widthClass?: string;
        heightClass?: string;
    }>();
</script>

<template>
    <Link
        as="img"
        :href="route('sticky-notes.show', stickyNote.id)"
        class="shrink-0 cursor-pointer rounded-t border border-gray-200 object-contain"
        :class="[widthClass ?? 'w-12', heightClass ?? 'h-12']"
        :src="stickyNote.image_url ?? '/img/FD_placeholder.png'"
        alt="Post-it Image" />
</template>
