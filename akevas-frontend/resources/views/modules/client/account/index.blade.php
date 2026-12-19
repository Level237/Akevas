@extends('modules.client.account.partials.shell')

@section('title', 'Mon compte | Akevas')

@section('account_content')
    @php
        $userName = trim((string) ($user['userName'] ?? $user['name'] ?? 'Client'));
        $totalOrders = (int) ($stats['total_orders'] ?? $ordersCount ?? 0);
        $totalAmount = (float) ($stats['total_amount'] ?? 0);
        $inProgress = (int) ($stats['orders_in_progress'] ?? 0);
        $cartCount = (int) ($stats['cart_count'] ?? 0);
    @endphp

    <div class="space-y-6">
        {{-- En-tête --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-xl font-bold text-slate-900 sm:text-2xl">Bonjour, {{ $userName }}</h1>
                <p class="mt-0.5 text-sm text-slate-500">Suivez vos commandes et gérez votre compte.</p>
            </div>
            <a
                href="{{ route('client.products.index') }}"
                wire:navigate
                class="inline-flex w-fit items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
            >
                Continuer mes achats
            </a>
        </div>

        @if(session('success'))
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- 4 KPIs --}}
        <div class="grid grid-cols-2 gap-3.5 sm:gap-4 lg:grid-cols-4">
            <div class="rounded-xl border border-slate-200/70 bg-white p-4 shadow-[0_1px_3px_rgba(15,23,42,0.03)] sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-slate-500">Commandes</span>
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-100 text-slate-600">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                        </svg>
                    </span>
                </div>
                <p class="mt-3 text-2xl font-bold text-slate-900">{{ $totalOrders }}</p>
            </div>

            <div class="rounded-xl border border-slate-200/70 bg-white p-4 shadow-[0_1px_3px_rgba(15,23,42,0.03)] sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-slate-500">Montant dépensé</span>
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-orange-50 text-[#ed7e0f]">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                        </svg>
                    </span>
                </div>
                <p class="mt-3 truncate text-lg font-bold text-slate-900 sm:text-xl">
                    {{ number_format($totalAmount, 0, ',', ' ') }} FCFA
                </p>
            </div>

            <div class="rounded-xl border border-slate-200/70 bg-white p-4 shadow-[0_1px_3px_rgba(15,23,42,0.03)] sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-slate-500">En livraison</span>
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </span>
                </div>
                <p class="mt-3 text-2xl font-bold text-slate-900">{{ $inProgress }}</p>
            </div>

            <div class="rounded-xl border border-slate-200/70 bg-white p-4 shadow-[0_1px_3px_rgba(15,23,42,0.03)] sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-slate-500">Panier</span>
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272" />
                        </svg>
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
                    <a href="{{ route('client.orders') }}" wire:navigate class="text-xs font-medium text-[#ed7e0f] hover:underline">
                        Voir tout
                    </a>
                </div>

                @if(empty($recentOrders))
                    <div class="rounded-lg border border-dashed border-slate-200 px-4 py-10 text-center">
                        <p class="text-sm text-slate-500">Vous n'avez pas encore passé de commande.</p>
                        <a
                            href="{{ route('client.products.index') }}"
                            wire:navigate
                            class="mt-4 inline-flex items-center rounded-lg bg-[#ed7e0f] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#d66a00]"
                        >
                            Découvrir les produits
                        </a>
                    </div>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach($recentOrders as $order)
                            <a
                                href="{{ route('client.orders.show', ['id' => $order['id']]) }}"
                                wire:navigate
                                class="flex items-center gap-3.5 py-3.5 transition hover:bg-slate-50/70 sm:px-2 sm:rounded-lg"
                            >
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-slate-100 text-slate-400">
                                    @if(!empty($order['thumbnail']))
                                        <img src="{{ $order['thumbnail'] }}" alt="Commande #{{ $order['id'] }}" class="h-full w-full object-cover" loading="lazy">
                                    @else
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                                        </svg>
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
                                    <span class="text-[11px] text-slate-400">Détails →</span>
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
                            <svg class="h-4 w-4 text-[#ed7e0f]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272" />
                            </svg>
                            Mon panier
                        </span>
                        <span class="text-xs text-slate-400">{{ $cartCount }}</span>
                    </a>

                    <a
                        href="{{ route('client.orders') }}"
                        wire:navigate
                        class="flex items-center justify-between rounded-lg bg-slate-50 px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-100"
                    >
                        <span class="flex items-center gap-3">
                            <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                            </svg>
                            Mes commandes
                        </span>
                        <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                    </a>

                    <a
                        href="{{ route('client.profile') }}"
                        wire:navigate
                        class="flex items-center justify-between rounded-lg bg-slate-50 px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-100"
                    >
                        <span class="flex items-center gap-3">
                            <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            Paramètres du profil
                        </span>
                        <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                    </a>

                    <a
                        href="{{ route('client.shops.index') }}"
                        wire:navigate
                        class="flex items-center justify-between rounded-lg bg-slate-50 px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-100"
                    >
                        <span class="flex items-center gap-3">
                            <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614" />
                            </svg>
                            Explorer les boutiques
                        </span>
                        <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                    </a>
                </div>
            </section>
        </div>
    </div>
@endsection
