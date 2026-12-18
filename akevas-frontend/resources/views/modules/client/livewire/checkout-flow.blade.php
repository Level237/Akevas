<div>
    @if($paymentStatus === 'SUCCESS')
        <div class="mx-auto max-w-xl rounded-3xl border border-emerald-200 bg-white p-8 text-center shadow-sm">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                </svg>
            </div>
            <h1 class="mt-4 text-2xl font-bold text-slate-900">Commande confirmée !</h1>
            <p class="mt-2 text-sm text-slate-600">
                Votre paiement Mobile Money a bien été validé. Nos équipes préparent votre livraison.
            </p>
            @if($transactionRef)
                <div class="mt-5 rounded-xl bg-slate-50 px-4 py-3 text-xs text-slate-600">
                    Référence de transaction : <span class="font-mono font-bold text-slate-900">{{ $transactionRef }}</span>
                </div>
            @endif
            <div class="mt-6 flex flex-wrap justify-center gap-3">
                <a href="{{ route('client.home') }}" class="rounded-full bg-[#ed7e0f] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#d66a00]">
                    Retour à l'accueil
                </a>
            </div>
        </div>
    @elseif($paymentStatus === 'PENDING')
        <div
            wire:poll.4s="pollPaymentStatus"
            class="mx-auto max-w-xl rounded-3xl border border-amber-200 bg-white p-8 text-center shadow-sm"
        >
            <div class="mx-auto h-14 w-14 animate-spin rounded-full border-4 border-[#ed7e0f] border-t-transparent"></div>
            <h1 class="mt-5 text-xl font-bold text-slate-900">Validation du paiement en cours...</h1>
            <p class="mt-2 text-sm text-slate-600">
                Veuillez confirmer le prélèvement Mobile Money sur votre téléphone (<span class="font-semibold">{{ $paymentPhone }}</span>).
            </p>
            @if($verifiedAmount)
                <p class="mt-2 text-base font-bold text-[#ed7e0f]">
                    Montant vérifié : {{ number_format($verifiedAmount, 0, ',', ' ') }} FCFA
                </p>
            @endif
            <p class="mt-4 text-xs text-slate-400">
                Référence : <span class="font-mono">{{ $transactionRef }}</span> • Vérification automatique...
            </p>
        </div>
    @elseif(empty($items))
        <div class="rounded-3xl border border-slate-200 bg-white p-12 text-center shadow-sm">
            <h2 class="text-xl font-bold text-slate-900">Votre panier est vide</h2>
            <p class="mt-2 text-sm text-slate-500">Ajoutez des produits avant de procéder au paiement.</p>
            <a href="{{ route('client.home') }}" class="mt-6 inline-flex rounded-full bg-[#ed7e0f] px-6 py-3 text-sm font-bold text-white">
                Explorer la boutique
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
            {{-- Formulaire Livraison & Paiement --}}
            <form wire:submit="submitPayment" class="space-y-6 rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8 lg:col-span-7">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">Finaliser la commande</h1>
                    <p class="mt-1 text-sm text-slate-500">Renseignez vos informations de livraison et votre numéro Mobile Money.</p>
                </div>

                @if($errorMessage)
                    <div class="flex items-center justify-between rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-medium text-red-700">
                        <span>{{ $errorMessage }}</span>
                        @if($paymentStatus === 'FAILED' || $paymentStatus === 'CANCELED')
                            <button type="button" wire:click="resetPayment" class="font-bold underline">Réessayer</button>
                        @endif
                    </div>
                @endif

                <div class="space-y-4">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-500">1. Adresse de livraison</h2>

                    <div>
                        <label for="quarterDelivery" class="block text-sm font-medium text-slate-700">Quartier de livraison</label>
                        @if(!empty($quarters))
                            <select
                                id="quarterDelivery"
                                wire:model="quarterDelivery"
                                class="mt-1 block w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/20"
                            >
                                <option value="">Sélectionner un quartier...</option>
                                @foreach($quarters as $quarter)
                                    @php $qName = $quarter['quarter_name'] ?? $quarter['name'] ?? ''; @endphp
                                    @if($qName)
                                        <option value="{{ $qName }}">{{ $qName }}</option>
                                    @endif
                                @endforeach
                            </select>
                        @else
                            <input
                                id="quarterDelivery"
                                type="text"
                                wire:model="quarterDelivery"
                                placeholder="Ex : Bonapriso, Akwa, Bastos..."
                                class="mt-1 block w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/20"
                            >
                        @endif
                        @error('quarterDelivery') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="address" class="block text-sm font-medium text-slate-700">Adresse précise / Point de repère</label>
                        <input
                            id="address"
                            type="text"
                            wire:model="address"
                            placeholder="Ex : Carrefour Total, immeuble bleu 2e étage"
                            class="mt-1 block w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/20"
                        >
                        @error('address') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="space-y-4 border-t border-slate-100 pt-5">
                    <div class="flex items-center justify-between">
                        <h2 class="text-sm font-bold uppercase tracking-wider text-slate-500">2. Paiement Mobile Money</h2>
                        <div class="flex items-center gap-2">
                            <img src="{{ asset('images/orange.jpeg') }}" alt="Orange Money" class="h-6 rounded object-contain">
                            <img src="{{ asset('images/momo.jpeg') }}" alt="MTN MoMo" class="h-6 rounded object-contain">
                        </div>
                    </div>

                    <div>
                        <label for="paymentPhone" class="block text-sm font-medium text-slate-700">Numéro Orange Money / MTN MoMo</label>
                        <input
                            id="paymentPhone"
                            type="tel"
                            wire:model="paymentPhone"
                            placeholder="Ex : 699000001"
                            class="mt-1 block w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/20"
                        >
                        @error('paymentPhone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    class="w-full rounded-xl bg-[#ed7e0f] px-6 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#d66a00] disabled:opacity-60"
                >
                    <span wire:loading.remove wire:target="submitPayment">
                        Payer {{ number_format($total, 0, ',', ' ') }} FCFA via Mobile Money
                    </span>
                    <span wire:loading wire:target="submitPayment">
                        Initiation du paiement sécurisé...
                    </span>
                </button>
            </form>

            {{-- Récapitulatif commande --}}
            <aside class="lg:col-span-5">
                <div class="sticky top-28 rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-slate-900">Votre commande</h2>

                    <div class="mt-4 max-h-72 divide-y divide-slate-100 overflow-y-auto">
                        @foreach($items as $item)
                            <div class="flex items-center gap-3 py-3">
                                <img src="{{ $item['image'] ?: asset('images/favicon.png') }}" alt="{{ $item['product_name'] }}" class="h-14 w-14 rounded-xl object-cover ring-1 ring-slate-200">
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-slate-900">{{ $item['product_name'] }}</p>
                                    <p class="text-xs text-slate-500">Qté : {{ $item['quantity'] }}</p>
                                </div>
                                <p class="text-sm font-bold text-slate-900">
                                    {{ number_format((float) $item['unit_price'] * (int) $item['quantity'], 0, ',', ' ') }} FCFA
                                </p>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4 space-y-2 border-t border-slate-100 pt-4 text-sm">
                        <div class="flex justify-between text-slate-600">
                            <span>Sous-total</span>
                            <span>{{ number_format($subtotal, 0, ',', ' ') }} FCFA</span>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span>Frais de livraison</span>
                            <span>{{ number_format($shippingFee, 0, ',', ' ') }} FCFA</span>
                        </div>
                        <div class="flex justify-between border-t border-slate-100 pt-3 text-base font-bold text-slate-900">
                            <span>Total</span>
                            <span class="text-[#ed7e0f]">{{ number_format($total, 0, ',', ' ') }} FCFA</span>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    @endif
</div>
