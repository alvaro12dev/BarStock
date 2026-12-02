@props(['label', 'value', 'description', 'icon', 'tone' => 'blue'])

@php
    $tones = [
        'blue' => 'bg-blue-50 text-blue-900 ring-blue-100',
        'emerald' => 'bg-emerald-50 text-emerald-800 ring-emerald-100',
        'amber' => 'bg-amber-50 text-amber-800 ring-amber-100',
        'rose' => 'bg-rose-50 text-rose-800 ring-rose-100',
        'violet' => 'bg-violet-50 text-violet-800 ring-violet-100',
        'slate' => 'bg-slate-100 text-slate-700 ring-slate-200',
    ];
@endphp

<article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/50">
    <div class="flex items-start justify-between gap-4">
        <div>
            <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
            <p class="mt-3 text-3xl font-semibold tracking-tight text-slate-950">{{ $value }}</p>
        </div>
        <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl ring-1 {{ $tones[$tone] ?? $tones['blue'] }}">
            <x-icon :name="$icon" class="h-5 w-5" />
        </span>
    </div>
    <p class="mt-4 text-xs leading-5 text-slate-500">{{ $description }}</p>
</article>
