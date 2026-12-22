@extends('layouts.client')

@section('title', ($product['product_name'] ?? 'Produit') . ' | Akevas')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags((string) ($product['product_description'] ?? '')), 160))
@section('og_image', $product['product_profile'] ?? asset('images/favicon.png'))

@section('content')
    @php
        $productDeepLinkUrl = (string) ($product['product_url'] ?? request()->route('productUrl') ?? '');
    @endphp
    @if ($productDeepLinkUrl !== '')
        <x-client.open-in-app-banner :path="'produit/' . $productDeepLinkUrl" label="Voir ce produit dans l'app Akevas" />
    @endif

    @php
        $productCategories = is_array($product['product_categories'] ?? null) ? $product['product_categories'] : [];
        $firstCategory = $productCategories[0] ?? null;
        $reviews = is_array($product['reviews'] ?? null) ? $product['reviews'] : [];
    @endphp

    <div class="mx-auto max-w-[1440px] px-4 py-8 sm:px-6 lg:px-8 lg:py-10">
        {{-- Fil d'Ariane épuré --}}
        <nav class="mb-8 flex flex-wrap items-center gap-2 text-xs text-slate-500" aria-label="Fil d'Ariane">
            <a href="{{ route('client.home') }}" wire:navigate class="hover:text-[#ed7e0f]">Accueil</a>
            <span>→</span>
            @if($firstCategory)
                <a href="{{ route('client.categories.show', ['url' => $firstCategory['category_url'] ?? $firstCategory['id'] ?? '']) }}" wire:navigate class="hover:text-[#ed7e0f]">
                    {{ $firstCategory['category_name'] ?? $firstCategory['name'] ?? 'Catégorie' }}
                </a>
                <span>→</span>
            @endif
            <span class="font-medium text-slate-800">{{ $product['product_name'] ?? 'Produit' }}</span>
        </nav>

        {{-- Bloc principal 2 colonnes spacieux --}}
        @livewire(\App\Modules\Client\Livewire\ProductConfigurator::class, ['product' => $product])

        {{-- Onglets épurés : Description & Avis --}}
        <section class="mt-16 rounded-3xl border border-slate-200/70 bg-white p-6 shadow-xs sm:p-10" x-data="{ tab: 'description' }">
            <div class="flex items-center gap-6 border-b border-slate-200">
                <button
                    type="button"
                    @click="tab = 'description'"
                    :class="tab === 'description' ? 'border-[#ed7e0f] text-slate-900' : 'border-transparent text-slate-500 hover:text-slate-800'"
                    class="-mb-px border-b-2 pb-3.5 text-sm font-bold transition"
                >
                    Description
                </button>
                <button
                    type="button"
                    @click="tab = 'reviews'"
                    :class="tab === 'reviews' ? 'border-[#ed7e0f] text-slate-900' : 'border-transparent text-slate-500 hover:text-slate-800'"
                    class="-mb-px border-b-2 pb-3.5 text-sm font-bold transition"
                >
                    Avis clients ({{ count($reviews) }})
                </button>
            </div>

            {{-- Onglet Description --}}
            <div x-show="tab === 'description'" class="pt-6">
                <div class="max-w-3xl whitespace-pre-line text-sm leading-relaxed text-slate-600">
                    {{ $product['product_description'] ?: 'Aucune description détaillée fournie par le vendeur.' }}
                </div>
            </div>

            {{-- Onglet Avis --}}
            <div x-show="tab === 'reviews'" x-cloak class="pt-6">
                @if(session('review_success'))
                    <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs text-emerald-800">
                        {{ session('review_success') }}
                    </div>
                @endif
                @if(session('review_error'))
                    <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                        {{ session('review_error') }}
                    </div>
                @endif

                <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
                    <div class="space-y-4 lg:col-span-7">
                        @forelse($reviews as $review)
                            <div class="rounded-2xl bg-slate-50 p-4">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="font-semibold text-slate-900">{{ $review['userName'] ?? $review['user']['userName'] ?? 'Client Akevas' }}</span>
                                    <span class="font-bold text-amber-500">★ {{ (int) ($review['rating'] ?? 5) }}/5</span>
                                </div>
                                <p class="mt-2 text-sm text-slate-600">{{ $review['comment'] ?? '' }}</p>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">Aucun avis pour le moment.</p>
                        @endforelse
                    </div>

                    <div class="lg:col-span-5">
                        @if($portalAuthenticated)
                            <form method="POST" action="{{ route('client.products.review', ['productId' => $product['id']]) }}" class="space-y-3 rounded-2xl border border-slate-200/80 p-5">
                                @csrf
                                <p class="text-sm font-bold text-slate-900">Donner votre avis</p>
                                <select name="rating" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-[#ed7e0f] focus:outline-none">
                                    <option value="5">★★★★★ (5/5)</option>
                                    <option value="4">★★★★☆ (4/5)</option>
                                    <option value="3">★★★☆☆ (3/5)</option>
                                    <option value="2">★★☆☆☆ (2/5)</option>
                                    <option value="1">★☆☆☆☆ (1/5)</option>
                                </select>
                                <textarea name="comment" rows="3" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-[#ed7e0f] focus:outline-none" placeholder="Votre expérience avec ce produit..."></textarea>
                                <button type="submit" class="w-full rounded-xl bg-slate-900 px-4 py-2.5 text-xs font-bold text-white hover:bg-slate-800">
                                    Publier
                                </button>
                            </form>
                        @else
                            <div class="rounded-2xl bg-slate-50 p-6 text-center">
                                <p class="text-sm text-slate-600">Vous avez acheté ce produit ?</p>
                                <a href="{{ route('client.login') }}" class="mt-3 inline-block text-xs font-bold text-[#ed7e0f] hover:underline">
                                    Connectez-vous pour laisser un avis →
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        {{-- Produits similaires --}}
        @if(!empty($similarProducts))
            <section class="mt-16">
                <h2 class="mb-6 text-xl font-bold text-slate-900 sm:text-2xl">Vous aimerez aussi</h2>
                <div class="grid grid-cols-2 gap-5 sm:grid-cols-3 lg:grid-cols-4">
                    @foreach($similarProducts as $sim)
                        <x-client.product-card :product="$sim" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
