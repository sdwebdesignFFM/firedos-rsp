<script setup lang="ts">
import { Editor } from '@tiptap/vue-3';
import MenuItem from './MenuItem.vue';

const emit = defineEmits<{}>();

const props = defineProps<{
    editor?: Editor;
}>();

const items = [
    {
        icon: 'fa-undo',
        title: 'Undo',
        action: () => props?.editor?.chain().focus().undo().run(),
    },
    {
        icon: 'fa-redo',
        title: 'Redo',
        action: () => props?.editor?.chain().focus().redo().run(),
    },
    {
        type: 'divider',
    },
    {
        icon: 'fa-bold',
        title: 'Bold',
        action: () => props?.editor?.chain().focus().toggleBold().run(),
        isActive: () => props?.editor?.isActive('bold'),
    },
    {
        icon: 'fa-italic',
        title: 'Italic',
        action: () => props?.editor?.chain().focus().toggleItalic().run(),
        isActive: () => props?.editor?.isActive('italic'),
    },
    {
        icon: 'fa-strikethrough',
        title: 'Strike',
        action: () => props?.editor?.chain().focus().toggleStrike().run(),
        isActive: () => props?.editor?.isActive('strike'),
    },
    {
        type: 'divider',
    },
    {
        icon: 'fa-h1',
        title: 'Heading 1',
        action: () => props?.editor?.chain().focus().toggleHeading({ level: 1 }).run(),
        isActive: () => props?.editor?.isActive('heading', { level: 1 }),
    },
    {
        icon: 'fa-h2',
        title: 'Heading 2',
        action: () => props?.editor?.chain().focus().toggleHeading({ level: 2 }).run(),
        isActive: () => props?.editor?.isActive('heading', { level: 2 }),
    },
    {
        type: 'divider',
    },
    {
        icon: 'fa-list-ul',
        title: 'Bullet List',
        action: () => props?.editor?.chain().focus().toggleBulletList().run(),
        isActive: () => props?.editor?.isActive('bulletList'),
    },
    {
        icon: 'fa-list-ol',
        title: 'Ordered List',
        action: () => props?.editor?.chain().focus().toggleOrderedList().run(),
        isActive: () => props?.editor?.isActive('orderedList'),
    },
    // {
    //     type: 'divider',
    // },
    // {
    //     icon: 'fa-image',
    //     title: 'Add Image',
    //     action: () => {
    //         const url = window.prompt('URL');
    //         if (url) {
    //             props?.editor?.chain().focus().setImage({ src: url }).run();
    //         }
    //     },
    // },
    {
        type: 'divider',
    },
    {
        icon: 'fa-broom-wide',
        title: 'Clear Format',
        action: () => props?.editor?.chain().focus().clearNodes().unsetAllMarks().run(),
    },
];
</script>

<template>
    <div class="flex flex-wrap items-center space-x-1">
        <template v-for="(item, index) in items">
            <div class="ml-2 mr-3 h-5 w-px bg-gray-300" v-if="item.type === 'divider'" :key="`divider${index}`" />
            <MenuItem v-else :key="index" v-bind="item"></MenuItem>
        </template>
    </div>
</template>
