@extends('layouts.client')

@section('title', 'Akevas — Shopping & Marketplace au Cameroun')
@section('meta_description', 'Découvrez les meilleures boutiques vérifiées, produits premium et prix de gros sur Akevas Marketplace.')

@section('content')
    {{-- Navigation par genre sur mobile uniquement (sur desktop ils sont dans le Header) --}}
    @if(!empty($genders))
        <div class="border-b border-slate-200 bg-white md:hidden">
            <div class="no-scrollbar flex items-center gap-2 overflow-x-auto px-4 py-2.5">
                <a href="{{ route('client.home') }}" class="shrink-0 rounded-full bg-[#ed7e0f] px-4 py-1.5 text-xs font-semibold text-white">
                    Tous
                </a>
                @foreach($genders as $gender)
                    <a
                        href="{{ url('/gender/' . ($gender['id'] ?? '')) }}"
                        class="shrink-0 rounded-full border border-slate-200 bg-slate-50 px-4 py-1.5 text-xs font-medium text-slate-700"
                    >
                        {{ $gender['gender_name'] ?? $gender['name'] ?? '' }}
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    {{-- 1. Hero 2 colonnes (Slider + Carte Marketplace) --}}
    @include('modules.client.partials.hero', ['profileShops' => $profileShops, 'shops' => $shops])

    {{-- 2. Boutiques en vedette --}}
    @include('modules.client.partials.featured-shops', ['shops' => $shops])

    {{-- 3. Produits Premium --}}
    @include('modules.client.partials.premium-products', ['products' => $products])

    {{-- 4. Catégories --}}
    @include('modules.client.partials.category-showcase', ['categories' => $categories])
@endsection
