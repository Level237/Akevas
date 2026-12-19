@extends('layouts.client')

@php
    $genderName = $genderData['gender_name'] ?? $genderData['name'] ?? 'Univers';
    $genderDescription = $genderData['gender_description'] ?? "Découvrez notre collection exclusive {$genderName}.";
    $genderProfile = \App\Core\Support\ProductNormalizer::validImageUrl($genderData['gender_profile'] ?? null);
@endphp

@section('title', "Collection {$genderName} | Akevas")
@section('meta_description', $genderDescription)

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
                @php
                    $gName = (string) ($gender['gender_name'] ?? $gender['name'] ?? '');
                    $gSlug = \Illuminate\Support\Str::slug($gName);
                    $isCurrent = (string) ($gender['id'] ?? '') === (string) $genderId;
                @endphp
                <a
                    href="{{ route('client.gender.home', ['gender' => $gSlug]) }}"
                    wire:navigate
                    class="py-3.5 text-[13px] font-bold uppercase tracking-wider transition {{ $isCurrent ? 'text-[#ed7e0f]' : 'text-slate-800 hover:text-[#ed7e0f]' }}"
                >
                    {{ $gName }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- 1. Hero plein cadre Collection {Gender} --}}
    <section class="relative h-[260px] w-full overflow-hidden bg-[#6e0a13] sm:h-[340px] lg:h-[400px]">
        @if($genderProfile)
            <img
                src="{{ $genderProfile }}"
                alt="Collection {{ $genderName }}"
                class="absolute inset-0 h-full w-full object-cover object-center"
                decoding="async"
                fetchpriority="high"
            >
        @endif
        <div class="absolute inset-0 bg-black/40"></div>

        <div class="relative mx-auto flex h-full max-w-[1440px] items-center px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl text-white">
                <h1 class="text-3xl font-bold tracking-tight sm:text-4xl lg:text-5xl">
                    Collection {{ $genderName }}
                </h1>
                @if($genderDescription !== '')
                    <p class="mt-3 text-sm leading-relaxed text-white/90 sm:mt-4 sm:text-lg lg:text-xl">
                        {{ $genderDescription }}
                    </p>
                @endif
            </div>
        </div>
    </section>

    {{-- 2. Boutiques {Gender} --}}
    @include('modules.client.partials.featured-shops', [
        'shops' => $shops,
        'sectionTitle' => "Boutiques {$genderName}",
        'sectionDescription' => "Découvrez nos meilleures boutiques {$genderName}",
        'emptyMessage' => "Aucune boutique {$genderName} disponible pour le moment.",
    ])

    {{-- 3. Produits {Gender} --}}
    @include('modules.client.partials.premium-products', [
        'products' => $products,
        'sectionTitle' => "Produits {$genderName}",
        'sectionDescription' => "Découvrez nos meilleurs produits {$genderName}",
        'emptyMessage' => "Aucun produit {$genderName} disponible pour le moment.",
        'viewAllUrl' => route('client.products.index', ['gender' => $genderId]),
    ])

    {{-- 4. Catégories {Gender} --}}
    @include('modules.client.partials.category-showcase', [
        'categories' => $genderCategories,
        'sectionBadge' => 'Catégories',
        'sectionTitle' => "Découvrez nos catégories {$genderName}",
    ])
@endsection
