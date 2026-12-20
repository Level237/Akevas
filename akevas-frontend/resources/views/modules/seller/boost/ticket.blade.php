@extends('layouts.seller')

@section('title', 'Reçu de recharge coins — Akevas')
@section('page_title', 'Reçu de transaction')

@section('content')
    <div class="max-w-2xl mx-auto space-y-5">
        <div class="flex items-center justify-between">
            <a href="{{ route('seller.recharge') }}" class="text-sm font-medium text-slate-600 hover:text-[#ed7e0f]">← Retour à la recharge</a>
            <button type="button" onclick="window.print()" class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-800 print:hidden cursor-pointer">
                Imprimer / Enregistrer PDF
            </button>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-6">
            <div class="flex items-start justify-between gap-4 border-b border-slate-100 pb-5">
                <div>
                    <x-brand.logo />
                    <p class="text-xs text-slate-500 mt-2">Reçu de recharge de coins vendeur</p>
                </div>
                <div class="text-right">
                    <p class="text-xs text-slate-500">Référence</p>
                    <p class="font-mono text-sm font-bold text-slate-900">{{ $ref }}</p>
                </div>
            </div>

            @if ($ticket === null)
                <p class="text-sm text-slate-600 py-4">
                    Les détails de cette transaction ne sont pas encore disponibles ou la référence est introuvable.
                </p>
            @else
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div class="bg-slate-50 rounded-xl p-4">
                        <dt class="text-xs text-slate-500">Boutique</dt>
                        <dd class="font-semibold text-slate-900 mt-0.5">{{ $shop['shop_name'] ?? '—' }}</dd>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-4">
                        <dt class="text-xs text-slate-500">Statut</dt>
                        <dd class="font-semibold text-slate-900 mt-0.5">{{ $ticket['status'] ?? $ticket['state'] ?? 'Enregistré' }}</dd>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-4">
                        <dt class="text-xs text-slate-500">Coins crédités</dt>
                        <dd class="font-bold text-[#ed7e0f] text-lg mt-0.5">{{ number_format((float) ($ticket['coins'] ?? $ticket['amount'] ?? 0), 0, ',', ' ') }} coins</dd>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-4">
                        <dt class="text-xs text-slate-500">Montant</dt>
                        <dd class="font-bold text-slate-900 text-lg mt-0.5">{{ number_format((float) ($ticket['amount'] ?? $ticket['price'] ?? 0), 0, ',', ' ') }} XAF</dd>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-4">
                        <dt class="text-xs text-slate-500">Date</dt>
                        <dd class="font-medium text-slate-900 mt-0.5">{{ $ticket['created_at'] ?? '—' }}</dd>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-4">
                        <dt class="text-xs text-slate-500">Moyen de paiement</dt>
                        <dd class="font-medium text-slate-900 mt-0.5">{{ $ticket['operator'] ?? $ticket['payment_method'] ?? 'Mobile Money' }}</dd>
                    </div>
                </dl>
            @endif
        </div>
    </div>
@endsection
