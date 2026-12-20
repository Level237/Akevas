@extends('layouts.seller')

@section('title', 'Tableau de bord vendeur — Akevas')

@section('content')
    @php
        $shopId = $shop['shop_id'] ?? $shop['id'] ?? null;
        $shopDisplayKey = $shop['shop_key'] ?? $shop['shop_name'] ?? 'Nom de votre boutique';
        $shopTown = $shop['town'] ?? 'Non renseignée';
        $shopQuarter = $shop['quarter'] ?? 'Non renseignée';
        $subscribeId = (int) ($shop['subscribe_id'] ?? 0);
        $clientDomain = config('akevas.domains.client');
    @endphp

    <div class="space-y-8" x-data="{ feedbackModal: false, statusVisible: true }">
        {{-- 1. CTA Recharger votre compte (level > 2 && coins === 0) --}}
        @if ($shopLevel > 2 && $coins === 0)
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#ed7e0f] to-[#f4a340] p-6 shadow-lg">
                <div class="absolute right-0 top-0 h-32 w-32 -translate-y-1/2 translate-x-1/2 rounded-full bg-white/10"></div>
                <div class="absolute bottom-0 left-0 h-24 w-24 -translate-x-1/2 translate-y-1/2 rounded-full bg-white/10"></div>

                <div class="relative z-10 flex flex-col items-start justify-between gap-6 sm:flex-row sm:items-center">
                    <div class="flex-1">
                        <div class="mb-3 flex items-center gap-3">
                            <div class="rounded-xl bg-white/20 p-2.5 text-white backdrop-blur-md">
                                <i class="fa-solid fa-coins text-lg" aria-hidden="true"></i>
                            </div>
                            <h3 class="text-base font-semibold text-white sm:text-lg">
                                Démarrez votre activité maintenant
                            </h3>
                        </div>
                        <p class="text-sm text-white/90 sm:text-base">
                            Rechargez votre compte pour accéder à tous les avantages vendeur
                        </p>
                        <div class="mt-2 flex flex-wrap gap-4 text-xs text-white/85 sm:text-sm">
                            <span class="flex items-center gap-1.5">
                                <i class="fa-solid fa-check text-xs" aria-hidden="true"></i> Boostage de votre boutique
                            </span>
                            <span class="flex items-center gap-1.5">
                                <i class="fa-solid fa-check text-xs" aria-hidden="true"></i> Boostage de vos produits
                            </span>
                        </div>
                    </div>

                    <a
                        href="{{ route('seller.recharge') }}"
                        class="inline-flex shrink-0 items-center gap-2 rounded-xl bg-white px-6 py-3 text-sm font-medium text-[#ed7e0f] shadow-md transition hover:-translate-y-0.5 hover:bg-white/90 hover:shadow-xl"
                    >
                        <i class="fa-solid fa-plus" aria-hidden="true"></i>
                        <span>Recharger maintenant</span>
                    </a>
                </div>
            </div>
        @endif

        {{-- 2. Carte Statut de validation (niveau <= 1) --}}
        @if ($shopLevel <= 1)
            <div x-show="statusVisible" class="rounded-xl border p-6 shadow-xs {{ $statusMeta['bg'] }}">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-start gap-3">
                        <div class="rounded-lg bg-white p-3 {{ $statusMeta['text_color'] }}">
                            @if ($storeState === '1')
                                <i class="fa-regular fa-circle-check text-xl" aria-hidden="true"></i>
                            @elseif ($storeState === '2')
                                <i class="fa-solid fa-circle-exclamation text-xl" aria-hidden="true"></i>
                            @else
                                <i class="fa-regular fa-clock text-xl" aria-hidden="true"></i>
                            @endif
                        </div>
                        <div>
                            <h2 class="text-lg font-semibold {{ $statusMeta['text_color'] }}">
                                {{ $statusMeta['title'] }}
                            </h2>
                            <p class="mt-1 text-sm text-gray-600 sm:text-base">
                                {{ $statusMeta['description'] }}
                            </p>
                            @if (!empty($statusMeta['estimate']))
                                <div class="mt-3 flex items-center text-sm text-gray-500">
                                    <i class="fa-regular fa-clock mr-1.5" aria-hidden="true"></i>
                                    Temps estimé: {{ $statusMeta['estimate'] }}
                                </div>
                            @endif
                        </div>
                    </div>

                    @if ($storeState === '1')
                        <button type="button" @click="statusVisible = false" class="cursor-pointer text-gray-500 hover:text-gray-700" aria-label="Fermer">
                            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                        </button>
                    @endif
                </div>
            </div>
        @endif

        {{-- 3. Alerte Produits rejetés (RejectedProductAlert.tsx) --}}
        @if ($rejectedCount > 0)
            <div class="rounded-xl border border-rose-200 bg-rose-50 p-6 shadow-xs">
                <div class="flex flex-col items-start justify-between gap-4 sm:flex-row">
                    <div class="flex flex-1 items-start gap-3">
                        <i class="fa-solid fa-circle-exclamation mt-1 text-rose-600" aria-hidden="true"></i>
                        <div class="space-y-1.5">
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-box text-sm text-rose-600" aria-hidden="true"></i>
                                <h3 class="font-semibold text-rose-900">
                                    @if ($rejectedCount > 1)
                                        Vous avez {{ $rejectedCount }} produits qui ont été rejetés
                                    @else
                                        Vous avez un produit qui a été rejeté
                                    @endif
                                </h3>
                            </div>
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
                        <span>En savoir plus</span>
                        <i class="fa-solid fa-chevron-right text-xs" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        @endif

        {{-- 4. Motifs du refus (FeedbackRejected.tsx quand state === "2") --}}
        @if ($storeState === '2' && !empty($feedbacks))
            <div class="rounded-xl border border-rose-200 bg-rose-50 p-6">
                <div class="space-y-4">
                    <div class="flex items-center gap-2 text-rose-600">
                        <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                        <h3 class="font-semibold">Motifs du refus</h3>
                    </div>

                    <div class="space-y-2">
                        @foreach ($feedbacks as $fb)
                            <div class="flex items-center gap-2 text-sm text-gray-700">
                                <span class="h-2 w-2 shrink-0 rounded-full bg-rose-500"></span>
                                <p class="truncate">{{ is_array($fb) ? ($fb['message'] ?? $fb['reason'] ?? '') : $fb }}</p>
                            </div>
                        @endforeach
                    </div>

                    <div class="flex justify-end">
                        <button
                            type="button"
                            @click="feedbackModal = true"
                            class="cursor-pointer rounded-lg bg-rose-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-rose-700"
                        >
                            Voir plus
                        </button>
                    </div>
                </div>
            </div>

            {{-- Modale détail motifs du refus --}}
            <div x-show="feedbackModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
                <div @click.outside="feedbackModal = false" class="max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-lg bg-white p-6 shadow-xl">
                    <div class="mb-4 flex items-center justify-between">
                        <h4 class="text-xl font-bold text-gray-900">Detail Motif du refus</h4>
                        <button type="button" @click="feedbackModal = false" class="cursor-pointer text-gray-500 hover:text-gray-700" aria-label="Fermer">
                            <i class="fa-regular fa-circle-xmark text-xl" aria-hidden="true"></i>
                        </button>
                    </div>

                    <div class="mb-6 space-y-4">
                        @foreach ($feedbacks as $fb)
                            <div class="flex items-start gap-2 text-sm text-gray-700">
                                <span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-rose-500"></span>
                                <p class="whitespace-pre-line break-words">{{ is_array($fb) ? ($fb['message'] ?? $fb['reason'] ?? '') : $fb }}</p>
                            </div>
                        @endforeach
                    </div>

                    <div class="flex justify-end gap-3">
                        <button type="button" @click="feedbackModal = false" class="cursor-pointer rounded-lg bg-gray-200 px-4 py-2 text-sm text-gray-700 hover:bg-gray-300">
                            Fermer
                        </button>
                        <a href="{{ route('seller.docs.edit') }}" class="inline-flex items-center justify-center rounded-lg bg-rose-600 px-4 py-2 text-sm text-white hover:bg-rose-700">
                            Mettre à jour vos documents
                        </a>
                    </div>
                </div>
            </div>
        @endif

        {{-- 5. Alerte Galerie vide (ShopGalleryAlertCard.tsx) --}}
        @if ($galleryEmpty && $shopLevel >= 2)
            <div class="flex flex-col items-start gap-4 rounded-2xl border border-orange-100 bg-white p-6 shadow-md sm:flex-row sm:items-center">
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-[#6e0a13] text-white shadow-lg">
                    <i class="fa-regular fa-images text-2xl" aria-hidden="true"></i>
                </div>
                <div class="flex-1">
                    <h3 class="mb-1 text-lg font-bold text-orange-700">Ajoutez une galerie d’images à votre boutique</h3>
                    <p class="mb-3 text-sm text-gray-600">
                        Une galerie d’images attrayante augmente la confiance des clients et met en valeur vos produits. Ajoutez jusqu’à 3 images pour rendre votre boutique plus attractive ! (Ne pas ajouter une image contenant votre logo)
                    </p>
                    <a
                        href="{{ route('seller.shop.editor', ['tab' => 'images']) }}"
                        class="inline-flex items-center rounded-lg bg-[#6e0a13] px-4 py-2 text-sm font-medium text-white transition hover:bg-[#6e0a13]/90"
                    >
                        Ajouter des images à ma boutique
                    </a>
                </div>
            </div>
        @endif

        {{-- 6. Carte Niveau (TitleOverview.tsx) --}}
        @if ($shopLevel === 2)
            <div class="rounded-xl border border-[#ed7e0f]/20 bg-[#ed7e0f]/5 p-6">
                <div class="flex items-center gap-4">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#6e0a13] font-bold text-white">2</div>
                    <div class="flex-1">
                        <h2 class="text-base font-semibold text-gray-900 sm:text-xl">Niveau 2 - Ajout d'un produit</h2>
                        <p class="mt-1 text-sm text-gray-600 sm:text-base">
                            Vous pouvez desormais ajouter vos produits directements dans votre boutique
                        </p>
                    </div>
                </div>
                <div class="mt-4 flex justify-end">
                    <a href="{{ route('seller.products.create') }}" class="rounded-lg bg-[#6e0a13] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#ed7e0f]/90">
                        Ajouter un produit
                    </a>
                </div>
            </div>
        @elseif ($shopLevel === 3 && !$galleryEmpty)
            <div class="rounded-xl border border-[#ed7e0f]/20 bg-[#ed7e0f]/5 p-6">
                <div class="flex items-center gap-4">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#6e0a13] font-bold text-white">3</div>
                    <div class="flex-1">
                        <h2 class="text-base font-semibold text-gray-900 sm:text-xl">Niveau 3 - Mise en avant de votre boutique</h2>
                        <p class="mt-1 text-sm text-gray-600 sm:text-base">
                            Devenez vendeur pro et positionnez votre boutique en tete de liste de la marketplace
                        </p>
                    </div>
                </div>
                <div class="mt-4 flex justify-end">
                    <a href="{{ route('seller.pro') }}" class="rounded-lg bg-[#6e0a13] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#ed7e0f]/90">
                        Devenez vendeur pro
                    </a>
                </div>
            </div>
        @endif

        {{-- 7. Bandeau Mode Classic / Premium actif (level >= 4) --}}
        @if ($shopLevel >= 4)
            <div class="rounded-xl border border-orange-200 bg-gradient-to-r from-amber-500/10 via-orange-500/10 to-amber-500/10 p-4">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-3">
                        <div class="relative flex-shrink-0">
                            <span class="absolute inset-0 animate-ping rounded-full bg-orange-400 opacity-20"></span>
                            <div class="relative flex h-9 w-9 items-center justify-center rounded-full bg-orange-500 text-white">
                                <i class="fa-solid fa-bolt" aria-hidden="true"></i>
                            </div>
                        </div>
                        <p class="text-sm text-gray-800">
                            <strong class="font-semibold">{{ $subscribeId === 2 ? 'Boutique Classic' : 'Boutique Premium' }}</strong>
                            •
                            <span class="text-gray-600">
                                {{ $subscribeId === 2
                                    ? "Votre boutique est maintenant mise en avant sur notre page d'accueil et sur les moteurs de recherches d'Akevas"
                                    : 'Votre boutique bénéficie d\'une visibilité premium sur la marketplace' }}
                            </span>
                        </p>
                    </div>

                    <span class="inline-flex w-fit shrink-0 items-center gap-1.5 rounded-full bg-orange-100 px-3 py-1 text-xs font-medium text-orange-700">
                        <span class="relative flex h-2 w-2">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-orange-400 opacity-75"></span>
                            <span class="relative inline-flex h-2 w-2 rounded-full bg-orange-500"></span>
                        </span>
                        {{ $subscribeId === 2 ? 'Mode Classic actif' : 'Mode Premium actif' }}
                    </span>
                </div>
            </div>
        @endif

        {{-- 8. Statistiques de votre boutique (StatisticsOverview.tsx, level > 2) --}}
        @if ($shopLevel > 2)
            <div class="rounded-xl bg-white p-6 shadow-lg sm:p-8">
                <div class="mb-8 flex items-center justify-between gap-4">
                    <h3 class="text-lg font-bold text-gray-900 sm:text-xl">
                        Statistiques de votre boutique
                    </h3>
                    <a
                        href="{{ route('seller.products.create') }}"
                        class="inline-flex items-center gap-2 rounded-xl bg-[#6e0a13] px-4 py-2 text-sm font-medium text-white shadow-md transition hover:shadow-lg"
                    >
                        <i class="fa-solid fa-plus" aria-hidden="true"></i>
                        <span class="hidden sm:inline">Nouveau produit</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-2xl bg-gradient-to-r from-blue-500 to-blue-600 p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div class="rounded-lg bg-white/20 p-3">
                                <i class="fa-solid fa-users text-lg" aria-hidden="true"></i>
                            </div>
                            <span class="text-sm font-medium">Visites</span>
                        </div>
                        <div class="mt-4">
                            <span class="text-3xl font-bold">{{ $stats['visits'] }}</span>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-gradient-to-r from-purple-500 to-purple-600 p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div class="rounded-lg bg-white/20 p-3">
                                <i class="fa-solid fa-box text-lg" aria-hidden="true"></i>
                            </div>
                            <span class="text-sm font-medium">Produits</span>
                        </div>
                        <div class="mt-4">
                            <span class="text-3xl font-bold">{{ $stats['products_count'] }}</span>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-gradient-to-r from-green-500 to-green-600 p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div class="rounded-lg bg-white/20 p-3">
                                <i class="fa-solid fa-cart-shopping text-lg" aria-hidden="true"></i>
                            </div>
                            <span class="text-sm font-medium">Ventes</span>
                        </div>
                        <div class="mt-4">
                            <span class="text-3xl font-bold">{{ $stats['orders_count'] }}</span>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-gradient-to-r from-orange-500 to-red-600 p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div class="rounded-lg bg-white/20 p-3">
                                <i class="fa-solid fa-arrow-trend-up text-lg" aria-hidden="true"></i>
                            </div>
                            <span class="text-sm font-medium">Revenus totaux</span>
                        </div>
                        <div class="mt-4">
                            <span class="text-2xl font-bold sm:text-3xl">{{ number_format($stats['revenue'], 0, ',', ' ') }} XAF</span>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- 9. Aperçu & Visibilité boutique (VisibilityShop.tsx, level 2 ou 3) --}}
        @if ($shopLevel === 2 || $shopLevel === 3)
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                {{-- Carte Aperçu de votre boutique --}}
                <div class="rounded-xl border border-[#ed7e0f]/10 bg-white p-6 shadow-lg transition-shadow hover:shadow-xl">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="bg-gradient-to-r from-[#ed7e0f] to-orange-600 bg-clip-text text-lg font-bold text-transparent sm:text-xl">
                                Aperçu de votre boutique
                            </h3>
                            <a
                                href="{{ route('seller.shop.editor') }}"
                                class="rounded-full border-2 border-[#6e0a13] bg-white px-4 py-1 text-sm font-medium text-[#6e0a13] transition hover:bg-gray-50"
                            >
                                Éditer
                            </a>
                        </div>

                        <div class="flex items-center space-x-4 rounded-xl bg-gray-50/70 p-3">
                            <div class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-[#ed7e0f]/15 shadow-md">
                                @if (!empty($shop['shop_profile']))
                                    <img src="{{ $shop['shop_profile'] }}" alt="Logo boutique" class="h-full w-full object-cover">
                                @else
                                    <i class="fa-solid fa-store text-2xl text-[#ed7e0f]" aria-hidden="true"></i>
                                @endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium text-gray-500">Votre boutique sur la marketplace</p>
                                <h4 class="truncate text-base font-bold text-gray-900 sm:text-lg">{{ $shopDisplayKey }}</h4>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div class="rounded-xl border border-gray-100 bg-white p-3 shadow-xs">
                                <div class="flex items-center space-x-2">
                                    <div class="rounded-lg bg-[#ed7e0f]/10 p-1.5 text-[#ed7e0f]">
                                        <i class="fa-solid fa-location-dot text-xs" aria-hidden="true"></i>
                                    </div>
                                    <h5 class="text-xs font-medium text-gray-700 sm:text-sm">Localisation</h5>
                                </div>
                                <p class="ml-8 mt-1 truncate text-xs text-gray-600 sm:text-sm">{{ $shopTown }} - {{ $shopQuarter }}</p>
                            </div>

                            <div class="rounded-xl border border-gray-100 bg-white p-3 shadow-xs">
                                <div class="flex items-center space-x-2">
                                    <div class="rounded-lg bg-[#ed7e0f]/10 p-1.5 text-[#ed7e0f]">
                                        <i class="fa-regular fa-eye text-xs" aria-hidden="true"></i>
                                    </div>
                                    <h5 class="text-xs font-medium text-gray-700 sm:text-sm">Nombre de Visites</h5>
                                </div>
                                <p class="ml-8 mt-1 text-xs text-gray-600 sm:text-sm">{{ $stats['visits'] }} Vues</p>
                            </div>
                        </div>

                        @if ($shopId)
                            <a
                                href="http://{{ $clientDomain }}/shop/{{ $shopId }}"
                                target="_blank"
                                rel="noopener"
                                class="block w-full rounded-xl bg-[#6e0a13] py-2.5 text-center text-sm font-semibold text-white shadow-md transition hover:bg-[#55070e]"
                            >
                                Voir ma boutique
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Carte Booster la visibilité --}}
                <div class="flex flex-col justify-between rounded-xl border-2 border-[#ed7e0f]/20 bg-transparent p-6">
                    <div class="space-y-5">
                        <h3 class="text-xl font-bold text-gray-900">Booster la visibilité de vos produits</h3>
                        <ul class="space-y-3">
                            @foreach ([
                                'Visibilité accrue sur la marketplace',
                                'Support client prioritaire',
                                'Outils marketing avancés',
                                'Commission réduite sur les ventes',
                            ] as $benefit)
                                <li class="flex items-center space-x-3">
                                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#6e0a13] text-white">
                                        <i class="fa-solid fa-check text-xs" aria-hidden="true"></i>
                                    </span>
                                    <span class="text-gray-700">{{ $benefit }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <a
                        href="{{ route('seller.pro') }}"
                        class="mt-8 block w-full rounded-xl bg-[#6e0a13] py-3 text-center text-sm font-semibold text-white transition hover:bg-[#6e0a13]/90"
                    >
                        Devenir Vendeur Pro
                    </a>
                </div>
            </div>
        @endif

        {{-- 10. Liens rapides (QuickActions.tsx, level >= 3) --}}
        @if ($shopLevel >= 3)
            <div>
                <h2 class="mb-4 px-1 text-lg font-semibold text-gray-900">Liens rapides</h2>
                <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
                    @foreach ([
                        ['title' => 'Avis clients', 'desc' => 'Consulter les retours de votre boutique', 'icon' => 'fa-solid fa-arrow-trend-up', 'route' => route('seller.reviews'), 'metric' => 'Voir tout'],
                        ['title' => 'Recharger', 'desc' => 'Solde coins', 'icon' => 'fa-solid fa-wallet', 'route' => route('seller.recharge'), 'metric' => $coins . ' coins'],
                        ['title' => 'Produits', 'desc' => "Gérer l'inventaire", 'icon' => 'fa-solid fa-box', 'route' => route('seller.products.index'), 'metric' => (string) $stats['products_count']],
                        ['title' => 'Boutique', 'desc' => 'Personnalisation', 'icon' => 'fa-solid fa-gear', 'route' => route('seller.shop.editor'), 'metric' => 'Éditer'],
                    ] as $action)
                        <a href="{{ $action['route'] }}" class="group block rounded-lg border border-gray-100 bg-white p-4 transition-all hover:border-gray-200 hover:shadow-md">
                            <div class="mb-2 flex items-center justify-between">
                                <div class="rounded-md bg-gray-50 p-1.5 text-gray-700 group-hover:bg-gray-100">
                                    <i class="{{ $action['icon'] }} text-sm" aria-hidden="true"></i>
                                </div>
                                <span class="text-xs font-medium text-gray-500">{{ $action['metric'] }}</span>
                            </div>
                            <h3 class="mb-0.5 text-sm font-medium text-gray-900">{{ $action['title'] }}</h3>
                            <p class="mb-2 text-xs text-gray-600">{{ $action['desc'] }}</p>
                            <div class="flex items-center text-xs font-medium text-gray-700 opacity-0 transition-opacity group-hover:opacity-100">
                                <span>Accéder</span>
                                <i class="fa-solid fa-arrow-right ml-1 text-[10px]" aria-hidden="true"></i>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- 11. Section bas : Prochaines étapes (2/3) + Ressources utiles (1/3) --}}
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
                    <div class="mb-6 flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">Prochaines étapes</h3>
                        <span class="rounded-full bg-[#ed7e0f]/10 px-2.5 py-0.5 text-sm text-[#ed7e0f]">
                            {{ $completedSteps }}/3 complété
                        </span>
                    </div>

                    <div class="space-y-6">
                        {{-- Étape 1 --}}
                        <div class="flex items-center">
                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#ed7e0f] text-sm font-semibold text-white">1</div>
                            <div class="ml-4 flex-1">
                                <h4 class="text-sm font-medium text-gray-900">Validation de votre boutique</h4>
                                <p class="mt-1 text-sm text-gray-500">En cours d'examen par notre équipe</p>
                            </div>
                            @if ($shopLevel > 1)
                                <i class="fa-solid fa-check text-[#ed7e0f]" aria-hidden="true"></i>
                            @else
                                <i class="fa-regular fa-clock text-[#ed7e0f]" aria-hidden="true"></i>
                            @endif
                        </div>

                        {{-- Étape 2 --}}
                        <div class="flex items-center {{ $shopLevel >= 2 ? '' : 'opacity-50' }}">
                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-sm font-semibold {{ $shopLevel >= 2 ? 'bg-[#ed7e0f] text-white' : 'bg-gray-200 text-gray-500' }}">2</div>
                            <div class="ml-4 flex-1">
                                <h4 class="text-sm font-medium text-gray-900">Ajouter un produit</h4>
                                <p class="mt-1 text-sm text-gray-500">Créer votre première produit et démarrez vos ventes !</p>
                            </div>
                            @if ($shopLevel === 2)
                                <i class="fa-regular fa-clock text-[#ed7e0f]" aria-hidden="true"></i>
                            @elseif ($shopLevel < 2)
                                <i class="fa-solid fa-lock text-gray-400" aria-hidden="true"></i>
                            @else
                                <i class="fa-solid fa-check text-[#ed7e0f]" aria-hidden="true"></i>
                            @endif
                        </div>

                        {{-- Étape 3 --}}
                        <div class="flex items-center {{ $shopLevel >= 3 ? '' : 'opacity-50' }}">
                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-sm font-semibold {{ $shopLevel >= 3 ? 'bg-[#ed7e0f] text-white' : 'bg-gray-200 text-gray-500' }}">3</div>
                            <div class="ml-4 flex-1">
                                <h4 class="text-sm font-medium text-gray-900">Devenez vendeur pro</h4>
                                <p class="mt-1 text-sm text-gray-500">Positionnez votre boutique en tete de liste de la marketplace</p>
                            </div>
                            @if ($shopLevel === 3)
                                <i class="fa-regular fa-clock text-[#ed7e0f]" aria-hidden="true"></i>
                            @elseif ($shopLevel < 3)
                                <i class="fa-solid fa-lock text-gray-400" aria-hidden="true"></i>
                            @else
                                <i class="fa-solid fa-check text-[#ed7e0f]" aria-hidden="true"></i>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Ressources utiles --}}
            <div>
                <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
                    <h3 class="mb-6 text-lg font-semibold text-gray-900">Ressources utiles</h3>
                    <div class="space-y-4">
                        <a href="{{ route('seller.guide') }}" class="block rounded-lg bg-gray-50 p-4 transition-colors hover:bg-gray-100">
                            <div class="flex items-center">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-100 text-blue-600">
                                    <i class="fa-regular fa-file-lines text-lg" aria-hidden="true"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-900">Guide du vendeur</p>
                                    <p class="mt-1 text-sm text-gray-500">Tout ce qu'il faut savoir pour bien démarrer</p>
                                </div>
                            </div>
                        </a>

                        <a href="{{ route('seller.help') }}" class="block rounded-lg bg-gray-50 p-4 transition-colors hover:bg-gray-100">
                            <div class="flex items-center">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-purple-100 text-purple-600">
                                    <i class="fa-regular fa-circle-question text-lg" aria-hidden="true"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-900">Centre d'aide</p>
                                    <p class="mt-1 text-sm text-gray-500">Trouvez des réponses à vos questions</p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <a
                        href="http://{{ $clientDomain }}/contact"
                        target="_blank"
                        rel="noopener"
                        class="mt-6 block w-full rounded-lg bg-gray-900 px-4 py-2 text-center text-sm font-medium text-white transition-colors hover:bg-gray-800"
                    >
                        Contacter le support
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
