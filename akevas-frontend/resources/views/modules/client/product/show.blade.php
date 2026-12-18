@extends('layouts.client')

@section('title', ($product['product_name'] ?? 'Produit') . ' | Akevas')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags((string) ($product['product_description'] ?? '')), 160))
@section('og_image', $product['product_profile'] ?? asset('images/favicon.png'))

@section('content')
    @php
        $productCategories = is_array($product['product_categories'] ?? null) ? $product['product_categories'] : [];
        $firstCategory = $productCategories[0] ?? null;
        $reviews = is_array($product['reviews'] ?? null) ? $product['reviews'] : [];
    @endphp

    <div class="mx-auto max-w-[1440px] px-4 py-6 sm:px-6 lg:px-8 lg:py-10">
        {{-- Fil d'Ariane SEO --}}
        <nav class="mb-6 flex flex-wrap items-center gap-2 text-xs text-slate-500" aria-label="Fil d'Ariane">
            <a href="{{ route('client.home') }}" class="hover:text-[#ed7e0f]">Accueil</a>
            <span>/</span>
            @if($firstCategory)
                <a href="{{ url('/c/' . ($firstCategory['category_url'] ?? $firstCategory['id'] ?? '')) }}" class="hover:text-[#ed7e0f]">
                    {{ $firstCategory['category_name'] ?? $firstCategory['name'] ?? 'Catégorie' }}
                </a>
                <span>/</span>
            @endif
            <span class="font-medium text-slate-800">{{ $product['product_name'] ?? 'Produit' }}</span>
        </nav>

        {{-- Configurateur interactif Livewire (Galerie, Variations, Gros, Panier) --}}
        @livewire(\App\Modules\Client\Livewire\ProductConfigurator::class, ['product' => $product])

        {{-- Description & Avis clients --}}
        <div class="mt-10 grid grid-cols-1 gap-8 lg:grid-cols-12">
            {{-- Description --}}
            <section class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8 lg:col-span-7">
                <h2 class="text-lg font-bold text-slate-900">Description du produit</h2>
                <div class="prose prose-sm mt-4 max-w-none whitespace-pre-line text-slate-600">
                    {{ $product['product_description'] ?: 'Aucune description détaillée fournie par le vendeur.' }}
                </div>
            </section>

            {{-- Avis clients --}}
            <section class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8 lg:col-span-5">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-900">Avis clients ({{ count($reviews) }})</h2>
                    @if((float) ($product['review_average'] ?? 0) > 0)
                        <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-600">
                            ★ {{ number_format((float) $product['review_average'], 1) }} / 5
                        </span>
                    @endif
                </div>

                @if(session('review_success'))
                    <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs text-emerald-800">
                        {{ session('review_success') }}
                    </div>
                @endif

                @if(session('review_error'))
                    <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                        {{ session('review_error') }}
                    </div>
                @endif

                <div class="mt-4 space-y-4">
                    @forelse($reviews as $review)
                        <div class="rounded-2xl bg-slate-50 p-4">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-semibold text-slate-900">{{ $review['userName'] ?? $review['user']['userName'] ?? 'Client Akevas' }}</span>
                                <span class="font-bold text-amber-500">★ {{ (int) ($review['rating'] ?? 5) }}/5</span>
                            </div>
                            <p class="mt-2 text-sm text-slate-600">{{ $review['comment'] ?? '' }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">Aucun avis pour le moment. Soyez le premier à donner votre avis !</p>
                    @endforelse
                </div>

                @if($portalAuthenticated)
                    <form method="POST" action="{{ route('client.products.review', ['productId' => $product['id']]) }}" class="mt-6 space-y-3 border-t border-slate-100 pt-5">
                        @csrf
                        <p class="text-sm font-semibold text-slate-800">Laisser un avis</p>
                        <div>
                            <label for="rating" class="block text-xs font-medium text-slate-600">Note</label>
                            <select id="rating" name="rating" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-[#ed7e0f] focus:outline-none">
                                <option value="5">★★★★★ (5/5)</option>
                                <option value="4">★★★★☆ (4/5)</option>
                                <option value="3">★★★☆☆ (3/5)</option>
                                <option value="2">★★☆☆☆ (2/5)</option>
                                <option value="1">★☆☆☆☆ (1/5)</option>
                            </select>
                        </div>
                        <div>
                            <label for="comment" class="block text-xs font-medium text-slate-600">Votre commentaire</label>
                            <textarea id="comment" name="comment" rows="3" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-[#ed7e0f] focus:outline-none" placeholder="Partagez votre expérience avec ce produit..."></textarea>
                        </div>
                        <button type="submit" class="w-full rounded-xl bg-slate-900 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-slate-800">
                            Publier mon avis
                        </button>
                    </form>
                @else
                    <div class="mt-6 border-t border-slate-100 pt-4 text-center">
                        <a href="{{ route('client.login') }}" class="text-xs font-semibold text-[#ed7e0f] hover:underline">
                            Connectez-vous pour laisser un avis
                        </a>
                    </div>
                @endif
            </section>
        </div>

        {{-- Produits similaires --}}
        @if(!empty($similarProducts))
            <section class="mt-12">
                <h2 class="mb-6 text-xl font-bold text-slate-900 sm:text-2xl">Produits similaires</h2>
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                    @foreach($similarProducts as $sim)
                        <a
                            href="{{ route('client.products.show', ['productUrl' => $sim['product_url'] ?? $sim['id'] ?? '']) }}"
                            class="group overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-md"
                        >
                            <div class="aspect-square overflow-hidden bg-slate-100">
                                <img
                                    src="{{ $sim['product_profile'] ?? asset('images/favicon.png') }}"
                                    alt="{{ $sim['product_name'] ?? 'Produit' }}"
                                    class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                    loading="lazy"
                                >
                            </div>
                            <div class="p-3.5">
                                <h3 class="line-clamp-2 text-sm font-semibold text-slate-900 group-hover:text-[#ed7e0f]">
                                    {{ $sim['product_name'] ?? '' }}
                                </h3>
                                <p class="mt-2 text-sm font-bold text-[#ed7e0f]">
                                    {{ number_format((float) ($sim['product_price'] ?? 0), 0, ',', ' ') }} FCFA
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
