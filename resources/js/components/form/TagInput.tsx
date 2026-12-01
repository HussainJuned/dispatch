import { X } from 'lucide-react';
import { KeyboardEvent, useState } from 'react';

interface TagInputProps {
    tags: string[];
    onChange: (tags: string[]) => void;
    placeholder?: string;
    error?: string;
}

export function TagInput({ tags, onChange, placeholder, error }: TagInputProps) {
    const [inputValue, setInputValue] = useState('');

    const handleKeyDown = (e: KeyboardEvent<HTMLInputElement>) => {
        const value = inputValue.trim();

        // Add tag on Enter, Comma, or Space
        if ((e.key === 'Enter' || e.key === ',' || e.key === ' ') && value) {
            e.preventDefault();

            // Prevent duplicates
            if (!tags.includes(value)) {
                onChange([...tags, value]);
            }
            setInputValue('');
        }

        // Remove last tag on Backspace if input is empty
        if (e.key === 'Backspace' && !inputValue && tags.length > 0) {
            onChange(tags.slice(0, -1));
        }
    };

    const removeTag = (indexToRemove: number) => {
        onChange(tags.filter((_, index) => index !== indexToRemove));
    };

    const handlePaste = (e: React.ClipboardEvent) => {
        e.preventDefault();
        const pastedText = e.clipboardData.getData('text');
        const newTags = pastedText
            .split(/[,\s]+/)
            .map((tag) => tag.trim())
            .filter((tag) => tag.length > 0 && !tags.includes(tag));

        if (newTags.length > 0) {
            onChange([...tags, ...newTags]);
        }
    };

    return (
        <div>
            <div
                className={`flex flex-wrap gap-2 rounded-lg border-2 bg-white p-3 transition-all ${
                    error ? 'border-red-300' : 'border-stone-300 focus-within:border-stone-900 focus-within:ring-2 focus-within:ring-stone-900/10'
                }`}
            >
                {tags.map((tag, index) => (
                    <span
                        key={index}
                        className="inline-flex items-center gap-1.5 rounded-full bg-stone-100 px-3 py-1 text-sm font-medium text-stone-900 transition-all hover:bg-stone-800"
                    >
                        {tag}
                        <button
                            type="button"
                            onClick={() => removeTag(index)}
                            className="flex h-4 w-4 items-center justify-center rounded-full hover:bg-stone-800"
                        >
                            <X className="h-3 w-3" />
                        </button>
                    </span>
                ))}
                <input
                    type="text"
                    value={inputValue}
                    onChange={(e) => setInputValue(e.target.value)}
                    onKeyDown={handleKeyDown}
                    onPaste={handlePaste}
                    placeholder={tags.length === 0 ? placeholder : ''}
                    className="min-w-[120px] flex-1 border-none bg-transparent px-2 py-1 outline-none placeholder:text-stone-400"
                />
            </div>
            {error ? (
                <p className="mt-2 text-sm text-red-600">{error}</p>
            ) : (
                <p className="mt-2 text-xs text-stone-500">
                    Press <kbd className="rounded bg-stone-100 px-1.5 py-0.5 text-xs font-semibold">Enter</kbd>,{' '}
                    <kbd className="rounded bg-stone-100 px-1.5 py-0.5 text-xs font-semibold">Comma</kbd>, or{' '}
                    <kbd className="rounded bg-stone-100 px-1.5 py-0.5 text-xs font-semibold">Space</kbd> to add tags
                </p>
            )}
        </div>
    );
}
