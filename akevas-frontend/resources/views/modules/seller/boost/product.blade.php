@extends('layouts.seller')

@section('title', 'Booster un produit — Espace Vendeur')
@section('page_title', 'Boost produit')

@section('content')
    <div class="max-w-5xl mx-auto space-y-6">
        <a href="{{ route('seller.products.index') }}" class="inline-flex text-sm font-medium text-slate-600 hover:text-[#ed7e0f]">← Retour à mes produits</a>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4 min-w-0">
                <img src="{{ $product['product_profile'] ?? asset('images/favicon.png') }}" alt="" class="w-16 h-16 rounded-xl object-cover border border-slate-200 shrink-0">
                <div class="min-w-0">
                    <h2 class="text-lg font-bold text-slate-900 truncate">{{ $product['product_name'] ?? 'Produit' }}</h2>
                    <p class="text-sm text-[#ed7e0f] font-semibold">{{ number_format((float) ($product['product_price'] ?? 0), 0, ',', ' ') }} XAF</p>
                </div>
            </div>
            <div class="text-left sm:text-right shrink-0">
                <p class="text-xs text-slate-500">Solde disponible</p>
                <p class="text-lg font-bold text-slate-900">{{ number_format($coins, 0, ',', ' ') }} coins</p>
                <a href="{{ route('seller.recharge') }}" class="text-xs font-medium text-[#ed7e0f] hover:underline">Recharger des coins</a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach ($options as $option)
                @php $canAfford = $coins >= $option['price']; @endphp
                <div class="relative bg-white rounded-2xl border p-6 flex flex-col justify-between shadow-xs {{ !empty($option['popular']) ? 'border-[#ed7e0f] ring-2 ring-[#ed7e0f]/15' : 'border-slate-200' }}">
                    @if (!empty($option['popular']))
                        <span class="absolute -top-3 left-5 rounded-full bg-[#ed7e0f] px-3 py-0.5 text-[11px] font-semibold text-white">Recommandé</span>
                    @endif

                    <div>
                        <h3 class="text-lg font-bold text-slate-900">{{ $option['label'] }}</h3>
                        <p class="text-xs text-slate-500 mt-1">{{ $option['description'] }}</p>
                        <p class="text-3xl font-bold text-[#6e0a13] mt-4">
                            {{ number_format($option['price'], 0, ',', ' ') }} <span class="text-sm font-medium text-slate-500">coins</span>
                        </p>
                        <ul class="mt-4 space-y-2 text-sm text-slate-600">
                            @foreach ($option['features'] as $feat)
                                <li class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    <span>{{ $feat }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="mt-6">
                        @if ($canAfford)
                            <form method="POST" action="{{ route('seller.products.boost.submit') }}" onsubmit="return confirm('Activer {{ $option['label'] }} pour {{ $option['price'] }} coins ?')">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product['id'] ?? '' }}">
                                <input type="hidden" name="boost_type" value="{{ $option['id'] }}">
                                <button type="submit" class="w-full rounded-xl bg-[#ed7e0f] py-2.5 text-sm font-semibold text-white hover:bg-[#d97100] cursor-pointer transition">
                                    Activer ce boost
                                </button>
                            </form>
                        @else
                            <a href="{{ route('seller.recharge') }}" class="block text-center rounded-xl bg-orange-50 border border-orange-200 py-2.5 text-sm font-semibold text-[#ed7e0f] hover:bg-orange-100">
                                Coins insuffisants
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
