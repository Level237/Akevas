@extends('layouts.seller')

@section('title', 'Booster ma boutique — Espace Vendeur')
@section('page_title', 'Boost boutique')

@section('content')
    <div class="max-w-5xl mx-auto space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-2xl border border-slate-200 p-6">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Mettre ma boutique en avant</h2>
                <p class="text-sm text-slate-600 mt-1">Apparaissez en priorité dans les boutiques recommandées sur Akevas.</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="text-right">
                    <p class="text-xs text-slate-500">Votre solde</p>
                    <p class="text-lg font-bold text-[#ed7e0f]">{{ number_format($coins, 0, ',', ' ') }} coins</p>
                </div>
                <a href="{{ route('seller.recharge') }}" class="rounded-xl bg-[#ed7e0f] px-4 py-2 text-xs font-semibold text-white hover:bg-[#d97100]">
                    Recharger
                </a>
            </div>
        </div>

        @if ($shopLevel <= 2)
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-900">
                Votre boutique doit d'abord être validée avant de pouvoir activer un abonnement de boost.
            </div>
        @endif

        @if (empty($subscriptions))
            <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-500">
                Aucune formule de boost n'est disponible pour le moment.
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($subscriptions as $sub)
                    @php
                        $price = (int) ($sub['subscription_price'] ?? $sub['price'] ?? 0);
                        $canAfford = $coins >= $price && $shopLevel > 2;
                    @endphp
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between shadow-xs">
                        <div>
                            <h3 class="text-lg font-bold text-slate-900">{{ $sub['subscription_name'] ?? $sub['name'] ?? 'Formule' }}</h3>
                            <p class="text-3xl font-bold text-[#ed7e0f] mt-3">
                                {{ number_format($price, 0, ',', ' ') }} <span class="text-sm font-medium text-slate-500">coins</span>
                            </p>
                            <p class="text-xs text-slate-500 mt-1">
                                Durée : {{ $sub['subscription_duration'] ?? $sub['duration'] ?? 30 }} jours
                            </p>
                            @if (!empty($sub['description']))
                                <p class="text-sm text-slate-600 mt-4 leading-relaxed">{{ $sub['description'] }}</p>
                            @endif
                        </div>

                        <div class="mt-6">
                            @if ($canAfford)
                                <form method="POST" action="{{ route('seller.pro.boost') }}" onsubmit="return confirm('Confirmer le boost de votre boutique pour {{ $price }} coins ?')">
                                    @csrf
                                    <input type="hidden" name="subscription_id" value="{{ $sub['id'] ?? '' }}">
                                    <input type="hidden" name="coins" value="{{ $price }}">
                                    <button type="submit" class="w-full rounded-xl bg-[#6e0a13] py-2.5 text-sm font-semibold text-white hover:bg-[#55070e] cursor-pointer transition">
                                        Activer ce boost
                                    </button>
                                </form>
                            @elseif ($coins < $price)
                                <a href="{{ route('seller.recharge') }}" class="block text-center rounded-xl bg-orange-50 border border-orange-200 py-2.5 text-sm font-semibold text-[#ed7e0f] hover:bg-orange-100">
                                    Coins insuffisants — Recharger
                                </a>
                            @else
                                <button type="button" disabled class="w-full rounded-xl bg-slate-200 py-2.5 text-sm font-medium text-slate-500 cursor-not-allowed">
                                    Indisponible
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
