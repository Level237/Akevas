@php
    $activeVariation = $selectedVariationIndex !== null ? ($variations[$selectedVariationIndex] ?? null) : null;
    $activeAttribute = $selectedAttributeIndex !== null ? ($attributes[$selectedAttributeIndex] ?? null) : null;
    $avg = (float) ($product['review_average'] ?? 0);
    $revCount = (int) ($product['reviewCount'] ?? 0);
    $soldCount = (int) ($product['count_seller'] ?? 0);
    $shopKey = $product['shop_key'] ?? $product['shop_name'] ?? 'Akevas';
    $shopId = $product['shop_id'] ?? '';
    $shopProfile = \App\Core\Support\ProductNormalizer::validImageUrl($product['shop_profile'] ?? null) ?? asset('images/favicon.png');
    $waPhone = preg_replace('/\D+/', '', (string) ($product['whatsapp_number'] ?? '237699000000'));
    $waText = rawurlencode('Bonjour, je suis intéressé par ' . ($product['product_name'] ?? 'ce produit') . ' sur Akevas : ' . url()->current());
    $shareUrl = rawurlencode(url()->current());
    $shareTitle = rawurlencode((string) ($product['product_name'] ?? 'Produit Akevas'));
@endphp

<div class="grid grid-cols-1 items-start gap-6 xl:gap-8 lg:grid-cols-12">
    {{-- COLONNE 1 (4 cols) : Miniatures verticales + Grande image --}}
    <div class="rounded-2xl bg-white p-5 shadow-[0_2px_14px_rgba(15,23,42,0.04)] ring-1 ring-slate-200/60 lg:sticky lg:top-28 lg:col-span-4" x-data>
        <div class="flex flex-col-reverse gap-3.5 sm:flex-row">
            @if(count($gallery) > 0)
                <div class="flex shrink-0 flex-row items-center gap-2 sm:w-16 sm:flex-col">
                    <button
                        type="button"
                        @click="$refs.thumbRail.scrollBy({ top: -120, behavior: 'smooth' })"
                        class="hidden h-7 w-7 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-500 shadow-2xs transition hover:border-[#ed7e0f] hover:text-[#ed7e0f] sm:inline-flex"
                        aria-label="Images précédentes"
                    >
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 15.75 7.5-7.5 7.5 7.5" /></svg>
                    </button>

                    <div x-ref="thumbRail" class="no-scrollbar flex max-h-[340px] flex-row gap-2.5 overflow-x-auto sm:flex-col sm:overflow-y-auto">
                        @foreach($gallery as $imgUrl)
                            <button
                                type="button"
                                wire:click="selectImage('{{ $imgUrl }}')"
                                class="h-14 w-14 shrink-0 overflow-hidden rounded-xl border-2 bg-slate-50 transition {{ $activeImage === $imgUrl ? 'border-[#ed7e0f] ring-2 ring-[#ed7e0f]/15' : 'border-slate-200/80 opacity-80 hover:opacity-100' }}"
                            >
                                <img src="{{ $imgUrl }}" alt="Miniature" class="h-full w-full object-cover" loading="lazy" decoding="async">
                            </button>
                        @endforeach
                    </div>

                    <button
                        type="button"
                        @click="$refs.thumbRail.scrollBy({ top: 120, behavior: 'smooth' })"
                        class="hidden h-7 w-7 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-500 shadow-2xs transition hover:border-[#ed7e0f] hover:text-[#ed7e0f] sm:inline-flex"
                        aria-label="Images suivantes"
                    >
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg>
                    </button>
                </div>
            @endif

            <div class="relative flex-1 overflow-hidden rounded-2xl bg-slate-50 aspect-square">
                <img
                    src="{{ $activeImage }}"
                    alt="{{ $product['product_name'] ?? 'Produit' }}"
                    class="h-full w-full object-cover"
                    decoding="async"
                >
            </div>
        </div>
    </div>

    {{-- COLONNE 2 (5 cols) : Détails, Options & Quantité (aéré et lisible) --}}
    <div class="space-y-6 rounded-2xl bg-white p-6 shadow-[0_2px_14px_rgba(15,23,42,0.04)] ring-1 ring-slate-200/60 sm:p-7 lg:col-span-5">
        {{-- Badges --}}
        <div class="flex flex-wrap items-center gap-2">
            <span class="rounded-full bg-amber-300/90 px-3 py-0.5 text-xs font-semibold text-slate-900">
                Premium
            </span>
            <span class="rounded-full px-3 py-0.5 text-xs font-semibold {{ ($stock === null || $stock > 0) ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-600' }}">
                {{ ($stock === null || $stock > 0) ? 'En stock' : 'Rupture de stock' }}
            </span>
            @if(!empty($product['isWholeSale']) || !empty($wholesaleTiers))
                <span class="rounded-full bg-[#6e0a13] px-3 py-0.5 text-xs font-semibold text-white">
                    Gros dispo
                </span>
            @endif
        </div>

        {{-- Titre, Prix, Courte description --}}
        <div class="space-y-2.5">
            <h1 class="text-2xl font-bold leading-snug tracking-tight text-slate-900">
                {{ $product['product_name'] ?? 'Produit' }}
            </h1>
            <div class="flex flex-wrap items-baseline gap-3">
                <p class="text-3xl font-bold text-[#ed7e0f]">
                    {{ number_format($unitPrice, 0, ',', ' ') }} FCFA
                </p>
                @if($unitPrice < $basePrice)
                    <span class="text-sm text-slate-400 line-through">
                        {{ number_format($basePrice, 0, ',', ' ') }} FCFA
                    </span>
                    <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">
                        Tarif gros appliqué
                    </span>
                @endif
            </div>
            @if(!empty($product['product_description']))
                <p class="line-clamp-2 text-sm leading-relaxed text-slate-600">
                    {{ $product['product_description'] }}
                </p>
            @endif
        </div>

        {{-- Options disponibles --}}
        @if(!empty($variations))
            <div class="space-y-4 border-t border-slate-100 pt-5">
                <h2 class="text-sm font-bold text-slate-900">Options disponibles</h2>

                {{-- Couleurs avec miniature + prix --}}
                <div class="flex flex-wrap gap-3">
                    @foreach($variations as $idx => $variation)
                        @php
                            $vImg = \App\Core\Support\ProductNormalizer::validImageUrl($variation['images'][0] ?? null) ?? $activeImage;
                            $vPrice = (float) ($variation['price'] ?? 0);
                            if ($vPrice <= 0 && !empty($variation['attributes'][0]['price'])) {
                                $vPrice = (float) $variation['attributes'][0]['price'];
                            }
                            if ($vPrice <= 0) {
                                $vPrice = $basePrice;
                            }
                        @endphp
                        <button
                            type="button"
                            wire:click="selectVariation({{ $idx }})"
                            class="flex items-center gap-3 rounded-xl border px-3 py-2 text-left transition {{ $selectedVariationIndex === $idx ? 'border-[#ed7e0f] bg-orange-50/40' : 'border-slate-200 bg-white hover:border-slate-300' }}"
                        >
                            <img src="{{ $vImg }}" alt="{{ $variation['color']['name'] ?? '' }}" class="h-10 w-10 rounded-lg object-cover ring-1 ring-slate-200/80">
                            <div>
                                <div class="flex items-center gap-1.5">
                                    <span class="h-3 w-3 rounded-full border border-slate-300" style="background-color: {{ $variation['color']['hex'] ?? '#e2e8f0' }};"></span>
                                    <span class="text-xs font-semibold text-slate-800">{{ $variation['color']['name'] ?? 'Couleur' }}</span>
                                </div>
                                <p class="mt-0.5 text-xs font-bold text-[#ed7e0f]">
                                    {{ number_format($vPrice, 0, ',', ' ') }} FCFA
                                </p>
                            </div>
                        </button>
                    @endforeach
                </div>

                {{-- Taille / Attribut --}}
                @if(!empty($attributes))
                    <div>
                        <p class="mb-2 text-xs font-semibold text-slate-700">{{ $attributes[0]['name'] ?? 'Taille' }}</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($attributes as $aIdx => $attr)
                                @php
                                    $outOfStock = isset($attr['quantity']) && (int) $attr['quantity'] <= 0;
                                    $attrGroup = $attr['group'] ?? null;
                                    $attrLabel = $attr['label'] ?? $attr['value'] ?? '';
                                @endphp
                                <button
                                    type="button"
                                    wire:click="selectAttribute({{ $aIdx }})"
                                    @disabled($outOfStock)
                                    class="rounded-lg border px-3.5 py-2 text-xs font-semibold transition {{ $outOfStock ? 'cursor-not-allowed border-slate-200 bg-slate-100 text-slate-400 line-through' : ($selectedAttributeIndex === $aIdx ? 'border-[#ed7e0f] bg-orange-50/50 text-[#ed7e0f]' : 'border-slate-200 bg-white text-slate-700 hover:border-slate-300') }}"
                                >
                                    @if($attrGroup)
                                        <span class="font-normal text-slate-500">({{ $attrGroup }})</span>
                                    @endif
                                    <span>{{ $attrLabel }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Récapitulatif de la variation active --}}
                @if($activeVariation)
                    <div class="rounded-xl bg-slate-50 px-4 py-3.5">
                        <div class="flex items-center gap-2 text-sm font-semibold text-slate-900">
                            <span class="h-3.5 w-3.5 rounded-full border border-slate-300" style="background-color: {{ $activeVariation['color']['hex'] ?? '#e2e8f0' }};"></span>
                            <span>
                                {{ $activeVariation['color']['name'] ?? '' }}
                                @if($activeAttribute)
                                    - {{ $activeAttribute['name'] ?? 'Taille' }} {{ $activeAttribute['label'] ?? $activeAttribute['value'] ?? '' }}
                                    @if(!empty($activeAttribute['group'])) ({{ $activeAttribute['group'] }}) @endif
                                @endif
                            </span>
                        </div>
                        <div class="mt-2 flex items-center justify-between text-xs">
                            <span class="text-slate-500">Prix et stock</span>
                            <div class="flex items-center gap-3">
                                @if($stock !== null)
                                    <span class="font-semibold text-slate-800">{{ $stock }} en stock</span>
                                @endif
                                <span class="font-bold text-[#ed7e0f]">{{ number_format($unitPrice, 0, ',', ' ') }} FCFA</span>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        @endif

        {{-- Paliers de prix de gros --}}
        @if(!empty($wholesaleTiers))
            <div class="border-t border-slate-100 pt-5">
                <p class="mb-2.5 text-xs font-semibold uppercase tracking-wider text-slate-500">Paliers Prix de Gros</p>
                <div class="grid grid-cols-2 gap-2.5 sm:grid-cols-3">
                    @foreach($wholesaleTiers as $tier)
                        @php $isActiveTier = $quantity >= $tier['min_quantity']; @endphp
                        <div class="rounded-xl border px-3 py-2 text-center transition {{ $isActiveTier ? 'border-[#ed7e0f] bg-orange-50/70' : 'border-slate-200 bg-white' }}">
                            <p class="text-[11px] text-slate-500">Dès {{ $tier['min_quantity'] }} pcs</p>
                            <p class="text-xs font-bold {{ $isActiveTier ? 'text-[#ed7e0f]' : 'text-slate-900' }}">
                                {{ number_format($tier['wholesale_price'], 0, ',', ' ') }} FCFA
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Note / Vendus / Code --}}
        <div class="flex flex-wrap items-center gap-5 border-t border-slate-100 pt-4 text-xs text-slate-500">
            <span class="inline-flex items-center gap-1">
                <span class="text-amber-400">★</span>
                <strong class="text-slate-800">{{ $avg > 0 ? number_format($avg, 1) : '0' }}</strong>
                <span>({{ $revCount }} avis)</span>
            </span>
            <span>{{ $soldCount }} vendus</span>
            <span>Code: <strong class="font-medium text-slate-700">{{ $shopKey }}</strong></span>
        </div>

        {{-- Quantité + Stock --}}
        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4">
            <div class="flex items-center gap-3">
                <span class="text-sm font-medium text-slate-700">Quantité</span>
                <div class="inline-flex items-center rounded-lg border border-slate-200 bg-white">
                    <button
                        type="button"
                        wire:click="decrement"
                        class="px-3.5 py-1.5 text-sm font-bold text-slate-600 transition hover:text-[#ed7e0f]"
                        aria-label="Diminuer la quantité"
                    >−</button>
                    <span class="min-w-9 text-center text-sm font-semibold text-slate-900">{{ $quantity }}</span>
                    <button
                        type="button"
                        wire:click="increment"
                        class="px-3.5 py-1.5 text-sm font-bold text-slate-600 transition hover:text-[#ed7e0f]"
                        aria-label="Augmenter la quantité"
                    >+</button>
                </div>
            </div>

            @if($stock !== null)
                <span class="text-xs text-slate-500">Stock disponible: {{ $stock }} unité{{ $stock > 1 ? 's' : '' }}</span>
            @endif
        </div>
    </div>

    {{-- COLONNE 3 (3 cols) : Encadré Vendeur, Prix Total, Actions & Partage --}}
    <aside class="space-y-5 rounded-2xl bg-white p-6 shadow-[0_2px_14px_rgba(15,23,42,0.04)] ring-1 ring-slate-200/60 lg:sticky lg:top-28 lg:col-span-3">
        {{-- Vendeur & garanties --}}
        <div class="space-y-2.5 text-xs">
            <div class="flex items-center justify-between gap-2 rounded-xl bg-slate-50 px-3.5 py-2.5">
                <div class="flex min-w-0 items-center gap-2">
                    <span class="shrink-0 text-slate-500">Vendu par :</span>
                    <img src="{{ $shopProfile }}" alt="{{ $shopKey }}" class="h-5 w-5 shrink-0 rounded-full object-cover ring-1 ring-slate-200">
                    <span class="truncate font-semibold text-slate-800">{{ $shopKey }}</span>
                </div>
                @if($shopId)
                    <a href="{{ route('client.shops.show', ['id' => $shopId]) }}" wire:navigate class="shrink-0 font-semibold text-[#ed7e0f] hover:underline">
                        Visiter
                    </a>
                @endif
            </div>

            <div class="flex items-center gap-2.5 rounded-xl bg-slate-50 px-3.5 py-2.5 text-slate-700">
                <svg class="h-4 w-4 shrink-0 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" /></svg>
                <span>Livraison: 1-3 jours</span>
            </div>

            <div class="flex items-center gap-2.5 rounded-xl bg-slate-50 px-3.5 py-2.5 text-slate-700">
                <svg class="h-4 w-4 shrink-0 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" /></svg>
                <span>Paiement sécurisé</span>
            </div>
        </div>

        {{-- Prix total --}}
        <div class="flex items-baseline justify-between border-t border-slate-100 pt-4">
            <span class="text-sm text-slate-600">Prix total :</span>
            <span class="text-xl font-bold text-[#ed7e0f]">
                {{ number_format($unitPrice * $quantity, 0, ',', ' ') }} FCFA
            </span>
        </div>

        {{-- Actions --}}
        <div class="space-y-2.5">
            <button
                type="button"
                wire:click="buyNow"
                wire:loading.attr="disabled"
                @disabled($stock !== null && $stock <= 0)
                class="w-full rounded-xl bg-[#ed7e0f] px-5 py-3 text-sm font-bold text-white shadow-xs transition hover:bg-[#d66a00] disabled:cursor-not-allowed disabled:opacity-50"
            >
                Acheter maintenant
            </button>

            <button
                type="button"
                wire:click="addToCart"
                wire:loading.attr="disabled"
                @disabled($stock !== null && $stock <= 0)
                class="flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-5 py-3 text-sm font-semibold text-slate-800 transition hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-50"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272" /></svg>
                <span wire:loading.remove wire:target="addToCart">Ajouter au panier</span>
                <span wire:loading wire:target="addToCart">Ajout...</span>
            </button>

            @if($feedbackMessage)
                <div class="flex items-center justify-between rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-xs font-medium text-emerald-800">
                    <span>{{ $feedbackMessage }}</span>
                    <a href="{{ route('client.cart') }}" wire:navigate class="font-bold underline">Panier →</a>
                </div>
            @endif

            @if($errorMessage)
                <div class="rounded-xl border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs font-medium text-red-700">
                    {{ $errorMessage }}
                </div>
            @endif

            <a
                href="https://wa.me/{{ $waPhone }}?text={{ $waText }}"
                target="_blank"
                rel="noopener noreferrer"
                class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#22c55e] px-5 py-3 text-sm font-bold text-white shadow-xs transition hover:bg-[#16a34a]"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" /></svg>
                Assistance produit
            </a>
            <p class="text-center text-[11px] text-slate-400">Réponse rapide garantie</p>
        </div>

        {{-- Partager --}}
        <div class="border-t border-slate-100 pt-4" x-data="{ copied: false }">
            <p class="mb-3 flex items-center gap-1.5 text-xs font-medium text-slate-600">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7.217 10.907a2.25 2.25 0 1 0 0 2.186m0-2.186c.18.324.283.696.283 1.093s-.103.77-.283 1.093m0-2.186 9.566-5.314m-9.566 7.5 9.566 5.314m0 0a2.25 2.25 0 1 0 3.935 2.186 2.25 2.25 0 0 0-3.935-2.186Zm0-12.814a2.25 2.25 0 1 0 3.933-2.185 2.25 2.25 0 0 0-3.933 2.185Z" /></svg>
                Partager cet article
            </p>
            <div class="flex items-center gap-2">
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener noreferrer" class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-xs font-bold text-blue-600 transition hover:bg-blue-100" aria-label="Facebook">f</a>
                <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}" target="_blank" rel="noopener noreferrer" class="flex h-8 w-8 items-center justify-center rounded-lg bg-sky-50 text-xs font-bold text-sky-500 transition hover:bg-sky-100" aria-label="X">𝕏</a>
                <a href="https://wa.me/?text={{ $shareTitle }}%20{{ $shareUrl }}" target="_blank" rel="noopener noreferrer" class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-xs font-bold text-emerald-600 transition hover:bg-emerald-100" aria-label="WhatsApp">WA</a>
                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener noreferrer" class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-50 text-xs font-bold text-indigo-600 transition hover:bg-indigo-100" aria-label="LinkedIn">in</a>
                <button
                    type="button"
                    @click="navigator.clipboard?.writeText(window.location.href); copied = true; setTimeout(() => copied = false, 2000)"
                    class="flex h-8 items-center justify-center rounded-lg bg-slate-100 px-2.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-200"
                    aria-label="Copier le lien"
                >
                    <span x-show="!copied">Lien</span>
                    <span x-show="copied" x-cloak class="text-emerald-600">Copié !</span>
                </button>
            </div>
        </div>
    </aside>
</div>
