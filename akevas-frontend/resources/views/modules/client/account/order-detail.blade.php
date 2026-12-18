@extends('layouts.client')

@section('title', 'Détail commande | Akevas')

@section('content')
    <div class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">
        <a href="{{ route('client.orders') }}" class="text-xs font-semibold text-slate-500 hover:text-[#ed7e0f]">← Retour à mes commandes</a>

        <div class="mt-4 rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                <div>
                    <h1 class="text-xl font-bold text-slate-900">Détail de la commande</h1>
                    @if(!empty($order['transaction_ref']))
                        <p class="mt-1 font-mono text-xs text-slate-500">Réf : {{ $order['transaction_ref'] }}</p>
                    @endif
                </div>
                <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-700">
                    {{ number_format((float) ($order['price'] ?? $order['total'] ?? 0), 0, ',', ' ') }} FCFA
                </span>
            </div>

            <dl class="mt-5 grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-medium text-slate-400">Type de paiement</dt>
                    <dd class="mt-0.5 font-semibold text-slate-900">{{ $order['payment_type'] ?? 'Mobile Money' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-slate-400">Statut</dt>
                    <dd class="mt-0.5 font-semibold text-slate-900">{{ $order['status'] ?? 'Confirmé' }}</dd>
                </div>
                @if(!empty($order['created_at']))
                    <div>
                        <dt class="text-xs font-medium text-slate-400">Date</dt>
                        <dd class="mt-0.5 font-semibold text-slate-900">{{ $order['created_at'] }}</dd>
                    </div>
                @endif
            </dl>
        </div>
    </div>
@endsection
