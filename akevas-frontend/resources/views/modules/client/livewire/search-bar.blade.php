<div class="relative w-full" x-data @click.outside="$wire.close()">
    <div class="relative flex items-center">
        <svg class="pointer-events-none absolute left-3.5 h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 5.65 5.65a7.5 7.5 0 0 0 11 11Z" />
        </svg>
        <input
            type="search"
            wire:model.live.debounce.300ms="query"
            placeholder="Rechercher des boutiques ou produits..."
            class="w-full rounded-full border border-slate-200 bg-slate-50/80 py-2.5 pl-10 pr-10 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-[#ed7e0f] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/20"
            aria-label="Rechercher des boutiques ou produits"
        >
        <div wire:loading wire:target="query" class="absolute right-3.5">
            <span class="block h-4 w-4 animate-spin rounded-full border-2 border-[#ed7e0f] border-t-transparent"></span>
        </div>
    </div>

    @if($open)
        <div class="absolute left-0 right-0 top-full z-50 mt-2 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl">
            @if(empty($products) && empty($shops))
                <div class="px-4 py-6 text-center text-sm text-slate-500">
                    Aucun résultat pour « <span class="font-medium text-slate-800">{{ $query }}</span> »
                </div>
            @else
                <div class="max-h-96 divide-y divide-slate-100 overflow-y-auto">
                    @if(!empty($shops))
                        <div class="p-3">
                            <p class="mb-2 px-2 text-xs font-semibold uppercase tracking-wider text-slate-400">Boutiques</p>
                            @foreach($shops as $shop)
                                <a
                                    href="{{ url('/shop/' . ($shop['shop_id'] ?? $shop['id'] ?? '')) }}"
                                    class="flex items-center gap-3 rounded-xl px-2 py-2 transition hover:bg-slate-50"
                                >
                                    <img
                                        src="{{ $shop['shop_profile'] ?? asset('images/favicon.png') }}"
                                        alt="{{ $shop['shop_name'] ?? 'Boutique' }}"
                                        class="h-10 w-10 rounded-full object-cover ring-1 ring-slate-200"
                                        loading="lazy"
                                    >
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-semibold text-slate-900">{{ $shop['shop_name'] ?? '' }}</p>
                                        <p class="truncate text-xs text-slate-500">{{ $shop['town'] ?? 'Cameroun' }}</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif

                    @if(!empty($products))
                        <div class="p-3">
                            <p class="mb-2 px-2 text-xs font-semibold uppercase tracking-wider text-slate-400">Produits</p>
                            @foreach($products as $product)
                                <a
                                    href="{{ url('/produit/' . ($product['product_url'] ?? $product['id'] ?? '')) }}"
                                    class="flex items-center gap-3 rounded-xl px-2 py-2 transition hover:bg-slate-50"
                                >
                                    <img
                                        src="{{ $product['product_profile'] ?? asset('images/favicon.png') }}"
                                        alt="{{ $product['product_name'] ?? 'Produit' }}"
                                        class="h-11 w-11 rounded-lg object-cover ring-1 ring-slate-200"
                                        loading="lazy"
                                    >
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-medium text-slate-900">{{ $product['product_name'] ?? '' }}</p>
                                        <p class="text-xs font-semibold text-[#ed7e0f]">
                                            {{ number_format((float) ($product['product_price'] ?? 0), 0, ',', ' ') }} FCFA
                                        </p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif
        </div>
    @endif
</div>
