<div
    x-data="{ open: @entangle('open') }"
    @open-shop-search.window="open = true; $nextTick(() => $refs.shopSearchInput?.focus())"
    @keydown.escape.window="if (open) { open = false; $wire.close(); }"
>
    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex flex-col bg-black/90 backdrop-blur-xl"
        role="dialog"
        aria-modal="true"
        aria-label="Rechercher une boutique"
    >
        <div class="mx-auto flex h-full w-full max-w-5xl flex-col">
            {{-- Header de recherche --}}
            <div class="flex items-center gap-3 border-b border-white/10 p-4 sm:gap-4">
                <button
                    type="button"
                    @click="open = false; $wire.close()"
                    class="rounded-full p-2 text-white transition hover:bg-white/10"
                    aria-label="Fermer la recherche"
                >
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>

                <div class="relative flex-1">
                    <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                    <input
                        x-ref="shopSearchInput"
                        type="search"
                        enterkeyhint="search"
                        wire:model.live.debounce.300ms="query"
                        placeholder="Rechercher une boutique..."
                        class="w-full rounded-2xl border border-white/20 bg-white/10 py-3 pl-12 pr-10 text-sm text-white placeholder:text-gray-400 transition focus:border-[#ed7e0f]/60 focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/40"
                        aria-label="Rechercher une boutique"
                    >
                    @if($query !== '')
                        <button
                            type="button"
                            wire:click="clearQuery"
                            class="absolute right-3 top-1/2 -translate-y-1/2 rounded-full p-1 text-gray-400 transition hover:bg-white/10 hover:text-white"
                            aria-label="Effacer"
                        >
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                        </button>
                    @endif
                </div>
            </div>

            {{-- Contenu / Résultats --}}
            <div class="no-scrollbar flex-1 overflow-y-auto">
                {{-- Loader --}}
                <div wire:loading.flex wire:target="query" class="items-center justify-center py-16">
                    <span class="h-8 w-8 animate-spin rounded-full border-2 border-[#ed7e0f] border-t-transparent"></span>
                </div>

                <div wire:loading.remove wire:target="query" class="h-full">
                    @if(trim($query) === '' || !$hasSearched)
                        <div class="flex h-full flex-col items-center justify-center p-6 text-center">
                            <svg class="mb-4 h-12 w-12 text-gray-500 sm:h-16 sm:w-16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614" />
                            </svg>
                            <h3 class="mb-2 text-lg font-semibold text-white sm:text-xl">
                                Recherchez parmi nos boutiques
                            </h3>
                            <p class="max-w-md text-xs text-gray-400 sm:text-sm">
                                Trouvez les meilleures boutiques et découvrez des produits uniques
                            </p>
                        </div>
                    @elseif(empty($shops))
                        <div class="flex flex-col items-center justify-center py-16 text-center">
                            <svg class="mb-4 h-12 w-12 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614" />
                            </svg>
                            <p class="text-sm text-gray-400">Aucune boutique trouvée</p>
                        </div>
                    @else
                        <div class="grid gap-4 p-4 pb-10">
                            @foreach($shops as $shop)
                                @php
                                    $shopId = $shop['shop_id'] ?? $shop['id'] ?? '';
                                    $shopTitle = $shop['shop_key'] ?? $shop['shop_name'] ?? 'Boutique';
                                    $shopProfile = \App\Core\Support\ProductNormalizer::validImageUrl($shop['shop_profile'] ?? null) ?? asset('images/favicon.png');
                                    $productsCount = (int) ($shop['products_count'] ?? 0);
                                @endphp
                                <a
                                    href="{{ route('client.shops.show', ['id' => $shopId]) }}"
                                    wire:navigate
                                    @click="open = false; $wire.close()"
                                    class="group flex items-center gap-4 rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur-lg transition hover:border-orange-500/40 hover:bg-white/10"
                                >
                                    <div class="h-16 w-16 shrink-0 overflow-hidden rounded-xl bg-white/10 sm:h-20 sm:w-20">
                                        <img
                                            src="{{ $shopProfile }}"
                                            alt="{{ $shopTitle }}"
                                            class="h-full w-full object-cover"
                                            loading="lazy"
                                            decoding="async"
                                        >
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <h3 class="truncate text-sm font-semibold text-white transition group-hover:text-orange-400 sm:text-base">
                                            {{ $shopTitle }}
                                        </h3>
                                        @if(!empty($shop['shop_description']))
                                            <p class="mt-1 line-clamp-2 text-xs text-gray-400 sm:text-sm">
                                                {{ $shop['shop_description'] }}
                                            </p>
                                        @endif
                                        <div class="mt-2 flex items-center gap-2">
                                            <span class="rounded-full bg-white/10 px-2.5 py-0.5 text-xs text-orange-400">
                                                {{ $productsCount }} produit{{ $productsCount > 1 ? 's' : '' }}
                                            </span>
                                        </div>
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
