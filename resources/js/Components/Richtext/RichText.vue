<script setup lang="ts">
    import { useEditor, EditorContent } from '@tiptap/vue-3';
    import StarterKit from '@tiptap/starter-kit';
    import MenuBar from './MenuBar.vue';
    import Placeholder from '@tiptap/extension-placeholder';
    import { onBeforeUnmount } from 'vue';
    import { watch } from 'vue';
    import { Image } from './Extensions/Image';
    import { Link } from '@tiptap/extension-link';

    const props = defineProps<{
        modelValue: string;
        placeholder?: string;
        withBorder?: boolean;
        draftId?: string;
        maxWidth?: string;
        maxHeight?: string;
    }>();
    const emit = defineEmits(['update:modelValue']);

    const editor = useEditor({
        content: props.modelValue,
        onUpdate: ({ editor }) => {
            emit('update:modelValue', editor.getHTML());
        },
        extensions: [
            StarterKit,
            Link.configure({
                openOnClick: false,
                validate: (href) => /^https?:\/\//.test(href),
            }),
            Image.configure({
                draftId: props.draftId ?? '',
            }),
            Placeholder.configure({ placeholder: props.placeholder ?? 'Start typing...' }),
        ],
        editorProps: {
            attributes: {
                class: `prose prose-a:text-red-600 dark:prose-invert overflow-y-auto prose-sm p-3 focus:outline-none flex-1 ${
                    props.maxWidth ?? 'max-w-none'
                } ${props.maxHeight ?? 'max-h-[50vh]'}`,
            },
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
        <MenuBar class="shrink-0 bg-gray-50 p-1" :editor="editor" :draft-id="draftId" />
        <editor-content :editor="editor" />
    </div>
</template>
