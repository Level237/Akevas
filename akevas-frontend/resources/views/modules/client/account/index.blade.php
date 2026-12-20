@extends('modules.client.account.partials.shell')

@section('title', 'Mon compte | Akevas')

@section('account_content')
    @php
        $userName = trim((string) ($user['userName'] ?? $user['name'] ?? 'Client'));
        $userSubtitle = trim((string) ($user['email'] ?? $user['phone_number'] ?? ''));
        $totalOrders = (int) ($stats['total_orders'] ?? $ordersCount ?? 0);
        $totalAmount = (float) ($stats['total_amount'] ?? 0);
        $inProgress = (int) ($stats['orders_in_progress'] ?? 0);
        $cartCount = (int) ($stats['cart_count'] ?? 0);
    @endphp

    <div class="space-y-6">
        {{-- En-tête de bienvenue avec Avatar (fidèle à akevas-client/dashboard/user/layouts/header.tsx) --}}
        <div class="flex flex-col gap-4 rounded-xl border border-slate-200/70 bg-white p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)] sm:flex-row sm:items-center sm:justify-between sm:p-6">
            <div class="flex min-w-0 items-center gap-4">
                <x-user.avatar :user="$user" size="lg" />
                <div class="min-w-0">
                    <h1 class="truncate text-lg font-bold text-slate-900 sm:text-xl">Bonjour, {{ $userName }}</h1>
                    <p class="mt-0.5 truncate text-xs text-slate-500 sm:text-sm">
                        {{ $userSubtitle !== '' ? $userSubtitle : 'Bienvenue sur votre espace personnel' }}
                    </p>
                </div>
            </div>
            <a
                href="{{ route('client.products.index') }}"
                wire:navigate
                class="inline-flex w-fit items-center justify-center gap-2 rounded-lg bg-[#ed7e0f] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#d66a00] sm:text-sm"
            >
                <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
                <span>Continuer mes achats</span>
            </a>
        </div>

        @if(session('success'))
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                <i class="fa-solid fa-circle-check mr-2" aria-hidden="true"></i>{{ session('success') }}
            </div>
        @endif

        {{-- 4 KPIs --}}
        <div class="grid grid-cols-2 gap-3.5 sm:gap-4 lg:grid-cols-4">
            <div class="rounded-xl border border-slate-200/70 bg-white p-4 shadow-[0_1px_3px_rgba(15,23,42,0.03)] sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-slate-500">Commandes</span>
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 text-slate-600">
                        <i class="fa-solid fa-box text-sm" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-2xl font-bold text-slate-900">{{ $totalOrders }}</p>
            </div>

            <div class="rounded-xl border border-slate-200/70 bg-white p-4 shadow-[0_1px_3px_rgba(15,23,42,0.03)] sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-slate-500">Montant dépensé</span>
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-orange-50 text-[#ed7e0f]">
                        <i class="fa-solid fa-wallet text-sm" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 truncate text-lg font-bold text-slate-900 sm:text-xl">
                    {{ number_format($totalAmount, 0, ',', ' ') }} FCFA
                </p>
            </div>

            <div class="rounded-xl border border-slate-200/70 bg-white p-4 shadow-[0_1px_3px_rgba(15,23,42,0.03)] sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-slate-500">En livraison</span>
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                        <i class="fa-solid fa-truck-fast text-sm" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-2xl font-bold text-slate-900">{{ $inProgress }}</p>
            </div>

            <div class="rounded-xl border border-slate-200/70 bg-white p-4 shadow-[0_1px_3px_rgba(15,23,42,0.03)] sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-slate-500">Panier</span>
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                        <i class="fa-solid fa-cart-shopping text-sm" aria-hidden="true"></i>
                    </span>
                </div>
                <p class="mt-3 text-2xl font-bold text-slate-900">{{ $cartCount }}</p>
            </div>
        </div>

        {{-- Grille principale : Dernières commandes + Actions rapides --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <section class="rounded-xl border border-slate-200/70 bg-white p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)] sm:p-6 lg:col-span-2">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-base font-semibold text-slate-900">Dernières commandes</h2>
                    <a href="{{ route('client.orders') }}" wire:navigate class="inline-flex items-center gap-1 text-xs font-medium text-[#ed7e0f] hover:underline">
                        <span>Voir tout</span>
                        <i class="fa-solid fa-arrow-right text-[10px]" aria-hidden="true"></i>
                    </a>
                </div>

                @if(empty($recentOrders))
                    <div class="rounded-lg border border-dashed border-slate-200 px-4 py-10 text-center">
                        <div class="mx-auto mb-3 flex h-11 w-11 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                            <i class="fa-solid fa-box" aria-hidden="true"></i>
                        </div>
                        <p class="text-sm text-slate-500">Vous n'avez pas encore passé de commande.</p>
                        <a
                            href="{{ route('client.products.index') }}"
                            wire:navigate
                            class="mt-4 inline-flex items-center gap-2 rounded-lg bg-[#ed7e0f] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#d66a00]"
                        >
                            <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
                            <span>Découvrir les produits</span>
                        </a>
                    </div>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach($recentOrders as $order)
                            <a
                                href="{{ route('client.orders.show', ['id' => $order['id']]) }}"
                                wire:navigate
                                class="flex items-center gap-3.5 py-3.5 transition hover:bg-slate-50/70 sm:rounded-lg sm:px-2"
                            >
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-slate-100 text-slate-400">
                                    @if(!empty($order['thumbnail']))
                                        <img src="{{ $order['thumbnail'] }}" alt="Commande #{{ $order['id'] }}" class="h-full w-full object-cover" loading="lazy">
                                    @else
                                        <i class="fa-solid fa-box text-base" aria-hidden="true"></i>
                                    @endif
                                </div>

                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <p class="text-sm font-semibold text-slate-900">Commande #{{ $order['id'] }}</p>
                                        <span class="rounded-full px-2 py-0.5 text-[11px] font-medium {{ $order['status_badge'] }}">
                                            {{ $order['status_label'] }}
                                        </span>
                                    </div>
                                    <p class="mt-0.5 truncate text-xs text-slate-500">
                                        @if(!empty($order['created_at']))
                                            {{ $order['created_at'] }}
                                        @endif
                                        @if(!empty($order['delivery_location']))
                                            · {{ $order['delivery_location'] }}
                                        @endif
                                    </p>
                                </div>

                                <div class="shrink-0 text-right">
                                    <p class="whitespace-nowrap text-sm font-semibold text-slate-900">
                                        {{ number_format((float) $order['total'], 0, ',', ' ') }} FCFA
                                    </p>
                                    <span class="inline-flex items-center gap-1 text-[11px] text-slate-400">
                                        <span>Détails</span>
                                        <i class="fa-solid fa-arrow-right text-[9px]" aria-hidden="true"></i>
                                    </span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </section>

            {{-- Actions rapides --}}
            <section class="rounded-xl border border-slate-200/70 bg-white p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)] sm:p-6">
                <h2 class="mb-4 text-base font-semibold text-slate-900">Actions rapides</h2>
                <div class="space-y-2.5">
                    <a
                        href="{{ route('client.cart') }}"
                        wire:navigate
                        class="flex items-center justify-between rounded-lg bg-slate-50 px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-100"
                    >
                        <span class="flex items-center gap-3">
                            <i class="fa-solid fa-cart-shopping w-4 text-center text-[#ed7e0f]" aria-hidden="true"></i>
                            Mon panier
                        </span>
                        <span class="rounded-full bg-orange-100 px-2 py-0.5 text-xs font-semibold text-[#ed7e0f]">{{ $cartCount }}</span>
                    </a>

                    <a
                        href="{{ route('client.orders') }}"
                        wire:navigate
                        class="flex items-center justify-between rounded-lg bg-slate-50 px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-100"
                    >
                        <span class="flex items-center gap-3">
                            <i class="fa-solid fa-box w-4 text-center text-slate-500" aria-hidden="true"></i>
                            Mes commandes
                        </span>
                        <i class="fa-solid fa-chevron-right text-[11px] text-slate-400" aria-hidden="true"></i>
                    </a>

                    <a
                        href="{{ route('client.profile') }}"
                        wire:navigate
                        class="flex items-center justify-between rounded-lg bg-slate-50 px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-100"
                    >
                        <span class="flex items-center gap-3">
                            <i class="fa-solid fa-user-gear w-4 text-center text-slate-500" aria-hidden="true"></i>
                            Paramètres du profil
                        </span>
                        <i class="fa-solid fa-chevron-right text-[11px] text-slate-400" aria-hidden="true"></i>
                    </a>

                    <a
                        href="{{ route('client.shops.index') }}"
                        wire:navigate
                        class="flex items-center justify-between rounded-lg bg-slate-50 px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-100"
                    >
                        <span class="flex items-center gap-3">
                            <i class="fa-solid fa-store w-4 text-center text-slate-500" aria-hidden="true"></i>
                            Explorer les boutiques
                        </span>
                        <i class="fa-solid fa-chevron-right text-[11px] text-slate-400" aria-hidden="true"></i>
                    </a>
                </div>
            </section>
        </div>
    </div>
@endsection
