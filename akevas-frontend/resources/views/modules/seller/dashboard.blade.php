@extends('layouts.seller')

@section('title', 'Tableau de bord vendeur — Akevas')
@section('page_title', 'Tableau de bord')

@section('content')
    <div class="space-y-6">
        {{-- CTA Recharge (comme DashboardPage.tsx quand level > 2 && coins == 0) --}}
        @if ($shopLevel > 2 && $coins === 0)
            <div class="bg-gradient-to-r from-[#ed7e0f] to-[#d97100] rounded-2xl p-6 text-white shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-bold">Rechargez votre compte pour booster vos ventes</h2>
                    <p class="text-sm text-white/90 mt-1">
                        Ajoutez des coins pour mettre en avant votre boutique et vos produits dans les résultats de recherche.
                    </p>
                </div>
                <a href="{{ route('seller.recharge') }}" class="inline-flex items-center justify-center rounded-xl bg-white px-5 py-2.5 text-sm font-semibold text-[#ed7e0f] hover:bg-slate-100 shrink-0 transition">
                    Recharger maintenant
                </a>
            </div>
        @endif

        {{-- Store Status Banner --}}
        <div class="rounded-2xl border p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 {{ $statusMeta['bg'] }}">
            <div class="flex items-start gap-3.5">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 {{ $statusMeta['icon_bg'] }}">
                    @if ($storeState === '1')
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    @elseif ($storeState === '2')
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                    @else
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    @endif
                </div>
                <div>
                    <h2 class="font-bold text-sm sm:text-base">{{ $statusMeta['title'] }}</h2>
                    <p class="text-xs sm:text-sm opacity-90 mt-0.5">{{ $statusMeta['description'] }}</p>
                    @if (!empty($statusMeta['estimate']))
                        <p class="text-xs font-medium mt-1">Délai estimé : {{ $statusMeta['estimate'] }}</p>
                    @endif
                    @if ($storeState === '2' && !empty($feedback))
                        <p class="text-xs mt-2 bg-white/70 rounded-lg px-3 py-2 border border-rose-200">
                            <strong>Motif :</strong> {{ is_array($feedback) ? ($feedback['message'] ?? $feedback['reason'] ?? json_encode($feedback)) : $feedback }}
                        </p>
                    @endif
                </div>
            </div>

            @if ($storeState !== '1')
                <a href="{{ route('seller.docs.edit') }}" class="inline-flex items-center justify-center rounded-xl bg-white border border-current/20 px-4 py-2 text-xs font-semibold hover:bg-white/80 shrink-0">
                    Mettre à jour mes documents
                </a>
            @endif
        </div>

        {{-- Alerts: Gallery empty / Rejected products --}}
        @if ($isSeller !== 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @if ($rejectedCount > 0)
                    <a href="{{ route('seller.products.index', ['r' => 1]) }}" class="rounded-2xl border border-rose-200 bg-rose-50 p-4 flex items-center justify-between gap-3 hover:bg-rose-100/70 transition">
                        <div>
                            <p class="text-sm font-semibold text-rose-800">{{ $rejectedCount }} produit(s) rejeté(s)</p>
                            <p class="text-xs text-rose-700 mt-0.5">Consultez les motifs et corrigez vos fiches.</p>
                        </div>
                        <span class="text-xs font-semibold text-rose-800 shrink-0">Voir →</span>
                    </a>
                @endif

                @if ($galleryEmpty)
                    <a href="{{ route('seller.shop.editor', ['tab' => 'images']) }}" class="rounded-2xl border border-orange-200 bg-orange-50 p-4 flex items-center justify-between gap-3 hover:bg-orange-100/70 transition">
                        <div>
                            <p class="text-sm font-semibold text-[#6e0a13]">Galerie de boutique vide</p>
                            <p class="text-xs text-slate-700 mt-0.5">Ajoutez des photos de couverture pour rassurer vos clients.</p>
                        </div>
                        <span class="text-xs font-semibold text-[#ed7e0f] shrink-0">Ajouter →</span>
                    </a>
                @endif
            </div>
        @endif

        {{-- Account not activated state --}}
        @if ($isSeller === 0)
            <div class="bg-white rounded-2xl border border-slate-200 p-8 sm:p-10 text-center max-w-2xl mx-auto">
                <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                </div>
                <h2 class="text-xl font-bold text-slate-900">Compte en attente d'activation</h2>
                <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                    Dès que votre boutique sera approuvée par l'équipe Akevas, vous pourrez publier vos produits et traiter vos commandes ici.
                </p>
                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('seller.docs.edit') }}" class="rounded-xl bg-[#ed7e0f] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#d97100]">
                        Vérifier mes documents
                    </a>
                    <a href="{{ route('seller.account') }}" class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        Voir mon profil
                    </a>
                </div>
            </div>
        @else
            {{-- KPI Cards --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
                    <p class="text-xs font-medium text-slate-500">Produits</p>
                    <p class="text-2xl font-bold text-slate-900 mt-1">{{ number_format($stats['products_count'], 0, ',', ' ') }}</p>
                    <a href="{{ route('seller.products.index') }}" class="text-xs text-[#ed7e0f] font-medium mt-2 inline-block hover:underline">Gérer le catalogue</a>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
                    <p class="text-xs font-medium text-slate-500">Commandes</p>
                    <p class="text-2xl font-bold text-slate-900 mt-1">{{ number_format($stats['orders_count'], 0, ',', ' ') }}</p>
                    <a href="{{ route('seller.orders.index') }}" class="text-xs text-[#ed7e0f] font-medium mt-2 inline-block hover:underline">Voir les commandes</a>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
                    <p class="text-xs font-medium text-slate-500">Chiffre d'affaires</p>
                    <p class="text-2xl font-bold text-slate-900 mt-1">{{ number_format($stats['revenue'], 0, ',', ' ') }} <span class="text-xs font-medium text-slate-500">XAF</span></p>
                    <span class="text-xs text-slate-400 mt-2 inline-block">Cumul boutique</span>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
                    <p class="text-xs font-medium text-slate-500">Solde Coins</p>
                    <p class="text-2xl font-bold text-[#ed7e0f] mt-1">{{ number_format($stats['coins'], 0, ',', ' ') }}</p>
                    <a href="{{ route('seller.recharge') }}" class="text-xs text-[#ed7e0f] font-medium mt-2 inline-block hover:underline">Recharger</a>
                </div>
            </div>

            {{-- Quick Actions --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
                <h2 class="text-sm font-bold text-slate-900 mb-4">Actions rapides</h2>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-sm">
                    <a href="{{ route('seller.products.create') }}" class="rounded-xl border border-slate-200 hover:border-[#ed7e0f] hover:bg-orange-50/40 p-3.5 transition">
                        <p class="font-semibold text-slate-900">Nouveau produit</p>
                        <p class="text-xs text-slate-500 mt-0.5">Ajouter au catalogue</p>
                    </a>
                    <a href="{{ route('seller.pro') }}" class="rounded-xl border border-slate-200 hover:border-[#ed7e0f] hover:bg-orange-50/40 p-3.5 transition">
                        <p class="font-semibold text-slate-900">Booster la boutique</p>
                        <p class="text-xs text-slate-500 mt-0.5">Gagner en visibilité</p>
                    </a>
                    <a href="{{ route('seller.shop.editor') }}" class="rounded-xl border border-slate-200 hover:border-[#ed7e0f] hover:bg-orange-50/40 p-3.5 transition">
                        <p class="font-semibold text-slate-900">Éditer la vitrine</p>
                        <p class="text-xs text-slate-500 mt-0.5">Infos, photos, catégories</p>
                    </a>
                    <a href="{{ route('seller.catalogue') }}" class="rounded-xl border border-slate-200 hover:border-[#ed7e0f] hover:bg-orange-50/40 p-3.5 transition">
                        <p class="font-semibold text-slate-900">Catalogue imprimable</p>
                        <p class="text-xs text-slate-500 mt-0.5">Partager en PDF</p>
                    </a>
                </div>
            </div>

            {{-- Recent orders & notifications --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                        <h2 class="text-sm font-bold text-slate-900">Dernières commandes</h2>
                        <a href="{{ route('seller.orders.index') }}" class="text-xs font-medium text-[#ed7e0f] hover:underline">Tout voir</a>
                    </div>
                    @if (empty($recentOrders))
                        <p class="p-6 text-sm text-slate-500">Aucune commande récente pour le moment.</p>
                    @else
                        <div class="divide-y divide-slate-100">
                            @foreach ($recentOrders as $order)
                                <a href="{{ route('seller.orders.show', $order['id']) }}" class="flex items-center justify-between gap-4 px-5 py-3.5 hover:bg-slate-50 transition">
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-slate-900 truncate">Commande #{{ $order['id'] }}</p>
                                        <p class="text-xs text-slate-500">{{ $order['customer_name'] ?: 'Client' }} · {{ $order['created_at'] }}</p>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <p class="text-sm font-bold text-slate-900">{{ number_format((float) $order['total'], 0, ',', ' ') }} XAF</p>
                                        <span class="inline-block text-[11px] font-medium px-2 py-0.5 rounded-full {{ $order['status_badge'] }}">
                                            {{ $order['status_label'] }}
                                        </span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                        <h2 class="text-sm font-bold text-slate-900">Notifications récentes</h2>
                        <a href="{{ route('seller.notifications') }}" class="text-xs font-medium text-[#ed7e0f] hover:underline">Tout voir</a>
                    </div>
                    @if (empty($notifications))
                        <p class="p-6 text-sm text-slate-500">Aucune notification récente.</p>
                    @else
                        <div class="divide-y divide-slate-100">
                            @foreach ($notifications as $notif)
                                <a href="{{ route('seller.notifications.show', $notif['id'] ?? '') }}" class="block px-5 py-3.5 hover:bg-slate-50 transition">
                                    <p class="text-sm font-medium text-slate-900 truncate">{{ $notif['title'] ?? $notif['data']['title'] ?? 'Notification' }}</p>
                                    <p class="text-xs text-slate-500 line-clamp-2 mt-0.5">{{ $notif['message'] ?? $notif['data']['message'] ?? '' }}</p>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>
@endsection
