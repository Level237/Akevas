<div class="space-y-8" @if ($status === 'pending') wire:poll.4s="checkStatus" @endif>
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Rechargez votre compte</h2>
            <p class="text-sm text-slate-600 mt-1">Choisissez un forfait de coins pour booster votre boutique et vos produits.</p>
        </div>
        <div class="bg-white border border-orange-200 rounded-xl px-4 py-2.5 text-sm">
            <span class="text-slate-500">Solde actuel :</span>
            <strong class="text-[#ed7e0f] ml-1">{{ number_format($initialCoins, 0, ',', ' ') }} coins</strong>
        </div>
    </div>

    @if ($status === 'pending')
        <div class="bg-white rounded-2xl border border-amber-200 p-8 text-center max-w-xl mx-auto space-y-4">
            <div class="w-12 h-12 rounded-full border-4 border-amber-200 border-t-[#ed7e0f] animate-spin mx-auto"></div>
            <h3 class="text-lg font-bold text-slate-900">Validation du paiement en cours</h3>
            <p class="text-sm text-slate-600">
                Confirmez la transaction Mobile Money sur votre téléphone. Cette page se met à jour automatiquement.
            </p>
            <p class="text-xs text-slate-500 font-mono bg-slate-50 inline-block px-3 py-1 rounded-lg">
                Réf : {{ $transactionRef }}
            </p>
            <div class="pt-2 flex flex-wrap justify-center gap-3">
                <a href="{{ route('seller.coins.ticket', $transactionRef) }}" class="rounded-xl border border-slate-300 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    Voir le reçu
                </a>
                <button type="button" wire:click="resetFlow" class="rounded-xl border border-rose-200 px-4 py-2 text-xs font-medium text-rose-700 hover:bg-rose-50 cursor-pointer">
                    Annuler
                </button>
            </div>
        </div>
    @elseif ($status === 'success')
        <div class="bg-white rounded-2xl border border-emerald-200 p-8 text-center max-w-xl mx-auto space-y-4">
            <div class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center mx-auto">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <h3 class="text-xl font-bold text-slate-900">Recharge confirmée</h3>
            <p class="text-sm text-slate-600">
                Votre paiement de <strong>{{ number_format($amountXaf, 0, ',', ' ') }} XAF</strong> a été validé.
            </p>
            <div class="pt-2 flex flex-wrap justify-center gap-3">
                @if ($transactionRef)
                    <a href="{{ route('seller.coins.ticket', $transactionRef) }}" class="rounded-xl bg-[#ed7e0f] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#d97100]">
                        Télécharger / voir le reçu
                    </a>
                @endif
                <a href="{{ route('seller.pro') }}" class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Booster ma boutique
                </a>
            </div>
        </div>
    @else
        {{-- Packages grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach ($packages as $pkg)
                @php $active = !$isCustom && $selectedPackage === $pkg['id']; @endphp
                <button type="button" wire:click="selectPackage({{ $pkg['id'] }})"
                        class="relative text-left bg-white rounded-2xl p-6 border transition cursor-pointer {{ $active ? 'border-[#ed7e0f] ring-2 ring-[#ed7e0f]/20 shadow-sm' : 'border-slate-200 hover:border-slate-300' }}">
                    @if ($pkg['popular'])
                        <span class="absolute -top-3 left-4 rounded-full bg-[#ed7e0f] px-3 py-0.5 text-[11px] font-semibold text-white">
                            Populaire
                        </span>
                    @endif
                    <p class="text-2xl font-bold text-slate-900">{{ number_format($pkg['credits'], 0, ',', ' ') }}</p>
                    <p class="text-xs text-slate-500 uppercase tracking-wide mt-0.5">coins</p>
                    <p class="text-xl font-bold text-[#ed7e0f] mt-4">{{ number_format($pkg['price'], 0, ',', ' ') }} XAF</p>
                    <span class="mt-4 block text-center rounded-xl py-2 text-xs font-semibold {{ $active ? 'bg-[#ed7e0f] text-white' : 'bg-orange-50 text-[#ed7e0f]' }}">
                        {{ $active ? 'Sélectionné' : 'Choisir' }}
                    </span>
                </button>
            @endforeach

            <button type="button" wire:click="enableCustom"
                    class="text-left bg-white rounded-2xl p-6 border-2 border-dashed transition cursor-pointer {{ $isCustom ? 'border-[#ed7e0f] ring-2 ring-[#ed7e0f]/20' : 'border-slate-300 hover:border-[#ed7e0f]' }}">
                <p class="text-lg font-bold text-slate-900">Montant libre</p>
                <p class="text-xs text-slate-500 mt-1">Définissez exactement le nombre de coins souhaité (min. 100).</p>
                <span class="mt-6 block text-center rounded-xl py-2 text-xs font-semibold {{ $isCustom ? 'bg-[#ed7e0f] text-white' : 'bg-slate-100 text-slate-700' }}">
                    Personnaliser
                </span>
            </button>
        </div>

        @if ($isCustom)
            <div class="bg-white rounded-2xl border border-slate-200 p-5 max-w-md">
                <label for="customCredits" class="block text-sm font-medium text-slate-700 mb-1.5">Nombre de coins souhaités</label>
                <input id="customCredits" type="number" min="100" wire:model.live="customCredits" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] outline-none">
                <p class="text-xs text-slate-500 mt-1.5">1 coin = 1 XAF</p>
            </div>
        @endif

        {{-- Payment form --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 max-w-2xl space-y-5">
            <h3 class="text-lg font-bold text-slate-900">Paiement Mobile Money</h3>

            @if ($errorMessage)
                <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                    {{ $errorMessage }}
                </div>
            @endif

            <div class="grid grid-cols-2 gap-3">
                <label class="flex items-center gap-3 p-3.5 rounded-xl border cursor-pointer {{ $operator === 'cm.orange' ? 'border-[#ed7e0f] bg-orange-50/40' : 'border-slate-200' }}">
                    <input type="radio" wire:model.live="operator" value="cm.orange" class="text-[#ed7e0f]">
                    <img src="{{ asset('images/orange.jpeg') }}" alt="Orange Money" class="w-8 h-8 rounded object-cover">
                    <span class="text-sm font-medium text-slate-800">Orange Money</span>
                </label>
                <label class="flex items-center gap-3 p-3.5 rounded-xl border cursor-pointer {{ $operator === 'cm.mtn' ? 'border-[#ed7e0f] bg-orange-50/40' : 'border-slate-200' }}">
                    <input type="radio" wire:model.live="operator" value="cm.mtn" class="text-[#ed7e0f]">
                    <img src="{{ asset('images/momo.jpeg') }}" alt="MTN MoMo" class="w-8 h-8 rounded object-cover">
                    <span class="text-sm font-medium text-slate-800">MTN MoMo</span>
                </label>
            </div>

            <div>
                <label for="pay_phone" class="block text-sm font-medium text-slate-700 mb-1.5">Numéro de téléphone de paiement</label>
                <div class="flex rounded-xl border border-slate-300 overflow-hidden focus-within:border-[#ed7e0f]">
                    <span class="inline-flex items-center px-3.5 bg-slate-50 border-r border-slate-200 text-sm text-slate-600">+237</span>
                    <input id="pay_phone" type="tel" wire:model="phone" placeholder="6XX XXX XXX" class="flex-1 px-3.5 py-2.5 text-sm outline-none">
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <p class="text-xs text-slate-500">Total à régler</p>
                    <p class="text-xl font-bold text-slate-900">
                        {{ number_format($amountXaf, 0, ',', ' ') }} XAF
                        <span class="text-xs font-medium text-slate-500">({{ number_format($creditsToBuy, 0, ',', ' ') }} coins)</span>
                    </p>
                </div>
                <button type="button" wire:click="initiatePayment" wire:loading.attr="disabled"
                        class="rounded-xl bg-[#ed7e0f] px-6 py-3 text-sm font-semibold text-white hover:bg-[#d97100] disabled:opacity-60 cursor-pointer">
                    <span wire:loading.remove wire:target="initiatePayment">Valider le paiement</span>
                    <span wire:loading wire:target="initiatePayment">Initialisation...</span>
                </button>
            </div>
        </div>
    @endif
</div>
