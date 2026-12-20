@extends('layouts.seller')

@section('title', ($mode === 'edit' ? 'Modifier un produit' : 'Nouveau produit').' — Espace Vendeur')
@section('page_title', $mode === 'edit' ? 'Modifier le produit' : 'Nouveau produit')

@section('content')
    @php
        $isEdit = $mode === 'edit' && is_array($product);
        $action = $isEdit ? route('seller.products.update', $product['id']) : route('seller.products.store');
    @endphp

    <div class="max-w-3xl mx-auto">
        <div class="mb-5">
            <a href="{{ route('seller.products.index') }}" class="text-sm font-medium text-slate-600 hover:text-[#ed7e0f]">← Retour à mes produits</a>
        </div>

        <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-6" x-data="{ saleMode: @js(old('sale_mode', $product['sale_mode'] ?? 'normal')) }">
            @csrf

            <div class="grid grid-cols-1 gap-5">
                <div>
                    <label for="product_name" class="block text-sm font-medium text-slate-700 mb-1">Nom du produit *</label>
                    <input id="product_name" name="product_name" type="text" required value="{{ old('product_name', $product['product_name'] ?? '') }}" placeholder="Ex : Chaussures en cuir pour homme" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:ring-2 focus:ring-[#ed7e0f]/20 outline-none">
                </div>

                <div>
                    <label for="product_description" class="block text-sm font-medium text-slate-700 mb-1">Description détaillée *</label>
                    <textarea id="product_description" name="product_description" rows="5" required placeholder="Décrivez la matière, les dimensions, les conditions d'entretien..." class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:ring-2 focus:ring-[#ed7e0f]/20 outline-none">{{ old('product_description', $product['product_description'] ?? '') }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="gender_id" class="block text-sm font-medium text-slate-700 mb-1">Genre / Univers</label>
                        <select id="gender_id" name="gender_id" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:border-[#ed7e0f] outline-none">
                            <option value="">Sélectionner</option>
                            @foreach ($genders as $gender)
                                <option value="{{ $gender['id'] ?? '' }}" @selected((string) old('gender_id', $product['gender_id'] ?? '') === (string) ($gender['id'] ?? ''))>
                                    {{ $gender['gender_name'] ?? $gender['name'] ?? '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="category_id" class="block text-sm font-medium text-slate-700 mb-1">Catégorie</label>
                        <select id="category_id" name="category_id" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:border-[#ed7e0f] outline-none">
                            <option value="">Sélectionner</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category['id'] ?? '' }}" @selected((string) old('category_id', $product['category_id'] ?? '') === (string) ($category['id'] ?? ''))>
                                    {{ $category['category_name'] ?? $category['name'] ?? '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="product_price" class="block text-sm font-medium text-slate-700 mb-1">Prix (XAF) *</label>
                        <input id="product_price" name="product_price" type="number" step="1" min="0" required value="{{ old('product_price', $product['product_price'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] outline-none">
                    </div>
                    <div>
                        <label for="product_quantity" class="block text-sm font-medium text-slate-700 mb-1">Stock disponible *</label>
                        <input id="product_quantity" name="product_quantity" type="number" min="0" required value="{{ old('product_quantity', $product['product_quantity'] ?? 1) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] outline-none">
                    </div>
                    <div>
                        <label for="sale_mode" class="block text-sm font-medium text-slate-700 mb-1">Mode de vente</label>
                        <select id="sale_mode" name="sale_mode" x-model="saleMode" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:border-[#ed7e0f] outline-none">
                            <option value="normal">Prix normal</option>
                            <option value="wholesale">Prix de gros</option>
                        </select>
                    </div>
                </div>

                <div x-show="saleMode === 'wholesale'" x-cloak class="grid grid-cols-1 sm:grid-cols-2 gap-4 rounded-xl bg-slate-50 border border-slate-200 p-4">
                    <div>
                        <label for="wholesale_price" class="block text-sm font-medium text-slate-700 mb-1">Prix unitaire de gros (XAF)</label>
                        <input id="wholesale_price" name="wholesale_price" type="number" min="0" value="{{ old('wholesale_price', $product['wholesale_price'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white outline-none">
                    </div>
                    <div>
                        <label for="min_wholesale_qty" class="block text-sm font-medium text-slate-700 mb-1">Quantité minimale</label>
                        <input id="min_wholesale_qty" name="min_wholesale_qty" type="number" min="1" value="{{ old('min_wholesale_qty', $product['min_wholesale_qty'] ?? 5) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label class="block rounded-xl border-2 border-dashed border-slate-300 hover:border-[#ed7e0f] p-4 cursor-pointer">
                        <span class="block text-sm font-medium text-slate-800 mb-1">Image principale</span>
                        @if ($isEdit && !empty($product['product_profile']))
                            <img src="{{ $product['product_profile'] }}" alt="" class="w-20 h-20 object-cover rounded-lg mb-2 border border-slate-200">
                        @endif
                        <input type="file" name="product_profile" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-orange-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#ed7e0f]">
                    </label>

                    <label class="block rounded-xl border-2 border-dashed border-slate-300 hover:border-[#ed7e0f] p-4 cursor-pointer">
                        <span class="block text-sm font-medium text-slate-800 mb-1">Photos supplémentaires</span>
                        <p class="text-xs text-slate-500 mb-2">Sélectionnez plusieurs images si besoin.</p>
                        <input type="file" name="images[]" accept="image/*" multiple class="block w-full text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-orange-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#ed7e0f]">
                    </label>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('seller.products.index') }}" class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Annuler
                </a>
                <button type="submit" class="rounded-xl bg-[#ed7e0f] px-6 py-2.5 text-sm font-semibold text-white hover:bg-[#d97100] cursor-pointer">
                    {{ $isEdit ? 'Enregistrer les modifications' : 'Publier le produit' }}
                </button>
            </div>
        </form>
    </div>
@endsection
