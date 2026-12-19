@extends('modules.client.account.partials.shell')

@section('title', 'Mes commandes | Akevas')

@section('account_content')
    <div
        class="space-y-6"
        x-data="{
            search: '',
            status: 'all',
            matches(orderId, orderStatus, itemNames) {
                const q = this.search.trim().toLowerCase();
                const matchesSearch = q === '' || String(orderId).toLowerCase().includes(q) || String(itemNames).toLowerCase().includes(q);
                const matchesStatus = this.status === 'all' || String(orderStatus) === this.status;
                return matchesSearch && matchesStatus;
            }
        }"
    >
        {{-- En-tête --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-xl font-bold text-slate-900 sm:text-2xl">Mes commandes</h1>
                <p class="mt-0.5 text-sm text-slate-500">Consultez l'historique et le statut de vos achats.</p>
            </div>
            <a
                href="{{ route('client.products.index') }}"
                wire:navigate
                class="inline-flex w-fit items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
            >
                Continuer mes achats
            </a>
        </div>

        <div class="rounded-xl border border-slate-200/70 bg-white p-4 shadow-[0_1px_3px_rgba(15,23,42,0.03)] sm:p-6">
            {{-- Recherche & filtre statut --}}
            <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center">
                <div class="relative flex-1">
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                    <input
                        type="search"
                        x-model="search"
                        placeholder="Rechercher par numéro ou produit..."
                        class="h-10 w-full rounded-lg border border-slate-200 bg-slate-50/70 pl-10 pr-4 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#ed7e0f] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/15"
                        aria-label="Rechercher une commande"
                    >
                </div>

                <select
                    x-model="status"
                    aria-label="Filtrer par statut"
                    class="h-10 w-full rounded-lg border border-slate-200 bg-white px-3 text-sm text-slate-700 focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/15 sm:w-48"
                >
                    <option value="all">Tous les statuts</option>
                    <option value="0">En attente</option>
                    <option value="1">En livraison</option>
                    <option value="2">Livrée</option>
                    <option value="3">Annulée</option>
                </select>
            </div>

            @if(empty($orders))
                <div class="rounded-lg border border-dashed border-slate-200 px-4 py-12 text-center">
                    <p class="text-sm text-slate-500">Aucune commande trouvée.</p>
                    <a
                        href="{{ route('client.products.index') }}"
                        wire:navigate
                        class="mt-4 inline-flex items-center rounded-lg bg-[#ed7e0f] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#d66a00]"
                    >
                        Parcourir le catalogue
                    </a>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($orders as $order)
                        @php
                            $itemNames = implode(' ', array_map(fn ($i) => (string) ($i['name'] ?? ''), $order['items'] ?? []));
                            $previewItems = array_slice($order['items'] ?? [], 0, 2);
                        @endphp
                        <article
                            x-show="matches(@js($order['id']), @js($order['status']), @js($itemNames))"
                            class="flex flex-col gap-4 rounded-xl border border-slate-100 bg-slate-50/70 p-4 transition hover:border-slate-200 hover:bg-white sm:flex-row sm:items-center"
                        >
                            <div class="flex min-w-0 flex-1 items-start gap-3.5 sm:items-center">
                                <div class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-white ring-1 ring-slate-200/70">
                                    @if(!empty($order['thumbnail']))
                                        <img src="{{ $order['thumbnail'] }}" alt="Commande #{{ $order['id'] }}" class="h-full w-full object-cover" loading="lazy">
                                    @else
                                        <svg class="h-6 w-6 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                                        </svg>
                                    @endif
                                </div>

                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h2 class="text-sm font-semibold text-slate-900">Commande #{{ $order['id'] }}</h2>
                                        <span class="rounded-full px-2.5 py-0.5 text-[11px] font-medium {{ $order['status_badge'] }}">
                                            {{ $order['status_label'] }}
                                        </span>
                                    </div>

                                    <p class="mt-1 text-xs text-slate-500">
                                        @if(!empty($order['total_quantity']) && $order['total_quantity'] > 0)
                                            {{ $order['total_quantity'] }} article{{ $order['total_quantity'] > 1 ? 's' : '' }} ·
                                        @endif
                                        @if(!empty($order['created_at']))
                                            {{ $order['created_at'] }}
                                        @endif
                                        @if(!empty($order['delivery_location']))
                                            · {{ $order['delivery_location'] }}
                                        @endif
                                    </p>

                                    @if(!empty($previewItems))
                                        <ul class="mt-1.5 space-y-0.5 text-xs text-slate-600">
                                            @foreach($previewItems as $item)
                                                <li class="truncate">
                                                    • {{ $item['name'] }}
                                                    @if(!empty($item['color']))
                                                        <span class="text-slate-400">({{ $item['color'] }})</span>
                                                    @endif
                                                    @if(!empty($item['size']))
                                                        <span class="text-slate-400">· {{ $item['size'] }}</span>
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            </div>

                            <div class="flex items-center justify-between border-t border-slate-200/70 pt-3 sm:flex-col sm:items-end sm:border-t-0 sm:pt-0 sm:pl-4">
                                <p class="whitespace-nowrap text-sm font-bold text-slate-900">
                                    {{ number_format((float) $order['total'], 0, ',', ' ') }} FCFA
                                </p>
                                <a
                                    href="{{ route('client.orders.show', ['id' => $order['id']]) }}"
                                    wire:navigate
                                    class="mt-1 inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:border-[#ed7e0f] hover:text-[#ed7e0f]"
                                >
                                    Voir les détails
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
