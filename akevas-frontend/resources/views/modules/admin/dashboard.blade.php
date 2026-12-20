@extends('layouts.admin')

@section('title', 'Akevas Dashboard — Administration')

@section('content')
    <div class="space-y-6">
        <h1 class="text-2xl font-bold text-gray-900">Akevas Dashboard</h1>

        {{-- 3 KPIs principaux (UserStats) --}}
        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @foreach ([
                ['title' => 'Total Revenue', 'value' => number_format((float) ($activeStats['revenues'] ?? 0), 0, ',', ' ').' XAF', 'change' => 12, 'icon' => 'dollar'],
                ['title' => 'Active Orders', 'value' => $activeStats['activeOrders'] ?? 0, 'change' => 8, 'icon' => 'cart'],
                ['title' => 'Total Products', 'value' => $activeStats['totalProducts'] ?? 0, 'change' => 3, 'icon' => 'package'],
            ] as $stat)
                <div class="rounded-xl border border-gray-200/80 bg-white p-6 shadow-xs transition hover:shadow-md">
                    <div class="flex items-center justify-between pb-2">
                        <span class="text-sm font-medium text-gray-600">{{ $stat['title'] }}</span>
                        <x-admin.icon :name="$stat['icon']" class="h-4 w-4 text-gray-400" />
                    </div>
                    <div class="text-2xl font-bold text-gray-900">{{ $stat['value'] }}</div>
                    <p class="mt-1 text-xs text-gray-500">
                        {{ $stat['change'] > 0 ? '+' : '' }}{{ $stat['change'] }}% from last month
                    </p>
                </div>
            @endforeach
        </div>

        {{-- Grille Livreurs Récents & Boutiques Récentes (RecentGridUser) --}}
        <div class="grid gap-4 md:grid-cols-2">
            {{-- Livreurs Récents --}}
            <div class="rounded-xl border border-gray-200/80 bg-white shadow-xs">
                <div class="flex items-center justify-between border-b border-gray-100 p-5">
                    <h2 class="text-base font-semibold text-gray-900">Livreurs Récents</h2>
                    <a href="{{ route('admin.deliveries.index') }}" class="rounded-lg border border-[#ed7e0f]/90 bg-transparent px-3 py-1.5 text-xs font-medium text-[#ed7e0f] transition hover:bg-[#ed7e0f]/10">
                        Voir plus
                    </a>
                </div>
                <div class="p-4">
                    @if (empty($recentDeliveries))
                        <div class="py-6 text-center text-sm text-gray-500">Aucun livreur ajouté</div>
                    @else
                        <div class="divide-y divide-gray-100">
                            @foreach ($recentDeliveries as $user)
                                <a href="{{ route('admin.deliveries.show', $user['id'] ?? '') }}" class="flex items-center space-x-3 rounded-lg p-3 transition hover:bg-gray-50">
                                    <x-user.avatar :user="['userName' => $user['firstName'] ?? 'L', 'profile' => $user['vehicle']['vehicle_image'] ?? null]" size="sm" bg="bg-gray-100 text-gray-600" />
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-medium text-gray-900">{{ $user['firstName'] ?? 'Livreur' }} {{ $user['lastName'] ?? '' }}</p>
                                        <p class="truncate text-xs text-gray-500">{{ $user['email'] ?? '' }}</p>
                                    </div>
                                    <span class="shrink-0 text-xs text-gray-400">
                                        {{ !empty($user['created_at']) ? \Illuminate\Support\Carbon::parse($user['created_at'])->format('d/m/Y') : '' }}
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- Boutiques Récentes --}}
            <div class="rounded-xl border border-gray-200/80 bg-white shadow-xs">
                <div class="flex items-center justify-between border-b border-gray-100 p-5">
                    <h2 class="text-base font-semibold text-gray-900">Boutiques Récentes</h2>
                    <a href="{{ route('admin.shops.index') }}" class="rounded-lg border border-[#ed7e0f]/90 bg-transparent px-3 py-1.5 text-xs font-medium text-[#ed7e0f] transition hover:bg-[#ed7e0f]/10">
                        Voir plus
                    </a>
                </div>
                <div class="p-4">
                    @if (empty($recentSellers))
                        <div class="py-6 text-center text-sm text-gray-500">Aucune boutique ajoutée</div>
                    @else
                        <div class="divide-y divide-gray-100">
                            @foreach ($recentSellers as $user)
                                @php
                                    $uShop = is_array($user['shop'] ?? null) ? $user['shop'] : [];
                                    $uShopId = (string) ($uShop['shop_id'] ?? $uShop['id'] ?? '');
                                    $uName = $uShop['shop_name'] ?? $user['firstName'] ?? 'Boutique';
                                @endphp
                                @if ($uShopId !== '')
                                    <a href="{{ route('admin.shops.show', $uShopId) }}" class="flex items-center space-x-3 rounded-lg p-3 transition hover:bg-gray-50">
                                        <x-user.avatar :user="['userName' => $uName, 'profile' => $uShop['shop_profile'] ?? null]" size="sm" bg="bg-orange-50 text-[#ed7e0f]" />
                                        <div class="min-w-0 flex-1">
                                            <p class="truncate text-sm font-medium text-gray-900">{{ $uName }}</p>
                                            <p class="truncate text-xs text-gray-500">{{ $user['email'] ?? '' }}</p>
                                        </div>
                                        <span class="shrink-0 text-xs text-gray-400">
                                            {{ !empty($user['created_at']) ? \Illuminate\Support\Carbon::parse($user['created_at'])->format('d/m/Y') : '' }}
                                        </span>
                                    </a>
                                @else
                                    <div class="flex items-center space-x-3 rounded-lg p-3 opacity-80">
                                        <x-user.avatar :user="['userName' => $uName, 'profile' => $uShop['shop_profile'] ?? null]" size="sm" bg="bg-orange-50 text-[#ed7e0f]" />
                                        <div class="min-w-0 flex-1">
                                            <p class="truncate text-sm font-medium text-gray-900">{{ $uName }}</p>
                                            <p class="truncate text-xs text-gray-500">{{ $user['email'] ?? '' }}</p>
                                        </div>
                                        <span class="shrink-0 text-xs text-gray-400">
                                            {{ !empty($user['created_at']) ? \Illuminate\Support\Carbon::parse($user['created_at'])->format('d/m/Y') : '' }}
                                        </span>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Dernières commandes (RecentOrdersAdmin) --}}
        <div class="rounded-xl border border-gray-200/80 bg-white p-6 shadow-xs">
            <div class="mb-6 flex items-center justify-between gap-3">
                <h2 class="text-xl font-semibold text-gray-900">Dernières commandes</h2>
                <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-[#ed7e0f] px-3.5 py-2 text-xs font-medium text-white transition hover:bg-[#ed7e0f]/90">
                    <span>Voir plus</span>
                    <x-admin.icon name="arrow-right" class="h-3.5 w-3.5" />
                </a>
            </div>

            <div class="space-y-4">
                @php
                    $validOrders = array_values(array_filter($recentOrders));
                @endphp
                @forelse ($validOrders as $order)
                    @php
                        $statusBadge = match ($order['status']) {
                            '1' => ['label' => 'En cours de livraison', 'class' => 'bg-blue-100 text-blue-800'],
                            '2' => ['label' => 'Livré', 'class' => 'bg-green-100 text-green-800'],
                            '3' => ['label' => 'Annulé', 'class' => 'bg-red-100 text-red-800'],
                            default => ['label' => 'En attente', 'class' => 'bg-yellow-100 text-yellow-800'],
                        };
                    @endphp
                    <div class="flex flex-col items-start gap-4 rounded-lg bg-gray-50 p-4 md:flex-row md:items-center">
                        <div class="h-16 w-16 shrink-0 overflow-hidden rounded-lg bg-gray-200">
                            @if ($order['image'] !== '')
                                <img src="{{ $order['image'] }}" alt="" class="h-full w-full object-cover">
                            @else
                                <div class="flex h-full w-full items-center justify-center text-gray-400">
                                    <x-admin.icon name="package" class="h-6 w-6" />
                                </div>
                            @endif
                        </div>

                        <div class="min-w-0 flex-1 space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-medium text-gray-900">Commande #{{ $order['order_id'] }}</h3>
                                <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $statusBadge['class'] }}">{{ $statusBadge['label'] }}</span>
                                @if ($order['has_variations'])
                                    <span class="rounded-full bg-purple-100 px-2 py-0.5 text-xs font-medium text-purple-800">Produits variés</span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-500">
                                {{ $order['total_items'] }} article(s) • {{ number_format($order['price'], 0, ',', ' ') }} XAF
                            </p>
                            <div class="space-y-0.5 text-xs text-gray-600">
                                @foreach (array_slice($order['items'], 0, 2) as $item)
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="max-w-[260px] truncate">• {{ $item['name'] }}</span>
                                        @if ($item['color'])
                                            <span class="text-purple-600">({{ $item['color'] }})</span>
                                        @endif
                                        @if ($item['size'])
                                            <span class="text-blue-600">Taille: {{ $item['size'] }}</span>
                                        @endif
                                        <span>x{{ $item['quantity'] }}</span>
                                        <span class="text-gray-500">({{ number_format($item['price'], 0, ',', ' ') }} XAF)</span>
                                    </div>
                                @endforeach
                                @if (count($order['items']) > 2)
                                    <span class="text-gray-500">+{{ count($order['items']) - 2 }} autre(s) produit(s)</span>
                                @endif
                            </div>
                        </div>

                        <a href="{{ route('admin.orders.show', $order['order_id']) }}" class="shrink-0 rounded-lg border border-gray-200 bg-white px-3.5 py-2 text-xs font-medium text-gray-700 transition hover:bg-gray-50">
                            Voir détails
                        </a>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center py-10 text-center">
                        <x-admin.icon name="package" class="mb-3 h-10 w-10 text-gray-300" />
                        <p class="text-base font-semibold text-gray-700">Aucune commande récente</p>
                        <p class="mt-1 text-xs text-gray-500">Les nouvelles commandes apparaîtront ici.</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Produits récents (RecentProducts) --}}
        <div class="rounded-xl border border-gray-200/80 bg-white shadow-xs">
            <div class="flex items-center justify-between border-b border-gray-100 p-5">
                <h2 class="text-xl font-bold text-gray-900">Produits récents</h2>
                <a href="{{ route('admin.products.index') }}" class="rounded-lg border border-[#ed7e0f]/90 bg-transparent px-3.5 py-1.5 text-xs font-medium text-[#ed7e0f] transition hover:bg-[#ed7e0f]/10">
                    Voir plus
                </a>
            </div>
            <div class="p-5">
                @if (empty($recentProducts))
                    <p class="py-6 text-center text-sm text-gray-500">Aucun produit récent</p>
                @else
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($recentProducts as $product)
                            @php
                                $vars = is_array($product['variations'] ?? null) ? $product['variations'] : [];
                                $isVar = count($vars) > 0;
                                $stackImages = [];
                                if ($isVar && !empty($vars[0]['images']) && is_array($vars[0]['images'])) {
                                    $stackImages = array_slice($vars[0]['images'], 0, 3);
                                }
                            @endphp
                            <a href="{{ route('admin.products.show', $product['product_url'] ?? $product['id'] ?? '') }}" class="flex items-center space-x-4 rounded-lg p-2 transition hover:bg-gray-100">
                                <div class="relative h-14 w-16 shrink-0">
                                    @if (count($stackImages) > 0)
                                        @foreach ($stackImages as $idx => $img)
                                            @php $imgUrl = is_array($img) ? ($img['path'] ?? $img['url'] ?? '') : $img; @endphp
                                            <img
                                                src="{{ $imgUrl }}"
                                                alt="{{ $product['product_name'] ?? '' }}"
                                                class="absolute h-9 w-9 rounded-lg border-2 border-white bg-white object-cover shadow-xs"
                                                style="left: {{ $idx * 12 }}px; top: {{ $idx * 4 }}px; z-index: {{ 10 - $idx }};"
                                            >
                                        @endforeach
                                    @else
                                        <img
                                            src="{{ $product['product_profile'] ?? asset('images/favicon.png') }}"
                                            alt="{{ $product['product_name'] ?? '' }}"
                                            class="h-12 w-12 rounded-lg object-cover"
                                        >
                                    @endif
                                </div>
                                <div class="min-w-0 flex-1 space-y-0.5">
                                    <p class="truncate text-xs font-medium text-gray-900">{{ $product['product_name'] ?? 'Produit' }}</p>
                                    <p class="text-sm text-gray-500">
                                        {{ $isVar ? 'prix variable' : number_format((float) ($product['product_price'] ?? 0), 0, ',', ' ').' XAF' }}
                                    </p>
                                    <p class="text-xs text-gray-400">
                                        Ajouté le {{ !empty($product['created_at']) ? \Illuminate\Support\Carbon::parse($product['created_at'])->format('d/m/Y') : 'N/A' }}
                                    </p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Seller Statistics & Deliverer Statistics --}}
        <div class="space-y-6">
            <div>
                <h2 class="mb-4 text-xl font-semibold text-gray-900">Seller Statistics</h2>
                <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ([
                        ['title' => 'Total Sellers', 'value' => $sellerStats['totalSellers'] ?? 0, 'change' => 12, 'icon' => 'users'],
                        ['title' => 'New Sellers', 'value' => $sellerStats['activeSellers'] ?? 0, 'change' => 8, 'icon' => 'trending-up'],
                        ['title' => 'Active Products', 'value' => $sellerStats['activeProducts'] ?? 0, 'change' => -3, 'icon' => 'package'],
                    ] as $stat)
                        <div class="rounded-xl border border-gray-200/80 bg-white p-6 shadow-xs">
                            <div class="flex items-center justify-between pb-2">
                                <span class="text-sm font-medium text-gray-600">{{ $stat['title'] }}</span>
                                <x-admin.icon :name="$stat['icon']" class="h-4 w-4 text-gray-400" />
                            </div>
                            <div class="text-2xl font-bold text-gray-900">{{ $stat['value'] }}</div>
                            <p class="mt-1 text-xs text-gray-500">{{ $stat['change'] > 0 ? '+' : '' }}{{ $stat['change'] }}% from last month</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div>
                <h2 class="mb-4 text-xl font-semibold text-gray-900">Deliverer Statistics</h2>
                <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ([
                        ['title' => 'Total Deliverers', 'value' => $deliveryStats['totalDeliveries'] ?? 0, 'change' => 5, 'icon' => 'users'],
                        ['title' => 'New Deliverers', 'value' => $deliveryStats['activeDeliveries'] ?? 0, 'change' => 15, 'icon' => 'trending-up'],
                        ['title' => 'Completed Deliveries', 'value' => $deliveryStats['activeOrders'] ?? 0, 'change' => 7, 'icon' => 'package'],
                    ] as $stat)
                        <div class="rounded-xl border border-gray-200/80 bg-white p-6 shadow-xs">
                            <div class="flex items-center justify-between pb-2">
                                <span class="text-sm font-medium text-gray-600">{{ $stat['title'] }}</span>
                                <x-admin.icon :name="$stat['icon']" class="h-4 w-4 text-gray-400" />
                            </div>
                            <div class="text-2xl font-bold text-gray-900">{{ $stat['value'] }}</div>
                            <p class="mt-1 text-xs text-gray-500">{{ $stat['change'] > 0 ? '+' : '' }}{{ $stat['change'] }}% from last month</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
