@extends('layouts.seller')

@section('title', 'Commandes reçues — Espace Vendeur')
@section('page_title', 'Commandes')

@section('content')
    @if ($isSeller === 0)
        <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center max-w-xl mx-auto">
            <h2 class="text-lg font-bold text-slate-900">Boutique en attente d'activation</h2>
            <p class="text-sm text-slate-600 mt-2">Vos commandes apparaîtront ici dès que votre boutique sera validée.</p>
        </div>
    @else
        <div class="space-y-5">
            {{-- Status filter pills --}}
            <div class="flex flex-wrap gap-2 text-sm">
                @foreach ([
                    'all' => 'Toutes ('.$counts['all'].')',
                    '0' => 'En attente ('.$counts['pending'].')',
                    '1' => 'En livraison ('.$counts['delivering'].')',
                    '2' => 'Livrées ('.$counts['delivered'].')',
                    '3' => 'Annulées ('.$counts['cancelled'].')',
                ] as $key => $label)
                    <a href="{{ route('seller.orders.index', $key === 'all' ? [] : ['status' => $key]) }}"
                       class="px-4 py-2 rounded-xl border text-xs sm:text-sm font-medium transition {{ $statusFilter === (string) $key ? 'bg-[#ed7e0f] border-[#ed7e0f] text-white' : 'bg-white border-slate-200 text-slate-700 hover:bg-slate-50' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <div class="space-y-3">
                @forelse ($orders as $order)
                    <a href="{{ route('seller.orders.show', $order['id']) }}" class="block bg-white rounded-2xl border border-slate-200 p-5 hover:border-[#ed7e0f] transition shadow-xs">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-center gap-4 min-w-0">
                                @if (!empty($order['thumbnail']))
                                    <img src="{{ $order['thumbnail'] }}" alt="" class="w-14 h-14 rounded-xl object-cover border border-slate-200 shrink-0">
                                @else
                                    <div class="w-14 h-14 rounded-xl bg-slate-100 flex items-center justify-center text-slate-400 shrink-0">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <p class="font-bold text-slate-900">Commande #{{ $order['id'] }}</p>
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $order['status_badge'] }}">{{ $order['status_label'] }}</span>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-1">
                                        {{ $order['customer_name'] ?: 'Client' }}
                                        @if ($order['delivery_location']) · {{ $order['delivery_location'] }} @endif
                                        @if ($order['created_at']) · {{ $order['created_at'] }} @endif
                                    </p>
                                    <p class="text-xs text-slate-600 mt-1">{{ $order['total_quantity'] }} article(s) · {{ $order['payment_method_label'] }}</p>
                                </div>
                            </div>

                            <div class="text-left sm:text-right shrink-0">
                                <p class="text-lg font-bold text-[#ed7e0f]">{{ number_format((float) $order['total'], 0, ',', ' ') }} XAF</p>
                                <span class="text-xs font-medium text-slate-500">Voir le détail →</span>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-500">
                        Aucune commande dans cette catégorie.
                    </div>
                @endforelse
            </div>
        </div>
    @endif
@endsection
