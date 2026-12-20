@extends('layouts.seller')

@section('title', 'Catalogue PDF — Espace Vendeur')
@section('page_title', 'Catalogue imprimable')

@section('content')
    <div class="max-w-5xl mx-auto space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3 print:hidden">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Catalogue de {{ $shop['shop_name'] ?? 'ma boutique' }}</h2>
                <p class="text-sm text-slate-600">{{ count($products) }} produit(s) actif(s) prêts à imprimer ou exporter en PDF.</p>
            </div>
            <button type="button" onclick="window.print()" class="rounded-xl bg-[#ed7e0f] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#d97100] cursor-pointer">
                Imprimer / Exporter PDF
            </button>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 print:border-0 print:shadow-none print:p-0">
            <div class="flex items-center justify-between border-b border-slate-200 pb-5 mb-6">
                <div class="flex items-center gap-3">
                    <x-brand.logo />
                    <div>
                        <p class="font-bold text-lg text-slate-900">{{ $shop['shop_name'] ?? 'Boutique Akevas' }}</p>
                        @if (!empty($shop['shop_description']))
                            <p class="text-xs text-slate-500 max-w-md">{{ $shop['shop_description'] }}</p>
                        @endif
                    </div>
                </div>
                <p class="text-xs text-slate-500">Édité le {{ date('d/m/Y') }}</p>
            </div>

            @if (empty($products))
                <p class="text-center text-sm text-slate-500 py-10">Aucun produit actif à afficher dans le catalogue.</p>
            @else
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-5">
                    @foreach ($products as $product)
                        <div class="border border-slate-200 rounded-xl overflow-hidden break-inside-avoid">
                            <img src="{{ $product['product_profile'] ?? asset('images/favicon.png') }}" alt="" class="w-full h-36 object-cover bg-slate-50">
                            <div class="p-3">
                                <p class="text-xs font-semibold text-slate-900 line-clamp-2 min-h-[2rem]">{{ $product['product_name'] ?? 'Produit' }}</p>
                                <p class="text-sm font-bold text-[#ed7e0f] mt-1.5">{{ number_format((float) ($product['product_price'] ?? 0), 0, ',', ' ') }} XAF</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">Stock : {{ (int) ($product['product_quantity'] ?? 0) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
