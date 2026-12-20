@extends('layouts.seller')

@section('title', 'Commande #'.$order['id'].' — Espace Vendeur')
@section('page_title', 'Détail commande #'.$order['id'])

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">
        <a href="{{ route('seller.orders.index') }}" class="inline-flex text-sm font-medium text-slate-600 hover:text-[#ed7e0f]">← Retour aux commandes</a>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Commande #{{ $order['id'] }}</h2>
                <p class="text-xs text-slate-500 mt-1">
                    Passée le {{ $order['created_at'] ?: '—' }}
                    @if (!empty($order['transaction_ref'])) · Réf : {{ $order['transaction_ref'] }} @endif
                </p>
            </div>
            <span class="inline-flex self-start sm:self-center px-3 py-1 rounded-full text-xs font-semibold {{ $order['status_badge'] }}">
                {{ $order['status_label'] }}
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 text-sm">
                <h3 class="font-bold text-slate-900 mb-3">Client &amp; livraison</h3>
                <dl class="space-y-2 text-slate-600">
                    <div><dt class="inline font-medium text-slate-800">Client : </dt><dd class="inline">{{ $order['customer_name'] ?: 'Non renseigné' }}</dd></div>
                    <div><dt class="inline font-medium text-slate-800">Téléphone : </dt><dd class="inline">{{ $order['customer_phone'] ?: 'Non renseigné' }}</dd></div>
                    <div><dt class="inline font-medium text-slate-800">Adresse : </dt><dd class="inline">{{ $order['delivery_location'] ?: 'Non renseignée' }}</dd></div>
                </dl>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5 text-sm">
                <h3 class="font-bold text-slate-900 mb-3">Récapitulatif financier</h3>
                <dl class="space-y-2 text-slate-600">
                    <div class="flex justify-between"><dt>Sous-total articles</dt><dd class="font-medium text-slate-900">{{ number_format((float) $order['items_subtotal'], 0, ',', ' ') }} XAF</dd></div>
                    <div class="flex justify-between"><dt>Livraison</dt><dd class="font-medium text-slate-900">{{ number_format((float) $order['shipping_fee'], 0, ',', ' ') }} XAF</dd></div>
                    <div class="flex justify-between"><dt>Mode de paiement</dt><dd class="font-medium text-slate-900">{{ $order['payment_method_label'] }}</dd></div>
                    <div class="flex justify-between pt-2 border-t border-slate-100 text-base font-bold text-slate-900">
                        <dt>Total</dt>
                        <dd class="text-[#ed7e0f]">{{ number_format((float) $order['total'], 0, ',', ' ') }} XAF</dd>
                    </div>
                </dl>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100">
                <h3 class="font-bold text-slate-900 text-sm">Articles commandés ({{ $order['total_quantity'] }})</h3>
            </div>
            <div class="divide-y divide-slate-100">
                @foreach ($order['items'] as $item)
                    <div class="flex items-center justify-between gap-4 px-5 py-4">
                        <div class="flex items-center gap-3.5 min-w-0">
                            @if (!empty($item['image']))
                                <img src="{{ $item['image'] }}" alt="" class="w-12 h-12 rounded-lg object-cover border border-slate-200 shrink-0">
                            @endif
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-slate-900 truncate">{{ $item['name'] ?? 'Produit' }}</p>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    Qté : {{ $item['quantity'] ?? 1 }}
                                    @if (!empty($item['color'])) · Couleur : {{ $item['color'] }} @endif
                                    @if (!empty($item['size'])) · Taille : {{ $item['size'] }} @endif
                                </p>
                            </div>
                        </div>
                        <p class="text-sm font-bold text-slate-900 shrink-0">
                            {{ number_format((float) ($item['total'] ?? 0), 0, ',', ' ') }} XAF
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
