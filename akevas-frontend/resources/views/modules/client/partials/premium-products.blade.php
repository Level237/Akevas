<section class="w-full bg-gray-200 py-14 sm:py-20" x-data>
    <div class="mx-auto max-w-[1440px] px-4 sm:px-6 lg:px-8">
        <div class="mb-8 flex flex-wrap items-baseline justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ $sectionTitle ?? 'Produits Premium' }}</h2>
                <p class="mt-1 text-sm text-slate-600 sm:text-base">{{ $sectionDescription ?? 'Découvrez notre sélection de produits premium' }}</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="hidden items-center gap-2 sm:flex">
                    <button
                        type="button"
                        @click="$refs.productsTrack.scrollBy({ left: -280, behavior: 'smooth' })"
                        class="rounded-full bg-white p-2 text-slate-700 shadow-xs transition hover:bg-slate-50"
                        aria-label="Produits précédents"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" /></svg>
                    </button>
                    <button
                        type="button"
                        @click="$refs.productsTrack.scrollBy({ left: 280, behavior: 'smooth' })"
                        class="rounded-full bg-white p-2 text-slate-700 shadow-xs transition hover:bg-slate-50"
                        aria-label="Produits suivants"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                    </button>
                </div>
                <a href="{{ $viewAllUrl ?? route('client.products.index') }}" wire:navigate class="inline-flex items-center text-sm font-medium text-slate-900 hover:underline">
                    Voir tous les produits
                    <svg class="ml-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                </a>
            </div>
        </div>

        @if(empty($products))
            <div class="rounded-2xl border border-slate-200 bg-white px-6 py-12 text-center text-sm text-slate-500">
                {{ $emptyMessage ?? 'Aucun produit premium disponible pour le moment.' }}
            </div>
        @else
            <div
                x-ref="productsTrack"
                class="no-scrollbar flex snap-x snap-mandatory gap-4 overflow-x-auto pb-4 sm:gap-5"
            >
                @foreach($products as $product)
                    @php
                        $productUrl = $product['product_url'] ?? $product['id'] ?? '';
                        $productName = $product['product_name'] ?? 'Produit';
                        $productImage = $product['product_profile'] ?? asset('images/favicon.png');
                        $isWholesale = !empty($product['isWholeSale']) || !empty($product['is_wholesale']);
                        $rating = (float) ($product['review_average'] ?? 0);
                        $stock = $product['product_quantity'] ?? null;

                        // Extraction jusqu'à 4 pastilles couleur des variations (fidèle à ProductListGrid.tsx)
                        $swatches = [];
                        $variations = is_array($product['variations'] ?? null) ? $product['variations'] : [];
                        foreach ($variations as $var) {
                            $hex = $var['color']['hex'] ?? null;
                            if ($hex && !isset($swatches[$hex]) && count($swatches) < 4) {
                                $swatches[$hex] = $var['color']['name'] ?? '';
                            }
                        }

                        // Prix (simple ou min variations)
                        $displayPrice = (float) ($product['product_price'] ?? 0);
                        if ($displayPrice <= 0 && !empty($variations)) {
                            $prices = [];
                            foreach ($variations as $variation) {
                                if (!empty($variation['price']) && (float) $variation['price'] > 0) {
                                    $prices[] = (float) $variation['price'];
                                }
                                if (!empty($variation['attributes']) && is_array($variation['attributes'])) {
                                    foreach ($variation['attributes'] as $attr) {
                                        if (!empty($attr['price']) && (float) $attr['price'] > 0) {
                                            $prices[] = (float) $attr['price'];
                                        }
                                    }
                                }
                            }
                            if (!empty($prices)) {
                                $displayPrice = min($prices);
                            }
                        }
                    @endphp
                    <div class="group flex w-[220px] shrink-0 snap-start flex-col overflow-hidden rounded-2xl bg-white shadow-sm transition duration-300 hover:shadow-xl sm:w-[260px]">
                        <a href="{{ route('client.products.show', ['productUrl' => $productUrl]) }}" wire:navigate class="relative block h-[180px] overflow-hidden bg-slate-50 sm:h-[200px]">
                            <img
                                src="{{ $productImage }}"
                                alt="{{ $productName }}"
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                loading="lazy"
                                decoding="async"
                            >

                            {{-- Note en haut à gauche --}}
                            <div class="absolute left-3 top-3 flex items-center gap-1 rounded-full bg-white/95 px-2.5 py-0.5 text-xs font-semibold text-slate-800 shadow-xs">
                                <span class="text-yellow-400">★</span>
                                <span>{{ $rating > 0 ? number_format($rating, 1) : '0' }}</span>
                            </div>

                            @if($isWholesale)
                                <span class="absolute right-3 top-3 rounded-full bg-[#6e0a13] px-2.5 py-0.5 text-[10px] font-bold uppercase text-white shadow">
                                    Gros dispo
                                </span>
                            @endif

                            {{-- Pastilles couleur en bas au centre --}}
                            @if(!empty($swatches))
                                <div class="absolute bottom-3 left-1/2 flex -translate-x-1/2 items-center gap-1.5 rounded-full bg-white/95 px-2.5 py-1.5 shadow-xs">
                                    @foreach($swatches as $hex => $colorName)
                                        <span
                                            title="{{ $colorName }}"
                                            class="h-3.5 w-3.5 rounded-full border border-slate-300"
                                            style="background-color: {{ $hex }};"
                                        ></span>
                                    @endforeach
                                    @if(count($variations) > 4)
                                        <span class="text-[11px] font-medium text-slate-500">+{{ count($variations) - 4 }}</span>
                                    @endif
                                </div>
                            @endif
                        </a>

                        <div class="flex flex-1 flex-col justify-between p-4">
                            <div>
                                <a href="{{ route('client.products.show', ['productUrl' => $productUrl]) }}" class="block truncate text-sm font-semibold text-slate-900 group-hover:text-[#ed7e0f]">
                                    {{ $productName }}
                                </a>
                                <div class="mt-2 flex items-center justify-between gap-2">
                                    @if($stock !== null)
                                        <span class="hidden text-xs text-slate-500 sm:inline">Stock: {{ $stock }}</span>
                                    @endif
                                    <span class="text-base font-bold text-[#ed7e0f]">
                                        {{ $displayPrice > 0 ? number_format($displayPrice, 0, ',', ' ') . ' FCFA' : 'Voir prix' }}
                                    </span>
                                </div>
                            </div>

                            <button
                                type="button"
                                x-on:click="Livewire.dispatch('quick-add-to-cart', { product: @js($product) })"
                                class="mt-4 hidden w-full items-center justify-center gap-2 rounded-lg bg-[#ed7e0f] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#d66a00] sm:inline-flex"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272" />
                                </svg>
                                Ajouter au panier
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
