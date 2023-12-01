<script setup lang="ts">
    import { useEditor, EditorContent } from '@tiptap/vue-3';
    import StarterKit from '@tiptap/starter-kit';
    import MenuBar from './MenuBar.vue';
    import Placeholder from '@tiptap/extension-placeholder';
    import { onBeforeUnmount } from 'vue';
    import { watch } from 'vue';

    const props = defineProps<{
        modelValue: string;
        placeholder?: string;
        withBorder?: boolean;
        maxWidth?: string;
        maxHeight?: string;
    }>();
    const emit = defineEmits(['update:modelValue']);

    // const pendingImages = ref<File[]>([]);

    const editor = useEditor({
        content: props.modelValue,
        onUpdate: ({ editor }) => {
            emit('update:modelValue', editor.getHTML());
        },
        extensions: [
            StarterKit,
            // Image.configure({
            //     inline: true,
            // }),
            Placeholder.configure({ placeholder: props.placeholder ?? 'Start typing...' }),
        ],
        editorProps: {
            attributes: {
                class: `prose dark:prose-invert overflow-y-auto prose-sm p-3 focus:outline-none flex-1 ${
                    props.maxWidth ?? 'max-w-none'
                } ${props.maxHeight ?? 'max-h-[50vh]'}`,
            },
            // handleDrop: (view, event, slice, moved) => {
            //     if (!moved && event.dataTransfer && event.dataTransfer.files && event.dataTransfer.files[0]) {
            //         const file = event.dataTransfer.files[0]; // the dropped file
            //         const filesizeMB = file.size / 1024 / 1024;
            //         const validFileTypes = ['image/jpeg', 'image/png'];

            //         if (!validFileTypes.includes(file.type) || filesizeMB > 10) {
            //             window.alert('Images need to be in jpg or png format and less than 10mb in size.');
            //             return true;
            //         }

            //         const img = new window.Image();
            //         const objectUrl = URL.createObjectURL(file);
            //         img.src = objectUrl;

            //         img.onload = function () {
            //             const imageElement = this as HTMLImageElement;
            //             if (imageElement.width > 5000 || imageElement.height > 5000) {
            //                 window.alert('Your images need to be less than 5000 pixels in height and width.'); // display alert
            //                 URL.revokeObjectURL(objectUrl); // Clean up object URL
            //                 return;
            //             }

            //             // Store the file in local state so it can be uploaded later
            //             pendingImages.value.push(file);

            //             // Insert image preview into the editor's content
            //             editor.value?.chain().focus().setImage({ src: objectUrl }).run();
            //         };
            //         return true;
            //     }
            //     return false;
            // },
        },
    });

    watch(
        () => props.modelValue,
        (value) => {
            const isSame = editor.value?.getHTML() === value;
            if (isSame) {
                return;
            }

            editor.value?.commands.setContent(value, false);
        }
    );

    onBeforeUnmount(() => {
        editor.value?.destroy();
    });
</script>

<template>
    <div
        id="editor"
        class="flex min-h-[12rem] flex-col rounded-md"
        :class="withBorder ? 'border-2 border-gray-200' : ''"
        v-if="editor">
        <MenuBar class="shrink-0 bg-gray-50 p-1" :editor="editor" />
        <editor-content :editor="editor" />
    </div>
</template>
