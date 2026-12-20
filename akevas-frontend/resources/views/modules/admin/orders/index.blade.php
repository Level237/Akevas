@extends('layouts.admin')

@section('title', 'Commandes — Administration Akevas')

@section('content')
    <div class="space-y-6">
        <h1 class="text-2xl font-bold text-gray-900">Commandes</h1>

        <div class="overflow-hidden rounded-xl bg-white shadow-md">
            @if (empty($orders))
                <div class="py-12 text-center">
                    <x-admin.icon name="package" class="mx-auto mb-3 h-12 w-12 text-gray-300" />
                    <p class="text-sm text-gray-500">Aucune commande trouvée</p>
                </div>
            @else
                {{-- Desktop Table --}}
                <div class="hidden overflow-x-auto lg:block">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-gray-100 bg-gray-50/70 text-xs uppercase text-gray-500">
                            <tr>
                                <th class="px-5 py-3.5">Client</th>
                                <th class="px-5 py-3.5">Date</th>
                                <th class="px-5 py-3.5">Produits</th>
                                <th class="px-5 py-3.5">Prix total</th>
                                <th class="px-5 py-3.5">Status</th>
                                <th class="px-5 py-3.5">Paiement</th>
                                <th class="px-5 py-3.5">Lieu de livraison</th>
                                <th class="px-5 py-3.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($orders as $order)
                                @php
                                    $statusMeta = match ($order['status']) {
                                        '1' => ['label' => 'En cours', 'cls' => 'bg-blue-100 text-blue-700'],
                                        '2' => ['label' => 'Livré', 'cls' => 'bg-green-100 text-green-700'],
                                        '3' => ['label' => 'Annulé', 'cls' => 'bg-red-100 text-red-700'],
                                        default => ['label' => 'En attente', 'cls' => 'bg-yellow-100 text-yellow-700'],
                                    };
                                @endphp
                                <tr class="hover:bg-gray-50/60">
                                    <td class="px-5 py-3.5">
                                        <div class="flex items-center gap-3">
                                            <x-user.avatar :user="['userName' => $order['user_name']]" size="sm" bg="bg-blue-100 text-blue-700" />
                                            <div>
                                                <div class="font-medium text-gray-900">{{ $order['user_name'] }}</div>
                                                <div class="flex items-center gap-1 text-xs text-gray-500">
                                                    <x-admin.icon name="phone" class="h-3 w-3" />
                                                    {{ $order['user_phone'] }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-3.5 text-xs text-gray-600">
                                        {{ $order['created_at'] ? \Illuminate\Support\Carbon::parse($order['created_at'])->format('d/m/Y H:i') : 'N/A' }}
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <span class="font-medium text-gray-900">{{ $order['total_items'] }} article(s)</span>
                                        @if ($order['has_variations'])
                                            <span class="ml-1.5 rounded-full bg-purple-100 px-2 py-0.5 text-[11px] font-medium text-purple-800">Variés</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 font-semibold text-gray-900">{{ number_format($order['price'], 0, ',', ' ') }} XAF</td>
                                    <td class="px-5 py-3.5">
                                        <span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ $statusMeta['cls'] }}">{{ $statusMeta['label'] }}</span>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ $order['is_pay'] === 1 ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                            {{ $order['is_pay'] === 1 ? 'Payé' : 'En attente' }}
                                        </span>
                                    </td>
                                    <td class="max-w-[200px] truncate px-5 py-3.5 text-xs text-gray-600" title="{{ $order['delivery_location'] }}">{{ $order['delivery_location'] }}</td>
                                    <td class="px-5 py-3.5 text-right">
                                        <a href="{{ route('admin.orders.show', $order['order_id']) }}" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-blue-600 hover:bg-blue-50" title="Voir les détails">
                                            <x-admin.icon name="eye" class="h-4 w-4" />
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Cards --}}
                <div class="space-y-4 p-4 lg:hidden">
                    @foreach ($orders as $order)
                        @php
                            $statusMeta = match ($order['status']) {
                                '1' => ['label' => 'En cours', 'cls' => 'bg-blue-100 text-blue-700'],
                                '2' => ['label' => 'Livré', 'cls' => 'bg-green-100 text-green-700'],
                                '3' => ['label' => 'Annulé', 'cls' => 'bg-red-100 text-red-700'],
                                default => ['label' => 'En attente', 'cls' => 'bg-yellow-100 text-yellow-700'],
                            };
                        @endphp
                        <div class="rounded-xl border border-gray-200 p-4 space-y-3">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-center gap-2.5">
                                    <x-user.avatar :user="['userName' => $order['user_name']]" size="sm" bg="bg-blue-100 text-blue-700" />
                                    <div>
                                        <h3 class="font-semibold text-gray-900">{{ $order['user_name'] }}</h3>
                                        <p class="text-xs text-gray-500">#{{ $order['order_id'] }} • {{ $order['total_items'] }} article(s)</p>
                                    </div>
                                </div>
                                <div class="flex flex-col items-end gap-1">
                                    <span class="rounded-full px-2 py-0.5 text-[11px] font-medium {{ $statusMeta['cls'] }}">{{ $statusMeta['label'] }}</span>
                                    <span class="rounded-full px-2 py-0.5 text-[11px] font-medium {{ $order['is_pay'] === 1 ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">{{ $order['is_pay'] === 1 ? 'Payé' : 'En attente' }}</span>
                                </div>
                            </div>
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-500">Total</span>
                                <span class="font-semibold text-gray-900">{{ number_format($order['price'], 0, ',', ' ') }} XAF</span>
                            </div>
                            <p class="flex items-center gap-1.5 text-xs text-gray-600"><x-admin.icon name="map-pin" class="h-3.5 w-3.5 text-gray-400" /> {{ $order['delivery_location'] }}</p>
                            <a href="{{ route('admin.orders.show', $order['order_id']) }}" class="flex h-9 w-full items-center justify-center gap-1.5 rounded-lg border border-blue-200 text-xs font-medium text-blue-600 hover:bg-blue-50">
                                <x-admin.icon name="eye" class="h-3.5 w-3.5" />
                                Voir les détails
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
