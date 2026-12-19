<div
    x-data="{ open: @entangle('open') }"
    @open-mobile-search.window="open = true; $nextTick(() => $refs.mobileSearchInput?.focus()); $wire.openModal()"
    @keydown.escape.window="if (open) { open = false; $wire.close(); }"
>
    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-4"
        class="fixed inset-x-0 top-0 bottom-[58px] z-50 flex flex-col bg-white md:hidden"
        role="dialog"
        aria-modal="true"
        aria-label="Rechercher un produit"
    >
            {{-- En-tête de recherche : × à gauche + champ gris arrondi --}}
            <div class="flex items-center gap-3 border-b border-slate-200 px-4 py-3.5">
                <button
                    type="button"
                    @click="open = false; $wire.close()"
                    class="shrink-0 p-1 text-slate-900 transition hover:text-[#ed7e0f]"
                    aria-label="Fermer la recherche"
                >
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>

                <div class="relative flex-1">
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                    <input
                        x-ref="mobileSearchInput"
                        type="search"
                        enterkeyhint="search"
                        wire:model.live.debounce.350ms="query"
                        placeholder="Rechercher un produit..."
                        class="w-full rounded-xl bg-slate-100 py-2.5 pl-11 pr-9 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/30"
                        aria-label="Rechercher un produit"
                    >
                    @if($query !== '')
                        <button
                            type="button"
                            wire:click="clearQuery"
                            class="absolute right-2.5 top-1/2 -translate-y-1/2 rounded-full p-1 text-slate-400 hover:text-slate-700"
                            aria-label="Effacer"
                        >
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                        </button>
                    @endif
                </div>
            </div>

            {{-- Contenu défilable --}}
            <div class="no-scrollbar flex-1 overflow-y-auto px-4 py-5">
                {{-- Skeleton pendant le chargement --}}
                <div wire:loading.block wire:target="query,selectRecent" class="space-y-6">
                    <div>
                        <div class="mb-3 h-4 w-20 animate-pulse rounded bg-slate-200"></div>
                        <div class="space-y-3">
                            @for($i = 0; $i < 2; $i++)
                                <div class="flex items-center gap-3.5 rounded-xl bg-slate-50 p-3">
                                    <div class="h-14 w-14 shrink-0 animate-pulse rounded-lg bg-slate-200"></div>
                                    <div class="flex-1 space-y-2">
                                        <div class="h-3.5 w-1/3 animate-pulse rounded bg-slate-200"></div>
                                        <div class="h-3 w-2/3 animate-pulse rounded bg-slate-200"></div>
                                    </div>
                                </div>
                            @endfor
                        </div>
                    </div>

                    <div>
                        <div class="mb-3 h-4 w-20 animate-pulse rounded bg-slate-200"></div>
                        <div class="grid grid-cols-2 gap-3">
                            @for($i = 0; $i < 4; $i++)
                                <div class="rounded-xl bg-slate-50 p-2.5">
                                    <div class="mb-2 aspect-square animate-pulse rounded-lg bg-slate-200"></div>
                                    <div class="h-3 w-3/4 animate-pulse rounded bg-slate-200"></div>
                                    <div class="mt-1.5 h-3 w-1/2 animate-pulse rounded bg-slate-200"></div>
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>

                <div wire:loading.remove wire:target="query,selectRecent">
                    @if(trim($query) === '' || !$hasSearched)
                        {{-- Recherches récentes --}}
                        <div>
                            <h3 class="mb-3 flex items-center gap-2 text-sm font-medium text-slate-500">
                                <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                                Recherches récentes
                            </h3>

                            @if(!empty($recentSearches))
                                <div class="space-y-1">
                                    @foreach($recentSearches as $term)
                                        <button
                                            type="button"
                                            wire:click="selectRecent({{ \Illuminate\Support\Js::from($term) }})"
                                            class="flex w-full items-center gap-3 rounded-lg px-2 py-2.5 text-left text-sm text-slate-700 transition hover:bg-slate-50"
                                        >
                                            <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                            </svg>
                                            <span class="truncate">{{ $term }}</span>
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @elseif(empty($shops) && empty($products))
                        <div class="py-12 text-center text-sm text-slate-500">
                            Aucun résultat trouvé
                        </div>
                    @else
                        <div class="space-y-7 pb-6">
                            {{-- Boutiques --}}
                            @if(!empty($shops))
                                <div>
                                    <h3 class="mb-3 text-sm font-medium text-slate-500">Boutiques</h3>
                                    <div class="space-y-3">
                                        @foreach($shops as $shop)
                                            @php
                                                $shopId = $shop['shop_id'] ?? $shop['id'] ?? '';
                                                $shopImg = \App\Core\Support\ProductNormalizer::validImageUrl($shop['shop_profile'] ?? null) ?? asset('images/favicon.png');
                                            @endphp
                                            <a
                                                href="{{ route('client.shops.show', ['id' => $shopId]) }}"
                                                wire:navigate
                                                @click="open = false; $wire.close()"
                                                class="flex items-center gap-3.5 rounded-xl bg-slate-50 p-3 transition hover:bg-slate-100"
                                            >
                                                <img
                                                    src="{{ $shopImg }}"
                                                    alt="{{ $shop['shop_name'] ?? 'Boutique' }}"
                                                    class="h-14 w-14 shrink-0 rounded-lg object-cover"
                                                    loading="lazy"
                                                    decoding="async"
                                                >
                                                <div class="min-w-0 flex-1">
                                                    <h4 class="truncate text-sm font-semibold text-slate-900">{{ $shop['shop_name'] ?? '' }}</h4>
                                                    @if(!empty($shop['shop_description']))
                                                        <p class="mt-0.5 line-clamp-2 text-xs text-slate-500">{{ $shop['shop_description'] }}</p>
                                                    @endif
                                                </div>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            {{-- Produits --}}
                            @if(!empty($products))
                                <div>
                                    <h3 class="mb-3 text-sm font-medium text-slate-500">Produits</h3>
                                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                                        @foreach($products as $product)
                                            @php
                                                $productUrl = $product['product_url'] ?? $product['id'] ?? '';
                                                $productImg = $product['product_profile'] ?? asset('images/favicon.png');
                                                $productPrice = (float) ($product['product_price'] ?? 0);

                                                $swatches = [];
                                                foreach ((array) ($product['variations'] ?? []) as $var) {
                                                    $hex = $var['color']['hex'] ?? null;
                                                    if ($hex && !isset($swatches[$hex]) && count($swatches) < 4) {
                                                        $swatches[$hex] = $var['color']['name'] ?? '';
                                                    }
                                                }
                                            @endphp
                                            <a
                                                href="{{ route('client.products.show', ['productUrl' => $productUrl]) }}"
                                                wire:navigate
                                                @click="open = false; $wire.close()"
                                                class="group overflow-hidden rounded-xl border border-slate-100 bg-white shadow-[0_1px_2px_rgba(15,23,42,0.04)]"
                                            >
                                                <div class="relative aspect-square overflow-hidden bg-slate-50">
                                                    <img
                                                        src="{{ $productImg }}"
                                                        alt="{{ $product['product_name'] ?? 'Produit' }}"
                                                        class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                                                        loading="lazy"
                                                        decoding="async"
                                                    >
                                                    @if(!empty($swatches))
                                                        <div class="absolute bottom-2 left-1/2 flex -translate-x-1/2 items-center gap-1.5 rounded-full bg-white/95 px-2 py-1 shadow-xs">
                                                            @foreach($swatches as $hex => $colorName)
                                                                <span
                                                                    title="{{ $colorName }}"
                                                                    class="h-3 w-3 rounded-full border border-slate-200"
                                                                    style="background-color: {{ $hex }}"
                                                                ></span>
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="p-2.5">
                                                    <h4 class="line-clamp-1 text-xs font-medium text-slate-900">
                                                        {{ $product['product_name'] ?? '' }}
                                                    </h4>
                                                    <p class="mt-1 text-xs font-semibold text-[#ed7e0f]">
                                                        {{ number_format($productPrice, 0, ',', ' ') }} FCFA
                                                    </p>
                                                </div>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
    </div>
</div>
