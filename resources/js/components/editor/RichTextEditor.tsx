import CharacterCount from '@tiptap/extension-character-count';
import Image from '@tiptap/extension-image';
import Link from '@tiptap/extension-link';
import Placeholder from '@tiptap/extension-placeholder';
import { EditorContent, useEditor } from '@tiptap/react';
import StarterKit from '@tiptap/starter-kit';
import {
    Bold,
    Code,
    Heading1,
    Heading2,
    Image as ImageIcon,
    Italic,
    Link as LinkIcon,
    List,
    ListOrdered,
    Minus,
    Quote,
    Redo,
    Undo,
    X,
} from 'lucide-react';
import { useEffect } from 'react';

interface RichTextEditorProps {
    content: string;
    onChange: (content: string) => void;
    placeholder?: string;
    onClose?: () => void;
    isFullscreen?: boolean;
}

export function RichTextEditor({ content, onChange, placeholder, onClose, isFullscreen = false }: RichTextEditorProps) {
    const editor = useEditor({
        extensions: [
            StarterKit.configure({
                heading: {
                    levels: [1, 2, 3],
                },
                // Disable link in StarterKit since we're adding it separately with custom config
                link: false,
            }),
            Link.configure({
                openOnClick: false,
                HTMLAttributes: {
                    class: 'text-stone-900 underline hover:text-blue-800',
                },
            }),
            Image.configure({
                HTMLAttributes: {
                    class: 'max-w-full h-auto rounded-lg',
                },
            }),
            Placeholder.configure({
                placeholder: placeholder || 'Start writing your article...',
            }),
            CharacterCount,
        ],
        content: content,
        onUpdate: ({ editor }) => {
            onChange(editor.getHTML());
        },
        editorProps: {
            attributes: {
                class: 'prose prose-slate max-w-none focus:outline-none min-h-[300px] px-6 py-4',
            },
        },
    });

    useEffect(() => {
        if (editor && content !== editor.getHTML()) {
            editor.commands.setContent(content);
        }
    }, [content, editor]);

    if (!editor) {
        return null;
    }

    const addLink = () => {
        const url = window.prompt('Enter URL:');
        if (url) {
            editor.chain().focus().setLink({ href: url }).run();
        }
    };

    const addImage = () => {
        const url = window.prompt('Enter image URL:');
        if (url) {
            editor.chain().focus().setImage({ src: url }).run();
        }
    };

    const MenuButton = ({ onClick, active = false, disabled = false, children, title }: any) => (
        <button
            type="button"
            onClick={onClick}
            disabled={disabled}
            title={title}
            className={`rounded-lg p-2 transition-all ${
                active ? 'bg-stone-900 text-white' : 'text-stone-600 hover:bg-stone-100'
            } ${disabled ? 'cursor-not-allowed opacity-50' : 'cursor-pointer'}`}
        >
            {children}
        </button>
    );

    return (
        <div className={`flex flex-col rounded-xl border border-stone-200 bg-white shadow-lg ${isFullscreen ? 'fixed inset-4 z-50' : ''}`}>
            {/* Toolbar */}
            <div className="flex items-center justify-between gap-2 rounded-t-xl border-b border-stone-200 bg-stone-50 px-4 py-3">
                <div className="flex flex-wrap items-center gap-1">
                    <MenuButton onClick={() => editor.chain().focus().toggleBold().run()} active={editor.isActive('bold')} title="Bold (Ctrl+B)">
                        <Bold className="h-4 w-4" />
                    </MenuButton>
                    <MenuButton
                        onClick={() => editor.chain().focus().toggleItalic().run()}
                        active={editor.isActive('italic')}
                        title="Italic (Ctrl+I)"
                    >
                        <Italic className="h-4 w-4" />
                    </MenuButton>
                    <MenuButton onClick={() => editor.chain().focus().toggleCode().run()} active={editor.isActive('code')} title="Inline Code">
                        <Code className="h-4 w-4" />
                    </MenuButton>

                    <div className="mx-1 h-6 w-px bg-stone-300" />

                    <MenuButton
                        onClick={() => editor.chain().focus().toggleHeading({ level: 1 }).run()}
                        active={editor.isActive('heading', { level: 1 })}
                        title="Heading 1"
                    >
                        <Heading1 className="h-4 w-4" />
                    </MenuButton>
                    <MenuButton
                        onClick={() => editor.chain().focus().toggleHeading({ level: 2 }).run()}
                        active={editor.isActive('heading', { level: 2 })}
                        title="Heading 2"
                    >
                        <Heading2 className="h-4 w-4" />
                    </MenuButton>

                    <div className="mx-1 h-6 w-px bg-stone-300" />

                    <MenuButton
                        onClick={() => editor.chain().focus().toggleBulletList().run()}
                        active={editor.isActive('bulletList')}
                        title="Bullet List"
                    >
                        <List className="h-4 w-4" />
                    </MenuButton>
                    <MenuButton
                        onClick={() => editor.chain().focus().toggleOrderedList().run()}
                        active={editor.isActive('orderedList')}
                        title="Numbered List"
                    >
                        <ListOrdered className="h-4 w-4" />
                    </MenuButton>
                    <MenuButton onClick={() => editor.chain().focus().toggleBlockquote().run()} active={editor.isActive('blockquote')} title="Quote">
                        <Quote className="h-4 w-4" />
                    </MenuButton>

                    <div className="mx-1 h-6 w-px bg-stone-300" />

                    <MenuButton onClick={addLink} active={editor.isActive('link')} title="Add Link">
                        <LinkIcon className="h-4 w-4" />
                    </MenuButton>
                    <MenuButton onClick={addImage} title="Add Image">
                        <ImageIcon className="h-4 w-4" />
                    </MenuButton>

                    <div className="mx-1 h-6 w-px bg-stone-300" />

                    <MenuButton onClick={() => editor.chain().focus().setHorizontalRule().run()} title="Horizontal Line">
                        <Minus className="h-4 w-4" />
                    </MenuButton>

                    <div className="mx-1 h-6 w-px bg-stone-300" />

                    <MenuButton onClick={() => editor.chain().focus().undo().run()} disabled={!editor.can().undo()} title="Undo (Ctrl+Z)">
                        <Undo className="h-4 w-4" />
                    </MenuButton>
                    <MenuButton onClick={() => editor.chain().focus().redo().run()} disabled={!editor.can().redo()} title="Redo (Ctrl+Y)">
                        <Redo className="h-4 w-4" />
                    </MenuButton>
                </div>

                <div className="flex items-center gap-3">
                    <div className="flex items-center gap-4 text-xs text-stone-600">
                        <span className="flex items-center gap-1">
                            <span className="font-medium">{editor.storage.characterCount.words()}</span>
                            <span className="text-stone-500">words</span>
                        </span>
                        <span className="text-stone-300">•</span>
                        <span className="flex items-center gap-1">
                            <span className="font-medium">{editor.storage.characterCount.characters()}</span>
                            <span className="text-stone-500">chars</span>
                        </span>
                    </div>
                    {isFullscreen && onClose && (
                        <button
                            type="button"
                            onClick={onClose}
                            className="rounded-lg p-2 text-stone-600 transition-colors hover:bg-stone-200"
                            title="Close Fullscreen"
                        >
                            <X className="h-5 w-5" />
                        </button>
                    )}
                </div>
            </div>

            {/* Editor Content */}
            <div className={`overflow-y-auto ${isFullscreen ? 'flex-1' : 'max-h-[500px]'}`}>
                <EditorContent editor={editor} />
            </div>
        </div>
    );
}
