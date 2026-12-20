@extends('modules.seller.auth.registration.layout')

@section('title', 'Informations de la Boutique — Inscription Vendeur Akevas')
@section('progress', '50.1')

@section('step_content')
    @php
        $hasLogo = !empty($shop['shop_profile']);
        $hasImages = !empty($shop['images']) && is_array($shop['images']);
        $savedCategories = array_map('strval', old('categories', $shop['categories'] ?? []));
        $savedGender = (string) old('shop_gender', $shop['shop_gender'] ?? '');
    @endphp

    <form
        method="POST"
        action="{{ route('seller.register.shop.store') }}"
        enctype="multipart/form-data"
        class="space-y-8"
        x-data="{
            submitting: false,
            compressing: false,
            shopGender: @js($savedGender),
            availableCategories: @js($initialCategories ?? []),
            selectedCategories: @js($savedCategories),
            loadingCategories: false,
            previewLogo: null,
            previewImages: [],
            categoriesUrlBase: @js(url('/_seller/categories-by-gender')),
            async loadCategoriesByGender() {
                this.selectedCategories = [];
                this.availableCategories = [];
                if (!this.shopGender) return;
                this.loadingCategories = true;
                try {
                    const res = await fetch(`${this.categoriesUrlBase}/${encodeURIComponent(this.shopGender)}`, {
                        headers: { 'Accept': 'application/json' },
                    });
                    if (res.ok) {
                        const data = await res.json();
                        this.availableCategories = Array.isArray(data.categories) ? data.categories : [];
                    }
                } finally {
                    this.loadingCategories = false;
                }
            },
            toggleCategory(id) {
                const key = String(id);
                if (this.selectedCategories.includes(key)) {
                    this.selectedCategories = this.selectedCategories.filter(c => c !== key);
                } else {
                    this.selectedCategories.push(key);
                }
            },
            async setPreview(event) {
                const input = event.target;
                if (!input.files || !input.files[0]) return;
                this.compressing = true;
                try {
                    if (window.akevasCompressInput) {
                        const result = await window.akevasCompressInput(input, {
                            maxWidth: 1200,
                            maxHeight: 1200,
                            quality: 0.8,
                            maxSizeMB: 0.8,
                            maxFiles: 1,
                        });
                        if (result.previews[0]) {
                            this.previewLogo = result.previews[0];
                        }
                    } else {
                        this.previewLogo = URL.createObjectURL(input.files[0]);
                    }
                } finally {
                    this.compressing = false;
                }
            },
            async setMultiplePreviews(event) {
                const input = event.target;
                if (!input.files || input.files.length === 0) return;
                this.compressing = true;
                try {
                    if (window.akevasCompressInput) {
                        const result = await window.akevasCompressInput(input, {
                            maxWidth: 1600,
                            maxHeight: 1600,
                            quality: 0.8,
                            maxSizeMB: 0.8,
                            maxFiles: 6,
                        });
                        this.previewImages = result.previews;
                    } else {
                        this.previewImages = Array.from(input.files).slice(0, 6).map(f => URL.createObjectURL(f));
                    }
                } finally {
                    this.compressing = false;
                }
            }
        }"
        @submit="submitting = true"
    >
        @csrf

        <div class="space-y-2">
            <h2 class="text-2xl font-semibold tracking-tight text-gray-900">Informations de la Boutique</h2>
            <p class="text-sm text-gray-500">
                Configurez les détails de votre boutique
            </p>
        </div>

        <div class="space-y-6">
            <div class="space-y-2">
                <label for="shop_name" class="block text-sm font-medium text-gray-900">Nom de la boutique</label>
                <input
                    id="shop_name"
                    name="shop_name"
                    type="text"
                    required
                    value="{{ old('shop_name', $shop['shop_name'] ?? '') }}"
                    placeholder="Ma Super Boutique"
                    class="h-12 w-full rounded-lg border border-gray-200 bg-white px-4 text-sm text-gray-900 placeholder:text-gray-400 focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/15"
                >
            </div>

            <div class="space-y-2">
                <label for="shop_description" class="block text-sm font-medium text-gray-900">Description</label>
                <textarea
                    id="shop_description"
                    name="shop_description"
                    required
                    rows="4"
                    placeholder="Décrivez votre boutique en quelques mots..."
                    class="min-h-[120px] w-full rounded-lg border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 placeholder:text-gray-400 focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/15"
                >{{ old('shop_description', $shop['shop_description'] ?? '') }}</textarea>
            </div>

            <div class="space-y-2">
                <label for="shop_gender" class="block text-sm font-medium text-gray-900">Sélectionnez le genre de votre boutique</label>
                <select
                    id="shop_gender"
                    name="shop_gender"
                    required
                    x-model="shopGender"
                    @change="loadCategoriesByGender()"
                    class="h-12 w-full rounded-lg border border-gray-200 bg-white px-4 text-sm text-gray-900 focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/15"
                >
                    <option value="">Choisir un genre</option>
                    <option value="1">Homme</option>
                    <option value="2">Femme</option>
                    <option value="3">Enfant</option>
                    <option value="4">Mixte</option>
                </select>
            </div>

            <div x-show="shopGender" x-cloak class="rounded-2xl bg-white p-6 shadow-sm">
                <label class="mb-4 block text-lg font-semibold text-gray-900">Catégories</label>

                <div x-show="loadingCategories" class="flex items-center gap-2 text-sm text-gray-500">
                    <span class="h-4 w-4 animate-spin rounded-full border-2 border-[#ed7e0f] border-t-transparent"></span>
                    <span>Chargement des catégories...</span>
                </div>

                <div x-show="!loadingCategories && availableCategories.length > 0" class="flex flex-wrap gap-2.5">
                    <template x-for="cat in availableCategories" :key="String(cat.id)">
                        <label
                            class="inline-flex cursor-pointer items-center gap-2 rounded-xl border px-3.5 py-2 text-sm transition"
                            :class="selectedCategories.includes(String(cat.id)) ? 'border-[#ed7e0f] bg-orange-50 text-[#ed7e0f] font-medium' : 'border-gray-200 bg-white text-gray-700 hover:border-gray-300'"
                        >
                            <input
                                type="checkbox"
                                name="categories[]"
                                :value="String(cat.id)"
                                :checked="selectedCategories.includes(String(cat.id))"
                                @change="toggleCategory(cat.id)"
                                class="sr-only"
                            >
                            <span x-text="cat.category_name ?? cat.name"></span>
                        </label>
                    </template>
                </div>

                <p x-show="!loadingCategories && availableCategories.length === 0" class="text-sm text-gray-500">
                    Aucune catégorie disponible pour ce genre pour le moment.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div class="rounded-xl bg-white p-5 shadow-md">
                    <label for="shop_profile" class="mb-3 block text-sm font-medium text-gray-700">
                        Indiquez le profil de votre boutique <span class="text-red-500">*</span>
                        <span class="block text-xs font-normal text-gray-400">Format recommandé : 200x200 px (JPG, PNG)</span>
                    </label>
                    <div class="flex h-44 w-full items-center justify-center overflow-hidden rounded-xl border-2 border-dashed border-gray-200 bg-gray-50 hover:border-[#ed7e0f]">
                        <input
                            id="shop_profile"
                            name="shop_profile"
                            type="file"
                            accept="image/*"
                            class="hidden"
                            @if(!$hasLogo) required @endif
                            @change="setPreview($event)"
                        >
                        <template x-if="previewLogo">
                            <img :src="previewLogo" alt="Logo boutique" class="h-32 w-32 rounded-lg object-cover">
                        </template>
                        <template x-if="!previewLogo">
                            <label for="shop_profile" class="flex h-full w-full cursor-pointer flex-col items-center justify-center p-4 text-center">
                                <i class="fa-solid fa-circle-user mb-2 text-4xl text-[#ed7e0f]" aria-hidden="true"></i>
                                @if($hasLogo)
                                    <p class="text-sm font-medium text-emerald-700"><i class="fa-solid fa-circle-check mr-1"></i>Logo enregistré</p>
                                    <p class="mt-1 text-xs text-gray-400">Cliquez pour remplacer</p>
                                @else
                                    <p class="text-sm text-gray-500">Cliquez pour ajouter le profil de votre boutique</p>
                                @endif
                            </label>
                        </template>
                    </div>
                </div>

                <div class="rounded-xl bg-white p-5 shadow-md">
                    <label for="images" class="mb-3 block text-sm font-medium text-gray-700">
                        Indiquez au moins 3 photos de votre boutique ou de vos produits <span class="text-red-500">*</span>
                        <span class="block text-xs font-normal text-gray-400">Formats acceptés : JPG, PNG (max 6 images)</span>
                    </label>
                    <div class="flex min-h-44 w-full flex-col items-center justify-center rounded-xl border-2 border-dashed border-gray-200 bg-gray-50 p-4 hover:border-[#ed7e0f]">
                        <input
                            id="images"
                            name="images[]"
                            type="file"
                            accept="image/*"
                            multiple
                            class="hidden"
                            @if(!$hasImages) required @endif
                            @change="setMultiplePreviews($event)"
                        >
                        <template x-if="previewImages.length > 0">
                            <div class="grid w-full grid-cols-3 gap-2">
                                <template x-for="(img, idx) in previewImages" :key="idx">
                                    <img :src="img" alt="" class="h-24 w-full rounded-lg object-cover">
                                </template>
                            </div>
                        </template>
                        <template x-if="previewImages.length === 0">
                            <label for="images" class="flex h-full w-full cursor-pointer flex-col items-center justify-center text-center">
                                <i class="fa-solid fa-images mb-2 text-4xl text-[#ed7e0f]" aria-hidden="true"></i>
                                @if($hasImages)
                                    <p class="text-sm font-medium text-emerald-700"><i class="fa-solid fa-circle-check mr-1"></i>{{ count($shop['images']) }} photo(s) enregistrée(s)</p>
                                    <p class="mt-1 text-xs text-gray-400">Cliquez pour remplacer</p>
                                @else
                                    <p class="text-sm text-gray-500">Cliquez pour ajouter des photos de votre boutique</p>
                                @endif
                            </label>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-8 flex justify-between">
            <a
                href="{{ route('seller.register.identity') }}"
                class="rounded-lg bg-gray-200 px-6 py-3 text-sm font-medium text-gray-700 transition hover:bg-gray-300"
            >
                Précedent
            </a>

            <button
                type="submit"
                :disabled="submitting || compressing"
                class="inline-flex cursor-pointer items-center gap-2 rounded-lg bg-[#ed7e0f] px-6 py-3 text-sm font-medium text-white transition hover:bg-[#ed7e0f]/90 disabled:cursor-not-allowed disabled:opacity-50"
            >
                <span x-show="submitting || compressing" x-cloak class="h-4 w-4 animate-spin rounded-full border-2 border-white border-t-transparent"></span>
                <span x-text="compressing ? 'Compression...' : (submitting ? 'Validation...' : 'Suivant')">Suivant</span>
            </button>
        </div>
    </form>
@endsection
