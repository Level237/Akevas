@props([
    'user' => [],
    'size' => 'md',
    'bg' => 'bg-[#ed7e0f]',
    'ring' => false,
])

@php
    $safeUser = is_array($user) ? $user : [];
    $displayName = trim((string) ($safeUser['userName'] ?? $safeUser['name'] ?? 'Client'));

    $words = preg_split('/\s+/', $displayName, -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $initials = '';
    foreach (array_slice($words, 0, 2) as $word) {
        $initials .= mb_strtoupper(mb_substr($word, 0, 1));
    }
    $initials = $initials !== '' ? $initials : 'CL';

    $rawPhoto = $safeUser['profile'] ?? $safeUser['avatar'] ?? $safeUser['photo'] ?? null;
    $photoUrl = \App\Core\Support\ProductNormalizer::validImageUrl($rawPhoto);

    $sizeClasses = match ($size) {
        'xs' => 'h-7 w-7 text-[11px]',
        'sm' => 'h-8 w-8 text-xs',
        'lg' => 'h-12 w-12 text-base',
        'xl' => 'h-14 w-14 text-lg',
        default => 'h-10 w-10 text-sm',
    };

    $ringClasses = $ring ? 'ring-2 ring-white/80' : '';
@endphp

<span {{ $attributes->merge(['class' => "relative inline-flex shrink-0 items-center justify-center overflow-hidden rounded-full font-semibold text-white select-none {$sizeClasses} {$bg} {$ringClasses}"]) }}>
    @if($photoUrl)
        <img
            src="{{ $photoUrl }}"
            alt="{{ $displayName }}"
            class="h-full w-full object-cover"
            loading="lazy"
            onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');"
        >
        <span class="hidden">{{ $initials }}</span>
    @else
        <span>{{ $initials }}</span>
    @endif
</span>
