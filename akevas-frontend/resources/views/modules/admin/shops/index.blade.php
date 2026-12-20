@extends('layouts.admin')

@section('title', 'Boutiques — Administration Akevas')

@section('content')
    <div
        class="space-y-6"
        x-data="{
            shops: @js($shops),
            query: '',
            stateFilter: 'all',
            coinModalOpen: false,
            selectedShop: null,
            coinsAmount: '',
            showBaseUrl: @js(route('admin.shops.show', '__ID__')),
            get countAll() { return this.shops.length; },
            get countApproved() { return this.shops.filter((s) => s.state === '1').length; },
            get countPending() { return this.shops.filter((s) => s.state === '0').length; },
            get countRejected() { return this.shops.filter((s) => s.state === '2').length; },
            get filteredShops() {
                const q = this.query.trim().toLowerCase();
                return this.shops.filter((s) => {
                    if (this.stateFilter !== 'all' && s.state !== this.stateFilter) return false;
                    if (q !== '') {
                        return s.shop_name.toLowerCase().includes(q)
                            || s.firstName.toLowerCase().includes(q)
                            || s.lastName.toLowerCase().includes(q)
                            || s.email.toLowerCase().includes(q)
                            || s.phone_number.toLowerCase().includes(q)
                            || s.town.toLowerCase().includes(q);
                    }
                    return true;
                });
            },
            openCoinsModal(shop) {
                if (!shop || !shop.has_shop) return;
                this.selectedShop = shop;
                this.coinsAmount = '';
                this.coinModalOpen = true;
            },
            formatDate(raw) {
                if (!raw) return '';
                const d = new Date(raw);
                return isNaN(d.getTime()) ? String(raw).slice(0, 10) : d.toLocaleDateString('fr-FR');
            },
            stateBadge(state) {
                if (state === '1') return { label: 'Approuvé', cls: 'bg-green-500 text-white' };
                if (state === '2') return { label: 'Rejeté', cls: 'bg-red-500 text-white' };
                return { label: 'Non approuvé', cls: 'bg-orange-500 text-white' };
            }
        }"
    >
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Boutiques</h1>
                @if (empty($apiError))
                    <p class="mt-0.5 text-sm text-gray-500">
                        <span x-text="filteredShops.length"></span> résultat(s) sur <span x-text="countAll"></span>
                    </p>
                @endif
            </div>
            <a href="{{ route('admin.shops.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-[#ed7e0f] px-5 py-2.5 text-sm font-medium text-white transition hover:bg-[#ed7e0f]/90">
                <x-admin.icon name="plus" class="h-4 w-4" />
                <span>Nouvelle boutique</span>
            </a>
        </div>

        @if (!empty($apiError))
            <div class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                <span class="flex items-center gap-2.5">
                    <x-admin.icon name="alert-circle" class="h-5 w-5 shrink-0 text-red-500" />
                    <span>{{ $apiError }}</span>
                </span>
                <a href="{{ route('admin.shops.index') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-white px-3.5 py-1.5 text-xs font-medium text-red-700 transition hover:bg-red-100">
                    Réessayer
                </a>
            </div>
        @endif

        <div class="overflow-hidden rounded-xl bg-white shadow-md">
            <div class="border-b border-gray-100 p-4">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <div class="relative flex-1">
                        <x-admin.icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" />
                        <input
                            type="text"
                            x-model="query"
                            placeholder="Rechercher par nom, vendeur, email, téléphone ou ville..."
                            class="w-full rounded-lg border border-gray-200 py-2 pl-9 pr-4 text-sm focus:border-[#ed7e0f] focus:outline-none"
                        >
                    </div>
                    <select x-model="stateFilter" class="rounded-lg border border-gray-200 bg-white px-3.5 py-2 text-sm text-gray-700 focus:border-[#ed7e0f] focus:outline-none">
                        <option value="all" x-text="'Tous (' + countAll + ')'">Tous</option>
                        <option value="1" x-text="'Approuvé (' + countApproved + ')'">Approuvé</option>
                        <option value="0" x-text="'Non approuvé (' + countPending + ')'">Non approuvé</option>
                        <option value="2" x-text="'Rejeté (' + countRejected + ')'">Rejeté</option>
                    </select>
                </div>
            </div>

            <div class="p-6">
                <div x-show="filteredShops.length === 0" class="py-12 text-center" @if (!empty($shops)) x-cloak @endif>
                    <x-admin.icon name="store" class="mx-auto mb-3 h-12 w-12 text-gray-300" />
                    <p class="text-sm text-gray-500">Aucune boutique trouvée</p>
                </div>

                <div x-show="filteredShops.length > 0" class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    <template x-for="shop in filteredShops" :key="shop.id + '-' + shop.shop_id">
                        <div class="group flex flex-col overflow-hidden rounded-xl border border-gray-100 bg-white transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
                            <div class="flex items-start justify-between border-b border-gray-50 bg-gray-50/40 p-5">
                                <div class="flex min-w-0 items-center gap-3">
                                    <div class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-full border-2 border-white bg-gray-100 shadow-xs">
                                        <template x-if="shop.shop_profile">
                                            <img :src="shop.shop_profile" :alt="shop.shop_name" class="h-full w-full object-cover" x-on:error="shop.shop_profile = ''">
                                        </template>
                                        <template x-if="!shop.shop_profile">
                                            <x-admin.icon name="store" class="h-5 w-5 text-gray-400" />
                                        </template>
                                    </div>
                                    <div class="min-w-0">
                                        <h3 class="line-clamp-1 text-base font-bold text-gray-900 transition-colors group-hover:text-[#ed7e0f]" x-text="shop.shop_name"></h3>
                                        <p class="mt-0.5 flex items-center gap-1.5 text-xs font-medium text-gray-500">
                                            <x-admin.icon name="user" class="h-3.5 w-3.5 shrink-0 text-gray-400" />
                                            <span class="truncate" x-text="(shop.firstName + ' ' + shop.lastName).trim() || shop.email"></span>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-1 flex-col space-y-4 p-5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-medium shadow-xs" :class="stateBadge(shop.state).cls" x-text="stateBadge(shop.state).label"></span>
                                    <span class="inline-flex items-center gap-1 rounded-md border border-gray-100 bg-gray-50 px-2 py-1 text-xs text-gray-400">
                                        <x-admin.icon name="calendar" class="h-3 w-3" />
                                        <span x-text="formatDate(shop.created_at)"></span>
                                    </span>
                                </div>

                                <template x-if="shop.town || shop.quarter">
                                    <p class="flex items-center gap-1.5 text-xs text-gray-500">
                                        <x-admin.icon name="map-pin" class="h-3.5 w-3.5 shrink-0 text-gray-400" />
                                        <span class="truncate" x-text="[shop.town, shop.quarter].filter(Boolean).join(', ')"></span>
                                    </p>
                                </template>

                                <div class="mt-auto grid grid-cols-2 gap-3">
                                    <div class="flex flex-col items-center justify-center rounded-xl border border-gray-100 bg-gray-50/80 p-3 text-center">
                                        <x-admin.icon name="package" class="mb-1 h-4 w-4 text-gray-400" />
                                        <span class="text-lg font-bold leading-none text-gray-900" x-text="shop.products_count"></span>
                                        <span class="mt-1 text-[10px] font-semibold uppercase tracking-wider text-gray-500">Produits</span>
                                    </div>
                                    <div class="flex flex-col items-center justify-center rounded-xl border border-orange-100/60 bg-orange-50/50 p-3 text-center">
                                        <x-admin.icon name="coins" class="mb-1 h-4 w-4 text-[#ed7e0f]" />
                                        <span class="text-lg font-bold leading-none text-gray-900" x-text="shop.coins"></span>
                                        <span class="mt-1 text-[10px] font-semibold uppercase tracking-wider text-[#ed7e0f]">Coins</span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 border-t border-gray-100 bg-gray-50/30 p-4">
                                <template x-if="shop.has_shop">
                                    <div class="flex w-full items-center gap-2">
                                        <a
                                            :href="showBaseUrl.replace('__ID__', encodeURIComponent(shop.shop_id))"
                                            class="flex h-9 flex-1 items-center justify-center gap-1.5 rounded-lg border border-blue-100 bg-white text-xs font-medium text-blue-600 shadow-xs transition hover:border-blue-200 hover:bg-blue-50"
                                        >
                                            <x-admin.icon name="external-link" class="h-3.5 w-3.5" />
                                            Boutique
                                        </a>
                                        <button
                                            type="button"
                                            @click="openCoinsModal(shop)"
                                            class="flex h-9 cursor-pointer items-center justify-center gap-1.5 rounded-lg border border-orange-100 bg-white px-3.5 text-xs font-medium text-[#ed7e0f] shadow-xs transition hover:border-orange-200 hover:bg-orange-50"
                                        >
                                            <x-admin.icon name="coins" class="h-3.5 w-3.5" />
                                            Coins
                                        </button>
                                    </div>
                                </template>
                                <template x-if="!shop.has_shop">
                                    <span class="flex h-9 w-full items-center justify-center rounded-lg border border-dashed border-gray-200 bg-gray-50 text-xs font-medium text-gray-400">
                                        Boutique non finalisée
                                    </span>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        {{-- Modale Ajouter des coins --}}
        <div x-show="coinModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-xs" @keydown.escape.window="coinModalOpen = false">
            <div @click.outside="coinModalOpen = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
                <h3 class="text-lg font-semibold text-gray-900">Ajouter des coins</h3>
                <p class="mt-1 text-sm text-gray-500">
                    Ajoutez des coins à la boutique <strong class="text-gray-900" x-text="selectedShop ? selectedShop.shop_name : ''"></strong>
                </p>

                <form method="POST" action="{{ route('admin.shops.coins') }}" class="mt-5 space-y-5">
                    @csrf
                    <input type="hidden" name="shop_id" :value="selectedShop ? selectedShop.shop_id : ''">
                    <input type="hidden" name="return_to" value="index">

                    <div class="flex items-center gap-4">
                        <x-admin.icon name="coins" class="h-10 w-10 shrink-0 text-[#ed7e0f]" />
                        <input
                            type="number"
                            name="coins"
                            min="1"
                            max="1000000"
                            required
                            x-model="coinsAmount"
                            placeholder="Nombre de coins à ajouter"
                            class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-[#ed7e0f] focus:outline-none"
                        >
                    </div>

                    <div class="flex justify-end gap-3">
                        <button type="button" @click="coinModalOpen = false" class="cursor-pointer rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                            Annuler
                        </button>
                        <button type="submit" class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg bg-[#ed7e0f] px-4 py-2 text-sm font-medium text-white hover:bg-[#ed7e0f]/90">
                            <x-admin.icon name="plus" class="h-4 w-4" />
                            Ajouter les coins
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
