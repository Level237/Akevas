@extends('layouts.client')

@section('title', 'Mes Commandes | Akevas')

@section('content')
    <div class="mx-auto max-w-[1440px] px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <a href="{{ route('client.account') }}" class="text-xs font-semibold text-slate-500 hover:text-[#ed7e0f]">← Mon compte</a>
                <h1 class="mt-1 text-2xl font-bold text-slate-900">Mes commandes</h1>
            </div>
        </div>

        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm">
            @if(empty($orders))
                <p class="py-12 text-center text-sm text-slate-500">Aucune commande enregistrée pour le moment.</p>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach($orders as $order)
                        @php
                            $orderId = $order['id'] ?? $order['order_id'] ?? '';
                            $status = (string) ($order['status'] ?? '0');
                            $statusLabel = match ($status) {
                                '2', 'delivered', 'completed' => ['Livrée', 'bg-emerald-100 text-emerald-700'],
                                '1', 'in_progress' => ['En livraison', 'bg-blue-100 text-blue-700'],
                                default => ['En préparation', 'bg-amber-100 text-amber-700'],
                            };
                        @endphp
                        <div class="flex flex-wrap items-center justify-between gap-4 py-4">
                            <div>
                                <div class="flex items-center gap-2.5">
                                    <span class="text-sm font-bold text-slate-900">Commande #{{ $orderId }}</span>
                                    <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $statusLabel[1] }}">{{ $statusLabel[0] }}</span>
                                </div>
                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $order['quarter_delivery'] ?? '' }} {{ !empty($order['address']) ? '• ' . $order['address'] : '' }}
                                </p>
                            </div>
                            <div class="flex items-center gap-4">
                                <span class="text-sm font-bold text-[#ed7e0f]">
                                    {{ number_format((float) ($order['total'] ?? $order['price'] ?? 0), 0, ',', ' ') }} FCFA
                                </span>
                                <a href="{{ route('client.orders.show', ['id' => $orderId]) }}" class="rounded-xl border border-slate-200 px-3.5 py-1.5 text-xs font-semibold text-slate-700 hover:border-[#ed7e0f] hover:text-[#ed7e0f]">
                                    Voir le reçu
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
