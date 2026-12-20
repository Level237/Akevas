@extends('layouts.seller')

@section('title', ($mode === 'edit' ? 'Modifier le produit' : 'Créer un produit').' — Espace Vendeur')

@section('content')
    @if (!($isSellerValidated ?? ($isSeller !== 0)))
        <x-seller.account-not-activated :store-state="$storeState ?? '0'" />
    @else
        <div x-data="sellerProductForm(@js($formConfig))" class="space-y-6">
        {{-- Toast discret --}}
        <div
            x-show="toastMessage !== ''"
            x-cloak
            x-transition
            class="fixed right-4 top-20 z-50 flex items-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 shadow-lg"
        >
            <i class="fa-regular fa-circle-check text-emerald-600" aria-hidden="true"></i>
            <span x-text="toastMessage"></span>
        </div>

        {{-- Modale 1 : Sélection Type de produit & Mode de vente (fidèle à ProductTypeModal.tsx) --}}
        <div
            x-show="showTypeModal"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4 backdrop-blur-xs"
            @keydown.escape.window="if (mode === 'edit' || modalSelectedType) showTypeModal = false"
        >
            <div class="w-full max-w-2xl overflow-hidden rounded-xl bg-white shadow-2xl">
                {{-- Header modal --}}
                <div class="flex items-center justify-between border-b border-gray-200 bg-gray-50 px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div class="flex items-center gap-2">
                            <div
                                class="flex h-6 w-6 items-center justify-center rounded-full text-xs font-medium"
                                :class="modalStep === 'type' ? 'bg-[#ed7e0f] text-white' : 'bg-gray-300 text-gray-600'"
                            >1</div>
                            <div class="h-1.5 w-1.5 rounded-full bg-gray-300"></div>
                            <div
                                class="flex h-6 w-6 items-center justify-center rounded-full text-xs font-medium"
                                :class="modalStep === 'wholesale' ? 'bg-[#ed7e0f] text-white' : 'bg-gray-300 text-gray-600'"
                            >2</div>
                        </div>
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900" x-text="modalStep === 'type' ? 'Type de produit' : 'Mode de vente'"></h2>
                            <p class="text-sm text-gray-500" x-text="modalStep === 'type' ? 'Étape 1 sur 2' : 'Étape 2 sur 2'"></p>
                        </div>
                    </div>
                    <a
                        href="{{ route('seller.products.index') }}"
                        x-show="mode === 'create' && !modalSelectedType"
                        class="rounded-lg p-2 text-gray-500 transition hover:bg-gray-200"
                        aria-label="Fermer"
                    >
                        <i class="fa-solid fa-xmark text-lg" aria-hidden="true"></i>
                    </a>
                    <button
                        type="button"
                        x-show="mode === 'edit' || modalSelectedType"
                        @click="showTypeModal = false"
                        class="cursor-pointer rounded-lg p-2 text-gray-500 transition hover:bg-gray-200"
                        aria-label="Fermer"
                    >
                        <i class="fa-solid fa-xmark text-lg" aria-hidden="true"></i>
                    </button>
                </div>

                <div class="p-6">
                    {{-- Étape 1 : Simple vs Variable --}}
                    <div x-show="modalStep === 'type'">
                        <div class="mb-6 text-center">
                            <h3 class="mb-1.5 text-lg font-medium text-gray-900">Quel type de produit ?</h3>
                            <p class="text-sm text-gray-600">Choisissez le format adapté à votre produit</p>
                        </div>

                        <div class="space-y-3">
                            <button
                                type="button"
                                @click="modalSelectedType = 'simple'"
                                class="w-full cursor-pointer rounded-lg border-2 p-4 text-left transition"
                                :class="modalSelectedType === 'simple' ? 'border-[#ed7e0f] bg-[#ed7e0f]/5' : 'border-gray-200 hover:border-[#ed7e0f]/50 hover:bg-gray-50'"
                            >
                                <div class="flex items-center gap-3">
                                    <div
                                        class="flex h-10 w-10 items-center justify-center rounded-lg"
                                        :class="modalSelectedType === 'simple' ? 'bg-[#ed7e0f] text-white' : 'bg-gray-100 text-gray-600'"
                                    >
                                        <i class="fa-solid fa-box text-lg" aria-hidden="true"></i>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-medium text-gray-900">Produit Simple</h4>
                                        <p class="mt-0.5 text-sm text-gray-600">Un seul prix, une seule référence. Idéal pour les accessoires et articles uniques.</p>
                                    </div>
                                    <span x-show="modalSelectedType === 'simple'" class="flex h-5 w-5 items-center justify-center rounded-full bg-[#ed7e0f]">
                                        <span class="h-2 w-2 rounded-full bg-white"></span>
                                    </span>
                                </div>
                            </button>

                            <button
                                type="button"
                                @click="modalSelectedType = 'variable'"
                                class="w-full cursor-pointer rounded-lg border-2 p-4 text-left transition"
                                :class="modalSelectedType === 'variable' ? 'border-[#ed7e0f] bg-[#ed7e0f]/5' : 'border-gray-200 hover:border-[#ed7e0f]/50 hover:bg-gray-50'"
                            >
                                <div class="flex items-center gap-3">
                                    <div
                                        class="flex h-10 w-10 items-center justify-center rounded-lg"
                                        :class="modalSelectedType === 'variable' ? 'bg-[#ed7e0f] text-white' : 'bg-gray-100 text-gray-600'"
                                    >
                                        <i class="fa-solid fa-palette text-lg" aria-hidden="true"></i>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-medium text-gray-900">Produit Variable</h4>
                                        <p class="mt-0.5 text-sm text-gray-600">Plusieurs variations, tailles, couleurs. Parfait pour vêtements et chaussures.</p>
                                    </div>
                                    <span x-show="modalSelectedType === 'variable'" class="flex h-5 w-5 items-center justify-center rounded-full bg-[#ed7e0f]">
                                        <span class="h-2 w-2 rounded-full bg-white"></span>
                                    </span>
                                </div>
                            </button>
                        </div>
                    </div>

                    {{-- Étape 2 : Détail vs Gros --}}
                    <div x-show="modalStep === 'wholesale'">
                        <div class="mb-6 text-center">
                            <h3 class="mb-1.5 text-lg font-medium text-gray-900">Mode de vente</h3>
                            <p class="text-sm text-gray-600">Choisissez votre stratégie de vente</p>
                        </div>

                        <div class="space-y-3">
                            <button
                                type="button"
                                @click="selectWholesaleMode(false)"
                                class="w-full cursor-pointer rounded-lg border-2 p-4 text-left transition"
                                :class="modalIsWholesale === false ? 'border-green-500 bg-green-50' : 'border-gray-200 hover:border-green-300 hover:bg-gray-50'"
                            >
                                <div class="flex items-center gap-3">
                                    <div
                                        class="flex h-10 w-10 items-center justify-center rounded-lg"
                                        :class="modalIsWholesale === false ? 'bg-green-500 text-white' : 'bg-gray-100 text-gray-600'"
                                    >
                                        <i class="fa-solid fa-bag-shopping text-lg" aria-hidden="true"></i>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-medium text-gray-900">Vente au détail</h4>
                                        <p class="mt-0.5 text-sm text-gray-600">Vente individuelle aux clients finaux. Prix unitaire.</p>
                                    </div>
                                    <span x-show="modalIsWholesale === false" class="flex h-5 w-5 items-center justify-center rounded-full bg-green-500">
                                        <span class="h-2 w-2 rounded-full bg-white"></span>
                                    </span>
                                </div>
                            </button>

                            <button
                                type="button"
                                @click="selectWholesaleMode(true)"
                                class="w-full cursor-pointer rounded-lg border-2 p-4 text-left transition"
                                :class="modalIsWholesale === true ? 'border-purple-500 bg-purple-50' : 'border-gray-200 hover:border-purple-300 hover:bg-gray-50'"
                            >
                                <div class="flex items-center gap-3">
                                    <div
                                        class="flex h-10 w-10 items-center justify-center rounded-lg"
                                        :class="modalIsWholesale === true ? 'bg-purple-500 text-white' : 'bg-gray-100 text-gray-600'"
                                    >
                                        <i class="fa-solid fa-boxes-stacked text-lg" aria-hidden="true"></i>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-medium text-gray-900">Vente en gros</h4>
                                        <p class="mt-0.5 text-sm text-gray-600">Vente en grandes quantités aux revendeurs. Tarifs préférentiels.</p>
                                    </div>
                                    <span x-show="modalIsWholesale === true" class="flex h-5 w-5 items-center justify-center rounded-full bg-purple-500">
                                        <span class="h-2 w-2 rounded-full bg-white"></span>
                                    </span>
                                </div>
                            </button>
                        </div>
                    </div>

                    {{-- Navigation modal --}}
                    <div class="mt-8 flex items-center justify-between">
                        <div>
                            <button
                                type="button"
                                x-show="modalStep === 'wholesale'"
                                @click="backTypeModal()"
                                class="cursor-pointer px-4 py-2 text-sm font-medium text-gray-600 transition hover:text-gray-900"
                            >
                                <i class="fa-solid fa-arrow-left mr-1.5 text-xs" aria-hidden="true"></i>
                                Retour
                            </button>
                        </div>

                        <button
                            type="button"
                            @click="confirmTypeModal()"
                            :disabled="(modalStep === 'type' && !modalSelectedType) || (modalStep === 'wholesale' && modalIsWholesale === null)"
                            class="rounded-lg px-6 py-2.5 text-sm font-medium transition"
                            :class="((modalStep === 'type' && modalSelectedType) || (modalStep === 'wholesale' && modalIsWholesale !== null))
                                ? 'cursor-pointer bg-[#ed7e0f] text-white hover:bg-[#ed7e0f]/90'
                                : 'cursor-not-allowed bg-gray-200 text-gray-400'"
                            x-text="modalStep === 'type' ? 'Continuer' : 'Terminer'"
                        ></button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Formulaire principal --}}
        <form @submit.prevent="submitForm()" enctype="multipart/form-data" class="space-y-6">
            {{-- Header sticky (fidèle à CreateProductPage.tsx / EditProductPage.tsx) --}}
            <div class="sticky top-16 z-30 rounded-2xl border border-gray-200 bg-white/95 px-4 py-4 shadow-xs backdrop-blur-sm sm:px-6">
                {{-- Mobile --}}
                <div class="md:hidden">
                    <div class="flex items-center justify-between gap-2">
                        <a href="{{ route('seller.products.index') }}" class="rounded-xl p-2 text-gray-600 transition hover:bg-gray-100" aria-label="Retour">
                            <i class="fa-solid fa-chevron-left text-base" aria-hidden="true"></i>
                        </a>
                        <div class="flex min-w-0 flex-col items-center">
                            <h1 class="truncate bg-gradient-to-r from-[#6e0a13] to-orange-600 bg-clip-text text-lg font-bold text-transparent">
                                <span x-text="mode === 'edit' ? 'Modifier le produit' : (productType === 'simple' ? 'Produit simple' : 'Produit variable')"></span>
                            </h1>
                            <span
                                x-show="isWholesale"
                                class="mt-0.5 inline-flex items-center gap-1 rounded-full bg-gradient-to-r from-purple-500 to-indigo-600 px-2.5 py-0.5 text-[11px] font-medium text-white"
                            >
                                <i class="fa-solid fa-boxes-stacked text-[9px]" aria-hidden="true"></i> Vente en gros
                            </span>
                        </div>
                        <button
                            type="submit"
                            :disabled="submitting"
                            class="inline-flex items-center gap-1.5 rounded-xl bg-[#6e0a13] px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-[#570810] disabled:opacity-60"
                        >
                            <i x-show="submitting" class="fa-solid fa-spinner fa-spin" aria-hidden="true"></i>
                            <span x-text="submitting ? 'Envoi...' : (mode === 'edit' ? 'Enregistrer' : 'Publier')"></span>
                        </button>
                    </div>
                </div>

                {{-- Desktop --}}
                <div class="hidden items-center justify-between gap-4 md:flex">
                    <div>
                        <div class="flex flex-wrap items-center gap-3">
                            <h1 class="bg-gradient-to-r from-[#ed7e0f] to-orange-600 bg-clip-text text-2xl font-bold text-transparent">
                                <span x-text="mode === 'edit' ? 'Modifier le produit' : (productType === 'simple' ? 'Créer un produit simple' : 'Créer un produit variable')"></span>
                            </h1>
                            <span
                                x-show="isWholesale"
                                class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-purple-500 to-indigo-600 px-3 py-1 text-xs font-medium text-white"
                            >
                                <i class="fa-solid fa-boxes-stacked text-[10px]" aria-hidden="true"></i> Vente en gros
                            </span>
                            <button
                                type="button"
                                x-show="mode === 'create'"
                                @click="openTypeModal()"
                                class="cursor-pointer rounded-lg border border-gray-200 bg-gray-50 px-2.5 py-1 text-xs font-medium text-gray-600 transition hover:bg-gray-100"
                            >
                                Changer le type
                            </button>
                        </div>
                        <p class="mt-1 text-sm text-gray-600" x-text="productType === 'simple' ? 'Ajoutez un nouveau produit sans variations' : 'Créez un produit avec plusieurs variations'"></p>
                    </div>

                    <div class="flex items-center gap-3">
                        <a
                            href="{{ route('seller.products.index') }}"
                            class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50"
                        >
                            Annuler
                        </a>
                        <button
                            type="submit"
                            :disabled="submitting"
                            class="inline-flex cursor-pointer items-center gap-2 rounded-xl bg-[#6e0a13] px-6 py-2 text-sm font-medium text-white transition hover:bg-[#570810] disabled:opacity-60"
                        >
                            <i :class="submitting ? 'fa-solid fa-spinner fa-spin' : 'fa-regular fa-floppy-disk'" aria-hidden="true"></i>
                            <span x-text="submitting ? 'Enregistrement...' : (mode === 'edit' ? 'Enregistrer' : 'Publier')"></span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Bannière d'erreur de validation / API --}}
            <div
                x-show="formError !== ''"
                x-cloak
                class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800"
            >
                <i class="fa-solid fa-circle-exclamation mt-0.5 text-red-600" aria-hidden="true"></i>
                <span class="flex-1 font-medium" x-text="formError"></span>
                <button type="button" @click="formError = ''" class="cursor-pointer text-red-500 hover:text-red-700" aria-label="Fermer">
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                </button>
            </div>

            {{-- Grille principale 3 colonnes (fidèle à CreateProductPage.tsx) --}}
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                {{-- Colonne principale (2/3) --}}
                <div class="space-y-6 lg:col-span-2">
                    {{-- Informations de base --}}
                    <div class="space-y-6 rounded-2xl bg-white p-6 shadow-sm">
                        <input
                            type="text"
                            x-model="name"
                            class="w-full border-0 border-b border-gray-200 px-2 py-3 text-xl font-medium text-gray-900 placeholder:text-gray-400 focus:border-[#ed7e0f] focus:outline-none sm:text-2xl"
                            placeholder="Nom du produit"
                        >

                        <div x-show="productType === 'simple'" class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-gray-700">Prix</label>
                                <input
                                    type="number"
                                    min="0"
                                    x-model="price"
                                    class="w-full rounded-xl border-0 bg-gray-50 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]"
                                    :placeholder="(isWholesale && isOnlyWhole) ? 'Prix d\'un article' : 'Prix de détail (FCFA)'"
                                >
                            </div>

                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-gray-700">Stock</label>
                                <input
                                    type="number"
                                    min="0"
                                    x-model="stock"
                                    class="w-full rounded-xl border-0 bg-gray-50 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]"
                                    placeholder="Quantité disponible"
                                >
                            </div>
                        </div>

                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700">Description</label>
                            <textarea
                                x-model="description"
                                rows="6"
                                class="w-full rounded-xl border-0 bg-gray-50 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]"
                                placeholder="Description détaillée du produit..."
                            ></textarea>
                        </div>
                    </div>

                    {{-- Section Prix de Gros (simple ou variable colorOnly) --}}
                    <div
                        x-show="isWholesale && (productType === 'simple' || selectedAttributeType === 'colorOnly')"
                        x-cloak
                        class="rounded-2xl border border-purple-100 bg-gradient-to-r from-purple-50 to-indigo-50 p-6 shadow-sm"
                    >
                        <div class="mb-5 flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-r from-purple-500 to-indigo-600 text-white">
                                <i class="fa-solid fa-boxes-stacked text-base" aria-hidden="true"></i>
                            </div>
                            <div>
                                <h2 class="text-lg font-bold text-gray-900">Prix de Gros</h2>
                                <p class="text-sm font-medium text-purple-600">Configurez vos tarifs pour les revendeurs</p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <template x-for="(wp, index) in wholesalePrices" :key="index">
                                <div class="rounded-xl border border-purple-200 bg-white p-4">
                                    <div class="mb-3 flex items-center justify-between">
                                        <span class="text-sm font-medium text-purple-600" x-text="'Prix #' + (index + 1)"></span>
                                        <button
                                            type="button"
                                            x-show="wholesalePrices.length > 1"
                                            @click="removeWholesalePrice(index)"
                                            class="cursor-pointer rounded-lg p-1 text-red-500 transition hover:bg-red-50"
                                            aria-label="Supprimer ce palier"
                                        >
                                            <i class="fa-solid fa-xmark text-sm" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                        <div>
                                            <label class="mb-1.5 block text-xs font-semibold text-gray-700">Quantité minimale</label>
                                            <input
                                                type="number"
                                                min="1"
                                                x-model.number="wp.min_quantity"
                                                placeholder="Ex: 10"
                                                class="w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-sm focus:border-transparent focus:outline-none focus:ring-2 focus:ring-purple-500"
                                            >
                                        </div>
                                        <div>
                                            <label class="mb-1.5 block text-xs font-semibold text-gray-700">Prix par unité (FCFA)</label>
                                            <input
                                                type="number"
                                                min="0"
                                                x-model.number="wp.wholesale_price"
                                                placeholder="Ex: 5000"
                                                class="w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-sm focus:border-transparent focus:outline-none focus:ring-2 focus:ring-purple-500"
                                            >
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <div class="mt-4 flex justify-center">
                            <button
                                type="button"
                                @click="addWholesalePrice()"
                                class="cursor-pointer rounded-lg border border-purple-500 bg-transparent px-4 py-2 text-sm font-medium text-purple-600 transition hover:bg-purple-50"
                            >
                                <i class="fa-solid fa-plus mr-1.5 text-xs" aria-hidden="true"></i>
                                Ajouter un prix
                            </button>
                        </div>
                    </div>

                    {{-- Genre, Catégories & Sous-catégories --}}
                    <div class="space-y-6 rounded-2xl bg-white p-6 shadow-sm">
                        <div>
                            <label class="mb-2.5 block text-base font-semibold text-gray-900">Genre produit</label>
                            <select
                                x-model.number="gender"
                                @change="onGenderChange()"
                                class="w-full rounded-xl border-0 bg-gray-50 px-4 py-2.5 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]"
                            >
                                <option value="0">Choisir un genre</option>
                                <option value="1">Homme</option>
                                <option value="2">Femme</option>
                                <option value="3">Enfant</option>
                                <option value="4">Mixte</option>
                            </select>
                        </div>

                        {{-- MultiSelect Catégories --}}
                        <div x-show="gender > 0" x-cloak class="relative" @click.outside="catOpen = false">
                            <label class="mb-2.5 block text-base font-semibold text-gray-900">Catégories</label>

                            <div x-show="loadingCategories" class="flex h-12 items-center justify-center rounded-xl bg-gray-50">
                                <i class="fa-solid fa-spinner fa-spin text-[#ed7e0f]" aria-hidden="true"></i>
                            </div>

                            <div x-show="!loadingCategories">
                                <button
                                    type="button"
                                    @click="catOpen = !catOpen"
                                    class="flex min-h-[44px] w-full cursor-pointer flex-wrap items-center justify-between gap-2 rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-left text-sm transition hover:border-gray-300"
                                >
                                    <div class="flex flex-wrap gap-1.5">
                                        <span x-show="selectedCategories.length === 0" class="text-gray-400">Sélectionner les catégories...</span>
                                        <template x-for="catId in selectedCategories" :key="catId">
                                            <span class="inline-flex items-center gap-1 rounded-md bg-orange-100 px-2 py-0.5 text-xs font-medium text-[#ed7e0f]">
                                                <span x-text="categoryLabel(catId)"></span>
                                                <i class="fa-solid fa-xmark cursor-pointer text-[10px]" @click.stop="toggleCategory(catId)" aria-hidden="true"></i>
                                            </span>
                                        </template>
                                    </div>
                                    <i class="fa-solid fa-chevron-down text-xs text-gray-400" aria-hidden="true"></i>
                                </button>

                                <div
                                    x-show="catOpen"
                                    x-cloak
                                    class="absolute z-20 mt-1.5 w-full rounded-xl border border-gray-200 bg-white p-2 shadow-lg"
                                >
                                    <input
                                        type="text"
                                        x-model="catSearch"
                                        placeholder="Rechercher une catégorie..."
                                        class="mb-2 w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-[#ed7e0f]"
                                    >
                                    <div class="max-h-52 space-y-0.5 overflow-y-auto">
                                        <template x-for="cat in filteredCategories" :key="cat.id">
                                            <button
                                                type="button"
                                                @click="toggleCategory(cat.id)"
                                                class="flex w-full cursor-pointer items-center justify-between rounded-lg px-3 py-2 text-left text-sm transition hover:bg-gray-50"
                                                :class="selectedCategories.includes(cat.id) ? 'bg-orange-50 font-medium text-[#ed7e0f]' : 'text-gray-700'"
                                            >
                                                <span x-text="cat.label"></span>
                                                <i x-show="selectedCategories.includes(cat.id)" class="fa-solid fa-check text-xs" aria-hidden="true"></i>
                                            </button>
                                        </template>
                                        <p x-show="filteredCategories.length === 0" class="py-3 text-center text-xs text-gray-400">Aucune catégorie disponible</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- MultiSelect Sous-catégories --}}
                        <div x-show="selectedCategories.length > 0" x-cloak class="relative" @click.outside="subCatOpen = false">
                            <label class="mb-2.5 block text-base font-semibold text-gray-900">Sous-catégories</label>

                            <div x-show="loadingSubCategories" class="flex h-12 items-center justify-center rounded-xl bg-gray-50">
                                <i class="fa-solid fa-spinner fa-spin text-[#ed7e0f]" aria-hidden="true"></i>
                            </div>

                            <div x-show="!loadingSubCategories">
                                <button
                                    type="button"
                                    @click="subCatOpen = !subCatOpen"
                                    class="flex min-h-[44px] w-full cursor-pointer flex-wrap items-center justify-between gap-2 rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-left text-sm transition hover:border-gray-300"
                                >
                                    <div class="flex flex-wrap gap-1.5">
                                        <span x-show="selectedSubCategories.length === 0" class="text-gray-400">Sélectionner les sous-catégories...</span>
                                        <template x-for="subId in selectedSubCategories" :key="subId">
                                            <span class="inline-flex items-center gap-1 rounded-md bg-blue-100 px-2 py-0.5 text-xs font-medium text-blue-700">
                                                <span x-text="subCategoryLabel(subId)"></span>
                                                <i class="fa-solid fa-xmark cursor-pointer text-[10px]" @click.stop="toggleSubCategory(subId)" aria-hidden="true"></i>
                                            </span>
                                        </template>
                                    </div>
                                    <i class="fa-solid fa-chevron-down text-xs text-gray-400" aria-hidden="true"></i>
                                </button>

                                <div
                                    x-show="subCatOpen"
                                    x-cloak
                                    class="absolute z-20 mt-1.5 w-full rounded-xl border border-gray-200 bg-white p-2 shadow-lg"
                                >
                                    <input
                                        type="text"
                                        x-model="subCatSearch"
                                        placeholder="Rechercher une sous-catégorie..."
                                        class="mb-2 w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-[#ed7e0f]"
                                    >
                                    <div class="max-h-52 space-y-0.5 overflow-y-auto">
                                        <template x-for="sub in filteredSubCategories" :key="sub.id">
                                            <button
                                                type="button"
                                                @click="toggleSubCategory(sub.id)"
                                                class="flex w-full cursor-pointer items-center justify-between rounded-lg px-3 py-2 text-left text-sm transition hover:bg-gray-50"
                                                :class="selectedSubCategories.includes(sub.id) ? 'bg-blue-50 font-medium text-blue-700' : 'text-gray-700'"
                                            >
                                                <span x-text="sub.label"></span>
                                                <i x-show="selectedSubCategories.includes(sub.id)" class="fa-solid fa-check text-xs" aria-hidden="true"></i>
                                            </button>
                                        </template>
                                        <p x-show="filteredSubCategories.length === 0" class="py-3 text-center text-xs text-gray-400">Aucune sous-catégorie disponible</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Informations de contact --}}
                    <div class="space-y-5 rounded-2xl bg-white p-6 shadow-sm">
                        <h2 class="text-lg font-semibold text-gray-900">Informations de contact</h2>

                        <div class="space-y-4">
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-gray-700">Numéro WhatsApp</label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-green-500">
                                        <i class="fa-brands fa-whatsapp text-lg" aria-hidden="true"></i>
                                    </span>
                                    <input
                                        type="tel"
                                        x-model="whatsappNumber"
                                        placeholder="Ex: +237 656488374"
                                        class="w-full rounded-xl border-0 bg-gray-50 py-2.5 pl-11 pr-4 text-sm focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]"
                                    >
                                </div>
                            </div>

                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-gray-700">Ville cible</label>
                                <select
                                    x-model="city"
                                    class="w-full rounded-xl border-0 bg-gray-50 px-4 py-2.5 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]"
                                >
                                    <option value="">Sélectionnez votre ville de livraison</option>
                                    @foreach ($towns as $town)
                                        <option value="{{ $town['id'] ?? '' }}">{{ $town['town_name'] ?? $town['name'] ?? '' }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Colonne latérale (1/3) --}}
                <div class="space-y-6">
                    {{-- Mode Simple : Photo mise en avant + Galerie --}}
                    <template x-if="productType === 'simple'">
                        <div class="space-y-6">
                            {{-- Photo mise en avant --}}
                            <div class="rounded-2xl bg-white p-6 shadow-sm">
                                <h2 class="mb-4 text-base font-semibold text-gray-900">Photo mise en avant</h2>
                                <div class="relative aspect-square w-full max-w-[260px] overflow-hidden rounded-xl border-2 border-dashed border-gray-200 bg-gray-50">
                                    <template x-if="featuredImagePreview">
                                        <div class="group relative h-full w-full">
                                            <img :src="featuredImagePreview" alt="Photo principale" class="h-full w-full object-cover">
                                            <div class="absolute inset-0 flex items-center justify-center bg-black/40 opacity-0 transition group-hover:opacity-100">
                                                <button
                                                    type="button"
                                                    @click="removeFeaturedImage()"
                                                    class="cursor-pointer rounded-full bg-white/95 p-2 text-gray-800 shadow hover:bg-white"
                                                    aria-label="Retirer l'image"
                                                >
                                                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </template>
                                    <template x-if="!featuredImagePreview">
                                        <label class="flex h-full cursor-pointer flex-col items-center justify-center gap-2 transition hover:bg-gray-100">
                                            <i :class="compressingFeatured ? 'fa-solid fa-spinner fa-spin text-[#ed7e0f]' : 'fa-solid fa-cloud-arrow-up text-gray-400'" class="text-3xl" aria-hidden="true"></i>
                                            <span class="text-sm text-gray-500" x-text="compressingFeatured ? 'Compression...' : 'Ajouter une photo'"></span>
                                            <input type="file" class="hidden" accept="image/*" @change="handleFeaturedImage($event)">
                                        </label>
                                    </template>
                                </div>
                            </div>

                            {{-- Galerie d'images --}}
                            <div class="rounded-2xl bg-white p-6 shadow-sm">
                                <div class="mb-4 flex items-center justify-between">
                                    <h2 class="text-base font-semibold text-gray-900">Galerie d'images</h2>
                                    <span class="text-xs text-gray-400" x-text="(existingImages.length + newGalleryImages.length) + '/6'"></span>
                                </div>

                                <div class="grid grid-cols-3 gap-3">
                                    <template x-for="(img, idx) in existingImages" :key="'ex-' + idx">
                                        <div class="group relative aspect-square overflow-hidden rounded-xl border border-gray-100">
                                            <img :src="img.url" alt="" class="h-full w-full object-cover">
                                            <div class="absolute inset-0 flex items-center justify-center bg-black/40 opacity-0 transition group-hover:opacity-100">
                                                <button type="button" @click="removeExistingImage(idx)" class="cursor-pointer rounded-full bg-white p-1.5 text-red-600 shadow" aria-label="Supprimer">
                                                    <i class="fa-solid fa-xmark text-xs" aria-hidden="true"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </template>

                                    <template x-for="(img, idx) in newGalleryImages" :key="'new-' + idx">
                                        <div class="group relative aspect-square overflow-hidden rounded-xl border border-gray-100">
                                            <img :src="img.preview" alt="" class="h-full w-full object-cover">
                                            <div class="absolute inset-0 flex items-center justify-center bg-black/40 opacity-0 transition group-hover:opacity-100">
                                                <button type="button" @click="removeNewGalleryImage(idx)" class="cursor-pointer rounded-full bg-white p-1.5 text-red-600 shadow" aria-label="Supprimer">
                                                    <i class="fa-solid fa-xmark text-xs" aria-hidden="true"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </template>

                                    <label
                                        x-show="(existingImages.length + newGalleryImages.length) < 6"
                                        class="flex aspect-square cursor-pointer flex-col items-center justify-center gap-1 rounded-xl border-2 border-dashed border-gray-200 bg-gray-50 transition hover:border-[#ed7e0f] hover:bg-orange-50/40"
                                    >
                                        <i :class="compressingGallery ? 'fa-solid fa-spinner fa-spin text-[#ed7e0f]' : 'fa-solid fa-plus text-gray-400'" class="text-lg" aria-hidden="true"></i>
                                        <span class="text-[11px] text-gray-500">Ajouter</span>
                                        <input type="file" class="hidden" accept="image/*" multiple @change="handleGalleryImages($event)">
                                    </label>
                                </div>
                            </div>
                        </div>
                    </template>

                    {{-- Mode Variable : Attributs & Variations --}}
                    <template x-if="productType === 'variable'">
                        <div class="space-y-6">
                            {{-- Choix du type d'attribut --}}
                            <div class="rounded-2xl bg-white p-6 shadow-sm">
                                <div class="mb-5 flex items-start justify-between gap-2">
                                    <div>
                                        <h2 class="text-base font-semibold text-gray-900">Attributs du produit</h2>
                                        <p class="mt-0.5 text-xs text-gray-500">Configurez les variations de votre produit</p>
                                    </div>
                                    <button
                                        type="button"
                                        @click="resetAttributes()"
                                        class="cursor-pointer rounded-lg bg-gray-50 px-2.5 py-1.5 text-xs font-medium text-gray-600 transition hover:bg-gray-100"
                                    >
                                        Réinitialiser
                                    </button>
                                </div>

                                <div class="mb-6">
                                    <h3 class="mb-2.5 text-xs font-semibold uppercase tracking-wide text-gray-500">Type de variation</h3>
                                    <div class="grid grid-cols-2 gap-3">
                                        <button
                                            type="button"
                                            @click="setAttributeType('colorOnly')"
                                            class="flex h-24 cursor-pointer flex-col items-center justify-center gap-2 rounded-xl border-2 p-3 transition"
                                            :class="selectedAttributeType === 'colorOnly' ? 'border-[#ed7e0f] bg-[#ed7e0f]/5 text-[#ed7e0f]' : 'border-gray-200 text-gray-600 hover:border-gray-300'"
                                        >
                                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-gray-100 text-gray-600">
                                                <i class="fa-solid fa-palette text-sm" aria-hidden="true"></i>
                                            </span>
                                            <span class="text-center text-xs font-medium">Couleur uniquement</span>
                                        </button>

                                        <button
                                            type="button"
                                            @click="setAttributeType('colorAndAttribute')"
                                            class="flex h-24 cursor-pointer flex-col items-center justify-center gap-2 rounded-xl border-2 p-3 transition"
                                            :class="selectedAttributeType === 'colorAndAttribute' ? 'border-[#ed7e0f] bg-[#ed7e0f]/5 text-[#ed7e0f]' : 'border-gray-200 text-gray-600 hover:border-gray-300'"
                                        >
                                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-gray-100 text-gray-600">
                                                <i class="fa-solid fa-list text-sm" aria-hidden="true"></i>
                                            </span>
                                            <span class="text-center text-xs font-medium">Couleur et Attribut</span>
                                        </button>
                                    </div>
                                </div>

                                {{-- Grille catégories d'attributs --}}
                                <div x-show="selectedAttributeType === 'colorAndAttribute'" x-cloak>
                                    <label class="mb-2.5 block text-xs font-semibold uppercase tracking-wide text-gray-500">Catégorie d'attribut</label>
                                    <div class="grid grid-cols-2 gap-2.5">
                                        <template x-for="attr in availableAttributes" :key="attr.attribute_id + '-' + attr.category_id">
                                            <button
                                                type="button"
                                                @click="selectAttributeCategory(attr)"
                                                class="relative flex cursor-pointer flex-col items-start rounded-xl border-2 p-2.5 text-left transition"
                                                :class="Number(selectedAttributeId) === Number(attr.attribute_id) ? 'border-[#ed7e0f] bg-[#ed7e0f]/5 shadow-xs' : 'border-gray-100 bg-white hover:border-gray-200 hover:bg-gray-50'"
                                            >
                                                <span
                                                    class="mb-0.5 text-[11px] font-semibold"
                                                    :class="Number(selectedAttributeId) === Number(attr.attribute_id) ? 'text-[#ed7e0f]' : 'text-gray-500'"
                                                    x-text="attr.category_name"
                                                ></span>
                                                <span class="text-xs font-medium text-gray-800" x-text="attr.attribute_name"></span>
                                                <span
                                                    x-show="Number(selectedAttributeId) === Number(attr.attribute_id)"
                                                    class="absolute right-2.5 top-2.5 h-2 w-2 rounded-full bg-[#ed7e0f]"
                                                ></span>
                                            </button>
                                        </template>
                                    </div>
                                    <p x-show="availableAttributes.length === 0" class="text-xs text-gray-400">Aucune catégorie d'attribut trouvée.</p>
                                </div>
                            </div>

                            {{-- Prix global pour Couleur uniquement --}}
                            <div x-show="selectedAttributeType === 'colorOnly'" x-cloak class="rounded-2xl bg-white p-6 shadow-sm">
                                <h3 class="mb-1 text-base font-semibold text-gray-900">Prix des variations</h3>
                                <p class="mb-3 text-xs text-gray-500">Prix global pour toutes les couleurs</p>
                                <input
                                    type="number"
                                    min="0"
                                    x-model.number="globalColorPrice"
                                    placeholder="Prix global (FCFA)"
                                    class="w-full rounded-xl border border-gray-200 bg-gray-50 px-3.5 py-2.5 text-sm focus:border-transparent focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]"
                                >
                            </div>

                            {{-- Frames de variations --}}
                            <div x-show="selectedAttributeType" x-cloak class="space-y-4 rounded-2xl bg-white p-6 shadow-sm">
                                <div>
                                    <h2 class="text-base font-semibold text-gray-900">Variations du produit</h2>
                                    <p class="mt-0.5 text-xs text-gray-500">Configurez les différentes variations de votre produit</p>
                                </div>

                                <div class="space-y-4">
                                    <template x-for="(frame, frameIndex) in variationFrames" :key="frame.id">
                                        <div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm">
                                            <div class="mb-4 flex items-center justify-between">
                                                <div class="flex items-center gap-2.5">
                                                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#ed7e0f]/10 text-xs font-bold text-[#ed7e0f]" x-text="frameIndex + 1"></span>
                                                    <h3 class="text-sm font-semibold text-gray-900" x-text="'Variation ' + (frameIndex + 1)"></h3>
                                                </div>
                                                <button
                                                    type="button"
                                                    x-show="variationFrames.length > 1"
                                                    @click="removeVariationFrame(frame.id)"
                                                    class="cursor-pointer rounded-lg p-1.5 text-gray-400 transition hover:bg-gray-100 hover:text-gray-700"
                                                    aria-label="Supprimer cette variation"
                                                >
                                                    <i class="fa-solid fa-xmark text-sm" aria-hidden="true"></i>
                                                </button>
                                            </div>

                                            <div class="space-y-4">
                                                {{-- Couleur --}}
                                                <div>
                                                    <label class="mb-1.5 block text-xs font-medium text-gray-700">Couleur</label>
                                                    <div class="flex items-center gap-2">
                                                        <span
                                                            x-show="frame.color && frame.color.id > 0"
                                                            class="h-6 w-6 shrink-0 rounded-full border border-gray-300"
                                                            :style="'background-color:' + (frame.color?.hex || '#cccccc')"
                                                        ></span>
                                                        <select
                                                            :value="frame.color?.id || ''"
                                                            @change="updateFrameColor(frame, $event.target.value)"
                                                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]"
                                                        >
                                                            <option value="">Choisir une couleur</option>
                                                            <template x-for="color in availableColorsForFrame(frame)" :key="color.id">
                                                                <option :value="color.id" x-text="color.name"></option>
                                                            </template>
                                                        </select>
                                                    </div>
                                                </div>

                                                {{-- Quantité (si Couleur uniquement) --}}
                                                <div x-show="selectedAttributeType === 'colorOnly'">
                                                    <label class="mb-1.5 block text-xs font-medium text-gray-700">Quantité en stock</label>
                                                    <input
                                                        type="number"
                                                        min="1"
                                                        x-model.number="frame.quantity"
                                                        placeholder="Quantité pour cette couleur"
                                                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]"
                                                    >
                                                </div>

                                                {{-- Sélection attribut (si Couleur et Attribut) --}}
                                                <div x-show="selectedAttributeType === 'colorAndAttribute' && selectedAttributeId">
                                                    <label class="mb-1.5 block text-xs font-medium text-gray-700" x-text="selectedAttributeName || 'Attribut'"></label>

                                                    <div x-show="loadingAttributeGroups" class="flex h-10 items-center justify-center rounded-xl bg-gray-50">
                                                        <i class="fa-solid fa-spinner fa-spin text-xs text-[#ed7e0f]" aria-hidden="true"></i>
                                                    </div>

                                                    <select
                                                        x-show="!loadingAttributeGroups"
                                                        @change="onPickAttributeValue(frame, $event.target.value, $event.target)"
                                                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]"
                                                    >
                                                        <option value="">Choisir une valeur d'attribut</option>
                                                        <template x-for="group in attributeValueGroups" :key="group.group_id">
                                                            <optgroup :label="group.group_label">
                                                                <template x-for="val in availableValuesInGroup(frame, group)" :key="val.id">
                                                                    <option :value="val.id" x-text="(val.value || '') + (val.label ? ' ' + val.label : '')"></option>
                                                                </template>
                                                            </optgroup>
                                                        </template>
                                                    </select>

                                                    {{-- Chips tailles / attributs ajoutés --}}
                                                    <div class="mt-2.5 flex flex-wrap gap-2" x-show="frame.sizes.length > 0">
                                                        <template x-for="sz in frame.sizes" :key="sz.id">
                                                            <div class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-gray-50 px-3 py-1 text-xs">
                                                                <button
                                                                    type="button"
                                                                    @click="openEditAttributeModal(frame, sz)"
                                                                    class="cursor-pointer font-medium text-gray-800 hover:text-[#ed7e0f]"
                                                                >
                                                                    <span x-text="sz.name"></span>
                                                                    <span class="text-gray-500"> · Qté </span>
                                                                    <span x-text="sz.quantity"></span>
                                                                    <span class="text-[#ed7e0f]" x-text="' · ' + Number(attributeValuePrices[sz.id] ?? sz.price ?? 0).toLocaleString('fr-FR') + ' F'"></span>
                                                                </button>
                                                                <button
                                                                    type="button"
                                                                    @click="removeAttributeValueFromFrame(frame, sz.id)"
                                                                    class="cursor-pointer text-gray-400 hover:text-red-500"
                                                                    aria-label="Retirer"
                                                                >
                                                                    <i class="fa-solid fa-xmark text-[10px]" aria-hidden="true"></i>
                                                                </button>
                                                            </div>
                                                        </template>
                                                    </div>
                                                </div>

                                                {{-- Images de la variation (max 3) --}}
                                                <div>
                                                    <div class="mb-1.5 flex items-center justify-between">
                                                        <label class="text-xs font-medium text-gray-700">Images de la variation</label>
                                                        <span class="text-[11px] text-gray-400" x-text="frame.images.length + '/3'"></span>
                                                    </div>
                                                    <div class="grid grid-cols-3 gap-2.5">
                                                        <template x-for="(img, imgIdx) in frame.images" :key="imgIdx">
                                                            <div class="group relative aspect-square overflow-hidden rounded-xl border border-gray-100">
                                                                <img :src="img.type === 'existing' ? img.url : img.preview" alt="" class="h-full w-full object-cover">
                                                                <button
                                                                    type="button"
                                                                    @click="removeVariationImage(frame, imgIdx)"
                                                                    class="absolute right-1 top-1 flex h-6 w-6 cursor-pointer items-center justify-center rounded-full bg-white text-red-500 shadow opacity-90 hover:bg-red-50"
                                                                    aria-label="Supprimer l'image"
                                                                >
                                                                    <i class="fa-solid fa-xmark text-[10px]" aria-hidden="true"></i>
                                                                </button>
                                                            </div>
                                                        </template>

                                                        <label
                                                            x-show="frame.images.length < 3"
                                                            class="flex aspect-square cursor-pointer flex-col items-center justify-center gap-1 rounded-xl border-2 border-dashed border-gray-200 bg-gray-50 transition hover:border-[#ed7e0f] hover:bg-orange-50/40"
                                                        >
                                                            <i class="fa-solid fa-plus text-sm text-gray-400" aria-hidden="true"></i>
                                                            <span class="text-[10px] text-gray-400">Ajouter</span>
                                                            <input
                                                                type="file"
                                                                class="hidden"
                                                                accept="image/*"
                                                                multiple
                                                                @change="handleVariationImages(frame, $event)"
                                                            >
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>

                                <button
                                    type="button"
                                    @click="addVariationFrame()"
                                    class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#ed7e0f]/10 px-4 py-2.5 text-sm font-medium text-[#ed7e0f] transition hover:bg-[#ed7e0f]/20"
                                >
                                    <i class="fa-solid fa-plus text-xs" aria-hidden="true"></i>
                                    Ajouter une variation
                                </button>
                            </div>

                            {{-- Résumé des variations générées --}}
                            <div x-show="variationFrames.some(f => f.color && f.color.id > 0)" x-cloak class="rounded-2xl bg-white p-6 shadow-sm">
                                <h3 class="mb-3 text-base font-semibold text-gray-900">Variations générées</h3>
                                <div class="space-y-3">
                                    <template x-for="frame in variationFrames.filter(f => f.color && f.color.id > 0)" :key="'sum-' + frame.id">
                                        <div class="flex items-start gap-3 rounded-xl border border-gray-100 bg-gray-50 p-3">
                                            <template x-if="frame.images.length > 0">
                                                <img
                                                    :src="frame.images[0].type === 'existing' ? frame.images[0].url : frame.images[0].preview"
                                                    alt=""
                                                    class="h-14 w-14 shrink-0 rounded-lg object-cover"
                                                >
                                            </template>
                                            <template x-if="frame.images.length === 0">
                                                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-lg bg-white text-gray-300">
                                                    <i class="fa-regular fa-image text-lg" aria-hidden="true"></i>
                                                </div>
                                            </template>

                                            <div class="min-w-0 flex-1">
                                                <div class="mb-1 flex items-center gap-2">
                                                    <span class="h-3.5 w-3.5 rounded-full border border-gray-200" :style="'background-color:' + frame.color.hex"></span>
                                                    <span class="text-sm font-semibold text-gray-900" x-text="frame.color.name"></span>
                                                </div>
                                                <div x-show="selectedAttributeType === 'colorOnly'" class="text-xs text-gray-600">
                                                    <span class="font-medium text-[#ed7e0f]" x-text="Number(globalColorPrice || 0).toLocaleString('fr-FR') + ' FCFA'"></span>
                                                    <span> · Stock : </span>
                                                    <span x-text="frame.quantity || 0"></span>
                                                </div>
                                                <div x-show="selectedAttributeType === 'colorAndAttribute'" class="space-y-1">
                                                    <template x-for="sz in frame.sizes" :key="'ss-' + sz.id">
                                                        <button
                                                            type="button"
                                                            @click="openEditAttributeModal(frame, sz)"
                                                            class="flex w-full cursor-pointer items-center justify-between rounded-md bg-white px-2 py-1 text-[11px] hover:bg-orange-50"
                                                        >
                                                            <span class="font-medium text-gray-800" x-text="sz.name"></span>
                                                            <span class="text-gray-500">Qté <strong class="text-gray-900" x-text="sz.quantity"></strong></span>
                                                            <span class="font-medium text-[#ed7e0f]" x-text="Number(attributeValuePrices[sz.id] ?? sz.price ?? 0).toLocaleString('fr-FR') + ' F'"></span>
                                                        </button>
                                                    </template>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </form>

        {{-- Modale 2 : Configuration d'une variation (fidèle à VariationConfigModal.tsx) --}}
        <div
            x-show="isVariationModalOpen"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-xs"
            @keydown.escape.window="closeVariationModal()"
        >
            <div @click.outside="closeVariationModal()" class="w-full max-w-lg overflow-hidden rounded-2xl bg-white shadow-2xl">
                <div class="flex items-center justify-between border-b border-gray-200 bg-gray-50 px-6 py-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Configuration de la variation</h3>
                        <div class="mt-1 flex items-center gap-2" x-show="pendingVariation">
                            <span class="inline-flex items-center gap-1.5 rounded-md border border-gray-200 bg-white px-2 py-0.5 text-xs font-medium text-gray-600">
                                <span class="h-3 w-3 rounded-full border border-gray-200" :style="'background-color:' + (pendingVariation?.colorHex || '#000')"></span>
                                <span x-text="pendingVariation?.colorName"></span>
                            </span>
                            <span class="text-gray-300">•</span>
                            <span class="rounded-md border border-gray-200 bg-white px-2 py-0.5 text-xs font-medium text-gray-600">
                                <span x-text="selectedAttributeName + ': ' + (pendingVariation?.attributeValueName || '')"></span>
                            </span>
                        </div>
                    </div>
                    <button type="button" @click="closeVariationModal()" class="cursor-pointer rounded-lg p-2 text-gray-500 transition hover:bg-gray-200" aria-label="Fermer">
                        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                    </button>
                </div>

                <div class="max-h-[70vh] space-y-5 overflow-y-auto p-6">
                    <div x-show="varModalError !== ''" class="flex items-center gap-2 rounded-xl border border-red-100 bg-red-50 p-3 text-sm text-red-600">
                        <i class="fa-solid fa-circle-exclamation shrink-0" aria-hidden="true"></i>
                        <span x-text="varModalError"></span>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700">Quantité en stock</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                                    <i class="fa-solid fa-box text-sm" aria-hidden="true"></i>
                                </span>
                                <input
                                    type="number"
                                    min="1"
                                    x-model.number="varModalQty"
                                    class="w-full rounded-xl border-0 bg-gray-50 py-2.5 pl-10 pr-4 text-sm focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]"
                                >
                            </div>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700">Prix unitaire (FCFA)</label>
                            <input
                                type="number"
                                min="0"
                                x-model.number="varModalPrice"
                                class="w-full rounded-xl border-0 bg-gray-50 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]"
                            >
                        </div>
                    </div>

                    <div x-show="isWholesale" class="space-y-3">
                        <div class="flex items-center justify-between">
                            <h4 class="text-sm font-semibold text-gray-900">Prix de gros</h4>
                            <button
                                type="button"
                                @click="addVarModalWholesale()"
                                class="cursor-pointer text-xs font-medium text-[#ed7e0f] hover:text-[#d97100]"
                            >
                                <i class="fa-solid fa-plus mr-1" aria-hidden="true"></i>
                                Ajouter un palier
                            </button>
                        </div>

                        <template x-for="(wp, wpIdx) in varModalWholesale" :key="wpIdx">
                            <div class="group relative rounded-xl border border-gray-100 bg-gray-50 p-3.5">
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="mb-1 block text-xs font-medium text-gray-500">Qté min.</label>
                                        <input
                                            type="number"
                                            min="1"
                                            x-model.number="wp.min_quantity"
                                            class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]"
                                        >
                                    </div>
                                    <div>
                                        <label class="mb-1 block text-xs font-medium text-gray-500">Prix unitaire (FCFA)</label>
                                        <input
                                            type="number"
                                            min="0"
                                            x-model.number="wp.wholesale_price"
                                            class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]"
                                        >
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    x-show="varModalWholesale.length > 1"
                                    @click="removeVarModalWholesale(wpIdx)"
                                    class="absolute -right-2 -top-2 flex h-6 w-6 cursor-pointer items-center justify-center rounded-full border border-gray-100 bg-white text-red-500 shadow-xs hover:bg-red-50"
                                    aria-label="Supprimer le palier"
                                >
                                    <i class="fa-regular fa-trash-can text-[10px]" aria-hidden="true"></i>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="flex justify-end gap-3 border-t border-gray-200 bg-gray-50 px-6 py-4">
                    <button
                        type="button"
                        @click="closeVariationModal()"
                        class="cursor-pointer rounded-lg px-4 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-200"
                    >
                        Annuler
                    </button>
                    <button
                        type="button"
                        @click="confirmVariationModal()"
                        class="cursor-pointer rounded-lg bg-[#ed7e0f] px-6 py-2 text-sm font-medium text-white transition hover:bg-[#ed7e0f]/90"
                    >
                        Confirmer
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
@endsection
