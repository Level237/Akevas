@extends('layouts.client')

@section('title', ($category['category_name'] ?? 'Catégorie') . ' | Akevas')
@section('meta_description', $category['description'] ?? 'Découvrez nos produits dans la catégorie ' . ($category['category_name'] ?? ''))

@section('content')
    <div class="mx-auto max-w-[1440px] px-4 py-8 sm:px-6 lg:px-8">
        <nav class="mb-5 flex items-center gap-2 text-xs text-slate-500">
            <a href="{{ route('client.home') }}" class="hover:text-[#ed7e0f]">Accueil</a>
            <span>/</span>
            <span class="font-medium text-slate-800">{{ $category['category_name'] ?? 'Catégorie' }}</span>
        </nav>

        <div class="mb-8 rounded-3xl bg-[#6e0a13] p-6 text-white sm:p-8">
            <h1 class="text-2xl font-bold sm:text-3xl">{{ $category['category_name'] ?? 'Catégorie' }}</h1>
            @if(!empty($category['description']))
                <p class="mt-2 max-w-2xl text-sm text-white/80">{{ $category['description'] }}</p>
            @endif
        </div>

        @if(empty($products))
            <div class="rounded-3xl border border-slate-200 bg-white p-12 text-center text-sm text-slate-500">
                Aucun produit disponible dans cette catégorie pour le moment.
            </div>
        @else
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:gap-5 lg:grid-cols-4 xl:grid-cols-5">
                @foreach($products as $product)
                    <x-client.product-card :product="$product" />
                @endforeach
            </div>
        @endif
    </div>
@endsection
