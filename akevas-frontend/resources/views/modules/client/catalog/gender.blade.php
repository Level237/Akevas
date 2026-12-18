@extends('layouts.client')

@section('title', ($genderData['gender_name'] ?? 'Univers') . ' | Akevas')

@section('content')
    @php
        $genderName = $genderData['gender_name'] ?? $genderData['name'] ?? 'Univers';
        $genderCategories = is_array($genderData['categories'] ?? null) ? $genderData['categories'] : [];
    @endphp

    <div class="mx-auto max-w-[1440px] px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-8 rounded-3xl bg-gradient-to-r from-[#6e0a13] to-[#ed7e0f] p-6 text-white sm:p-10">
            <span class="rounded-full bg-white/15 px-3 py-1 text-xs font-semibold uppercase tracking-wider">Univers</span>
            <h1 class="mt-3 text-3xl font-bold sm:text-4xl">{{ $genderName }}</h1>
            <p class="mt-2 text-sm text-white/85">Explorez les catégories et boutiques dédiées à l'univers {{ $genderName }}.</p>
        </div>

        @if(!empty($genderCategories))
            <section class="mb-10">
                <h2 class="mb-4 text-xl font-bold text-slate-900">Catégories {{ $genderName }}</h2>
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
                    @foreach($genderCategories as $cat)
                        <a href="{{ route('client.categories.show', ['url' => $cat['category_url'] ?? $cat['id'] ?? '']) }}" class="group overflow-hidden rounded-2xl border border-slate-200 bg-white p-4 text-center shadow-xs transition hover:border-[#ed7e0f]">
                            <p class="text-sm font-semibold text-slate-800 group-hover:text-[#ed7e0f]">{{ $cat['category_name'] ?? $cat['name'] ?? '' }}</p>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        <section>
            <h2 class="mb-5 text-xl font-bold text-slate-900">Boutiques {{ $genderName }}</h2>
            @if(empty($shops))
                <div class="rounded-3xl border border-slate-200 bg-white p-10 text-center text-sm text-slate-500">
                    Aucune boutique trouvée pour cet univers.
                </div>
            @else
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                    @foreach($shops as $shop)
                        <a href="{{ route('client.shops.show', ['id' => $shop['shop_id'] ?? $shop['id'] ?? '']) }}" class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs transition hover:-translate-y-1 hover:shadow-md">
                            <div class="aspect-[4/3] overflow-hidden bg-slate-100">
                                <img src="{{ $shop['shop_profile'] ?? asset('images/favicon.png') }}" alt="{{ $shop['shop_name'] ?? '' }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
                            </div>
                            <div class="p-4">
                                <h3 class="truncate text-sm font-bold text-slate-900 group-hover:text-[#ed7e0f]">{{ $shop['shop_name'] ?? '' }}</h3>
                                <p class="mt-1 text-xs text-slate-500">{{ $shop['town'] ?? 'Cameroun' }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection
