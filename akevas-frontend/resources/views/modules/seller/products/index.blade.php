@extends('layouts.seller')

@section('title', $isTrash ? 'Corbeille — Espace Vendeur' : ($isRejected ? 'Produits rejetés — Espace Vendeur' : 'Mes produits — Espace Vendeur'))
@section('page_title', $isTrash ? 'Corbeille des produits' : ($isRejected ? 'Produits rejetés' : 'Mes produits'))

@section('content')
    @if ($isSeller === 0)
        <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center max-w-xl mx-auto">
            <h2 class="text-lg font-bold text-slate-900">Boutique en attente d'activation</h2>
            <p class="text-sm text-slate-600 mt-2">Vous pourrez gérer votre catalogue dès la validation de votre compte vendeur.</p>
            <a href="{{ route('seller.dashboard') }}" class="mt-5 inline-flex rounded-xl bg-[#ed7e0f] px-5 py-2.5 text-sm font-semibold text-white">Retour au tableau de bord</a>
        </div>
    @else
        <div class="space-y-5">
            @if ($rejectedCount > 0 && !$isTrash && !$isRejected)
                <a href="{{ route('seller.products.index', ['r' => 1]) }}" class="block rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 hover:bg-rose-100/70 transition">
                    <strong>{{ $rejectedCount }} produit(s)</strong> ont été rejetés. Cliquez ici pour consulter et corriger.
                </a>
            @endif

            {{-- Tabs --}}
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="inline-flex rounded-xl bg-white border border-slate-200 p-1 text-sm">
                    <a href="{{ route('seller.products.index') }}" class="px-4 py-1.5 rounded-lg font-medium transition {{ !$isTrash && !$isRejected ? 'bg-[#ed7e0f] text-white' : 'text-slate-600 hover:bg-slate-50' }}">
                        Actifs
                    </a>
                    <a href="{{ route('seller.products.index', ['r' => 1]) }}" class="px-4 py-1.5 rounded-lg font-medium transition {{ $isRejected ? 'bg-rose-600 text-white' : 'text-slate-600 hover:bg-slate-50' }}">
                        Rejetés @if ($rejectedCount > 0) ({{ $rejectedCount }}) @endif
                    </a>
                    <a href="{{ route('seller.products.index', ['s' => 1]) }}" class="px-4 py-1.5 rounded-lg font-medium transition {{ $isTrash ? 'bg-slate-800 text-white' : 'text-slate-600 hover:bg-slate-50' }}">
                        Corbeille
                    </a>
                </div>

                <a href="{{ route('seller.products.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-[#ed7e0f] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#d97100] transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Nouveau produit
                </a>
            </div>

            {{-- Filters bar --}}
            <form method="GET" action="{{ route('seller.products.index') }}" class="bg-white rounded-2xl border border-slate-200 p-4 flex flex-col sm:flex-row gap-3">
                @if ($isTrash)<input type="hidden" name="s" value="1">@endif
                @if ($isRejected)<input type="hidden" name="r" value="1">@endif

                <input type="text" name="q" value="{{ $search }}" placeholder="Rechercher un produit..." class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-[#ed7e0f] outline-none">

                @if (!$isTrash && !$isRejected)
                    <select name="status" class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white focus:border-[#ed7e0f] outline-none">
                        <option value="all" @selected($statusFilter === 'all')>Tous les statuts</option>
                        <option value="active" @selected($statusFilter === 'active')>Actif</option>
                        <option value="draft" @selected($statusFilter === 'draft')>Brouillon</option>
                        <option value="out_of_stock" @selected($statusFilter === 'out_of_stock')>Rupture de stock</option>
                    </select>
                @endif

                <button type="submit" class="rounded-xl bg-slate-900 px-5 py-2 text-sm font-medium text-white hover:bg-slate-800 cursor-pointer">
                    Filtrer
                </button>
            </form>

            {{-- Products list --}}
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
                @if (empty($products))
                    <div class="p-10 text-center text-sm text-slate-500">
                        <p class="font-medium text-slate-700 mb-1">
                            @if ($isTrash) La corbeille est vide.
                            @elseif ($isRejected) Aucun produit rejeté.
                            @else Aucun produit trouvé.
                            @endif
                        </p>
                        @if (!$isTrash && !$isRejected)
                            <a href="{{ route('seller.products.create') }}" class="mt-3 inline-flex rounded-xl bg-[#ed7e0f] px-4 py-2 text-xs font-semibold text-white">Ajouter mon premier produit</a>
                        @endif
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                                <tr>
                                    <th class="px-5 py-3.5">Produit</th>
                                    <th class="px-5 py-3.5">Prix</th>
                                    <th class="px-5 py-3.5">Stock</th>
                                    <th class="px-5 py-3.5">Statut</th>
                                    <th class="px-5 py-3.5 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($products as $product)
                                    @php
                                        $pid = $product['id'] ?? '';
                                        $purl = $product['product_url'] ?? $pid;
                                        $qty = (int) ($product['product_quantity'] ?? 0);
                                        $price = (float) ($product['product_price'] ?? 0);
                                        $img = $product['product_profile'] ?? asset('images/favicon.png');
                                    @endphp
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="px-5 py-3.5">
                                            <div class="flex items-center gap-3 min-w-[200px]">
                                                <img src="{{ $img }}" alt="{{ $product['product_name'] ?? '' }}" class="w-11 h-11 rounded-lg object-cover border border-slate-200 shrink-0">
                                                <div class="min-w-0">
                                                    <p class="font-semibold text-slate-900 truncate max-w-[260px]">{{ $product['product_name'] ?? 'Produit' }}</p>
                                                    @if ($isRejected && !empty($product['feedback']))
                                                        <p class="text-xs text-rose-600 truncate max-w-[260px]">{{ is_array($product['feedback']) ? ($product['feedback']['message'] ?? '') : $product['feedback'] }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-5 py-3.5 font-medium text-slate-900 whitespace-nowrap">
                                            {{ number_format($price, 0, ',', ' ') }} XAF
                                        </td>
                                        <td class="px-5 py-3.5 whitespace-nowrap">
                                            <span class="{{ $qty <= 0 ? 'text-rose-600 font-semibold' : 'text-slate-700' }}">{{ $qty }}</span>
                                        </td>
                                        <td class="px-5 py-3.5 whitespace-nowrap">
                                            @if ($isTrash)
                                                <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-slate-200 text-slate-700">Corbeille</span>
                                            @elseif ($isRejected)
                                                <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-rose-100 text-rose-700">Rejeté</span>
                                            @elseif ($qty <= 0)
                                                <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">Rupture</span>
                                            @else
                                                <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700">Actif</span>
                                            @endif
                                        </td>
                                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                            <div class="inline-flex items-center gap-2">
                                                @if ($isTrash)
                                                    <form method="POST" action="{{ route('seller.products.restore', $pid) }}">
                                                        @csrf
                                                        <button type="submit" class="rounded-lg bg-emerald-50 border border-emerald-200 px-3 py-1.5 text-xs font-semibold text-emerald-700 hover:bg-emerald-100 cursor-pointer">
                                                            Restaurer
                                                        </button>
                                                    </form>
                                                @else
                                                    <a href="{{ route('seller.products.boost', $purl) }}" class="rounded-lg bg-orange-50 border border-orange-200 px-2.5 py-1.5 text-xs font-semibold text-[#ed7e0f] hover:bg-orange-100">
                                                        Booster
                                                    </a>
                                                    <a href="{{ route('seller.products.edit', $purl) }}" class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100">
                                                        Modifier
                                                    </a>
                                                    <form method="POST" action="{{ route('seller.products.trash', $pid) }}" onsubmit="return confirm('Déplacer ce produit dans la corbeille ?')">
                                                        @csrf
                                                        <button type="submit" class="rounded-lg border border-rose-200 px-2.5 py-1.5 text-xs font-medium text-rose-600 hover:bg-rose-50 cursor-pointer">
                                                            Supprimer
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    @endif
@endsection
