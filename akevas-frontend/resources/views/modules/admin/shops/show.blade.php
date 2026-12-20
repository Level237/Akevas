@extends('layouts.admin')

@section('title', 'Détails de la boutique — Administration Akevas')

@section('content')
    @php
        $mainImage = $shopProfile ?? $shopCover;
        $categories = is_array($shop['categories'] ?? null) ? $shop['categories'] : [];
        $productsCount = (int) ($shop['products_count'] ?? count($shopProducts));
        $coins = (int) ($shop['coins'] ?? 0);
        $visits = (int) ($shop['visitTotal'] ?? 0);
        $shopLevel = $shop['level'] ?? $shop['shop_level'] ?? null;
        $isWholesaler = !empty($seller['isWholesaler']) && (string) $seller['isWholesaler'] !== '0';
        $fullName = trim(($seller['firstName'] ?? '').' '.($seller['lastName'] ?? ''));
    @endphp

    <div
        x-data="{ rejectOpen: false, coinModalOpen: false, lightbox: null }"
        @keydown.escape.window="lightbox = null; rejectOpen = false; coinModalOpen = false"
        class="space-y-6"
    >
        <a href="{{ route('admin.shops.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-gray-600 transition hover:text-gray-900">
            <x-admin.icon name="arrow-left" class="h-4 w-4" />
            Retour à la liste des boutiques
        </a>

        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <h1 class="text-2xl font-bold text-gray-900">Détails de la boutique</h1>

            <div class="flex flex-wrap items-center gap-2">
                <button
                    type="button"
                    @click="coinModalOpen = true"
                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-orange-200 bg-orange-50 px-4 py-2 text-sm font-medium text-[#ed7e0f] transition hover:bg-orange-100"
                >
                    <x-admin.icon name="coins" class="h-4 w-4" />
                    Coins
                </button>

                @if ($state !== '2')
                    <button
                        type="button"
                        @click="rejectOpen = true"
                        class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-red-200 bg-red-100 px-4 py-2 text-sm font-medium text-red-600 transition hover:bg-red-200"
                    >
                        <x-admin.icon name="x" class="h-4 w-4" />
                        Rejeter
                    </button>
                @endif

                @if ($state !== '1')
                    <form method="POST" action="{{ route('admin.shops.confirm', $shopId) }}">
                        @csrf
                        <input type="hidden" name="action" value="approve">
                        <button
                            type="submit"
                            class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-green-200 bg-green-100 px-4 py-2 text-sm font-medium text-green-600 transition hover:bg-green-200"
                        >
                            <x-admin.icon name="check" class="h-4 w-4" />
                            Approuver
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            <div class="space-y-6 rounded-xl border border-gray-200/80 bg-white p-6 shadow-xs md:col-span-2">
                <div>
                    <h2 class="text-xl font-bold text-gray-900">{{ $shop['shop_name'] ?? 'Boutique' }}</h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Nom de la boutique visible : <span class="font-bold text-gray-900">{{ $shop['shop_key'] ?? $shop['shop_name'] ?? '' }}</span>
                    </p>
                </div>

                @if ($mainImage)
                    <div class="overflow-hidden rounded-lg bg-gray-100">
                        <img
                            src="{{ $mainImage }}"
                            alt="{{ $shop['shop_name'] ?? 'Boutique' }}"
                            @click="lightbox = @js($mainImage)"
                            onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');"
                            class="h-64 w-full cursor-pointer object-cover"
                        >
                        <div class="hidden flex h-64 w-full flex-col items-center justify-center gap-2 text-gray-400">
                            <x-admin.icon name="store" class="h-10 w-10" />
                            <span class="text-xs">Image indisponible</span>
                        </div>
                    </div>
                @else
                    <div class="flex h-48 w-full flex-col items-center justify-center gap-2 rounded-lg border border-dashed border-gray-200 bg-gray-50 text-gray-400">
                        <x-admin.icon name="store" class="h-10 w-10" />
                        <span class="text-xs">Aucune photo de profil fournie</span>
                    </div>
                @endif

                @if (!empty($gallery))
                    <div>
                        <h3 class="mb-3 text-lg font-semibold text-gray-900">Galerie de la boutique</h3>
                        <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                            @foreach ($gallery as $imgSrc)
                                <img
                                    src="{{ $imgSrc }}"
                                    alt="Galerie {{ $shop['shop_name'] ?? '' }}"
                                    @click="lightbox = @js($imgSrc)"
                                    onerror="this.classList.add('hidden');"
                                    class="h-32 w-full cursor-pointer rounded-lg border border-gray-100 object-cover transition hover:opacity-90"
                                >
                            @endforeach
                        </div>
                    </div>
                @endif

                <div>
                    <h3 class="mb-3 text-lg font-semibold text-gray-900">Document personnel du vendeur</h3>
                    @if (!empty($kycDocs))
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                            @foreach ($kycDocs as $doc)
                                <div class="space-y-1.5">
                                    <p class="text-xs font-medium text-gray-600">{{ $doc['label'] }}</p>
                                    <div class="relative overflow-hidden rounded-lg border border-gray-100 bg-gray-50">
                                        <img
                                            src="{{ $doc['url'] }}"
                                            alt="{{ $doc['label'] }}"
                                            data-proxy-url="{{ $doc['proxy_url'] ?? '' }}"
                                            @click="lightbox = $el.currentSrc || $el.src"
                                            onerror="if (!this.dataset.proxyTried && this.dataset.proxyUrl) { this.dataset.proxyTried = '1'; this.src = this.dataset.proxyUrl; } else { this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); }"
                                            class="h-32 w-full cursor-pointer object-cover"
                                        >
                                        <div class="hidden flex h-32 w-full flex-col items-center justify-center gap-1.5 text-gray-400">
                                            <x-admin.icon name="camera" class="h-6 w-6" />
                                            <span class="text-xs">Document indisponible</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-gray-400">Aucun document fourni.</p>
                    @endif
                </div>

                <div class="space-y-3 pt-2">
                    <h3 class="text-lg font-semibold text-gray-900">À propos de {{ $shop['shop_name'] ?? '' }}</h3>
                    @if (!empty($shop['shop_description']))
                        <p class="text-sm leading-relaxed text-gray-600">{{ $shop['shop_description'] }}</p>
                    @else
                        <p class="text-sm text-gray-400">Aucune description fournie.</p>
                    @endif
                    <div class="grid gap-2 text-sm text-gray-700">
                        @if (!empty($seller['phone_number']))
                            <p class="flex items-center gap-2"><x-admin.icon name="phone" class="h-4 w-4 text-gray-400" /> {{ $seller['phone_number'] }}</p>
                        @endif
                        @if (!empty($seller['email']))
                            <p class="flex items-center gap-2"><x-admin.icon name="mail" class="h-4 w-4 text-gray-400" /> {{ $seller['email'] }}</p>
                        @endif
                        @if (!empty($shop['town']))
                            <p class="flex items-center gap-2"><x-admin.icon name="map-pin" class="h-4 w-4 text-gray-400" /> {{ $shop['town'] }}</p>
                        @endif
                        @if (!empty($shop['quarter']))
                            <p class="flex items-center gap-2"><x-admin.icon name="globe" class="h-4 w-4 text-gray-400" /> {{ $shop['quarter'] }}</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="rounded-xl border border-gray-200/80 bg-white p-6 shadow-xs">
                    <div class="mb-3 flex items-center justify-between gap-2">
                        <h3 class="text-base font-semibold text-gray-900">Informations du propriétaire</h3>
                        @if ($isWholesaler)
                            <span class="rounded-full bg-purple-100 px-2.5 py-0.5 text-[11px] font-medium text-purple-700">Grossiste</span>
                        @endif
                    </div>
                    <div class="space-y-1.5 text-sm">
                        <p class="font-semibold text-gray-900">{{ $fullName !== '' ? $fullName : 'Vendeur' }}</p>
                        @if (!empty($seller['email']))
                            <p class="text-gray-500">{{ $seller['email'] }}</p>
                        @endif
                        @if (!empty($seller['phone_number']))
                            <p class="text-gray-500">{{ $seller['phone_number'] }}</p>
                        @endif
                        @if (!empty($seller['nationality']))
                            <p class="text-xs text-gray-500">Nationalité : <span class="font-medium text-gray-700">{{ $seller['nationality'] }}</span></p>
                        @endif
                        @if (!empty($seller['birthDate']))
                            <p class="text-xs text-gray-500">Naissance : <span class="font-medium text-gray-700">{{ \Illuminate\Support\Carbon::parse($seller['birthDate'])->format('d/m/Y') }}</span></p>
                        @endif
                    </div>
                </div>

                <div class="rounded-xl border border-gray-200/80 bg-white p-6 shadow-xs">
                    <h3 class="mb-3 text-base font-semibold text-gray-900">Statut de la boutique</h3>
                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium text-white {{ $state === '1' ? 'bg-green-500' : ($state === '2' ? 'bg-red-500' : 'bg-orange-500') }}">
                        {{ $state === '1' ? 'Approuvé' : ($state === '2' ? 'Rejeté' : 'Non approuvé') }}
                    </span>

                    <div class="mt-4 grid grid-cols-2 gap-3">
                        <div class="rounded-lg border border-gray-100 bg-gray-50/80 p-3 text-center">
                            <x-admin.icon name="package" class="mx-auto mb-1 h-4 w-4 text-gray-400" />
                            <div class="text-base font-bold text-gray-900">{{ $productsCount }}</div>
                            <div class="text-[10px] font-semibold uppercase tracking-wider text-gray-500">Produits</div>
                        </div>
                        <div class="rounded-lg border border-orange-100/60 bg-orange-50/50 p-3 text-center">
                            <x-admin.icon name="coins" class="mx-auto mb-1 h-4 w-4 text-[#ed7e0f]" />
                            <div class="text-base font-bold text-gray-900">{{ $coins }}</div>
                            <div class="text-[10px] font-semibold uppercase tracking-wider text-[#ed7e0f]">Coins</div>
                        </div>
                        <div class="rounded-lg border border-gray-100 bg-gray-50/80 p-3 text-center">
                            <x-admin.icon name="eye" class="mx-auto mb-1 h-4 w-4 text-gray-400" />
                            <div class="text-base font-bold text-gray-900">{{ $visits }}</div>
                            <div class="text-[10px] font-semibold uppercase tracking-wider text-gray-500">Visites</div>
                        </div>
                        <div class="rounded-lg border border-gray-100 bg-gray-50/80 p-3 text-center">
                            <x-admin.icon name="shield" class="mx-auto mb-1 h-4 w-4 text-gray-400" />
                            <div class="text-base font-bold text-gray-900">{{ $shopLevel !== null && $shopLevel !== '' ? 'Niv. '.$shopLevel : '—' }}</div>
                            <div class="text-[10px] font-semibold uppercase tracking-wider text-gray-500">Niveau</div>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl border border-gray-200/80 bg-white p-6 shadow-xs">
                    <h3 class="mb-3 text-base font-semibold text-gray-900">Catégories de la boutique</h3>
                    <div class="flex flex-wrap gap-2">
                        @forelse ($categories as $cat)
                            <span class="rounded-md bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700">{{ $cat['category_name'] ?? '' }}</span>
                        @empty
                            <span class="text-xs text-gray-400">Aucune catégorie</span>
                        @endforelse
                    </div>
                </div>

                @if (!empty($feedbacks))
                    <div class="rounded-xl border border-gray-200/80 bg-white p-6 shadow-xs">
                        <h3 class="mb-3 text-base font-semibold text-gray-900">Historique des feedbacks</h3>
                        <div class="space-y-3">
                            @foreach ($feedbacks as $fb)
                                <div class="rounded-lg border border-gray-100 bg-gray-50 p-3 text-xs">
                                    <p class="text-gray-700">{{ $fb['message'] ?? '' }}</p>
                                    @if (!empty($fb['created_at']))
                                        <p class="mt-1 text-gray-400">{{ \Illuminate\Support\Carbon::parse($fb['created_at'])->format('d/m/Y H:i') }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>

        @if (!empty($shopProducts))
            <div class="rounded-xl border border-gray-200/80 bg-white p-6 shadow-xs">
                <div class="mb-4 flex items-center justify-between gap-2">
                    <h3 class="text-lg font-semibold text-gray-900">Produits de la boutique ({{ count($shopProducts) }})</h3>
                </div>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($shopProducts as $prod)
                        @php $prodParam = (string) ($prod['product_url'] ?? $prod['id'] ?? ''); @endphp
                        <a
                            @if ($prodParam !== '') href="{{ route('admin.products.show', $prodParam) }}" @endif
                            class="group flex items-center gap-3 rounded-xl border border-gray-100 p-3 transition hover:border-[#ed7e0f]/40 hover:bg-orange-50/20"
                        >
                            <img
                                src="{{ $prod['product_profile'] ?? asset('images/favicon.png') }}"
                                alt="{{ $prod['product_name'] ?? 'Produit' }}"
                                class="h-14 w-14 shrink-0 rounded-lg object-cover"
                            >
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-gray-900 group-hover:text-[#ed7e0f]">{{ $prod['product_name'] ?? 'Produit' }}</p>
                                <p class="mt-0.5 text-xs font-medium text-gray-500">
                                    {{ number_format((float) ($prod['product_price'] ?? 0), 0, ',', ' ') }} XAF
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Modale Rejet --}}
        <div x-show="rejectOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-xs">
            <div @click.outside="rejectOpen = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
                <h3 class="text-lg font-semibold text-gray-900">Rejeter la boutique</h3>
                <p class="mt-1 text-sm text-gray-500">
                    Veuillez expliquer le motif du rejet de cette boutique. Cette information sera envoyée au vendeur.
                </p>
                <form method="POST" action="{{ route('admin.shops.confirm', $shopId) }}" class="mt-4 space-y-4">
                    @csrf
                    <input type="hidden" name="action" value="reject">
                    <input type="hidden" name="user_id" value="{{ $seller['id'] ?? '' }}">
                    <textarea
                        name="message"
                        rows="4"
                        required
                        placeholder="Saisissez le motif du rejet..."
                        class="w-full rounded-xl border border-gray-200 p-3 text-sm focus:border-red-400 focus:outline-none"
                    ></textarea>
                    <div class="flex justify-end gap-3">
                        <button type="button" @click="rejectOpen = false" class="cursor-pointer rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Annuler</button>
                        <button type="submit" class="cursor-pointer rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">Confirmer le rejet</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modale Ajouter des coins --}}
        <div x-show="coinModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-xs">
            <div @click.outside="coinModalOpen = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
                <h3 class="text-lg font-semibold text-gray-900">Ajouter des coins</h3>
                <p class="mt-1 text-sm text-gray-500">
                    Ajoutez des coins à la boutique <strong class="text-gray-900">{{ $shop['shop_name'] ?? '' }}</strong>
                </p>
                <form method="POST" action="{{ route('admin.shops.coins') }}" class="mt-5 space-y-5">
                    @csrf
                    <input type="hidden" name="shop_id" value="{{ $shopId }}">
                    <input type="hidden" name="return_to" value="show">
                    <div class="flex items-center gap-4">
                        <x-admin.icon name="coins" class="h-10 w-10 shrink-0 text-[#ed7e0f]" />
                        <input
                            type="number"
                            name="coins"
                            min="1"
                            max="1000000"
                            required
                            placeholder="Nombre de coins à ajouter"
                            class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-[#ed7e0f] focus:outline-none"
                        >
                    </div>
                    <div class="flex justify-end gap-3">
                        <button type="button" @click="coinModalOpen = false" class="cursor-pointer rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Annuler</button>
                        <button type="submit" class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg bg-[#ed7e0f] px-4 py-2 text-sm font-medium text-white hover:bg-[#ed7e0f]/90">
                            <x-admin.icon name="plus" class="h-4 w-4" />
                            Ajouter les coins
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Lightbox --}}
        <div x-show="lightbox" x-cloak @click="lightbox = null" class="fixed inset-0 z-50 flex items-center justify-center bg-black/85 p-4">
            <button type="button" @click="lightbox = null" class="absolute right-6 top-6 cursor-pointer rounded-full bg-white/10 p-2 text-white hover:bg-white/20" aria-label="Fermer">
                <x-admin.icon name="x" class="h-6 w-6" />
            </button>
            <img :src="lightbox" alt="" class="max-h-[90vh] max-w-full rounded-lg object-contain" @click.stop>
        </div>
    </div>
@endsection
