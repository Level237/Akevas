<div
    x-data="{ open: @entangle('open') }"
    @open-category-menu.window="open = true; $wire.ensureLoaded()"
    @keydown.escape.window="if (open) { open = false; $wire.close(); }"
>
    <div
        x-show="open"
        x-cloak
        class="fixed inset-0 z-50 flex"
        role="dialog"
        aria-modal="true"
        aria-label="Menu des catégories"
    >
        {{-- Backdrop --}}
        <div
            @click="open = false; $wire.close()"
            x-show="open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-black/45"
        ></div>

        {{-- Panel --}}
        <div
            x-show="open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="-translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="-translate-x-full"
            class="relative z-10 flex h-full w-full max-w-md flex-col bg-white shadow-2xl"
        >
            {{-- Header : Menu + bouton fermer --}}
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <span class="text-lg font-bold text-slate-900">Menu</span>
                <button
                    type="button"
                    @click="open = false; $wire.close()"
                    class="rounded-lg p-1.5 text-slate-700 transition hover:bg-slate-100 hover:text-slate-900"
                    aria-label="Fermer le menu"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Onglets HOMME / FEMME / ENFANT --}}
            <div class="grid grid-cols-3 border-b border-slate-200 bg-white">
                @foreach([1 => 'HOMME', 2 => 'FEMME', 3 => 'ENFANT'] as $id => $label)
                    @php $isActive = $activeGenderId === $id; @endphp
                    <button
                        type="button"
                        wire:click="selectGender({{ $id }})"
                        class="relative py-3.5 text-center text-sm font-medium uppercase tracking-wide transition {{ $isActive ? 'border-b-2 border-[#ed7e0f] font-semibold text-[#ed7e0f]' : 'text-slate-500 hover:text-slate-800' }}"
                    >
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            {{-- Grille 2 colonnes de catégories avec skeleton immédiat --}}
            <div class="no-scrollbar flex-1 overflow-y-auto p-4 pb-20">
                {{-- Skeleton affiché pendant un appel API Livewire --}}
                <div wire:loading.grid wire:target="ensureLoaded,selectGender,openMenu" class="grid grid-cols-2 gap-3.5">
                    @for($i = 0; $i < 6; $i++)
                        <div class="aspect-square animate-pulse rounded-xl bg-slate-200"></div>
                    @endfor
                </div>

                <div wire:loading.remove wire:target="ensureLoaded,selectGender,openMenu">
                    @if(!$isLoaded)
                        {{-- Skeleton affiché dès la milliseconde 0 avant le retour d'ensureLoaded --}}
                        <div class="grid grid-cols-2 gap-3.5">
                            @for($i = 0; $i < 6; $i++)
                                <div class="aspect-square animate-pulse rounded-xl bg-slate-200"></div>
                            @endfor
                        </div>
                    @elseif(empty($categories))
                        <div class="py-12 text-center text-sm text-slate-500">
                            Aucune catégorie trouvée.
                        </div>
                    @else
                        <div class="grid grid-cols-2 gap-3.5">
                            @foreach($categories as $category)
                                @php
                                    $catUrl = $category['category_url'] ?? $category['id'] ?? '';
                                    $catName = $category['category_name'] ?? $category['name'] ?? 'Catégorie';
                                    $catImage = \App\Core\Support\ProductNormalizer::validImageUrl($category['category_profile'] ?? $category['image'] ?? null)
                                        ?? asset('images/favicon.png');
                                @endphp
                                <a
                                    href="{{ url('/c/' . $catUrl) }}"
                                    wire:navigate
                                    @click="open = false; $wire.close()"
                                    class="group relative block aspect-square overflow-hidden rounded-xl bg-slate-100"
                                >
                                    <img
                                        src="{{ $catImage }}"
                                        alt="{{ $catName }}"
                                        class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                                        loading="lazy"
                                        decoding="async"
                                    >
                                    <div class="absolute inset-0 flex items-end bg-gradient-to-t from-black/65 via-black/15 to-transparent p-3.5">
                                        <span class="text-base font-medium leading-snug text-white drop-shadow-xs">
                                            {{ $catName }}
                                        </span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
