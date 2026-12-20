@extends('layouts.admin')

@section('title', 'Commande #'.($order['id'] ?? '').' — Administration Akevas')

@section('content')
    @php
        $status = (string) ($order['status'] ?? '0');
        $statusMeta = match ($status) {
            '1' => ['label' => 'En cours', 'cls' => 'bg-blue-100 text-blue-700'],
            '2' => ['label' => 'Livré', 'cls' => 'bg-green-100 text-green-700'],
            '3' => ['label' => 'Annulé', 'cls' => 'bg-red-100 text-red-700'],
            default => ['label' => 'En attente', 'cls' => 'bg-yellow-100 text-yellow-700'],
        };
        $isPay = (int) ($order['isPay'] ?? 0) === 1;
    @endphp

    <div class="mx-auto max-w-6xl space-y-6">
        <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-gray-700 hover:text-[#ed7e0f]">
            <x-admin.icon name="arrow-left" class="h-4 w-4" />
            Retour à la liste des commandes
        </a>

        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-2xl font-bold text-gray-900">Commande #{{ $order['id'] ?? '' }}</h1>
                @if ($hasVariations)
                    <span class="rounded-full bg-purple-100 px-2.5 py-0.5 text-xs font-medium text-purple-800">Produits variés</span>
                @endif
            </div>
            <div class="flex items-center gap-2">
                <span class="rounded-full px-3 py-1 text-xs font-medium {{ $statusMeta['cls'] }}">{{ $statusMeta['label'] }}</span>
                <span class="rounded-full px-3 py-1 text-xs font-medium {{ $isPay ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">{{ $isPay ? 'Payé' : 'En attente' }}</span>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div class="space-y-4 rounded-xl border border-gray-200/80 bg-white p-6 shadow-xs">
                <h2 class="flex items-center gap-2 text-lg font-semibold text-gray-900">
                    <x-admin.icon name="package" class="h-5 w-5 text-gray-400" />
                    Détails de la commande
                </h2>
                <div class="space-y-2.5 text-sm">
                    <div class="flex justify-between"><span class="text-gray-600">Date de commande</span><span class="font-medium">{{ !empty($order['created_at']) ? \Illuminate\Support\Carbon::parse($order['created_at'])->format('d/m/Y H:i') : 'N/A' }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-600">Total des articles</span><span class="font-medium">{{ number_format($itemsTotal, 0, ',', ' ') }} XAF</span></div>
                    <div class="flex justify-between"><span class="text-gray-600">Frais de livraison</span><span class="font-medium">{{ number_format($shippingFee, 0, ',', ' ') }} XAF</span></div>
                    <div class="flex justify-between"><span class="text-gray-600">TVA ({{ $taxRate * 100 }}%)</span><span class="font-medium">{{ number_format($taxAmount, 0, ',', ' ') }} XAF</span></div>
                    <div class="flex justify-between border-t border-gray-100 pt-2.5"><span class="font-semibold text-gray-900">Total (TTC)</span><span class="text-lg font-bold text-gray-900">{{ number_format($totalWithTax, 0, ',', ' ') }} XAF</span></div>
                    <div class="flex justify-between"><span class="text-gray-600">Méthode de paiement</span><span class="font-medium">{{ (string) ($order['payment_method'] ?? '0') === '0' ? 'Mobile Money' : 'Carte de crédit' }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-600">Nombre d'articles</span><span class="font-medium">{{ $totalItems }} article(s)</span></div>
                </div>
            </div>

            <div class="space-y-4 rounded-xl border border-gray-200/80 bg-white p-6 shadow-xs">
                <h2 class="flex items-center gap-2 text-lg font-semibold text-gray-900">
                    <x-admin.icon name="map-pin" class="h-5 w-5 text-gray-400" />
                    Adresse de livraison
                </h2>
                <div class="space-y-2 text-sm">
                    <p class="font-medium text-gray-900">{{ $order['userName'] ?? 'Client' }}</p>
                    <p class="flex items-center gap-2 text-gray-600"><x-admin.icon name="phone" class="h-3.5 w-3.5 text-gray-400" /> {{ $order['userPhone'] ?? $order['phone_number'] ?? '' }}</p>
                    <p class="text-gray-600">{{ $order['email'] ?? '' }}</p>
                    <div class="border-t border-gray-100 pt-3 text-gray-600">{{ $deliveryLocation }}</div>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-gray-200/80 bg-white p-6 shadow-xs">
            <h2 class="mb-5 text-lg font-semibold text-gray-900">Articles commandés</h2>
            <div class="space-y-3">
                @forelse ($items as $item)
                    <div class="flex flex-col gap-4 rounded-lg bg-gray-50 p-4 sm:flex-row sm:items-center">
                        <div class="h-20 w-20 shrink-0 overflow-hidden rounded-lg bg-gray-200">
                            @if ($item['image'] !== '')
                                <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="h-full w-full object-cover">
                            @endif
                        </div>
                        <div class="min-w-0 flex-1 space-y-1">
                            <h3 class="font-medium text-gray-900">{{ $item['name'] }}</h3>
                            <div class="flex flex-wrap items-center gap-2 text-xs text-gray-600">
                                <span>Quantité : {{ $item['quantity'] }}</span>
                                @if ($item['color'])<span class="rounded border border-gray-200 bg-white px-2 py-0.5">{{ $item['color'] }}</span>@endif
                                @if ($item['size'])<span class="rounded border border-gray-200 bg-white px-2 py-0.5">Taille : {{ $item['size'] }}</span>@endif
                            </div>
                            <p class="text-xs text-gray-500">Prix unitaire : {{ number_format($item['price'], 0, ',', ' ') }} XAF</p>
                            @if (!empty($item['shop']['shop_id']))
                                <a href="{{ route('admin.shops.show', $item['shop']['shop_id']) }}" class="inline-flex items-center gap-1 text-xs font-medium text-blue-600 hover:underline">
                                    {{ $item['shop']['shop_name'] ?? 'Voir la boutique' }}
                                    <x-admin.icon name="arrow-right" class="h-3 w-3" />
                                </a>
                            @endif
                        </div>
                        <div class="font-semibold text-gray-900 sm:text-right">{{ number_format($item['total'], 0, ',', ' ') }} XAF</div>
                    </div>
                @empty
                    <p class="py-6 text-center text-sm text-gray-500">Aucun article trouvé pour cette commande.</p>
                @endforelse
            </div>

            <div class="mt-6 space-y-2 border-t border-gray-100 pt-4 text-sm">
                <div class="flex justify-between text-gray-600"><span>Sous-total ({{ $totalItems }} article(s))</span><span class="font-medium">{{ number_format($itemsTotal, 0, ',', ' ') }} XAF</span></div>
                <div class="flex justify-between text-gray-600"><span>Frais de livraison</span><span class="font-medium">{{ number_format($shippingFee, 0, ',', ' ') }} XAF</span></div>
                <div class="flex justify-between text-gray-600"><span>TVA ({{ $taxRate * 100 }}%)</span><span class="font-medium">{{ number_format($taxAmount, 0, ',', ' ') }} XAF</span></div>
                <div class="flex justify-between border-t border-gray-100 pt-2.5 text-base font-bold text-gray-900"><span>Total</span><span>{{ number_format($totalWithTax, 0, ',', ' ') }} XAF</span></div>
            </div>
        </div>
    </div>
@endsection
