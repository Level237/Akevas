@extends('layouts.client')

@section('title', 'Mon Compte | Akevas')

@section('content')
    <div class="mx-auto max-w-[1440px] px-4 py-8 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-3.5 text-sm font-medium text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
            {{-- Menu latéral client --}}
            <aside class="lg:col-span-3">
                <div class="rounded-3xl border border-slate-200/80 bg-white p-5 shadow-sm">
                    <div class="border-b border-slate-100 pb-4">
                        <p class="text-xs font-medium text-slate-400">Espace Client</p>
                        <p class="mt-0.5 truncate text-base font-bold text-slate-900">{{ $user['userName'] ?? $user['name'] ?? 'Client Akevas' }}</p>
                        <p class="truncate text-xs text-slate-500">{{ $user['phone_number'] ?? '' }}</p>
                    </div>
                    <nav class="mt-4 space-y-1 text-sm font-medium">
                        <a href="{{ route('client.account') }}" class="block rounded-xl bg-orange-50 px-3.5 py-2.5 text-[#ed7e0f]">Tableau de bord</a>
                        <a href="{{ route('client.orders') }}" class="block rounded-xl px-3.5 py-2.5 text-slate-700 hover:bg-slate-50">Mes commandes ({{ $ordersCount }})</a>
                        <a href="{{ route('client.profile') }}" class="block rounded-xl px-3.5 py-2.5 text-slate-700 hover:bg-slate-50">Mon profil</a>
                        <form method="POST" action="{{ route('client.logout') }}" class="pt-2">
                            @csrf
                            <button type="submit" class="w-full rounded-xl px-3.5 py-2.5 text-left text-red-600 hover:bg-red-50">Déconnexion</button>
                        </form>
                    </nav>
                </div>
            </aside>

            {{-- Contenu principal --}}
            <div class="space-y-6 lg:col-span-9">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Commandes passées</p>
                        <p class="mt-2 text-3xl font-bold text-slate-900">{{ $ordersCount }}</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Email associé</p>
                        <p class="mt-2 truncate text-lg font-semibold text-slate-900">{{ $user['email'] ?? 'Non renseigné' }}</p>
                    </div>
                </div>

                <section class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm">
                    <div class="mb-4 flex items-center justify-between">
                        <h2 class="text-lg font-bold text-slate-900">Commandes récentes</h2>
                        <a href="{{ route('client.orders') }}" class="text-xs font-semibold text-[#ed7e0f] hover:underline">Voir tout →</a>
                    </div>

                    @if(empty($recentOrders))
                        <p class="py-6 text-center text-sm text-slate-500">Vous n'avez encore passé aucune commande.</p>
                    @else
                        <div class="divide-y divide-slate-100">
                            @foreach($recentOrders as $order)
                                <div class="flex flex-wrap items-center justify-between gap-3 py-3.5 text-sm">
                                    <div>
                                        <p class="font-bold text-slate-900">Commande #{{ $order['id'] ?? $order['order_id'] ?? '' }}</p>
                                        <p class="text-xs text-slate-500">{{ $order['created_at'] ?? '' }}</p>
                                    </div>
                                    <div class="flex items-center gap-4">
                                        <span class="font-bold text-[#ed7e0f]">{{ number_format((float) ($order['total'] ?? $order['price'] ?? 0), 0, ',', ' ') }} FCFA</span>
                                        <a href="{{ route('client.orders.show', ['id' => $order['id'] ?? $order['order_id'] ?? '']) }}" class="rounded-lg border border-slate-200 px-3 py-1 text-xs font-semibold text-slate-700 hover:border-[#ed7e0f] hover:text-[#ed7e0f]">
                                            Détails
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </section>
            </div>
        </div>
    </div>
@endsection
