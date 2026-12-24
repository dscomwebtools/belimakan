@props([
    'name' => '',
    'image' => null,
    'size' => 'h-10 w-10',
])

@php
    $initial = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(trim((string) $name), 0, 1));
    $hasImage = filled($image) && \Illuminate\Support\Facades\Storage::disk('public')->exists($image);
@endphp

<div {{ $attributes->class([$size, 'overflow-hidden rounded-full bg-emerald-100 text-emerald-800']) }}>
    @if ($hasImage)
        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($image) }}"
            alt="Foto profil {{ $name }}" class="h-full w-full object-cover" />
    @else
        <span role="img" aria-label="Foto profil {{ $name }}"
            class="flex h-full w-full items-center justify-center font-semibold">
            {{ $initial ?: '?' }}
        </span>
    @endif
</div>
