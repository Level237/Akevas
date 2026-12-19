@extends('layouts.client')

@section('title', 'Reçu de paiement ' . $ref . ' | Akevas')

@section('content')
    <div class="mx-auto max-w-4xl px-4 py-6 pb-24 sm:px-6 sm:py-8 lg:pb-12">
        {{-- Barre d'actions (masquée à l'impression) --}}
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3 print:hidden">
            <a
                href="{{ !empty($mainOrder['id']) ? route('client.orders.show', ['id' => $mainOrder['id']]) : route('client.orders') }}"
                wire:navigate
                class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500 transition hover:text-slate-900"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                <span>Retour à la commande</span>
            </a>

            <button
                type="button"
                onclick="window.print()"
                class="inline-flex items-center gap-2 rounded-lg bg-[#ed7e0f] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#d66a00] sm:text-sm"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                <span>Imprimer / PDF</span>
            </button>
        </div>

        {{-- Document Reçu --}}
        <article class="overflow-hidden rounded-xl border border-slate-300 bg-white shadow-sm print:rounded-none print:border-slate-800 print:shadow-none">
            {{-- En-tête : Logo | Titre & Code-barres | Réf --}}
            <div class="grid grid-cols-1 border-b border-slate-300 sm:grid-cols-3 print:grid-cols-3 print:border-slate-800">
                <div class="flex items-center justify-center border-b border-slate-300 p-5 sm:border-b-0 sm:border-r print:border-b-0 print:border-r print:border-slate-800">
                    <img src="{{ asset('images/logo.png') }}" alt="Akevas" class="h-14 w-auto object-contain sm:h-16">
                </div>

                <div class="flex flex-col items-center justify-center border-b border-slate-300 p-4 text-center sm:border-b-0 sm:border-r print:border-b-0 print:border-r print:border-slate-800">
                    <div class="flex h-10 items-end justify-center gap-[2px]" aria-hidden="true">
                        @foreach($bars as $barWidth)
                            <span class="h-full bg-slate-900" style="width: {{ $barWidth }}px"></span>
                        @endforeach
                    </div>
                    <p class="mt-1.5 font-mono text-[11px] tracking-widest text-slate-700">{{ $ref }}</p>
                    <h1 class="mt-2 text-sm font-bold uppercase tracking-wide text-slate-900">
                        Reçu de paiement
                    </h1>
                    <p class="text-[11px] uppercase text-slate-500">Akevas Marketplace</p>
                </div>

                <div class="flex flex-col items-center justify-center p-5 text-center">
                    <span class="text-[11px] font-medium uppercase tracking-wider text-slate-500">Montant payé</span>
                    <p class="mt-1 text-xl font-bold text-slate-900">
                        {{ number_format($totalAmount, 0, ',', ' ') }} FCFA
                    </p>
                    @if(!empty($mainOrder['status_label']))
                        <span class="mt-2 rounded-full px-2.5 py-0.5 text-[11px] font-medium {{ $mainOrder['status_badge'] ?? 'bg-slate-100 text-slate-700' }}">
                            {{ $mainOrder['status_label'] }}
                        </span>
                    @endif
                </div>
            </div>

            {{-- Informations sur le paiement --}}
            <div class="border-b border-slate-300 bg-slate-100 px-4 py-2 text-center print:border-slate-800">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-800">
                    Informations sur le paiement
                </h2>
            </div>

            <div class="grid grid-cols-1 divide-y divide-slate-200 text-sm sm:grid-cols-2 sm:divide-x print:grid-cols-2">
                <div class="flex justify-between gap-3 px-4 py-3 sm:block">
                    <span class="text-xs uppercase text-slate-500">Client</span>
                    <p class="font-semibold text-slate-900 sm:mt-0.5">{{ $payment['user'] ?? $mainOrder['customer_name'] ?? 'Client Akevas' }}</p>
                </div>
                <div class="flex justify-between gap-3 px-4 py-3 sm:block">
                    <span class="text-xs uppercase text-slate-500">Référence</span>
                    <p class="font-mono font-semibold text-slate-900 sm:mt-0.5">{{ $ref }}</p>
                </div>
                <div class="flex justify-between gap-3 px-4 py-3 sm:block">
                    <span class="text-xs uppercase text-slate-500">Date</span>
                    <p class="font-medium text-slate-900 sm:mt-0.5">{{ $mainOrder['created_at'] ?? date('Y-m-d') }}</p>
                </div>
                <div class="flex justify-between gap-3 px-4 py-3 sm:block">
                    <span class="text-xs uppercase text-slate-500">Objet</span>
                    <p class="font-medium text-slate-900 sm:mt-0.5">{{ $payment['payment_of'] ?? 'Achat sur Akevas' }}</p>
                </div>
                <div class="flex justify-between gap-3 px-4 py-3 sm:block">
                    <span class="text-xs uppercase text-slate-500">Commandes</span>
                    <div class="flex flex-wrap gap-1.5 sm:mt-1">
                        @foreach($orders as $ord)
                            <span class="rounded border border-slate-200 bg-slate-50 px-2 py-0.5 text-xs font-medium text-slate-700">
                                #{{ $ord['id'] }}
                            </span>
                        @endforeach
                    </div>
                </div>
                <div class="flex justify-between gap-3 px-4 py-3 sm:block">
                    <span class="text-xs uppercase text-slate-500">Adresse de livraison</span>
                    <div class="text-right text-xs text-slate-700 sm:mt-0.5 sm:text-left">
                        @if(!empty($mainOrder['customer_name']))
                            <p class="font-semibold text-slate-900">{{ $mainOrder['customer_name'] }}</p>
                        @endif
                        <p>{{ $mainOrder['delivery_location'] ?? '—' }}</p>
                        @if(!empty($mainOrder['customer_phone']))
                            <p>{{ $mainOrder['customer_phone'] }}</p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Détails des produits --}}
            <div class="border-y border-slate-300 bg-slate-100 px-4 py-2 text-center print:border-slate-800">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-800">
                    Détails des produits
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-[11px] uppercase tracking-wider text-slate-600">
                            <th class="w-14 px-3 py-2.5 text-center">Img</th>
                            <th class="px-3 py-2.5">Désignation</th>
                            <th class="px-3 py-2.5 text-center">Qté</th>
                            <th class="px-3 py-2.5 text-right">P.U.</th>
                            <th class="px-4 py-2.5 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($allItems as $item)
                            <tr>
                                <td class="px-3 py-2.5 text-center">
                                    @if(!empty($item['image']))
                                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="mx-auto h-10 w-10 rounded object-cover">
                                    @else
                                        <span class="inline-block h-10 w-10 rounded bg-slate-100"></span>
                                    @endif
                                </td>
                                <td class="px-3 py-2.5">
                                    <p class="font-medium text-slate-900">{{ $item['name'] }}</p>
                                    @if(!empty($item['color']) || !empty($item['size']))
                                        <p class="text-[11px] text-slate-500">
                                            {{ implode(' · ', array_filter([$item['color'] ?? '', $item['size'] ?? ''])) }}
                                        </p>
                                    @endif
                                </td>
                                <td class="px-3 py-2.5 text-center font-medium text-slate-700">{{ $item['quantity'] }}</td>
                                <td class="whitespace-nowrap px-3 py-2.5 text-right text-slate-700">
                                    {{ number_format((float) $item['unit_price'], 0, ',', ' ') }} FCFA
                                </td>
                                <td class="whitespace-nowrap px-4 py-2.5 text-right font-semibold text-slate-900">
                                    {{ number_format((float) $item['total'], 0, ',', ' ') }} FCFA
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-slate-500">
                                    Aucun détail d'article disponible.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Totaux --}}
            <div class="border-t border-slate-300 bg-slate-50/70 p-4 sm:p-6 print:border-slate-800">
                <div class="ml-auto max-w-xs space-y-2 text-sm">
                    <div class="flex justify-between text-slate-600">
                        <span>Sous-total articles</span>
                        <span class="font-medium text-slate-900">{{ number_format($itemsSubtotal, 0, ',', ' ') }} FCFA</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Frais de livraison</span>
                        <span class="font-medium text-slate-900">{{ number_format($shippingFee, 0, ',', ' ') }} FCFA</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Taxe / Service (3%)</span>
                        <span class="font-medium text-slate-900">{{ number_format($taxAmount, 0, ',', ' ') }} FCFA</span>
                    </div>
                    <div class="flex justify-between border-t border-slate-300 pt-2.5 text-base font-bold text-slate-900">
                        <span>Total</span>
                        <span>{{ number_format($totalAmount, 0, ',', ' ') }} FCFA</span>
                    </div>
                </div>

                <p class="mt-6 text-center text-[11px] text-slate-400">
                    Reçu généré électroniquement par Akevas Marketplace — Conservez cette référence pour toute demande d'assistance.
                </p>
            </div>
        </article>
    </div>
@endsection
