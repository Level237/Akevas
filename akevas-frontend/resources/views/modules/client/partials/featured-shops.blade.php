<section class="w-full bg-[#6e0a13] py-10 text-white sm:py-14" x-data>
    <div class="mx-auto max-w-[1440px] px-4 sm:px-6 lg:px-8">
        {{-- En-tête section --}}
        <div class="mb-8 flex flex-wrap items-baseline justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight sm:text-3xl">{{ $sectionTitle ?? 'Boutiques en vedette' }}</h2>
                <p class="mt-1 text-sm text-gray-200 sm:text-base">{{ $sectionDescription ?? 'Découvrez les boutiques en vedette' }}</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="hidden items-center gap-2 sm:flex">
                    <button
                        type="button"
                        @click="$refs.shopsTrack.scrollBy({ left: -324, behavior: 'smooth' })"
                        class="rounded-full bg-white/10 p-2.5 transition hover:bg-white/20"
                        aria-label="Boutiques précédentes"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" /></svg>
                    </button>
                    <button
                        type="button"
                        @click="$refs.shopsTrack.scrollBy({ left: 324, behavior: 'smooth' })"
                        class="rounded-full bg-white/10 p-2.5 transition hover:bg-white/20"
                        aria-label="Boutiques suivantes"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                    </button>
                </div>
                <a href="{{ route('client.shops.index') }}" class="inline-flex items-center text-sm text-white hover:underline">
                    Voir toutes les boutiques
                    <svg class="ml-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                </a>
            </div>
        </div>

        @if(empty($shops))
            <div class="rounded-2xl border border-white/15 bg-white/5 px-6 py-10 text-center text-sm text-white/80">
                {{ $emptyMessage ?? 'Aucune boutique en vedette disponible pour le moment.' }}
            </div>
        @else
            <div
                x-ref="shopsTrack"
                class="no-scrollbar flex snap-x snap-mandatory gap-5 overflow-x-auto pb-2"
            >
                @foreach($shops as $shop)
                    @php
                        $shopId = $shop['shop_id'] ?? $shop['id'] ?? '';
                        $shopName = $shop['shop_name'] ?? $shop['shop_key'] ?? 'Boutique';
                        $shopProfile = $shop['shop_profile'] ?? asset('images/favicon.png');
                        $firstCategory = $shop['categories'][0]['category_name'] ?? ($shop['town'] ?? '');
                        $productsCount = (int) ($shop['products_count'] ?? 0);
                        $rating = (float) ($shop['review_average'] ?? 0);
                    @endphp
                    <a
                        href="{{ route('client.shops.show', ['id' => $shopId]) }}"
                        wire:navigate
                        class="group relative h-[260px] w-[240px] shrink-0 snap-start overflow-hidden rounded-2xl bg-black shadow-lg sm:h-[350px] sm:w-[300px]"
                    >
                        {{-- Image plein cadre --}}
                        <img
                            src="{{ $shopProfile }}"
                            alt="{{ $shopName }}"
                            class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-105"
                            loading="lazy"
                            decoding="async"
                        >

                        {{-- Dégradé sombre --}}
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent"></div>

                        {{-- Badge Premium en haut à gauche (fidèle à store-card.tsx) --}}
                        <div class="absolute left-4 top-4 z-10">
                            <span class="inline-flex items-center rounded-full bg-gradient-to-r from-amber-500 to-yellow-500 px-3 py-0.5 text-xs font-semibold text-white shadow">
                                Premium
                            </span>
                        </div>

                        {{-- Contenu bas --}}
                        <div class="absolute inset-x-0 bottom-0 z-10 space-y-3 p-4 sm:p-5">
                            <div>
                                <h3 class="truncate text-base font-bold text-white sm:text-lg">
                                    {{ $shopName }}
                                </h3>
                                @if($firstCategory)
                                    <p class="truncate text-xs text-gray-300 sm:text-sm">{{ $firstCategory }}</p>
                                @endif
                            </div>

                            {{-- 2 tuiles sombres semi-transparentes (sans backdrop-blur coûteux en scroll GPU) --}}
                            <div class="hidden grid-cols-2 gap-3 sm:grid">
                                <div class="rounded-lg border border-white/10 bg-black/45 p-2.5">
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-sm text-yellow-400">★</span>
                                        <span class="text-sm font-semibold text-white">
                                            {{ $rating > 0 ? number_format($rating, 1) : 'N/A' }}
                                        </span>
                                    </div>
                                    <p class="mt-0.5 text-[11px] text-gray-300">Note moyenne</p>
                                </div>

                                <div class="rounded-lg border border-white/10 bg-black/45 p-2.5">
                                    <div class="flex items-center gap-1.5">
                                        <svg class="h-4 w-4 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                                        </svg>
                                        <span class="text-sm font-semibold text-white">{{ $productsCount }}</span>
                                    </div>
                                    <p class="mt-0.5 text-[11px] text-gray-300">Produits</p>
                                </div>
                            </div>

                            {{-- Bouton CTA --}}
                            <span class="hidden w-full items-center justify-center rounded-lg bg-[#ed7e0f] px-4 py-2.5 text-xs font-semibold text-white transition group-hover:bg-[#d66a00] sm:inline-flex">
                                Découvrir la boutique
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>
