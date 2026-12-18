<div>
    @if(empty($items))
        <div class="rounded-3xl border border-slate-200 bg-white px-6 py-16 text-center shadow-sm">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-orange-50 text-[#ed7e0f]">
                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272" />
                </svg>
            </div>
            <h2 class="mt-4 text-xl font-bold text-slate-900">Votre panier est vide</h2>
            <p class="mt-1 text-sm text-slate-500">Parcourez nos boutiques vérifiées et ajoutez vos articles préférés.</p>
            <a
                href="{{ route('client.home') }}"
                class="mt-6 inline-flex items-center rounded-full bg-[#ed7e0f] px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#d66a00]"
            >
                Découvrir la marketplace
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
            {{-- Liste des articles --}}
            <div class="space-y-4 lg:col-span-8">
                <div class="flex items-center justify-between">
                    <h1 class="text-2xl font-bold text-slate-900">
                        Mon panier <span class="text-base font-normal text-slate-500">({{ $totalQuantity }} article{{ $totalQuantity > 1 ? 's' : '' }})</span>
                    </h1>
                    <button
                        type="button"
                        wire:click="clear"
                        class="text-xs font-semibold text-red-600 hover:underline"
                    >
                        Vider le panier
                    </button>
                </div>

                @foreach($items as $item)
                    <div class="flex flex-col gap-4 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm sm:flex-row sm:items-center">
                        <a href="{{ route('client.products.show', ['productUrl' => $item['product_url'] ?: $item['product_id']]) }}" class="h-24 w-24 shrink-0 overflow-hidden rounded-xl bg-slate-100">
                            <img src="{{ $item['image'] ?: asset('images/favicon.png') }}" alt="{{ $item['product_name'] }}" class="h-full w-full object-cover">
                        </a>

                        <div class="min-w-0 flex-1">
                            @if(!empty($item['shop_name']))
                                <p class="text-xs font-medium text-slate-400">{{ $item['shop_name'] }}</p>
                            @endif
                            <a href="{{ route('client.products.show', ['productUrl' => $item['product_url'] ?: $item['product_id']]) }}" class="line-clamp-2 text-sm font-bold text-slate-900 hover:text-[#ed7e0f] sm:text-base">
                                {{ $item['product_name'] }}
                            </a>

                            <div class="mt-1 flex flex-wrap gap-2 text-xs text-slate-500">
                                @if(!empty($item['color_name']))
                                    <span class="rounded-full bg-slate-100 px-2.5 py-0.5">Couleur : {{ $item['color_name'] }}</span>
                                @endif
                                @if(!empty($item['attribute_label']))
                                    <span class="rounded-full bg-slate-100 px-2.5 py-0.5">Option : {{ $item['attribute_label'] }}</span>
                                @endif
                            </div>

                            <p class="mt-2 text-sm font-bold text-[#ed7e0f]">
                                {{ number_format((float) $item['unit_price'], 0, ',', ' ') }} FCFA
                                <span class="text-xs font-normal text-slate-400">/ unité</span>
                            </p>
                        </div>

                        <div class="flex items-center justify-between gap-4 sm:flex-col sm:items-end">
                            <div class="inline-flex items-center rounded-xl border border-slate-200 bg-slate-50">
                                <button
                                    type="button"
                                    wire:click="decrement('{{ $item['key'] }}')"
                                    class="px-3 py-1.5 text-base font-bold text-slate-700 hover:text-[#ed7e0f]"
                                    aria-label="Diminuer"
                                >−</button>
                                <span class="min-w-8 text-center text-sm font-bold text-slate-900">{{ $item['quantity'] }}</span>
                                <button
                                    type="button"
                                    wire:click="increment('{{ $item['key'] }}')"
                                    class="px-3 py-1.5 text-base font-bold text-slate-700 hover:text-[#ed7e0f]"
                                    aria-label="Augmenter"
                                >+</button>
                            </div>

                            <div class="flex items-center gap-3">
                                <span class="text-sm font-bold text-slate-900">
                                    {{ number_format((float) $item['unit_price'] * (int) $item['quantity'], 0, ',', ' ') }} FCFA
                                </span>
                                <button
                                    type="button"
                                    wire:click="remove('{{ $item['key'] }}')"
                                    class="rounded-lg p-1.5 text-slate-400 transition hover:bg-red-50 hover:text-red-600"
                                    aria-label="Supprimer l'article"
                                >
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Récapitulatif --}}
            <aside class="lg:col-span-4">
                <div class="sticky top-28 rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-slate-900">Récapitulatif</h2>

                    <div class="mt-4 space-y-3 border-b border-slate-100 pb-4 text-sm">
                        <div class="flex justify-between text-slate-600">
                            <span>Sous-total ({{ $totalQuantity }} article{{ $totalQuantity > 1 ? 's' : '' }})</span>
                            <span class="font-semibold text-slate-900">{{ number_format($subtotal, 0, ',', ' ') }} FCFA</span>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span>Livraison</span>
                            <span class="text-xs text-slate-500">Calculée au checkout</span>
                        </div>
                    </div>

                    <div class="mt-4 flex justify-between text-base font-bold text-slate-900">
                        <span>Total estimé</span>
                        <span class="text-[#ed7e0f]">{{ number_format($subtotal, 0, ',', ' ') }} FCFA</span>
                    </div>

                    <a
                        href="{{ route('client.checkout') }}"
                        class="mt-6 flex w-full items-center justify-center rounded-xl bg-[#ed7e0f] px-6 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#d66a00]"
                    >
                        Passer à la commande
                    </a>

                    <p class="mt-3 text-center text-xs text-slate-400">
                        Paiement sécurisé via Orange Money & MTN MoMo (My-CoolPay)
                    </p>
                </div>
            </aside>
        </div>
    @endif
</div>
