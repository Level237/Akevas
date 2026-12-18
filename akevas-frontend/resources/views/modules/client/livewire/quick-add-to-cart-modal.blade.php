<div>
    {{-- Modale de sélection de variation (fidèle à la capture) --}}
    @if($open && $product)
        <div
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
            x-data
            @keydown.escape.window="$wire.close()"
            wire:click.self="close"
        >
            <div class="w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-2xl">
                {{-- En-tête produit : miniature + titre + prix + stock + bouton fermer --}}
                <div class="flex items-start justify-between gap-3 border-b border-slate-100 p-5">
                    <div class="flex min-w-0 items-center gap-3.5">
                        <img
                            src="{{ $activeImage }}"
                            alt="{{ $product['product_name'] ?? 'Produit' }}"
                            class="h-16 w-16 shrink-0 rounded-xl bg-slate-50 object-contain ring-1 ring-slate-200/80"
                        >
                        <div class="min-w-0">
                            <h2 class="truncate text-sm font-bold text-slate-900 sm:text-base">
                                {{ $product['product_name'] ?? 'Produit' }}
                            </h2>
                            <p class="mt-0.5 text-sm font-semibold text-slate-600">
                                {{ number_format($price, 0, ',', ' ') }} Fcfa
                            </p>
                            @if($stock !== null)
                                <p class="mt-0.5 text-xs font-medium {{ $stock > 0 ? 'text-emerald-600' : 'text-red-600' }}">
                                    {{ $stock > 0 ? "En stock ({$stock})" : 'Rupture de stock' }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <button
                        type="button"
                        wire:click="close"
                        class="rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
                        aria-label="Fermer"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                {{-- Corps : Couleur, Taille éventuelle, Récapitulatif --}}
                <div class="space-y-4 p-5">
                    {{-- Couleur --}}
                    <div>
                        <p class="text-xs font-semibold text-slate-700">Couleur</p>
                        <div class="mt-2.5 flex flex-wrap items-center gap-2.5">
                            @foreach($variations as $idx => $variation)
                                <button
                                    type="button"
                                    wire:click="selectVariation({{ $idx }})"
                                    title="{{ $variation['color']['name'] ?? 'Couleur' }}"
                                    class="flex h-9 w-9 items-center justify-center rounded-full border-2 transition {{ $selectedVariationIndex === $idx ? 'border-[#ed7e0f] ring-2 ring-[#ed7e0f]/25 scale-105' : 'border-slate-200 hover:scale-105' }}"
                                >
                                    <span
                                        class="h-7 w-7 rounded-full border border-black/10"
                                        style="background-color: {{ $variation['color']['hex'] ?? '#cbd5e1' }};"
                                    ></span>
                                </button>
                            @endforeach
                        </div>
                        @if($activeVariation)
                            <p class="mt-2 text-xs text-slate-500">
                                Couleur sélectionnée: <span class="font-semibold text-slate-800">{{ $activeVariation['color']['name'] ?? '' }}</span>
                            </p>
                        @endif
                    </div>

                    {{-- Taille / Attribut si présent --}}
                    @if(!empty($attributes))
                        <div>
                            <p class="text-xs font-semibold text-slate-700">{{ $attributes[0]['name'] ?? 'Taille' }}</p>
                            <div class="mt-2 flex flex-wrap gap-2">
                                @foreach($attributes as $aIdx => $attr)
                                    @php $outOfStock = isset($attr['quantity']) && (int) $attr['quantity'] <= 0; @endphp
                                    <button
                                        type="button"
                                        wire:click="selectAttribute({{ $aIdx }})"
                                        @disabled($outOfStock)
                                        class="rounded-lg border px-3 py-1.5 text-xs font-semibold transition {{ $outOfStock ? 'cursor-not-allowed border-slate-200 bg-slate-100 text-slate-400 line-through' : ($selectedAttributeIndex === $aIdx ? 'border-[#ed7e0f] bg-[#ed7e0f] text-white' : 'border-slate-200 bg-white text-slate-700 hover:border-slate-300') }}"
                                    >
                                        {{ $attr['label'] ?? $attr['value'] ?? '' }}
                                        @if(!empty($attr['group'])) ({{ $attr['group'] }}) @endif
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Encadré récapitulatif gris doux (fidèle à la capture) --}}
                    @if($activeVariation)
                        <div class="rounded-xl bg-slate-50 px-4 py-3.5">
                            <div class="flex items-center gap-2 text-sm font-semibold text-slate-900">
                                <span
                                    class="h-3.5 w-3.5 rounded-full border border-black/10"
                                    style="background-color: {{ $activeVariation['color']['hex'] ?? '#cbd5e1' }};"
                                ></span>
                                <span>
                                    {{ $activeVariation['color']['name'] ?? '' }}
                                    @if($activeAttribute)
                                        — {{ $activeAttribute['label'] ?? $activeAttribute['value'] ?? '' }}
                                    @endif
                                </span>
                            </div>
                            <p class="mt-1 text-xs text-slate-500">
                                Prix: <strong class="font-bold text-[#ed7e0f]">{{ number_format($price, 0, ',', ' ') }} FCFA</strong>
                            </p>
                        </div>
                    @endif
                </div>

                {{-- Footer : Annuler + Ajouter au panier --}}
                <div class="flex items-center justify-end gap-3 border-t border-slate-100 px-5 py-4">
                    <button
                        type="button"
                        wire:click="close"
                        class="rounded-xl px-4 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-100"
                    >
                        Annuler
                    </button>
                    <button
                        type="button"
                        wire:click="confirmAdd"
                        @disabled($stock !== null && $stock <= 0)
                        class="rounded-xl bg-[#ed7e0f] px-5 py-2.5 text-xs font-bold text-white shadow-xs transition hover:bg-[#d66a00] disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        Ajouter au panier
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- Toast de confirmation discret en bas --}}
    @if($toastMessage)
        <div
            x-data
            x-init="setTimeout(() => $wire.dismissToast(), 4000)"
            class="fixed bottom-20 left-1/2 z-50 flex -translate-x-1/2 items-center gap-4 rounded-full bg-slate-900 px-5 py-3 text-xs font-semibold text-white shadow-xl md:bottom-6"
        >
            <span class="text-emerald-400">✓</span>
            <span>{{ $toastMessage }}</span>
            <a href="{{ route('client.cart') }}" wire:navigate class="rounded-full bg-[#ed7e0f] px-3 py-1 text-[11px] font-bold text-white hover:bg-[#d66a00]">
                Voir le panier
            </a>
        </div>
    @endif
</div>
