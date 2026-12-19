@extends('layouts.client')

@section('title', 'Akevas — Shopping & Marketplace au Cameroun')
@section('meta_description', 'Découvrez les meilleures boutiques vérifiées, produits premium et prix de gros sur Akevas Marketplace.')

@section('content')
    {{-- Navigation par genre sur mobile (barre HOMME | FEMME | ENFANT) --}}
    @php
        $mobileGenders = !empty($genders ?? [])
            ? array_slice($genders, 0, 3)
            : [
                ['id' => 1, 'gender_name' => 'HOMME'],
                ['id' => 2, 'gender_name' => 'FEMME'],
                ['id' => 3, 'gender_name' => 'ENFANT'],
            ];
    @endphp
    <div class="sticky top-[64px] z-30 border-y border-slate-200/70 bg-white/85 backdrop-blur-md md:hidden">
        <div class="grid grid-cols-3 text-center">
            @foreach($mobileGenders as $gender)
                @php $gName = (string) ($gender['gender_name'] ?? $gender['name'] ?? ''); @endphp
                <a
                    href="{{ route('client.gender.home', ['gender' => \Illuminate\Support\Str::slug($gName)]) }}"
                    wire:navigate
                    class="py-3.5 text-[13px] font-bold uppercase tracking-wider text-slate-800 transition hover:text-[#ed7e0f]"
                >
                    {{ $gName }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- 1. Hero 2 colonnes (Slider + Carte Marketplace) --}}
    @include('modules.client.partials.hero', ['profileShops' => $profileShops, 'shops' => $shops])

    {{-- 2. Boutiques en vedette --}}
    @include('modules.client.partials.featured-shops', ['shops' => $shops])

    {{-- 3. Produits Premium --}}
    @include('modules.client.partials.premium-products', ['products' => $products])

    {{-- 4. Catégories --}}
    @include('modules.client.partials.category-showcase', ['categories' => $categories])
@endsection
