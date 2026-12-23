@extends('layouts.seller')

@section('title', 'Ma boutique — Espace Vendeur')
@section('page_title', 'Ma boutique')

@section('content')
    @php
        $activeTab = request()->query('tab', 'general');
        $shopId = $shop['shop_id'] ?? $shop['id'] ?? null;
        $shopName = $shop['shop_name'] ?? 'Ma boutique';
        $shopKey = $shop['shop_key'] ?? '';
        $shopState = (string) ($shop['state'] ?? '0');
        $stateMeta = match ($shopState) {
            '1' => ['label' => 'Active', 'cls' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
            '2' => ['label' => 'Rejetée', 'cls' => 'bg-rose-50 text-rose-700 border-rose-200'],
            default => ['label' => 'En attente de validation', 'cls' => 'bg-amber-50 text-amber-700 border-amber-200'],
        };
        $shopPhone = $shop['phone_number'] ?? $shop['phone'] ?? ($sellerData['phone_number'] ?? '');
        $shopTown = $shop['town'] ?? '';
        $shopQuarter = $shop['quarter'] ?? '';
        $shopLocation = trim($shopTown . ($shopQuarter !== '' ? ' · ' . $shopQuarter : ''), ' ·');
        $shopCategoriesList = is_array($shop['categories'] ?? null) ? $shop['categories'] : [];
        $shopCategoryIds = collect($shopCategoriesList)->map(fn ($c) => (string) (is_array($c) ? ($c['id'] ?? $c['category_id'] ?? '') : $c))->filter()->values()->all();
        $publicShopUrl = $shopId ? request()->getScheme() . '://' . config('akevas.domains.client') . '/shop/' . $shopId : null;
        $profileUrl = $shopProfile ?? \App\Core\Support\ProductNormalizer::validImageUrl($shop['shop_profile'] ?? null);
        $galleryUrls = $shopImages ?? [];
        $initialTownId = (string) old('town_id', $resolvedTownId ?? ($shop['town_id'] ?? ''));
        $initialQuarterId = (string) old('quarter_id', $resolvedQuarterId ?? ($shop['quarter_id'] ?? ''));
    @endphp

    <div
        class="mx-auto max-w-5xl space-y-6"
        x-data="{
            tab: @js($activeTab),
            townId: @js($initialTownId),
            quarterId: @js($initialQuarterId),
            quarters: @js($quarters),
            get filteredQuarters() {
                if (!this.townId) return this.quarters;
                return this.quarters.filter((q) => String(q.town_id ?? '') === String(this.townId));
            }
        }"
    >
        {{-- Fiche récapitulative complète de la boutique courante --}}
        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
            <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-start">
                <div class="flex items-start gap-4">
                    <div class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-slate-200 bg-orange-50">
                        @if ($profileUrl)
                            <img src="{{ $profileUrl }}" alt="{{ $shopName }}" class="h-full w-full object-cover" onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');">
                            <span class="hidden text-xl font-bold text-[#ed7e0f]">{{ mb_strtoupper(mb_substr($shopName, 0, 1)) }}</span>
                        @else
                            <span class="text-xl font-bold text-[#ed7e0f]">{{ mb_strtoupper(mb_substr($shopName, 0, 1)) }}</span>
                        @endif
                    </div>

                    <div class="min-w-0 space-y-1">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <h1 class="text-xl font-bold text-slate-900">{{ $shopName }}</h1>
                            <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium {{ $stateMeta['cls'] }}">
                                {{ $stateMeta['label'] }}
                            </span>
                        </div>
                        @if ($shopKey !== '')
                            <p class="text-xs text-slate-500">Identifiant visible : <span class="font-semibold text-slate-700">{{ $shopKey }}</span></p>
                        @endif
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 pt-1 text-xs text-slate-600">
                            @if ($shopLocation !== '')
                                <span>{{ $shopLocation }}</span>
                            @endif
                            @if ($shopPhone !== '')
                                <span>{{ $shopPhone }}</span>
                            @endif
                            @if (!empty($sellerData['email']))
                                <span>{{ $sellerData['email'] }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                @if ($publicShopUrl)
                    <a
                        href="{{ $publicShopUrl }}"
                        target="_blank"
                        rel="noopener"
                        class="inline-flex shrink-0 items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50"
                    >
                        <span>Voir en ligne</span>
                        <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                    </a>
                @endif
            </div>

            @if (!empty($shop['shop_description']))
                <p class="mt-4 border-t border-slate-100 pt-4 text-sm leading-relaxed text-slate-600">
                    {{ $shop['shop_description'] }}
                </p>
            @endif

            {{-- Indicateurs clés + catégories actuelles --}}
            <div class="mt-5 grid grid-cols-2 gap-3 border-t border-slate-100 pt-5 sm:grid-cols-4">
                <div class="rounded-xl bg-slate-50 px-4 py-3">
                    <p class="text-[11px] font-medium uppercase tracking-wider text-slate-400">Produits</p>
                    <p class="mt-1 text-lg font-bold text-slate-900 tabular-nums">{{ (int) ($shop['products_count'] ?? 0) }}</p>
                </div>
                <div class="rounded-xl bg-orange-50/60 px-4 py-3">
                    <p class="text-[11px] font-medium uppercase tracking-wider text-[#ed7e0f]">Coins</p>
                    <p class="mt-1 text-lg font-bold text-slate-900 tabular-nums">{{ number_format((int) ($shop['coins'] ?? 0), 0, ',', ' ') }}</p>
                </div>
                <div class="rounded-xl bg-slate-50 px-4 py-3">
                    <p class="text-[11px] font-medium uppercase tracking-wider text-slate-400">Visites</p>
                    <p class="mt-1 text-lg font-bold text-slate-900 tabular-nums">{{ (int) ($shop['visitTotal'] ?? 0) }}</p>
                </div>
                <div class="rounded-xl bg-slate-50 px-4 py-3">
                    <p class="text-[11px] font-medium uppercase tracking-wider text-slate-400">Note moyenne</p>
                    <p class="mt-1 text-lg font-bold text-slate-900 tabular-nums">{{ number_format((float) ($shop['review_average'] ?? 0), 1) }} <span class="text-xs font-normal text-slate-500">({{ (int) ($shop['reviewCount'] ?? 0) }} avis)</span></p>
                </div>
            </div>

            @if (!empty($shopCategoriesList))
                <div class="mt-4 flex flex-wrap items-center gap-2">
                    <span class="text-xs font-medium text-slate-400">Catégories :</span>
                    @foreach ($shopCategoriesList as $cat)
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700">
                            {{ is_array($cat) ? ($cat['category_name'] ?? $cat['name'] ?? '') : $cat }}
                        </span>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Onglets d'édition --}}
        <div class="inline-flex flex-wrap gap-1 rounded-xl border border-slate-200 bg-white p-1 text-sm">
            <button type="button" @click="tab = 'general'" :class="tab === 'general' ? 'bg-[#ed7e0f] text-white' : 'text-slate-600 hover:bg-slate-50'" class="cursor-pointer rounded-lg px-4 py-2 font-medium transition">
                Informations générales
            </button>
            <button type="button" @click="tab = 'categories'" :class="tab === 'categories' ? 'bg-[#ed7e0f] text-white' : 'text-slate-600 hover:bg-slate-50'" class="cursor-pointer rounded-lg px-4 py-2 font-medium transition">
                Catégories
            </button>
            <button type="button" @click="tab = 'images'" :class="tab === 'images' ? 'bg-[#ed7e0f] text-white' : 'text-slate-600 hover:bg-slate-50'" class="cursor-pointer rounded-lg px-4 py-2 font-medium transition">
                Galerie photos
            </button>
        </div>

        {{-- Onglet 1 : Informations générales --}}
        <form x-show="tab === 'general'" method="POST" action="{{ route('seller.shop.update') }}" enctype="multipart/form-data" class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
            @csrf
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="shop_name" class="mb-1 block text-sm font-medium text-slate-700">Nom de la boutique *</label>
                    <input id="shop_name" name="shop_name" type="text" required value="{{ old('shop_name', $shop['shop_name'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-[#ed7e0f]">
                </div>
                <div class="sm:col-span-2">
                    <label for="shop_description" class="mb-1 block text-sm font-medium text-slate-700">Description</label>
                    <textarea id="shop_description" name="shop_description" rows="4" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-[#ed7e0f]">{{ old('shop_description', $shop['shop_description'] ?? '') }}</textarea>
                </div>
                <div>
                    <label for="phone_number" class="mb-1 block text-sm font-medium text-slate-700">Téléphone de contact</label>
                    <input id="phone_number" name="phone_number" type="tel" value="{{ old('phone_number', $shopPhone) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-[#ed7e0f]">
                </div>
                <div>
                    <label for="street" class="mb-1 block text-sm font-medium text-slate-700">Repère / Rue</label>
                    <input id="street" name="street" type="text" value="{{ old('street', $shop['street'] ?? $shop['shop_address'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-[#ed7e0f]">
                </div>
                <div>
                    <label for="town_id" class="mb-1 block text-sm font-medium text-slate-700">Ville</label>
                    <select id="town_id" name="town_id" x-model="townId" @change="quarterId = ''" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-[#ed7e0f]">
                        <option value="">Sélectionner</option>
                        @foreach ($towns as $town)
                            <option value="{{ $town['id'] ?? '' }}">
                                {{ $town['town_name'] ?? $town['name'] ?? '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="quarter_id" class="mb-1 block text-sm font-medium text-slate-700">Quartier</label>
                    <select id="quarter_id" name="quarter_id" x-model="quarterId" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-[#ed7e0f]">
                        <option value="">Sélectionner</option>
                        <template x-for="quarter in filteredQuarters" :key="String(quarter.id)">
                            <option :value="String(quarter.id)" :selected="String(quarter.id) === String(quarterId)" x-text="quarter.quarter_name ?? quarter.name"></option>
                        </template>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="mb-1 block text-sm font-medium text-slate-700">Logo de la boutique</label>
                    <div class="flex items-center gap-4">
                        @if ($profileUrl)
                            <img src="{{ $profileUrl }}" alt="Logo actuel" class="h-16 w-16 rounded-xl border border-slate-200 object-cover">
                        @endif
                        <input type="file" name="shop_profile" accept="image/*" class="text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-orange-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#ed7e0f]">
                    </div>
                </div>
            </div>
            <div class="flex justify-end border-t border-slate-100 pt-4">
                <button type="submit" class="cursor-pointer rounded-xl bg-[#ed7e0f] px-6 py-2.5 text-sm font-semibold text-white hover:bg-[#d97100]">
                    Enregistrer
                </button>
            </div>
        </form>

        {{-- Onglet 2 : Catégories --}}
        <form x-show="tab === 'categories'" x-cloak method="POST" action="{{ route('seller.shop.categories') }}" class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
            @csrf
            <p class="text-sm text-slate-600">Sélectionnez les catégories de produits vendus dans votre boutique.</p>
            <div class="grid max-h-96 grid-cols-2 gap-3 overflow-y-auto pr-1 sm:grid-cols-3">
                @forelse ($categories as $category)
                    @php $cid = (string) ($category['id'] ?? ''); @endphp
                    <label class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-slate-200 p-3 text-sm hover:border-[#ed7e0f]">
                        <input type="checkbox" name="categories[]" value="{{ $cid }}" @checked(in_array($cid, $shopCategoryIds, true)) class="rounded text-[#ed7e0f] focus:ring-[#ed7e0f]">
                        <span class="truncate">{{ $category['category_name'] ?? $category['name'] ?? 'Catégorie' }}</span>
                    </label>
                @empty
                    <p class="col-span-full text-sm text-slate-500">Aucune catégorie disponible pour le moment.</p>
                @endforelse
            </div>
            <div class="flex justify-end border-t border-slate-100 pt-4">
                <button type="submit" class="cursor-pointer rounded-xl bg-[#ed7e0f] px-6 py-2.5 text-sm font-semibold text-white hover:bg-[#d97100]">
                    Mettre à jour les catégories
                </button>
            </div>
        </form>

        {{-- Onglet 3 : Galerie photos --}}
        <form x-show="tab === 'images'" x-cloak method="POST" action="{{ route('seller.shop.images') }}" enctype="multipart/form-data" class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
            @csrf
            <p class="text-sm text-slate-600">Ajoutez des photos de votre boutique physique ou de vos collections pour rassurer les acheteurs.</p>

            @if (!empty($galleryUrls))
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                    @foreach ($galleryUrls as $url)
                        <img src="{{ $url }}" alt="Photo boutique" class="h-28 w-full rounded-xl border border-slate-200 object-cover">
                    @endforeach
                </div>
            @endif

            <label class="block cursor-pointer rounded-xl border-2 border-dashed border-slate-300 p-6 text-center hover:border-[#ed7e0f]">
                <span class="mb-2 block text-sm font-medium text-slate-800">Sélectionner une ou plusieurs photos</span>
                <input type="file" name="images[]" accept="image/*" multiple required class="mx-auto block text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-orange-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#ed7e0f]">
            </label>

            <div class="flex justify-end border-t border-slate-100 pt-4">
                <button type="submit" class="cursor-pointer rounded-xl bg-[#ed7e0f] px-6 py-2.5 text-sm font-semibold text-white hover:bg-[#d97100]">
                    Enregistrer la galerie
                </button>
            </div>
        </form>
    </div>
@endsection
