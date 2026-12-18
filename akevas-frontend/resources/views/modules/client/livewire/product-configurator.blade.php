<div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
    {{-- Colonne Gauche : Galerie Photos --}}
    <div class="lg:col-span-6">
        <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
            <div class="relative aspect-square bg-slate-50">
                <img
                    src="{{ $activeImage }}"
                    alt="{{ $product['product_name'] ?? 'Produit' }}"
                    class="h-full w-full object-cover"
                >
                @if(!empty($product['isWholeSale']) || !empty($wholesaleTiers))
                    <span class="absolute left-4 top-4 rounded-full bg-[#6e0a13] px-3 py-1 text-xs font-bold uppercase tracking-wide text-white shadow">
                        Vente en gros disponible
                    </span>
                @endif
            </div>
        </div>

        @if(count($gallery) > 1)
            <div class="no-scrollbar mt-4 flex gap-3 overflow-x-auto pb-1">
                @foreach($gallery as $imgUrl)
                    <button
                        type="button"
                        wire:click="selectImage('{{ $imgUrl }}')"
                        class="h-20 w-20 shrink-0 overflow-hidden rounded-xl border-2 bg-white transition {{ $activeImage === $imgUrl ? 'border-[#ed7e0f] ring-2 ring-[#ed7e0f]/20' : 'border-slate-200 hover:border-slate-300' }}"
                    >
                        <img src="{{ $imgUrl }}" alt="Miniature" class="h-full w-full object-cover" loading="lazy">
                    </button>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Colonne Droite : Configuration & Achat --}}
    <div class="flex flex-col justify-between lg:col-span-6">
        <div class="space-y-6 rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8">
            {{-- En-tête Produit --}}
            <div>
                <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
                    @if(!empty($product['shop_name']))
                        <a
                            href="{{ url('/shop/' . ($product['shop_id'] ?? '')) }}"
                            class="inline-flex items-center gap-2 font-semibold text-slate-700 transition hover:text-[#ed7e0f]"
                        >
                            @if(!empty($product['shop_profile']))
                                <img src="{{ $product['shop_profile'] }}" alt="{{ $product['shop_name'] }}" class="h-6 w-6 rounded-full object-cover ring-1 ring-slate-200">
                            @endif
                            <span>{{ $product['shop_name'] }}</span>
                        </a>
                    @endif

                    @if(!empty($product['residence']))
                        <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2.5 py-0.5 font-medium text-slate-600">
                            📍 {{ $product['residence'] }}
                        </span>
                    @endif
                </div>

                <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                    {{ $product['product_name'] ?? 'Produit' }}
                </h1>

                {{-- Note & avis --}}
                <div class="mt-2 flex items-center gap-3 text-sm">
                    @php
                        $avg = (float) ($product['review_average'] ?? 0);
                        $revCount = (int) ($product['reviewCount'] ?? 0);
                    @endphp
                    <span class="font-semibold text-amber-500">
                        ★ {{ $avg > 0 ? number_format($avg, 1) : 'Nouveau' }}
                    </span>
                    <span class="text-slate-400">•</span>
                    <span class="text-slate-600">{{ $revCount }} avis</span>
                    @if($stock !== null)
                        <span class="text-slate-400">•</span>
                        <span class="font-medium {{ $stock > 0 ? 'text-emerald-600' : 'text-red-600' }}">
                            {{ $stock > 0 ? "{$stock} en stock" : 'Rupture de stock' }}
                        </span>
                    @endif
                </div>
            </div>

            {{-- Prix dynamique --}}
            <div class="rounded-2xl bg-slate-50 p-4">
                <div class="flex flex-wrap items-baseline gap-3">
                    <span class="text-3xl font-bold text-[#ed7e0f]">
                        {{ number_format($unitPrice, 0, ',', ' ') }} FCFA
                    </span>
                    @if($unitPrice < $basePrice)
                        <span class="text-sm font-medium text-slate-400 line-through">
                            {{ number_format($basePrice, 0, ',', ' ') }} FCFA
                        </span>
                        <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-bold text-emerald-700">
                            Tarif gros appliqué
                        </span>
                    @endif
                </div>
                <p class="mt-1 text-xs text-slate-500">
                    Total pour {{ $quantity }} article{{ $quantity > 1 ? 's' : '' }} :
                    <span class="font-semibold text-slate-900">{{ number_format($unitPrice * $quantity, 0, ',', ' ') }} FCFA</span>
                </p>
            </div>

            {{-- Paliers de prix de gros --}}
            @if(!empty($wholesaleTiers))
                <div>
                    <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-slate-500">Paliers Prix de Gros</p>
                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-3">
                        @foreach($wholesaleTiers as $tier)
                            @php $isActiveTier = $quantity >= $tier['min_quantity']; @endphp
                            <div class="rounded-xl border px-3 py-2 text-center transition {{ $isActiveTier ? 'border-[#ed7e0f] bg-orange-50' : 'border-slate-200 bg-white' }}">
                                <p class="text-[11px] font-medium text-slate-500">Dès {{ $tier['min_quantity'] }} pcs</p>
                                <p class="text-sm font-bold {{ $isActiveTier ? 'text-[#ed7e0f]' : 'text-slate-900' }}">
                                    {{ number_format($tier['wholesale_price'], 0, ',', ' ') }} FCFA
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Sélecteur de couleurs --}}
            @if(!empty($variations))
                <div>
                    <p class="mb-2.5 text-sm font-semibold text-slate-800">
                        Couleur :
                        <span class="font-normal text-slate-600">
                            {{ $variations[$selectedVariationIndex]['color']['name'] ?? '' }}
                        </span>
                    </p>
                    <div class="flex flex-wrap gap-2.5">
                        @foreach($variations as $idx => $variation)
                            <button
                                type="button"
                                wire:click="selectVariation({{ $idx }})"
                                class="inline-flex items-center gap-2 rounded-full border px-3.5 py-1.5 text-xs font-medium transition {{ $selectedVariationIndex === $idx ? 'border-[#ed7e0f] bg-orange-50 text-[#ed7e0f] ring-2 ring-[#ed7e0f]/20' : 'border-slate-200 bg-white text-slate-700 hover:border-slate-300' }}"
                            >
                                <span
                                    class="h-4 w-4 rounded-full border border-black/15"
                                    style="background-color: {{ $variation['color']['hex'] ?? '#cbd5e1' }};"
                                ></span>
                                <span>{{ $variation['color']['name'] ?? 'Couleur' }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Sélecteur d'attributs (Tailles / Pointures) --}}
            @if(!empty($attributes))
                <div>
                    <p class="mb-2.5 text-sm font-semibold text-slate-800">
                        {{ $attributes[0]['name'] ?? 'Option' }} :
                    </p>
                    <div class="flex flex-wrap gap-2">
                        @foreach($attributes as $aIdx => $attr)
                            @php $outOfStock = isset($attr['quantity']) && (int) $attr['quantity'] <= 0; @endphp
                            <button
                                type="button"
                                wire:click="selectAttribute({{ $aIdx }})"
                                @disabled($outOfStock)
                                class="rounded-xl border px-4 py-2 text-xs font-semibold transition {{ $outOfStock ? 'cursor-not-allowed border-slate-200 bg-slate-100 text-slate-400 line-through' : ($selectedAttributeIndex === $aIdx ? 'border-[#ed7e0f] bg-[#ed7e0f] text-white shadow-sm' : 'border-slate-200 bg-white text-slate-800 hover:border-[#ed7e0f]') }}"
                            >
                                {{ $attr['label'] ?? $attr['value'] ?? '' }}
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Quantité + Boutons d'action --}}
            <div class="space-y-3 pt-2">
                <div class="flex flex-wrap items-center gap-3">
                    <div class="inline-flex items-center rounded-xl border border-slate-200 bg-slate-50">
                        <button
                            type="button"
                            wire:click="decrement"
                            class="px-4 py-2.5 text-lg font-bold text-slate-700 transition hover:text-[#ed7e0f]"
                            aria-label="Diminuer la quantité"
                        >−</button>
                        <span class="min-w-10 text-center text-sm font-bold text-slate-900">{{ $quantity }}</span>
                        <button
                            type="button"
                            wire:click="increment"
                            class="px-4 py-2.5 text-lg font-bold text-slate-700 transition hover:text-[#ed7e0f]"
                            aria-label="Augmenter la quantité"
                        >+</button>
                    </div>

                    <button
                        type="button"
                        wire:click="addToCart"
                        wire:loading.attr="disabled"
                        @disabled($stock !== null && $stock <= 0)
                        class="flex-1 rounded-xl bg-[#ed7e0f] px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#d66a00] disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        <span wire:loading.remove wire:target="addToCart">Ajouter au panier</span>
                        <span wire:loading wire:target="addToCart">Ajout en cours...</span>
                    </button>
                </div>

                @if($feedbackMessage)
                    <div class="flex items-center justify-between rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-800">
                        <span>{{ $feedbackMessage }}</span>
                        <a href="{{ url('/cart') }}" class="font-bold underline hover:text-emerald-950">Voir le panier →</a>
                    </div>
                @endif

                @if($errorMessage)
                    <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-medium text-red-700">
                        {{ $errorMessage }}
                    </div>
                @endif

                @if(!empty($product['whatsapp_number']))
                    @php
                        $waPhone = preg_replace('/\D+/', '', (string) $product['whatsapp_number']);
                        $waText = rawurlencode("Bonjour, je suis intéressé par {$product['product_name']} sur Akevas.");
                    @endphp
                    <a
                        href="https://wa.me/{{ $waPhone }}?text={{ $waText }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-emerald-600/30 bg-emerald-50 px-5 py-2.5 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-100"
                    >
                        Discuter avec le vendeur sur WhatsApp
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
