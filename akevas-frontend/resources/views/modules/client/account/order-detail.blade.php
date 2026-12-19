@extends('modules.client.account.partials.shell')

@section('title', 'Commande #' . ($order['id'] ?? '') . ' | Akevas')

@section('account_content')
    @php
        $step = (int) ($order['status_step'] ?? 1);
        $isCancelled = (string) ($order['status'] ?? '') === '3' || (string) ($order['status'] ?? '') === '4';
    @endphp

    <div class="space-y-6">
        {{-- Retour + En-tête --}}
        <div>
            <a
                href="{{ route('client.orders') }}"
                wire:navigate
                class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500 transition hover:text-slate-900"
            >
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                <span>Mes commandes</span>
            </a>

            <div class="mt-3 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-xl font-bold text-slate-900 sm:text-2xl">Commande #{{ $order['id'] }}</h1>
                    <span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ $order['status_badge'] }}">
                        {{ $order['status_label'] }}
                    </span>
                </div>

                @if(!empty($order['transaction_ref']))
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="rounded-lg bg-slate-100 px-3 py-1.5 font-mono text-xs text-slate-600">
                            Réf : {{ $order['transaction_ref'] }}
                        </span>
                        <a
                            href="{{ route('client.orders.receipt', ['ref' => $order['transaction_ref']]) }}"
                            class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-3.5 py-1.5 text-xs font-semibold text-white transition hover:bg-emerald-700"
                        >
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                            </svg>
                            <span>Voir le reçu</span>
                        </a>
                    </div>
                @endif
            </div>
        </div>

        {{-- Suivi d'avancement (masqué si annulée) --}}
        @if(!$isCancelled)
            <div class="rounded-xl border border-slate-200/70 bg-white p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
                <div class="grid grid-cols-3 gap-2">
                    @foreach([
                        1 => 'En attente',
                        2 => 'En livraison',
                        3 => 'Livrée',
                    ] as $num => $label)
                        @php $done = $step >= $num; @endphp
                        <div class="flex flex-col items-center text-center">
                            <div class="flex w-full items-center">
                                <span class="h-0.5 flex-1 {{ $num === 1 ? 'bg-transparent' : ($done ? 'bg-[#ed7e0f]' : 'bg-slate-200') }}"></span>
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-xs font-semibold {{ $done ? 'bg-[#ed7e0f] text-white' : 'bg-slate-100 text-slate-400' }}">
                                    {{ $num }}
                                </span>
                                <span class="h-0.5 flex-1 {{ $num === 3 ? 'bg-transparent' : ($step > $num ? 'bg-[#ed7e0f]' : 'bg-slate-200') }}"></span>
                            </div>
                            <span class="mt-2 text-xs font-medium {{ $done ? 'text-slate-900' : 'text-slate-400' }}">{{ $label }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Récapitulatif + Livraison --}}
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <section class="rounded-xl border border-slate-200/70 bg-white p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
                <h2 class="mb-4 text-sm font-semibold text-slate-900">Récapitulatif</h2>
                <dl class="space-y-2.5 text-sm">
                    @if(!empty($order['created_at']))
                        <div class="flex justify-between gap-4">
                            <dt class="text-slate-500">Date</dt>
                            <dd class="font-medium text-slate-900">{{ $order['created_at'] }}</dd>
                        </div>
                    @endif
                    <div class="flex justify-between gap-4">
                        <dt class="text-slate-500">Sous-total articles</dt>
                        <dd class="font-medium text-slate-900">{{ number_format((float) $order['items_subtotal'], 0, ',', ' ') }} FCFA</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-slate-500">Frais de livraison</dt>
                        <dd class="font-medium text-slate-900">{{ number_format((float) $order['shipping_fee'], 0, ',', ' ') }} FCFA</dd>
                    </div>
                    <div class="flex justify-between gap-4 border-t border-slate-100 pt-2.5 text-base font-bold text-slate-900">
                        <dt>Total</dt>
                        <dd>{{ number_format((float) $order['total'], 0, ',', ' ') }} FCFA</dd>
                    </div>
                    <div class="flex justify-between gap-4 pt-1">
                        <dt class="text-slate-500">Paiement</dt>
                        <dd class="font-medium text-slate-900">{{ $order['payment_method_label'] }}</dd>
                    </div>
                </dl>
            </section>

            <section class="rounded-xl border border-slate-200/70 bg-white p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
                <h2 class="mb-4 text-sm font-semibold text-slate-900">Livraison</h2>
                <div class="space-y-1.5 text-sm">
                    @if(!empty($order['customer_name']))
                        <p class="font-semibold text-slate-900">{{ $order['customer_name'] }}</p>
                    @endif
                    <p class="text-slate-600">{{ $order['delivery_location'] ?: 'Adresse non renseignée' }}</p>
                    @if(!empty($order['customer_phone']))
                        <p class="text-slate-600">{{ $order['customer_phone'] }}</p>
                    @endif
                </div>
            </section>
        </div>

        {{-- Articles commandés --}}
        <section class="rounded-xl border border-slate-200/70 bg-white p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)] sm:p-6">
            <h2 class="mb-4 text-sm font-semibold text-slate-900">Articles commandés</h2>

            @if(empty($order['items']))
                <p class="text-sm text-slate-500">Aucun détail d'article disponible pour cette commande.</p>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach($order['items'] as $item)
                        <div class="flex items-start gap-4 py-3.5 sm:items-center">
                            <div class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-slate-100">
                                @if(!empty($item['image']))
                                    <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="h-full w-full object-cover" loading="lazy">
                                @else
                                    <svg class="h-6 w-6 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                                    </svg>
                                @endif
                            </div>

                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold text-slate-900">{{ $item['name'] }}</p>
                                <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-500">
                                    <span>{{ $item['quantity'] }} × {{ number_format((float) $item['unit_price'], 0, ',', ' ') }} FCFA</span>
                                    @if(!empty($item['color']))
                                        <span class="inline-flex items-center gap-1">
                                            @if(!empty($item['color_hex']))
                                                <span class="inline-block h-2.5 w-2.5 rounded-full border border-slate-200" style="background-color: {{ $item['color_hex'] }}"></span>
                                            @endif
                                            {{ $item['color'] }}
                                        </span>
                                    @endif
                                    @if(!empty($item['size']))
                                        <span>Taille : {{ $item['size'] }}</span>
                                    @endif
                                </div>
                            </div>

                            <p class="shrink-0 whitespace-nowrap text-sm font-semibold text-slate-900">
                                {{ number_format((float) $item['total'], 0, ',', ' ') }} FCFA
                            </p>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection
