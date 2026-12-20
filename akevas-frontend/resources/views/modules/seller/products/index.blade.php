@extends('layouts.seller')

@section('title', $isTrash ? 'Corbeille des produits — Espace Vendeur' : ($isRejected ? 'Produits rejetés — Espace Vendeur' : 'Mes produits — Espace Vendeur'))

@section('content')
    @if (!($isSellerValidated ?? ($isSeller !== 0)))
        <x-seller.account-not-activated :store-state="$storeState ?? '0'" />
    @else
        @php
            $productsJson = array_values($allProducts);
            $storeBaseUrl = 'http://'.$clientDomain.'/produit/';
            $editBaseUrl = route('seller.products.edit', '__URL__');
            $boostBaseUrl = route('seller.products.boost', '__URL__');
            $trashBaseUrl = route('seller.products.trash', '__ID__');
            $restoreBaseUrl = route('seller.products.restore', '__ID__');
        @endphp

        <div
            class="space-y-6"
            x-data="{
                products: @js($productsJson),
                searchQuery: @js($search),
                filterStatus: @js($statusFilter),
                isTrashView: @js($isTrash),
                isRejectedView: @js($isRejected),
                storeBaseUrl: @js($storeBaseUrl),
                editBaseUrl: @js($editBaseUrl),
                boostBaseUrl: @js($boostBaseUrl),
                trashBaseUrl: @js($trashBaseUrl),
                restoreBaseUrl: @js($restoreBaseUrl),
                modalOpen: false,
                selectedProduct: null,
                get filteredProducts() {
                    const q = (this.searchQuery || '').trim().toLowerCase();
                    return this.products.filter((product) => {
                        if (q !== '') {
                            const inName = (product.product_name || '').toLowerCase().includes(q);
                            const inCats = (product.categories || []).some((cat) =>
                                (cat.category_name || '').toLowerCase().includes(q)
                            );
                            if (!inName && !inCats) return false;
                        }
                        if (!this.isTrashView && !this.isRejectedView && this.filterStatus !== 'all') {
                            return product.status_key === this.filterStatus;
                        }
                        return true;
                    });
                },
                openConfirmModal(product) {
                    this.selectedProduct = product;
                    this.modalOpen = true;
                },
                closeConfirmModal() {
                    this.modalOpen = false;
                    this.selectedProduct = null;
                },
                formatPrice(price) {
                    const num = Number(price || 0);
                    return num.toLocaleString('fr-FR') + ' FCFA';
                },
                formatDate(raw) {
                    if (!raw) return '';
                    const d = new Date(raw);
                    if (isNaN(d.getTime())) return String(raw).slice(0, 10);
                    return d.toLocaleDateString('fr-FR', { day: '2-digit', month: 'short', year: 'numeric' });
                },
                statusLabel(product) {
                    if (product.is_rejet || product.status_key === 'rejected') return 'Rejeté';
                    if (product.status_key === 'active') return 'Actif';
                    if (product.status_key === 'out_of_stock') return 'Rupture';
                    return 'En attente';
                },
                statusClass(product) {
                    if (product.is_rejet || product.status_key === 'rejected') return 'bg-red-500 text-white';
                    if (product.status_key === 'active') return 'bg-green-100 text-green-700';
                    if (product.status_key === 'out_of_stock') return 'bg-red-100 text-red-700';
                    return 'bg-gray-100 text-gray-700';
                },
                confirmActionUrl() {
                    if (!this.selectedProduct) return '#';
                    return (this.isTrashView ? this.restoreBaseUrl : this.trashBaseUrl)
                        .replace('__ID__', encodeURIComponent(this.selectedProduct.id));
                },
                productEditUrl(product) {
                    return this.editBaseUrl.replace('__URL__', encodeURIComponent(product.product_url));
                },
                productBoostUrl(product) {
                    return this.boostBaseUrl.replace('__URL__', encodeURIComponent(product.product_url));
                }
            }"
        >
            {{-- Alerte produits rejetés (RejectedProductAlert.tsx) --}}
            @if ($rejectedCount > 0 && !$isTrash && !$isRejected)
                <div class="rounded-xl border border-rose-200 bg-rose-50 p-5 shadow-xs">
                    <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
                        <div class="flex flex-1 items-start gap-3">
                            <i class="fa-solid fa-circle-exclamation mt-0.5 text-rose-600" aria-hidden="true"></i>
                            <div class="space-y-1">
                                <h3 class="flex items-center gap-2 font-semibold text-rose-900">
                                    <i class="fa-solid fa-box text-sm text-rose-600" aria-hidden="true"></i>
                                    @if ($rejectedCount > 1)
                                        Vous avez {{ $rejectedCount }} produits qui ont été rejetés
                                    @else
                                        Vous avez un produit qui a été rejeté
                                    @endif
                                </h3>
                                <p class="text-sm text-rose-700">
                                    @if ($rejectedCount > 1)
                                        Plusieurs de vos produits n'ont pas été approuvés. Consultez les détails pour connaître les raisons du refus.
                                    @else
                                        Votre produit n'a pas été approuvé. Consultez les détails pour connaître les raisons du refus.
                                    @endif
                                </p>
                            </div>
                        </div>
                        <a
                            href="{{ route('seller.products.index', ['r' => 1]) }}"
                            class="inline-flex shrink-0 items-center gap-2 whitespace-nowrap rounded-lg bg-rose-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-rose-700"
                        >
                            En savoir plus
                            <i class="fa-solid fa-chevron-right text-xs" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            @endif

            {{-- Titre & Onglets de vue --}}
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">
                        @if ($isTrash)
                            Corbeille des produits
                        @elseif ($isRejected)
                            Produits rejetés
                        @else
                            Mes produits
                        @endif
                    </h1>
                    @if (!$isTrash && !$isRejected)
                        <p class="mt-1 text-gray-600">Gérez votre catalogue de produits</p>
                    @endif
                </div>

                <div class="inline-flex self-start rounded-xl border border-gray-200 bg-white p-1 text-sm shadow-xs sm:self-auto">
                    <a
                        href="{{ route('seller.products.index') }}"
                        class="rounded-lg px-4 py-1.5 font-medium transition {{ !$isTrash && !$isRejected ? 'bg-[#ed7e0f] text-white' : 'text-gray-600 hover:bg-gray-50' }}"
                    >
                        Actifs
                    </a>
                    <a
                        href="{{ route('seller.products.index', ['r' => 1]) }}"
                        class="inline-flex items-center gap-1.5 rounded-lg px-4 py-1.5 font-medium transition {{ $isRejected ? 'bg-rose-600 text-white' : 'text-gray-600 hover:bg-gray-50' }}"
                    >
                        <span>Rejetés</span>
                        @if ($rejectedCount > 0)
                            <span class="rounded-full px-1.5 py-0.5 text-[11px] font-semibold {{ $isRejected ? 'bg-white/20 text-white' : 'bg-rose-100 text-rose-700' }}">{{ $rejectedCount }}</span>
                        @endif
                    </a>
                    <a
                        href="{{ route('seller.products.index', ['s' => 1]) }}"
                        class="rounded-lg px-4 py-1.5 font-medium transition {{ $isTrash ? 'bg-gray-800 text-white' : 'text-gray-600 hover:bg-gray-50' }}"
                    >
                        Corbeille
                    </a>
                </div>
            </div>

            {{-- Conteneur principal blanc (fidèle à DashboardProductListPage.tsx) --}}
            <div class="overflow-hidden rounded-2xl bg-white shadow-sm">
                <div class="p-4 sm:p-6">
                    {{-- Actions Bar --}}
                    <div class="mb-6 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                        <div class="relative w-full md:max-w-md">
                            <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-sm text-gray-400" aria-hidden="true"></i>
                            <input
                                type="text"
                                x-model="searchQuery"
                                placeholder="Rechercher un produit..."
                                class="w-full rounded-lg border border-gray-200 py-2.5 pl-10 pr-4 text-sm focus:border-transparent focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]"
                            >
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            @if (!$isTrash && !$isRejected)
                                <select
                                    x-model="filterStatus"
                                    class="rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-700 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]"
                                >
                                    <option value="all">Tous les statuts</option>
                                    <option value="active">Actif</option>
                                    <option value="draft">En attente</option>
                                    <option value="out_of_stock">Rupture</option>
                                </select>
                            @endif

                            <a
                                href="{{ route('seller.products.create') }}"
                                class="inline-flex items-center gap-2 rounded-lg bg-[#ed7e0f] px-4 py-2.5 text-sm font-medium text-white transition hover:bg-[#ed7e0f]/90"
                            >
                                <i class="fa-solid fa-plus text-xs" aria-hidden="true"></i>
                                <span>Nouveau produit</span>
                            </a>
                        </div>
                    </div>

                    {{-- État vide (SSR fallback + Alpine) --}}
                    <div x-show="filteredProducts.length === 0" class="py-12 text-center" @if (!empty($products)) x-cloak @endif>
                        <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-gray-100 text-gray-400">
                            <i class="fa-solid fa-box-open text-2xl" aria-hidden="true"></i>
                        </div>
                        <p class="font-medium text-gray-600">
                            @if ($isTrash)
                                Aucun produit dans la corbeille
                            @elseif ($isRejected)
                                Aucun produit rejeté
                            @else
                                Aucun produit trouvé
                            @endif
                        </p>
                        @if (!$isTrash && !$isRejected)
                            <a href="{{ route('seller.products.create') }}" class="mt-2 inline-block text-sm font-medium text-[#ed7e0f] hover:underline">
                                Ajouter votre premier produit
                            </a>
                        @endif
                    </div>

                    {{-- Grille responsive de cartes (fidèle à ProductListOverview.tsx) --}}
                    <div
                        x-show="filteredProducts.length > 0"
                        class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3"
                    >
                        <template x-for="product in filteredProducts" :key="product.id">
                            <article class="group overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-md transition-all duration-300 hover:shadow-xl">
                                {{-- Header image & badges flottants --}}
                                <div class="relative h-48 bg-gradient-to-br from-gray-50 to-gray-100">
                                    <img
                                        :src="product.display_image"
                                        :alt="product.product_name"
                                        loading="lazy"
                                        class="h-full w-full transition-transform duration-300 group-hover:scale-105"
                                        :class="product.is_variable ? 'object-cover' : 'object-contain'"
                                    >
                                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>

                                    {{-- Badges haut-gauche : type de vente + simple/varié --}}
                                    <div class="absolute left-3 top-3 flex flex-col gap-1.5">
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold shadow-md"
                                            :class="product.is_wholesale ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700'"
                                        >
                                            <i :class="product.is_wholesale ? 'fa-solid fa-boxes-stacked' : 'fa-solid fa-bag-shopping'" class="text-[11px]" aria-hidden="true"></i>
                                            <span x-text="product.is_wholesale ? 'Vente en Gros' : 'Vente au Détail'"></span>
                                        </span>

                                        <span
                                            class="inline-flex w-fit items-center rounded-full px-3 py-1 text-xs font-semibold text-white shadow-md"
                                            :class="product.is_variable ? 'bg-blue-500' : 'bg-gray-600'"
                                            x-text="product.is_variable ? 'Varié' : 'Simple'"
                                        ></span>
                                    </div>

                                    {{-- Badge haut-droite : statut --}}
                                    <div class="absolute right-3 top-3">
                                        <span
                                            class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold shadow-md"
                                            :class="statusClass(product)"
                                            x-text="statusLabel(product)"
                                        ></span>
                                    </div>
                                </div>

                                {{-- Contenu de la carte --}}
                                <div class="p-5">
                                    {{-- Titre & date --}}
                                    <div class="mb-3 flex items-start justify-between gap-2">
                                        <h3
                                            class="line-clamp-2 text-base font-bold text-gray-900 transition-colors group-hover:text-[#ed7e0f]"
                                            x-text="product.product_name"
                                        ></h3>
                                        <p class="flex shrink-0 items-center gap-1.5 text-xs text-gray-500">
                                            <span class="h-1.5 w-1.5 rounded-full bg-gray-300"></span>
                                            <span x-text="formatDate(product.created_at)"></span>
                                        </p>
                                    </div>

                                    {{-- Catégories --}}
                                    <div class="mb-4 flex flex-wrap gap-1.5" x-show="(product.categories || []).length > 0">
                                        <template x-for="cat in (product.categories || []).slice(0, 3)" :key="cat.id">
                                            <span
                                                class="rounded-lg border border-blue-100 bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700"
                                                x-text="cat.category_name"
                                            ></span>
                                        </template>
                                        <span
                                            x-show="(product.categories || []).length > 3"
                                            class="rounded-lg border border-gray-100 bg-gray-50 px-2.5 py-1 text-xs font-medium text-gray-600"
                                            x-text="'+' + ((product.categories || []).length - 3)"
                                        ></span>
                                    </div>

                                    {{-- Motif de rejet --}}
                                    <div
                                        x-show="product.is_rejet && product.feedback_message"
                                        class="mb-4 rounded-r-lg border-l-4 border-red-500 bg-red-50 p-3.5"
                                    >
                                        <div class="flex items-start gap-2">
                                            <i class="fa-solid fa-circle-exclamation mt-0.5 shrink-0 text-sm text-red-600" aria-hidden="true"></i>
                                            <div class="min-w-0 flex-1">
                                                <p class="mb-0.5 text-xs font-semibold text-red-800">Motif du rejet</p>
                                                <p class="text-xs leading-relaxed text-red-700" x-text="product.feedback_message"></p>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Prix & Stock --}}
                                    <div class="mb-5 grid grid-cols-2 gap-4 rounded-xl bg-gray-50 p-3.5">
                                        <div class="text-center">
                                            <div class="mb-0.5 text-xs text-gray-500">Prix</div>
                                            <div
                                                class="text-sm font-bold text-gray-900"
                                                x-text="product.is_variable ? 'Variable' : formatPrice(product.product_price)"
                                            ></div>
                                        </div>
                                        <div class="border-l border-gray-200 text-center">
                                            <div class="mb-0.5 text-xs text-gray-500">Stock</div>
                                            <div
                                                class="text-sm font-bold"
                                                :class="!product.is_variable && product.product_quantity <= 0 ? 'text-red-600' : 'text-gray-900'"
                                                x-text="product.is_variable ? 'Variable' : product.product_quantity"
                                            ></div>
                                        </div>
                                    </div>

                                    {{-- Actions --}}
                                    <div class="flex gap-2">
                                        <a
                                            :href="storeBaseUrl + encodeURIComponent(product.product_url)"
                                            target="_blank"
                                            rel="noopener"
                                            title="Voir sur la boutique"
                                            class="flex flex-1 items-center justify-center gap-1.5 rounded-lg bg-blue-50 px-3 py-2.5 text-xs font-medium text-blue-700 transition hover:bg-blue-100 hover:text-blue-800"
                                        >
                                            <i class="fa-regular fa-eye text-sm" aria-hidden="true"></i>
                                            <span class="sm:hidden">Voir</span>
                                        </a>

                                        <a
                                            :href="productEditUrl(product)"
                                            title="Modifier"
                                            class="flex flex-1 items-center justify-center gap-1.5 rounded-lg bg-amber-50 px-3 py-2.5 text-xs font-medium text-amber-700 transition hover:bg-amber-100 hover:text-amber-800"
                                        >
                                            <i class="fa-regular fa-pen-to-square text-sm" aria-hidden="true"></i>
                                            <span class="sm:hidden">Modifier</span>
                                        </a>

                                        <a
                                            x-show="!isTrashView && !isRejectedView"
                                            :href="productBoostUrl(product)"
                                            title="Booster ce produit"
                                            class="flex items-center justify-center rounded-lg bg-orange-50 px-3 py-2.5 text-xs font-medium text-[#ed7e0f] transition hover:bg-orange-100"
                                        >
                                            <i class="fa-solid fa-bolt text-sm" aria-hidden="true"></i>
                                        </a>

                                        <button
                                            type="button"
                                            @click="openConfirmModal(product)"
                                            :title="isTrashView ? 'Restaurer' : 'Mettre à la corbeille'"
                                            class="flex cursor-pointer items-center justify-center rounded-lg px-3 py-2.5 text-xs font-medium transition"
                                            :class="isTrashView ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'bg-red-50 text-red-700 hover:bg-red-100'"
                                        >
                                            <i :class="isTrashView ? 'fa-solid fa-rotate-left' : 'fa-regular fa-trash-can'" class="text-sm" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>
                            </article>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Modale de confirmation Corbeille / Restauration (fidèle à ProductListOverview.tsx) --}}
            <div
                x-show="modalOpen"
                x-cloak
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4 backdrop-blur-xs"
                @keydown.escape.window="closeConfirmModal()"
            >
                <div @click.outside="closeConfirmModal()" class="w-full max-w-sm rounded-2xl bg-white p-6 text-center shadow-2xl">
                    <div
                        class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full"
                        :class="isTrashView ? 'bg-emerald-100 text-emerald-600' : 'bg-red-100 text-red-600'"
                    >
                        <i :class="isTrashView ? 'fa-solid fa-rotate-left' : 'fa-regular fa-trash-can'" class="text-2xl" aria-hidden="true"></i>
                    </div>
                    <h2 class="mb-2 text-lg font-bold text-gray-900" x-text="isTrashView ? 'Restaurer ce produit ?' : 'Mettre ce produit à la corbeille ?'"></h2>
                    <p class="mb-6 text-sm text-gray-600">
                        <span x-text="isTrashView ? 'Êtes-vous sûr de vouloir restaurer' : 'Êtes-vous sûr de vouloir mettre'"></span>
                        <span class="font-semibold text-gray-900" x-text="selectedProduct ? selectedProduct.product_name : ''"></span>
                        <span x-text="isTrashView ? '?' : 'à la corbeille ?'"></span>
                        <br>
                        <span x-text="isTrashView ? 'Cette action le rendra visible à nouveau sur votre boutique.' : 'Cette action peut être annulée depuis la corbeille.'"></span>
                    </p>

                    <div class="flex flex-col gap-3 sm:flex-row">
                        <button
                            type="button"
                            @click="closeConfirmModal()"
                            class="flex-1 cursor-pointer rounded-lg border border-gray-200 bg-white py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50"
                        >
                            Annuler
                        </button>
                        <form method="POST" :action="confirmActionUrl()" class="flex-1">
                            @csrf
                            <button
                                type="submit"
                                class="w-full cursor-pointer rounded-lg py-2.5 text-sm font-semibold text-white transition"
                                :class="isTrashView ? 'bg-emerald-600 hover:bg-emerald-700' : 'bg-red-600 hover:bg-red-700'"
                                x-text="isTrashView ? 'Restaurer' : 'Mettre à la corbeille'"
                            ></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
