@extends('layouts.seller')

@section('title', 'Mon compte — Espace Vendeur')
@section('page_title', 'Mon compte')

@section('content')
    @php
        $firstName = trim((string) ($sellerData['firstName'] ?? $portalUser['firstName'] ?? ''));
        $lastName = trim((string) ($sellerData['lastName'] ?? $portalUser['lastName'] ?? ''));
        $fullName = trim($firstName . ' ' . $lastName);
        $userName = $fullName !== '' ? $fullName : ($portalUser['userName'] ?? $portalUser['name'] ?? 'Vendeur');
        $userEmail = $sellerData['email'] ?? $portalUser['email'] ?? '—';
        $userPhone = $sellerData['phone_number'] ?? $portalUser['phone_number'] ?? ($shop['phone'] ?? '—');
        $nationality = $sellerData['nationality'] ?? '—';
        $birthDateRaw = $sellerData['birthDate'] ?? null;
        $birthDate = $birthDateRaw ? \Illuminate\Support\Carbon::parse($birthDateRaw)->format('d/m/Y') : '—';
        $createdAtRaw = $sellerData['created_at'] ?? null;
        $memberSince = $createdAtRaw ? \Illuminate\Support\Carbon::parse($createdAtRaw)->format('d/m/Y') : '—';

        $wholesalerRaw = (string) ($sellerData['isWholesaler'] ?? '');
        $sellerTypeLabel = match ($wholesalerRaw) {
            '0' => 'Grossiste',
            '1' => 'Détaillant',
            '2' => 'Grossiste & Détaillant',
            default => 'Vendeur',
        };

        $shopId = $shop['shop_id'] ?? $shop['id'] ?? null;
        $shopName = $shop['shop_name'] ?? $userName;
        $shopKey = $shop['shop_key'] ?? '—';
        $shopState = (string) ($shop['state'] ?? '0');
        $stateMeta = match ($shopState) {
            '1' => ['label' => 'Boutique active', 'cls' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
            '2' => ['label' => 'Rejetée', 'cls' => 'bg-rose-50 text-rose-700 border-rose-200'],
            default => ['label' => 'En attente de validation', 'cls' => 'bg-amber-50 text-amber-700 border-amber-200'],
        };
        $shopProfile = \App\Core\Support\ProductNormalizer::validImageUrl($shop['shop_profile'] ?? null);
        $publicShopUrl = $shopId ? request()->getScheme() . '://' . config('akevas.domains.client') . '/shop/' . $shopId : null;
    @endphp

    <div class="mx-auto max-w-5xl space-y-6">
        {{-- En-tête compte & boutique --}}
        <div class="flex flex-col justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:flex-row sm:items-center">
            <div class="flex items-center gap-4">
                <div class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-orange-200 bg-orange-50">
                    @if ($shopProfile)
                        <img src="{{ $shopProfile }}" alt="{{ $shopName }}" class="h-full w-full object-cover" onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');">
                        <span class="hidden text-xl font-bold text-[#ed7e0f]">{{ mb_strtoupper(mb_substr($shopName, 0, 1)) }}</span>
                    @else
                        <span class="text-xl font-bold text-[#ed7e0f]">{{ mb_strtoupper(mb_substr($shopName, 0, 1)) }}</span>
                    @endif
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-xl font-bold text-slate-900">{{ $shopName }}</h2>
                        <span class="inline-flex rounded-full border px-2.5 py-0.5 text-xs font-medium {{ $stateMeta['cls'] }}">{{ $stateMeta['label'] }}</span>
                    </div>
                    <p class="mt-0.5 text-sm text-slate-500">{{ $userName }} · {{ $userEmail }}</p>
                </div>
            </div>

            @if ($publicShopUrl)
                <a href="{{ $publicShopUrl }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Voir ma boutique publique ↗
                </a>
            @endif
        </div>

        {{-- Informations personnelles & Informations de la boutique --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                <h3 class="mb-4 text-base font-semibold text-slate-900">Informations personnelles</h3>
                <dl class="divide-y divide-slate-100 text-sm">
                    <div class="flex justify-between gap-4 py-2.5">
                        <dt class="text-slate-500">Nom complet</dt>
                        <dd class="text-right font-medium text-slate-900">{{ $userName }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-2.5">
                        <dt class="text-slate-500">Email</dt>
                        <dd class="text-right font-medium text-slate-900">{{ $userEmail }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-2.5">
                        <dt class="text-slate-500">Téléphone</dt>
                        <dd class="text-right font-medium text-slate-900">{{ $userPhone }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-2.5">
                        <dt class="text-slate-500">Nationalité</dt>
                        <dd class="text-right font-medium text-slate-900">{{ $nationality }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-2.5">
                        <dt class="text-slate-500">Date de naissance</dt>
                        <dd class="text-right font-medium text-slate-900">{{ $birthDate }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-2.5">
                        <dt class="text-slate-500">Profil vendeur</dt>
                        <dd class="text-right font-medium text-slate-900">{{ $sellerTypeLabel }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-2.5">
                        <dt class="text-slate-500">Inscrit le</dt>
                        <dd class="text-right font-medium text-slate-900">{{ $memberSince }}</dd>
                    </div>
                </dl>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                <h3 class="mb-4 text-base font-semibold text-slate-900">Informations de la boutique</h3>
                <dl class="divide-y divide-slate-100 text-sm">
                    <div class="flex justify-between gap-4 py-2.5">
                        <dt class="text-slate-500">Nom de la boutique</dt>
                        <dd class="text-right font-medium text-slate-900">{{ $shop['shop_name'] ?? '—' }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-2.5">
                        <dt class="text-slate-500">Identifiant visible</dt>
                        <dd class="text-right font-medium text-slate-900">{{ $shopKey }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-2.5">
                        <dt class="text-slate-500">Ville</dt>
                        <dd class="text-right font-medium text-slate-900">{{ $shop['town'] ?? '—' }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-2.5">
                        <dt class="text-slate-500">Quartier</dt>
                        <dd class="text-right font-medium text-slate-900">{{ $shop['quarter'] ?? '—' }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-2.5">
                        <dt class="text-slate-500">Produits publiés</dt>
                        <dd class="text-right font-medium text-slate-900 tabular-nums">{{ (int) ($shop['products_count'] ?? 0) }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-2.5">
                        <dt class="text-slate-500">Solde coins</dt>
                        <dd class="text-right font-semibold text-[#ed7e0f] tabular-nums">{{ number_format((int) ($shop['coins'] ?? 0), 0, ',', ' ') }} coins</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-2.5">
                        <dt class="text-slate-500">Visites totales</dt>
                        <dd class="text-right font-medium text-slate-900 tabular-nums">{{ (int) ($shop['visitTotal'] ?? 0) }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        {{-- Accès rapides --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <a href="{{ route('seller.shop.editor') }}" class="rounded-2xl border border-slate-200 bg-white p-5 transition hover:border-[#ed7e0f]">
                <h3 class="font-bold text-slate-900">Modifier la boutique</h3>
                <p class="mt-1 text-xs text-slate-500">Nom, description, adresse, catégories et photos.</p>
            </a>
            <a href="{{ route('seller.docs.edit') }}" class="rounded-2xl border border-slate-200 bg-white p-5 transition hover:border-[#ed7e0f]">
                <h3 class="font-bold text-slate-900">Documents KYC</h3>
                <p class="mt-1 text-xs text-slate-500">Mettre à jour votre logo et votre pièce d'identité.</p>
            </a>
            <a href="{{ route('seller.recharge') }}" class="rounded-2xl border border-slate-200 bg-white p-5 transition hover:border-[#ed7e0f]">
                <h3 class="font-bold text-slate-900">Recharger des coins</h3>
                <p class="mt-1 text-xs text-slate-500">Solde actuel : {{ number_format((int) ($shop['coins'] ?? 0), 0, ',', ' ') }} coins.</p>
            </a>
            <a href="{{ route('seller.pro') }}" class="rounded-2xl border border-slate-200 bg-white p-5 transition hover:border-[#ed7e0f]">
                <h3 class="font-bold text-slate-900">Booster ma boutique</h3>
                <p class="mt-1 text-xs text-slate-500">Augmenter votre visibilité sur la marketplace.</p>
            </a>
            <a href="{{ route('seller.reviews') }}" class="rounded-2xl border border-slate-200 bg-white p-5 transition hover:border-[#ed7e0f]">
                <h3 class="font-bold text-slate-900">Avis clients</h3>
                <p class="mt-1 text-xs text-slate-500">Consulter les notes et retours de vos acheteurs.</p>
            </a>
            <a href="{{ route('seller.catalogue') }}" class="rounded-2xl border border-slate-200 bg-white p-5 transition hover:border-[#ed7e0f]">
                <h3 class="font-bold text-slate-900">Catalogue imprimable</h3>
                <p class="mt-1 text-xs text-slate-500">Exporter votre liste de produits au format PDF.</p>
            </a>
        </div>

        <div class="flex items-center justify-between rounded-2xl border border-slate-200 bg-white p-5">
            <div>
                <p class="text-sm font-semibold text-slate-900">Session vendeur</p>
                <p class="text-xs text-slate-500">Déconnectez-vous en toute sécurité de cet appareil.</p>
            </div>
            <form method="POST" action="{{ route('seller.logout') }}">
                @csrf
                <button type="submit" class="cursor-pointer rounded-xl border border-rose-200 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-100">
                    Se déconnecter
                </button>
            </form>
        </div>
    </div>
@endsection
