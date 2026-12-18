@props(['product'])

@php
    $productUrl = $product['product_url'] ?? $product['id'] ?? '';
    $productName = $product['product_name'] ?? 'Produit';
    $productImage = $product['product_profile'] ?? asset('images/favicon.png');
    $shopName = $product['shop_name'] ?? '';
    $isWholesale = !empty($product['isWholeSale']) || !empty($product['is_wholesale']);
    $rating = (float) ($product['review_average'] ?? 0);

    $displayPrice = (float) ($product['product_price'] ?? 0);
    if ($displayPrice <= 0 && !empty($product['variations']) && is_array($product['variations'])) {
        $prices = [];
        foreach ($product['variations'] as $variation) {
            if (!empty($variation['price']) && (float) $variation['price'] > 0) {
                $prices[] = (float) $variation['price'];
            }
            if (!empty($variation['attributes']) && is_array($variation['attributes'])) {
                foreach ($variation['attributes'] as $attr) {
                    if (!empty($attr['price']) && (float) $attr['price'] > 0) {
                        $prices[] = (float) $attr['price'];
                    }
                }
            }
        }
        if (!empty($prices)) {
            $displayPrice = min($prices);
        }
    }
@endphp

<a
    href="{{ route('client.products.show', ['productUrl' => $productUrl]) }}"
    class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg"
>
    <div class="relative aspect-square overflow-hidden bg-slate-100">
        <img
            src="{{ $productImage }}"
            alt="{{ $productName }}"
            class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
            loading="lazy"
        >
        @if($isWholesale)
            <span class="absolute left-2.5 top-2.5 rounded-full bg-[#6e0a13] px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wide text-white shadow">
                Gros dispo
            </span>
        @endif
    </div>

    <div class="flex flex-1 flex-col justify-between p-3.5">
        <div>
            @if($shopName)
                <p class="truncate text-[11px] font-medium text-slate-400">{{ $shopName }}</p>
            @endif
            <h3 class="mt-0.5 line-clamp-2 text-sm font-semibold text-slate-900 group-hover:text-[#ed7e0f]">
                {{ $productName }}
            </h3>
        </div>

        <div class="mt-3 flex items-center justify-between gap-2">
            <p class="text-sm font-bold text-[#ed7e0f] sm:text-base">
                {{ $displayPrice > 0 ? number_format($displayPrice, 0, ',', ' ') . ' FCFA' : 'Voir prix' }}
            </p>
            @if($rating > 0)
                <span class="text-xs font-medium text-amber-500">★ {{ number_format($rating, 1) }}</span>
            @endif
        </div>
    </div>
</a>
