@props([
    'title',
    'value',
    'description' => null,
])

<article class="rounded-3xl border border-neutral-200/80 bg-white p-5 shadow-sm shadow-neutral-900/5 sm:p-6">
    <p class="text-xs font-bold uppercase tracking-[0.16em] text-neutral-500">{{ $title }}</p>
    <p class="mt-3 text-4xl font-bold tracking-tight text-red-900 sm:text-5xl">{{ $value }}</p>

    @if ($description)
        <p class="mt-1 text-xs text-neutral-500">{{ $description }}</p>
    @endif
</article>
