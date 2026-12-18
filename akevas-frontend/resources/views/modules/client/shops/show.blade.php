@extends('layouts.client')

@section('title', 'Boutique ' . ($shop['shop_name'] ?? '') . ' | Akevas')
@section('meta_description', $shop['shop_description'] ?? 'Découvrez les produits de la boutique ' . ($shop['shop_name'] ?? ''))
@section('og_image', $shop['shop_profile'] ?? asset('images/favicon.png'))

@section('content')
    @php
        $shopProducts = is_array($shop['products'] ?? null) ? $shop['products'] : [];
        $rating = (float) ($shop['review_average'] ?? 0);
    @endphp

    <div class="mx-auto max-w-[1440px] px-4 py-8 sm:px-6 lg:px-8">
        {{-- En-tête Boutique --}}
        <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <div class="relative h-44 bg-gradient-to-r from-[#6e0a13] to-[#ed7e0f] sm:h-56">
                @if(!empty($shop['cover']))
                    <img src="{{ $shop['cover'] }}" alt="" class="h-full w-full object-cover opacity-50">
                @endif
            </div>
            <div class="relative px-6 pb-6 sm:px-8">
                <div class="-mt-12 flex flex-wrap items-end justify-between gap-4">
                    <div class="flex items-end gap-4">
                        <img
                            src="{{ $shop['shop_profile'] ?? asset('images/favicon.png') }}"
                            alt="{{ $shop['shop_name'] ?? 'Boutique' }}"
                            class="h-24 w-24 rounded-2xl border-4 border-white bg-white object-cover shadow-md"
                        >
                        <div class="pb-1">
                            <h1 class="text-2xl font-bold text-slate-900 sm:text-3xl">{{ $shop['shop_name'] ?? 'Boutique' }}</h1>
                            <div class="mt-1 flex flex-wrap items-center gap-3 text-xs text-slate-500">
                                @if(!empty($shop['town']))
                                    <span>📍 {{ $shop['town'] }}@if(!empty($shop['quarter'])), {{ $shop['quarter'] }}@endif</span>
                                @endif
                                <span>•</span>
                                <span>{{ count($shopProducts) }} produit{{ count($shopProducts) > 1 ? 's' : '' }}</span>
                                @if($rating > 0)
                                    <span>•</span>
                                    <span class="font-semibold text-amber-500">★ {{ number_format($rating, 1) }} ({{ (int) ($shop['reviewCount'] ?? 0) }} avis)</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                @if(!empty($shop['shop_description']))
                    <p class="mt-4 max-w-3xl text-sm text-slate-600">{{ $shop['shop_description'] }}</p>
                @endif
            </div>
        </section>

        {{-- Catalogue de la boutique --}}
        <section class="mt-10">
            <h2 class="mb-6 text-xl font-bold text-slate-900 sm:text-2xl">Produits de la boutique</h2>
            @if(empty($shopProducts))
                <div class="rounded-3xl border border-slate-200 bg-white p-12 text-center text-sm text-slate-500">
                    Cette boutique n'a pas encore publié de produits.
                </div>
            @else
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:gap-5 lg:grid-cols-4 xl:grid-cols-5">
                    @foreach($shopProducts as $product)
                        <x-client.product-card :product="$product" />
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection
