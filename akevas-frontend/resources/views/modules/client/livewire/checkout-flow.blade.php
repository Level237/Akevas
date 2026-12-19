<div>
    @if($paymentStatus === 'SUCCESS')
        <div class="mx-auto max-w-xl rounded-2xl border border-emerald-200 bg-white p-6 text-center shadow-xs sm:p-8">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                </svg>
            </div>
            <h1 class="mt-4 text-2xl font-bold text-slate-900">Commande confirmée !</h1>
            <p class="mt-2 text-sm text-slate-600">
                Votre paiement Mobile Money a bien été validé. Nos équipes préparent votre livraison.
            </p>
            @if($transactionRef)
                <div class="mt-5 rounded-lg bg-slate-50 px-4 py-3 text-xs text-slate-600">
                    Référence de transaction : <span class="font-mono font-bold text-slate-900">{{ $transactionRef }}</span>
                </div>
            @endif
            <div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
                @if($transactionRef)
                    <a
                        href="{{ route('client.orders.receipt', ['ref' => $transactionRef]) }}"
                        class="inline-flex items-center justify-center rounded-lg bg-[#ed7e0f] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#d66a00]"
                    >
                        Voir le reçu
                    </a>
                @endif
                <a
                    href="{{ route('client.orders') }}"
                    wire:navigate
                    class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-5 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
                >
                    Mes commandes
                </a>
                <a
                    href="{{ route('client.home') }}"
                    wire:navigate
                    class="inline-flex items-center justify-center rounded-lg px-4 py-2.5 text-sm font-medium text-slate-500 transition hover:text-slate-900"
                >
                    Retour à l'accueil
                </a>
            </div>
        </div>
    @elseif($paymentStatus === 'PENDING')
        <div
            wire:poll.4s="pollPaymentStatus"
            class="mx-auto max-w-xl rounded-2xl border border-amber-200 bg-white p-6 text-center shadow-xs sm:p-8"
        >
            <div class="mx-auto h-12 w-12 animate-spin rounded-full border-[3px] border-[#ed7e0f] border-t-transparent"></div>
            <h1 class="mt-5 text-xl font-bold text-slate-900">Validation du paiement en cours...</h1>
            <p class="mt-2 text-sm text-slate-600">
                Confirmez la demande de paiement sur votre téléphone
                (<span class="font-semibold text-slate-900">+237 {{ $paymentPhone }}</span>).
            </p>
            @if($verifiedAmount)
                <p class="mt-3 text-lg font-bold text-[#ed7e0f]">
                    {{ number_format($verifiedAmount, 0, ',', ' ') }} FCFA
                </p>
            @endif
            <p class="mt-4 text-xs text-slate-400">
                Référence : <span class="font-mono text-slate-600">{{ $transactionRef }}</span> · Vérification automatique
            </p>
            <button
                type="button"
                wire:click="resetPayment"
                class="mt-6 text-xs font-medium text-slate-500 underline hover:text-slate-800"
            >
                Annuler et revenir au formulaire
            </button>
        </div>
    @elseif(empty($items))
        <div class="rounded-2xl border border-slate-200 bg-white p-10 text-center shadow-xs">
            <h2 class="text-xl font-bold text-slate-900">Votre panier est vide</h2>
            <p class="mt-2 text-sm text-slate-500">Ajoutez des produits avant de procéder au paiement.</p>
            <a
                href="{{ route('client.products.index') }}"
                wire:navigate
                class="mt-6 inline-flex rounded-lg bg-[#ed7e0f] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#d66a00]"
            >
                Explorer la boutique
            </a>
        </div>
    @else
        <div class="mb-6">
            <a
                href="{{ route('client.cart') }}"
                wire:navigate
                class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500 transition hover:text-slate-900"
            >
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Retour au panier
            </a>
            <h1 class="mt-3 text-2xl font-bold text-slate-900 sm:text-3xl">Finaliser la commande</h1>
        </div>

        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12 lg:gap-8">
            {{-- Formulaire Livraison & Paiement --}}
            <form wire:submit="submitPayment" class="space-y-6 lg:col-span-7">
                @if($isMultiCity)
                    <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
                        <p class="font-semibold">Articles dans plusieurs villes</p>
                        <p class="mt-1 text-xs text-amber-800">
                            Votre panier contient des produits provenant de {{ implode(', ', $uniqueCities) }}. Choisissez votre ville de réception.
                        </p>
                        <select
                            wire:model.live="selectedCity"
                            class="mt-3 h-10 w-full rounded-lg border border-amber-300 bg-white px-3 text-xs font-medium text-slate-900 focus:border-[#ed7e0f] focus:outline-none sm:w-64"
                        >
                            @foreach($uniqueCities as $city)
                                <option value="{{ $city }}">{{ $city }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                @if($errorMessage)
                    <div class="flex items-start justify-between gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-medium text-red-700">
                        <span>{{ $errorMessage }}</span>
                        @if($paymentStatus === 'FAILED' || $paymentStatus === 'CANCELED')
                            <button type="button" wire:click="resetPayment" class="shrink-0 font-bold underline">Réessayer</button>
                        @endif
                    </div>
                @endif

                {{-- 1. Options de livraison --}}
                <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)] sm:p-6">
                    <h2 class="mb-4 text-base font-semibold text-slate-900">1. Options de livraison</h2>

                    @php
                        $deliveryChoices = [
                            'pickup' => [
                                'label' => 'Retrait en magasin',
                                'desc' => 'Récupérer directement auprès de la boutique',
                                'price' => $isMultiCity ? 1500 : 0,
                            ],
                            'localDelivery' => [
                                'label' => 'Livraison à domicile',
                                'desc' => 'Livraison rapide dans votre quartier',
                                'price' => 1500,
                            ],
                            'remotePickup' => [
                                'label' => 'Expédition et retrait agence',
                                'desc' => 'Envoi inter-villes avec retrait en agence',
                                'price' => 2500,
                            ],
                            'remoteDelivery' => [
                                'label' => 'Expédition et livraison domicile',
                                'desc' => 'Envoi inter-villes livré chez vous',
                                'price' => 3500,
                            ],
                        ];
                    @endphp

                    <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                        @foreach($deliveryChoices as $optKey => $opt)
                            @php $selected = $deliveryOption === $optKey; @endphp
                            <label
                                class="flex cursor-pointer items-start justify-between gap-3 rounded-xl border p-3.5 transition {{ $selected ? 'border-[#ed7e0f] bg-orange-50/50' : 'border-slate-200 bg-white hover:border-slate-300' }}"
                            >
                                <div class="flex items-start gap-2.5">
                                    <input
                                        type="radio"
                                        wire:model.live="deliveryOption"
                                        value="{{ $optKey }}"
                                        class="mt-0.5 h-4 w-4 border-slate-300 text-[#ed7e0f] focus:ring-[#ed7e0f]"
                                    >
                                    <div>
                                        <p class="text-sm font-medium text-slate-900">{{ $opt['label'] }}</p>
                                        <p class="mt-0.5 text-xs text-slate-500">{{ $opt['desc'] }}</p>
                                    </div>
                                </div>
                                <span class="shrink-0 whitespace-nowrap text-xs font-semibold text-slate-900">
                                    {{ $opt['price'] === 0 ? 'Gratuit' : number_format($opt['price'], 0, ',', ' ') . ' FCFA' }}
                                </span>
                            </label>
                        @endforeach
                    </div>

                    @if($deliveryOption === 'localDelivery' || $deliveryOption === 'remoteDelivery')
                        <div class="mt-5 grid grid-cols-1 gap-4 border-t border-slate-100 pt-5 sm:grid-cols-2">
                            @if($deliveryOption === 'localDelivery')
                                <div>
                                    <label for="quarterDelivery" class="block text-xs font-medium text-slate-700">Quartier de livraison</label>
                                    @if(!empty($quarters))
                                        <select
                                            id="quarterDelivery"
                                            wire:model="quarterDelivery"
                                            class="mt-1.5 h-11 w-full rounded-lg border border-slate-300 bg-white px-3 text-sm text-slate-900 focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/15"
                                        >
                                            <option value="">Choisir un quartier...</option>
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
                                            placeholder="Bonapriso, Akwa, Bastos..."
                                            class="mt-1.5 h-11 w-full rounded-lg border border-slate-300 bg-white px-3.5 text-sm focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/15"
                                        >
                                    @endif
                                    @error('quarterDelivery') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                </div>
                            @endif

                            <div class="{{ $deliveryOption === 'remoteDelivery' ? 'sm:col-span-2' : '' }}">
                                <label for="address" class="block text-xs font-medium text-slate-700">Adresse précise / Point de repère</label>
                                <input
                                    id="address"
                                    type="text"
                                    wire:model="address"
                                    placeholder="Ex : Carrefour Total, immeuble bleu 2e étage"
                                    class="mt-1.5 h-11 w-full rounded-lg border border-slate-300 bg-white px-3.5 text-sm text-slate-900 focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/15"
                                >
                                @error('address') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    @endif
                </section>

                {{-- 2. Paiement Mobile Money --}}
                <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)] sm:p-6">
                    <h2 class="mb-4 text-base font-semibold text-slate-900">2. Paiement Mobile Money</h2>

                    <div class="grid grid-cols-2 gap-3">
                        <button
                            type="button"
                            wire:click="selectPaymentMethod('cm.orange')"
                            class="flex items-center gap-3 rounded-xl border p-3 text-left transition {{ $paymentMethod === 'cm.orange' ? 'border-[#ed7e0f] bg-orange-50/50' : 'border-slate-200 bg-white hover:border-slate-300' }}"
                        >
                            <img src="{{ asset('images/orange.jpeg') }}" alt="Orange Money" class="h-8 w-8 rounded object-contain">
                            <span class="text-sm font-medium text-slate-900">Orange Money</span>
                        </button>

                        <button
                            type="button"
                            wire:click="selectPaymentMethod('cm.mtn')"
                            class="flex items-center gap-3 rounded-xl border p-3 text-left transition {{ $paymentMethod === 'cm.mtn' ? 'border-[#ed7e0f] bg-orange-50/50' : 'border-slate-200 bg-white hover:border-slate-300' }}"
                        >
                            <img src="{{ asset('images/momo.jpeg') }}" alt="MTN MoMo" class="h-8 w-8 rounded object-contain">
                            <span class="text-sm font-medium text-slate-900">MTN MoMo</span>
                        </button>
                    </div>

                    <div class="mt-4">
                        <label for="paymentPhone" class="block text-xs font-medium text-slate-700">
                            Numéro {{ $paymentMethod === 'cm.orange' ? 'Orange Money' : 'MTN MoMo' }}
                        </label>
                        <div class="mt-1.5 flex items-center rounded-lg border border-slate-300 bg-white transition focus-within:border-[#ed7e0f] focus-within:ring-2 focus-within:ring-[#ed7e0f]/15">
                            <span class="flex h-11 shrink-0 items-center rounded-l-lg border-r border-slate-200 bg-slate-50 px-3 text-xs font-semibold text-slate-600 select-none">
                                +237
                            </span>
                            <input
                                id="paymentPhone"
                                type="tel"
                                inputmode="numeric"
                                wire:model="paymentPhone"
                                placeholder="6XX XXX XXX"
                                class="h-11 flex-1 rounded-r-lg border-0 bg-transparent px-3.5 text-sm text-slate-900 focus:outline-none focus:ring-0"
                            >
                        </div>
                        @error('paymentPhone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <button
                        type="submit"
                        wire:loading.attr="disabled"
                        class="mt-6 flex h-12 w-full items-center justify-center rounded-lg bg-[#ed7e0f] px-6 text-sm font-semibold text-white transition hover:bg-[#d66a00] disabled:opacity-60"
                    >
                        <span wire:loading.remove wire:target="submitPayment">
                            Payer {{ number_format($total, 0, ',', ' ') }} FCFA
                        </span>
                        <span wire:loading wire:target="submitPayment">
                            Initiation du paiement...
                        </span>
                    </button>

                    <p class="mt-3 text-center text-xs text-slate-400">
                        Transaction sécurisée via My-CoolPay · Montant vérifié par le serveur
                    </p>
                </section>
            </form>

            {{-- Récapitulatif commande --}}
            <aside class="lg:col-span-5">
                <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)] sm:p-6 lg:sticky lg:top-28">
                    <h2 class="text-base font-semibold text-slate-900">Récapitulatif</h2>

                    <div class="mt-4 max-h-72 divide-y divide-slate-100 overflow-y-auto">
                        @foreach($items as $item)
                            <div class="flex items-center gap-3 py-3">
                                <img
                                    src="{{ $item['image'] ?: asset('images/favicon.png') }}"
                                    alt="{{ $item['product_name'] }}"
                                    class="h-14 w-14 shrink-0 rounded-lg bg-slate-50 object-contain ring-1 ring-slate-100"
                                >
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-medium text-slate-900">{{ $item['product_name'] }}</p>
                                    <p class="mt-0.5 text-xs text-slate-500">
                                        Qté : {{ $item['quantity'] }}
                                        @if(!empty($item['color_name']))
                                            · {{ $item['color_name'] }}
                                        @endif
                                        @if(!empty($item['attribute_label']))
                                            · {{ $item['attribute_label'] }}
                                        @endif
                                    </p>
                                </div>
                                <p class="shrink-0 whitespace-nowrap text-sm font-semibold text-slate-900">
                                    {{ number_format((float) $item['unit_price'] * (int) $item['quantity'], 0, ',', ' ') }} FCFA
                                </p>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4 space-y-2.5 border-t border-slate-100 pt-4 text-sm">
                        <div class="flex justify-between text-slate-600">
                            <span>Sous-total</span>
                            <span class="font-medium text-slate-900">{{ number_format($subtotal, 0, ',', ' ') }} FCFA</span>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span>Frais de livraison</span>
                            <span class="font-medium text-slate-900">
                                {{ $shippingFee === 0.0 ? 'Gratuit' : number_format($shippingFee, 0, ',', ' ') . ' FCFA' }}
                            </span>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span>Frais de service (3%)</span>
                            <span class="font-medium text-slate-900">{{ number_format($taxAmount, 0, ',', ' ') }} FCFA</span>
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
