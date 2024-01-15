import { Node, mergeAttributes, RawCommands } from '@tiptap/core';

declare module '@tiptap/core' {
    interface Commands<ReturnType> {
        image: {
            setImage: (options: { src: string; alt?: string; title?: string }) => ReturnType;
        };
    }
}

export const Image: Node = Node.create({
    name: 'image',
    draggable: true,

    addOptions() {
        return {
            draftId: null,
            inline: false,
        };
    },

    inline() {
        return this.options.inline;
    },

    group() {
        return this.options.inline ? 'inline' : 'block';
    },

    addAttributes() {
        return {
            src: {
                default: null,
            },
            alt: {
                default: null,
            },
            title: {
                default: null,
            },
        };
    },

    parseHTML: () => [
        {
            tag: 'img[src]',
            getAttrs: (dom) => {
                if (typeof dom === 'string') return {};
                const element = dom as HTMLImageElement;

                const obj = {
                    src: element.getAttribute('src'),
                    title: element.getAttribute('title'),
                    alt: element.getAttribute('alt'),
                };
                return obj;
            },
        },
    ],
    renderHTML: ({ HTMLAttributes }) => ['img', mergeAttributes(HTMLAttributes)],

    addCommands(): Partial<RawCommands> {
        return {
            setImage:
                (attrs) =>
                ({ state, dispatch }) => {
                    const { selection } = state;
                    const position = selection.$head ? selection.$head.pos : selection.$to.pos;

                    const node = this.type.create(attrs);
                    const transaction = state.tr.insert(position, node);
                    return dispatch?.(transaction);
                },
        };
    },

    addProseMirrorPlugins() {
        return [];
    },
});
