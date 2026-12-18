<div>
    <a
        href="{{ route('client.products.index') }}"
        wire:navigate
        class="inline-flex items-center gap-1.5 text-xs text-slate-500 transition hover:text-slate-900"
    >
        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
        </svg>
        Retour aux achats
    </a>

    <h1 class="mt-3 mb-4 text-xl font-bold text-slate-900 sm:mt-4 sm:mb-6 sm:text-2xl">Mon Panier</h1>

    @if(empty($items))
        <div class="rounded-xl border border-slate-100 bg-white px-5 py-12 text-center shadow-[0_1px_3px_rgba(15,23,42,0.04)] sm:px-6 sm:py-14">
            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-50 text-slate-400">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272" />
                </svg>
            </div>
            <h2 class="mt-4 text-base font-semibold text-slate-900">Votre panier est vide</h2>
            <p class="mt-1 text-sm text-slate-500">Ajoutez des articles pour commencer votre commande.</p>
            <a
                href="{{ route('client.products.index') }}"
                wire:navigate
                class="mt-6 inline-flex items-center rounded-lg bg-[#ed7e0f] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#d66a00]"
            >
                Retour aux achats
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 items-start gap-5 lg:grid-cols-12 lg:gap-6">
            {{-- Articles --}}
            <div class="space-y-3 sm:space-y-4 lg:col-span-8">
                @foreach($items as $item)
                    <div class="rounded-xl border border-slate-100 bg-white p-4 shadow-[0_1px_3px_rgba(15,23,42,0.04)] sm:p-5">
                        <div class="flex items-start gap-3.5 sm:gap-5">
                            <a
                                href="{{ route('client.products.show', ['productUrl' => $item['product_url'] ?: $item['product_id']]) }}"
                                wire:navigate
                                class="h-20 w-20 shrink-0 overflow-hidden rounded-lg bg-white sm:h-24 sm:w-24"
                            >
                                <img
                                    src="{{ $item['image'] ?: asset('images/favicon.png') }}"
                                    alt="{{ $item['product_name'] }}"
                                    class="h-full w-full object-contain"
                                >
                            </a>

                            <div class="min-w-0 flex-1">
                                <div class="flex items-start justify-between gap-2">
                                    <a
                                        href="{{ route('client.products.show', ['productUrl' => $item['product_url'] ?: $item['product_id']]) }}"
                                        wire:navigate
                                        class="block text-sm font-semibold leading-snug text-slate-900 hover:text-[#ed7e0f] sm:text-[15px]"
                                    >
                                        {{ $item['product_name'] }}
                                    </a>

                                    <button
                                        type="button"
                                        wire:click="remove('{{ $item['key'] }}')"
                                        class="-mr-1 -mt-1 shrink-0 p-1 text-slate-400 transition hover:text-slate-700"
                                        aria-label="Supprimer l'article"
                                    >
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>

                                @if(!empty($item['color_name']) || !empty($item['attribute_label']) || !empty($item['residence']))
                                    <div class="mt-1.5 space-y-0.5 text-xs text-slate-500">
                                        @if(!empty($item['color_name']))
                                            <p>
                                                Couleur:@if(!empty($item['color_hex']))<span class="mx-1 inline-block h-3 w-3 rounded-full border border-slate-200 align-middle" style="background-color: {{ $item['color_hex'] }}"></span>@else @endif{{ $item['color_name'] }}
                                            </p>
                                        @endif
                                        @if(!empty($item['attribute_label']))
                                            <p>Taille: {{ $item['attribute_label'] }}</p>
                                        @endif
                                        @if(!empty($item['residence']))
                                            <p>Ville: {{ $item['residence'] }}</p>
                                        @endif
                                    </div>
                                @endif

                                <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
                                    <div class="inline-flex items-center rounded-md border border-slate-200 bg-white">
                                        <button
                                            type="button"
                                            wire:click="decrement('{{ $item['key'] }}')"
                                            class="px-2.5 py-1.5 text-sm text-slate-600 transition hover:text-slate-900 sm:py-1"
                                            aria-label="Diminuer"
                                        >-</button>
                                        <span class="min-w-7 text-center text-xs font-medium text-slate-900">{{ $item['quantity'] }}</span>
                                        <button
                                            type="button"
                                            wire:click="increment('{{ $item['key'] }}')"
                                            class="px-2.5 py-1.5 text-sm text-slate-600 transition hover:text-slate-900 sm:py-1"
                                            aria-label="Augmenter"
                                        >+</button>
                                    </div>

                                    <span class="whitespace-nowrap text-sm font-semibold text-slate-900">
                                        {{ number_format((float) $item['unit_price'] * (int) $item['quantity'], 0, ',', ' ') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Résumé de la commande --}}
            <aside class="lg:col-span-4 lg:col-start-9 lg:row-start-1 lg:row-span-2">
                <div class="rounded-xl border border-slate-100 bg-white p-5 shadow-[0_1px_3px_rgba(15,23,42,0.04)] sm:p-6 lg:sticky lg:top-28">
                    <h2 class="text-[15px] font-semibold text-slate-900">Résumé de la commande</h2>

                    <div class="mt-5 flex items-center justify-between gap-4 border-b border-slate-100 pb-4 text-sm">
                        <span class="text-slate-500">Sous-total</span>
                        <span class="whitespace-nowrap font-semibold text-slate-900">{{ number_format($subtotal, 0, ',', ' ') }} FCFA</span>
                    </div>

                    <div class="mt-4 flex items-center justify-between gap-4 text-sm font-bold text-slate-900">
                        <span>Total</span>
                        <span class="whitespace-nowrap">{{ number_format($subtotal, 0, ',', ' ') }} FCFA</span>
                    </div>

                    <a
                        href="{{ route('client.checkout') }}"
                        class="mt-5 flex w-full items-center justify-center rounded-lg bg-[#ed7e0f] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#d66a00]"
                    >
                        Procéder au paiement
                    </a>

                    <p class="mt-3 text-center text-xs text-slate-400">
                        Paiement 100% sécurisé
                    </p>
                </div>
            </aside>

            {{-- Réassurance --}}
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-3 sm:gap-4 lg:col-span-8 lg:pt-1">
                <div class="flex items-center gap-3 rounded-xl border border-slate-100 bg-white px-4 py-3.5 shadow-[0_1px_3px_rgba(15,23,42,0.04)] sm:items-start sm:py-4">
                    <svg class="h-5 w-5 shrink-0 text-[#ed7e0f] sm:mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                    </svg>
                    <div>
                        <p class="text-xs font-semibold text-slate-900">Livraison rapide</p>
                        <p class="mt-0.5 text-[11px] text-slate-500">Pour toute commande</p>
                    </div>
                </div>

                <div class="flex items-center gap-3 rounded-xl border border-slate-100 bg-white px-4 py-3.5 shadow-[0_1px_3px_rgba(15,23,42,0.04)] sm:items-start sm:py-4">
                    <svg class="h-5 w-5 shrink-0 text-[#ed7e0f] sm:mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                    </svg>
                    <div>
                        <p class="text-xs font-semibold text-slate-900">Garantie premium</p>
                        <p class="mt-0.5 text-[11px] text-slate-500">30 jours satisfait ou remboursé</p>
                    </div>
                </div>

                <div class="flex items-center gap-3 rounded-xl border border-slate-100 bg-white px-4 py-3.5 shadow-[0_1px_3px_rgba(15,23,42,0.04)] sm:items-start sm:py-4">
                    <svg class="h-5 w-5 shrink-0 text-[#ed7e0f] sm:mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                    </svg>
                    <div>
                        <p class="text-xs font-semibold text-slate-900">Paiement sécurisé</p>
                        <p class="mt-0.5 text-[11px] text-slate-500">Mobile Money ou carte</p>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
