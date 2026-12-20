@extends('layouts.seller')

@section('title', 'Éditeur de boutique — Espace Vendeur')
@section('page_title', 'Modifier ma boutique')

@section('content')
    @php
        $activeTab = request()->query('tab', 'general');
        $shopCategoryIds = collect($shop['categories'] ?? [])->map(fn ($c) => (string) (is_array($c) ? ($c['id'] ?? $c['category_id'] ?? '') : $c))->filter()->values()->all();
        $shopImages = is_array($shop['images'] ?? null) ? $shop['images'] : [];
    @endphp

    <div class="max-w-4xl mx-auto space-y-6" x-data="{ tab: @js($activeTab) }">
        <div class="inline-flex flex-wrap gap-1 rounded-xl bg-white border border-slate-200 p-1 text-sm">
            <button type="button" @click="tab = 'general'" :class="tab === 'general' ? 'bg-[#ed7e0f] text-white' : 'text-slate-600 hover:bg-slate-50'" class="px-4 py-2 rounded-lg font-medium cursor-pointer transition">
                Informations générales
            </button>
            <button type="button" @click="tab = 'categories'" :class="tab === 'categories' ? 'bg-[#ed7e0f] text-white' : 'text-slate-600 hover:bg-slate-50'" class="px-4 py-2 rounded-lg font-medium cursor-pointer transition">
                Catégories
            </button>
            <button type="button" @click="tab = 'images'" :class="tab === 'images' ? 'bg-[#ed7e0f] text-white' : 'text-slate-600 hover:bg-slate-50'" class="px-4 py-2 rounded-lg font-medium cursor-pointer transition">
                Galerie photos
            </button>
        </div>

        {{-- General tab --}}
        <form x-show="tab === 'general'" method="POST" action="{{ route('seller.shop.update') }}" enctype="multipart/form-data" class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 space-y-5 shadow-xs">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label for="shop_name" class="block text-sm font-medium text-slate-700 mb-1">Nom de la boutique *</label>
                    <input id="shop_name" name="shop_name" type="text" required value="{{ old('shop_name', $shop['shop_name'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] outline-none">
                </div>
                <div class="sm:col-span-2">
                    <label for="shop_description" class="block text-sm font-medium text-slate-700 mb-1">Description</label>
                    <textarea id="shop_description" name="shop_description" rows="4" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] outline-none">{{ old('shop_description', $shop['shop_description'] ?? '') }}</textarea>
                </div>
                <div>
                    <label for="phone_number" class="block text-sm font-medium text-slate-700 mb-1">Téléphone de contact</label>
                    <input id="phone_number" name="phone_number" type="tel" value="{{ old('phone_number', $shop['phone_number'] ?? $shop['phone'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] outline-none">
                </div>
                <div>
                    <label for="street" class="block text-sm font-medium text-slate-700 mb-1">Repère / Rue</label>
                    <input id="street" name="street" type="text" value="{{ old('street', $shop['street'] ?? $shop['shop_address'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] outline-none">
                </div>
                <div>
                    <label for="town_id" class="block text-sm font-medium text-slate-700 mb-1">Ville</label>
                    <select id="town_id" name="town_id" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white outline-none">
                        <option value="">Sélectionner</option>
                        @foreach ($towns as $town)
                            <option value="{{ $town['id'] ?? '' }}" @selected((string) ($shop['town_id'] ?? '') === (string) ($town['id'] ?? ''))>
                                {{ $town['town_name'] ?? $town['name'] ?? '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="quarter_id" class="block text-sm font-medium text-slate-700 mb-1">Quartier</label>
                    <select id="quarter_id" name="quarter_id" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white outline-none">
                        <option value="">Sélectionner</option>
                        @foreach ($quarters as $quarter)
                            <option value="{{ $quarter['id'] ?? '' }}" @selected((string) ($shop['quarter_id'] ?? '') === (string) ($quarter['id'] ?? ''))>
                                {{ $quarter['quarter_name'] ?? $quarter['name'] ?? '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Logo de la boutique</label>
                    <div class="flex items-center gap-4">
                        @if (!empty($shop['shop_profile']))
                            <img src="{{ $shop['shop_profile'] }}" alt="Logo actuel" class="w-16 h-16 rounded-xl object-cover border border-slate-200">
                        @endif
                        <input type="file" name="shop_profile" accept="image/*" class="text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-orange-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#ed7e0f]">
                    </div>
                </div>
            </div>
            <div class="pt-4 border-t border-slate-100 flex justify-end">
                <button type="submit" class="rounded-xl bg-[#ed7e0f] px-6 py-2.5 text-sm font-semibold text-white hover:bg-[#d97100] cursor-pointer">
                    Enregistrer
                </button>
            </div>
        </form>

        {{-- Categories tab --}}
        <form x-show="tab === 'categories'" x-cloak method="POST" action="{{ route('seller.shop.categories') }}" class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 space-y-5 shadow-xs">
            @csrf
            <p class="text-sm text-slate-600">Sélectionnez les catégories de produits vendus dans votre boutique.</p>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 max-h-96 overflow-y-auto pr-1">
                @forelse ($categories as $category)
                    @php $cid = (string) ($category['id'] ?? ''); @endphp
                    <label class="flex items-center gap-2.5 p-3 rounded-xl border border-slate-200 hover:border-[#ed7e0f] cursor-pointer text-sm">
                        <input type="checkbox" name="categories[]" value="{{ $cid }}" @checked(in_array($cid, $shopCategoryIds, true)) class="rounded text-[#ed7e0f] focus:ring-[#ed7e0f]">
                        <span class="truncate">{{ $category['category_name'] ?? $category['name'] ?? 'Catégorie' }}</span>
                    </label>
                @empty
                    <p class="col-span-full text-sm text-slate-500">Aucune catégorie disponible pour le moment.</p>
                @endforelse
            </div>
            <div class="pt-4 border-t border-slate-100 flex justify-end">
                <button type="submit" class="rounded-xl bg-[#ed7e0f] px-6 py-2.5 text-sm font-semibold text-white hover:bg-[#d97100] cursor-pointer">
                    Mettre à jour les catégories
                </button>
            </div>
        </form>

        {{-- Gallery images tab --}}
        <form x-show="tab === 'images'" x-cloak method="POST" action="{{ route('seller.shop.images') }}" enctype="multipart/form-data" class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 space-y-5 shadow-xs">
            @csrf
            <p class="text-sm text-slate-600">Ajoutez des photos de votre boutique physique ou de vos collections pour rassurer les acheteurs.</p>

            @if (!empty($shopImages))
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    @foreach ($shopImages as $img)
                        @php $url = is_array($img) ? ($img['path'] ?? $img['url'] ?? '') : (string) $img; @endphp
                        @if ($url !== '')
                            <img src="{{ $url }}" alt="Photo boutique" class="w-full h-28 object-cover rounded-xl border border-slate-200">
                        @endif
                    @endforeach
                </div>
            @endif

            <label class="block rounded-xl border-2 border-dashed border-slate-300 hover:border-[#ed7e0f] p-6 text-center cursor-pointer">
                <span class="block text-sm font-medium text-slate-800 mb-2">Sélectionner une ou plusieurs photos</span>
                <input type="file" name="images[]" accept="image/*" multiple required class="mx-auto block text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-orange-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#ed7e0f]">
            </label>

            <div class="pt-4 border-t border-slate-100 flex justify-end">
                <button type="submit" class="rounded-xl bg-[#ed7e0f] px-6 py-2.5 text-sm font-semibold text-white hover:bg-[#d97100] cursor-pointer">
                    Enregistrer la galerie
                </button>
            </div>
        </form>
    </div>
@endsection
