<script setup lang="ts">
    import { Editor } from '@tiptap/vue-3';
    import MenuItem from './MenuItem.vue';
    import { BackendResource } from '../../types/backend-resource';
    import { TemporaryMedia } from '../../types/temporary-media';

    const emit = defineEmits<{}>();

    const props = defineProps<{
        editor?: Editor;
        draftId?: string;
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
            isActive: () => props?.editor?.isActive('bold') || false,
        },
        {
            icon: 'fa-italic',
            title: 'Italic',
            action: () => props?.editor?.chain().focus().toggleItalic().run(),
            isActive: () => props?.editor?.isActive('italic') || false,
        },
        {
            icon: 'fa-strikethrough',
            title: 'Strike',
            action: () => props?.editor?.chain().focus().toggleStrike().run(),
            isActive: () => props?.editor?.isActive('strike') || false,
        },
        {
            type: 'divider',
        },
        {
            icon: 'fa-h1',
            title: 'Heading 1',
            action: () => props?.editor?.chain().focus().toggleHeading({ level: 1 }).run(),
            isActive: () => props?.editor?.isActive('heading', { level: 1 }) || false,
        },
        {
            icon: 'fa-h2',
            title: 'Heading 2',
            action: () => props?.editor?.chain().focus().toggleHeading({ level: 2 }).run(),
            isActive: () => props?.editor?.isActive('heading', { level: 2 }) || false,
        },
        {
            type: 'divider',
        },
        {
            icon: 'fa-list-ul',
            title: 'Bullet List',
            action: () => props?.editor?.chain().focus().toggleBulletList().run(),
            isActive: () => props?.editor?.isActive('bulletList') || false,
        },
        {
            icon: 'fa-list-ol',
            title: 'Ordered List',
            action: () => props?.editor?.chain().focus().toggleOrderedList().run(),
            isActive: () => props?.editor?.isActive('orderedList') || false,
        },
        {
            type: 'divider',
        },
        {
            icon: 'fa-link',
            title: 'Link',
            action: () => {
                if (props?.editor?.isActive('link')) {
                    return props?.editor?.chain().focus().unsetLink().run();
                }
                let url = window.prompt('URL');
                if (url) {
                    if (!url.startsWith('https://') && !url.startsWith('http://')) {
                        url = `https://${url}`;
                    }
                    props?.editor?.chain().focus().toggleLink({ href: url }).run();
                }
            },
            isActive: () => props?.editor?.isActive('link') || false,
        },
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
        {
            type: 'divider',
        },
        {
            icon: 'fa-image',
            title: 'Add Image',
            action: () => {
                uploadImage();
            },
        },
    ];

    function createImageInput() {
        const input = document.createElement('input');
        input.type = 'file';
        input.accept = 'image/*';
        input.multiple = false;
        return input;
    }

    function readImageFile(file: File, callback: (imageSrc: string) => void) {
        const reader = new FileReader();

        reader.onload = (event: ProgressEvent<FileReader>) => {
            if (event.target?.result) {
                callback(event.target.result as string);
            }
        };

        reader.onerror = (error) => {
            console.error('Error reading file:', error);
        };

        reader.readAsDataURL(file);
    }

    function uploadImage() {
        const input = createImageInput();
        input.click();

        input.addEventListener(
            'change',
            () => {
                const file = input.files?.[0];
                if (!file) return;

                const formData = new FormData();
                formData.append('image', file);
                formData.append('draftId', props?.draftId ?? '');

                window.axios.post(route('temporary-media.store'), formData).then((response) => {
                    const temp = response.data.data as TemporaryMedia;
                    const media = temp.media?.[0];
                    props?.editor
                        ?.chain()
                        .focus()
                        .setImage({ src: media?.original_url ?? '' })
                        .run();
                });

                readImageFile(file, (imageSrc) => {
                    const img = new Image();
                    img.src = imageSrc;
                });

                input.remove();
            },
            { once: true }
        );
    }
</script>

<template>
    <div class="flex flex-wrap items-center space-x-1">
        <template v-for="(item, index) in items">
            <div class="ml-2 mr-3 h-5 w-px bg-gray-300" v-if="item.type === 'divider'" :key="`divider${index}`" />
            <MenuItem v-else :key="index" v-bind="item"></MenuItem>
        </template>
    </div>
</template>
