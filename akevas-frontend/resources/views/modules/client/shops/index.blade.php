@extends('layouts.client')

@section('title', 'Toutes les boutiques | Akevas')
@section('meta_description', 'Découvrez toutes les boutiques vérifiées sur Akevas Marketplace au Cameroun.')

@section('content')
    <div class="mx-auto max-w-[1440px] px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 sm:text-3xl">Toutes les boutiques</h1>
                <p class="mt-1 text-sm text-slate-500">Achetez directement auprès de vendeurs vérifiés près de chez vous.</p>
            </div>

            <form method="GET" action="{{ route('client.shops.index') }}" class="flex flex-wrap items-center gap-2">
                <input
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Nom d'une boutique..."
                    class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm focus:border-[#ed7e0f] focus:outline-none"
                >
                <button type="submit" class="rounded-full bg-[#ed7e0f] px-5 py-2 text-sm font-semibold text-white hover:bg-[#d66a00]">
                    Rechercher
                </button>
            </form>
        </div>

        @if(empty($shops))
            <div class="rounded-3xl border border-slate-200 bg-white p-12 text-center text-sm text-slate-500">
                Aucune boutique trouvée.
            </div>
        @else
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach($shops as $shop)
                    @php
                        $shopId = $shop['shop_id'] ?? $shop['id'] ?? '';
                        $rating = (float) ($shop['review_average'] ?? 0);
                    @endphp
                    <a
                        href="{{ route('client.shops.show', ['id' => $shopId]) }}"
                        class="group overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg"
                    >
                        <div class="relative aspect-[16/10] overflow-hidden bg-slate-100">
                            <img
                                src="{{ $shop['shop_profile'] ?? asset('images/favicon.png') }}"
                                alt="{{ $shop['shop_name'] ?? 'Boutique' }}"
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                loading="lazy"
                            >
                            @if($rating > 0)
                                <span class="absolute right-3 top-3 rounded-full bg-black/70 px-2.5 py-0.5 text-xs font-semibold text-amber-400">
                                    ★ {{ number_format($rating, 1) }}
                                </span>
                            @endif
                        </div>
                        <div class="p-4">
                            <h2 class="truncate text-base font-bold text-slate-900 group-hover:text-[#ed7e0f]">
                                {{ $shop['shop_name'] ?? 'Boutique' }}
                            </h2>
                            @if(!empty($shop['shop_description']))
                                <p class="mt-1 line-clamp-2 text-xs text-slate-500">{{ $shop['shop_description'] }}</p>
                            @endif
                            <div class="mt-3 flex items-center justify-between text-xs text-slate-500">
                                <span>📍 {{ $shop['town'] ?? 'Cameroun' }}</span>
                                <span class="font-semibold text-slate-700">{{ (int) ($shop['products_count'] ?? 0) }} produits</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
@endsection
