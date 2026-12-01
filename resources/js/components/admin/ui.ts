/**
 * The admin's look in one place: buttons, cards, fields. Warm greys ("stone") and ink, like the
 * paper; red only for the brand mark and for warnings.
 */
export const ui = {
    card: 'rounded-xl border border-stone-200 bg-white shadow-sm',
    cardPad: 'p-4 sm:p-5',
    label: 'mb-1 block text-sm font-semibold text-stone-800',
    hint: 'mt-1 text-xs text-stone-500',
    error: 'mt-1 text-sm text-red-700',
    input: 'w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-stone-900 shadow-xs outline-none placeholder:text-stone-400 focus:border-stone-900 focus:ring-2 focus:ring-stone-900/10',
    btnPrimary:
        'inline-flex items-center justify-center gap-2 rounded-lg bg-stone-900 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-stone-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900 disabled:opacity-60',
    btnSecondary:
        'inline-flex items-center justify-center gap-2 rounded-lg border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-800 hover:bg-stone-50 disabled:opacity-60',
    btnDanger: 'inline-flex items-center justify-center gap-2 rounded-lg bg-red-700 px-3 py-1.5 text-sm font-semibold text-white hover:bg-red-800',
    serif: "font-['Source_Serif_4',Georgia,serif]",
} as const;

/** Badge colours for an article's state. */
export const stateBadge = {
    published: 'bg-emerald-50 text-emerald-800 ring-emerald-600/20',
    scheduled: 'bg-sky-50 text-sky-800 ring-sky-600/20',
    draft: 'bg-stone-100 text-stone-700 ring-stone-500/20',
} as const;

export type ArticleState = keyof typeof stateBadge;
