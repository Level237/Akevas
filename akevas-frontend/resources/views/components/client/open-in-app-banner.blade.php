@props([
    'path' => '',
    'label' => 'Ouvrir dans l\'application Akevas',
])

@php
    $scheme = trim((string) config('akevas.mobile.scheme', 'akevas'));
    $cleanPath = ltrim((string) $path, '/');
    $deepLink = $cleanPath !== '' ? "{$scheme}://{$cleanPath}" : "{$scheme}://";
@endphp

<div
    x-data="{ open: true }"
    x-show="open"
    class="border-b border-orange-100 bg-orange-50/90 px-3 py-2 md:hidden"
>
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-2.5">
        <div class="flex min-w-0 items-center gap-2.5">
            <img src="{{ asset('images/favicon.png') }}" alt="Akevas" class="h-8 w-8 shrink-0 rounded-lg bg-white p-0.5 shadow-xs">
            <div class="min-w-0">
                <p class="truncate text-xs font-semibold text-gray-900">Akevas Mobile</p>
                <p class="truncate text-[11px] text-gray-600">{{ $label }}</p>
            </div>
        </div>
        <div class="flex shrink-0 items-center gap-1.5">
            <a
                href="{{ $deepLink }}"
                class="rounded-full bg-[#ed7e0f] px-3.5 py-1.5 text-xs font-semibold text-white shadow-xs transition hover:bg-[#ed7e0f]/90"
            >
                Ouvrir
            </a>
            <button
                type="button"
                @click="open = false"
                class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-full text-gray-400 hover:bg-orange-100 hover:text-gray-700"
                aria-label="Fermer"
            >
                <i class="fa-solid fa-xmark text-xs" aria-hidden="true"></i>
            </button>
        </div>
    </div>
</div>
