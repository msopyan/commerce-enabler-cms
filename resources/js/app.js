
import { Editor } from '@tiptap/core';
import StarterKit from '@tiptap/starter-kit';
import Image from '@tiptap/extension-image';
import Link from '@tiptap/extension-link';
import Youtube from '@tiptap/extension-youtube';
import Placeholder from '@tiptap/extension-placeholder';

window.tiptapEditor = (wire) => ({
    editor: null,

    init() {
        this.editor = new Editor({
            element: this.$refs.editor,

            extensions: [
                StarterKit,
                Image,
                Link.configure({
                    openOnClick: false,
                }),
                Youtube.configure({
                    controls: true,
                    nocookie: true,
                }),
                Placeholder.configure({
                    placeholder: 'Start writing your article...',
                }),
            ],

            content: wire.content || '',

            onUpdate: ({ editor }) => {
                wire.set('content', editor.getHTML());
            },
        });
    },

    destroy() {
        this.editor?.destroy();
    },
});
