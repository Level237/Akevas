@extends('layouts.admin')

@section('title', ($product['product_name'] ?? 'Produit').' — Administration Akevas')

@section('content')
    @php
        $pid = (string) ($product['id'] ?? '');
        $status = (int) ($product['status'] ?? 0);
        $isWholesale = !empty($product['isWholeSale']) || !empty($product['is_wholesale']);
        $variations = is_array($product['variations'] ?? null) ? $product['variations'] : [];
        $wholesales = is_array($product['productWholeSales'] ?? null) ? $product['productWholeSales'] : [];
        $productImages = is_array($product['product_images'] ?? null) ? $product['product_images'] : [];
        $mainImage = (count($variations) > 0 && !empty($variations[0]['images'][0]))
            ? (is_array($variations[0]['images'][0]) ? ($variations[0]['images'][0]['path'] ?? '') : $variations[0]['images'][0])
            : ($product['product_profile'] ?? asset('images/favicon.png'));
    @endphp

    <div class="mx-auto max-w-5xl space-y-6" x-data="{ rejectOpen: false, lightbox: null }">
        {{-- Header --}}
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div class="space-y-2.5">
                <div class="flex items-center gap-2">
                    @if ($status === 1)
                        <span class="rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-700">Publié</span>
                    @else
                        <span class="rounded-full bg-gray-200 px-2.5 py-0.5 text-xs font-medium text-gray-700">Non publié</span>
                    @endif
                    <span class="text-xs text-gray-400">
                        Ajouté le {{ !empty($product['created_at']) ? \Illuminate\Support\Carbon::parse($product['created_at'])->format('d/m/Y') : 'N/A' }}
                    </span>
                </div>

                <div class="inline-flex items-center gap-2 rounded-lg border px-3 py-1.5 {{ $isWholesale ? 'border-purple-200 bg-purple-50' : 'border-blue-200 bg-blue-50' }}">
                    <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $isWholesale ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                        {{ $isWholesale ? 'Vente en Gros' : 'Vente au Détail' }}
                    </span>
                    <span class="text-xs text-gray-600">{{ $isWholesale ? 'Prix de gros disponible' : 'Prix unitaire' }}</span>
                </div>
            </div>

            <div class="flex flex-wrap gap-2">
                <button
                    type="button"
                    @click="rejectOpen = true"
                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg bg-red-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-red-600"
                >
                    <x-admin.icon name="x" class="h-4 w-4" />
                    Rejeter le produit
                </button>

                @if ($status === 0)
                    <form method="POST" action="{{ route('admin.products.publish', $pid) }}">
                        @csrf
                        <input type="hidden" name="action" value="publish">
                        <button type="submit" class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg bg-green-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-green-600">
                            <x-admin.icon name="check" class="h-4 w-4" />
                            Publier le produit
                        </button>
                    </form>
                @endif

                <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    <x-admin.icon name="arrow-left" class="h-4 w-4" />
                    Retour
                </a>
            </div>
        </div>

        {{-- Carte principale --}}
        <div class="rounded-xl border border-gray-200/80 bg-white p-6 shadow-xs sm:p-8">
            <div class="flex flex-col gap-8 md:flex-row">
                <div class="flex flex-col items-center gap-4 md:w-1/3">
                    <div class="aspect-square w-full overflow-hidden rounded-lg border border-gray-100 bg-gray-100">
                        <img src="{{ $mainImage }}" alt="{{ $product['product_name'] ?? '' }}" @click="lightbox = @js($mainImage)" class="h-full w-full cursor-pointer object-cover">
                    </div>
                </div>

                <div class="flex-1 space-y-6">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">{{ $product['product_name'] ?? 'Produit' }}</h1>
                    </div>

                    {{-- Bannière boutique --}}
                    <div class="flex flex-col items-center gap-4 rounded-xl border border-orange-100 bg-orange-50 p-4 sm:flex-row">
                        <img src="{{ $product['shop_profile'] ?? asset('images/favicon.png') }}" alt="" class="h-14 w-14 rounded-full border border-white object-cover">
                        <div class="flex-1 text-center sm:text-left">
                            <div class="font-bold text-orange-700">{{ $product['shop_name'] ?? 'Boutique' }}</div>
                            <div class="text-xs text-gray-500">
                                Inscrit le {{ !empty($product['shop_created_at']) ? \Illuminate\Support\Carbon::parse($product['shop_created_at'])->format('d/m/Y') : 'N/A' }}
                            </div>
                        </div>
                        @if (!empty($product['shop_id']))
                            <a href="{{ route('admin.shops.show', $product['shop_id']) }}" class="rounded-lg bg-orange-500 px-4 py-2 text-xs font-medium text-white hover:bg-orange-600">
                                Voir la boutique
                            </a>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <span class="text-xs text-gray-500">Prix :</span>
                            <div class="text-lg font-bold text-gray-900">{{ number_format((float) ($product['product_price'] ?? 0), 0, ',', ' ') }} FCFA</div>
                        </div>
                        <div>
                            <span class="text-xs text-gray-500">Stock :</span>
                            <div class="text-lg font-bold text-gray-900">{{ $product['product_quantity'] ?? 0 }}</div>
                        </div>
                        <div>
                            <span class="text-xs text-gray-500">Catégories :</span>
                            <div class="mt-1 flex flex-wrap gap-1.5">
                                @foreach ($product['product_categories'] ?? [] as $cat)
                                    <span class="rounded bg-gray-100 px-2 py-0.5 text-xs text-gray-700">{{ $cat['category_name'] ?? '' }}</span>
                                @endforeach
                            </div>
                        </div>
                        <div>
                            <span class="text-xs text-gray-500">Statut :</span>
                            <div class="font-semibold {{ $status === 1 ? 'text-green-600' : 'text-gray-500' }}">
                                {{ $status === 1 ? 'Publié' : 'Non publié' }}
                            </div>
                        </div>
                    </div>

                    <div>
                        <h2 class="mb-2 text-base font-semibold text-gray-900">Description</h2>
                        <p class="text-sm leading-relaxed text-gray-700">{{ $product['product_description'] ?? '' }}</p>
                    </div>

                    @if (count($variations) > 0)
                        <div class="space-y-3">
                            <h2 class="text-base font-semibold text-gray-900">Variations</h2>
                            @foreach ($variations as $variation)
                                <div class="rounded-lg border border-gray-200 p-3">
                                    <div class="mb-2 flex items-center gap-2">
                                        <span class="h-5 w-5 rounded-full border border-gray-200" style="background: {{ $variation['color']['hex'] ?? '#ccc' }}"></span>
                                        <span class="text-sm font-medium text-gray-900">{{ $variation['color']['name'] ?? 'Couleur' }}</span>
                                    </div>
                                    <div class="overflow-x-auto">
                                        <table class="min-w-[280px] text-xs">
                                            <thead>
                                                <tr class="text-left text-gray-500">
                                                    @if (!empty($variation['attributes']))<th class="px-2 py-1">Taille</th>@endif
                                                    <th class="px-2 py-1">Prix</th>
                                                    <th class="px-2 py-1">Stock</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-gray-100">
                                                @if (!empty($variation['attributes']))
                                                    @foreach ($variation['attributes'] as $attr)
                                                        <tr>
                                                            <td class="px-2 py-1.5">{{ $attr['value'] ?? '' }} {{ $attr['label'] ?? '' }}</td>
                                                            <td class="px-2 py-1.5 font-medium">{{ number_format((float) ($attr['price'] ?? 0), 0, ',', ' ') }} FCFA</td>
                                                            <td class="px-2 py-1.5">{{ $attr['quantity'] ?? 0 }}</td>
                                                        </tr>
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td class="px-2 py-1.5 font-medium">{{ number_format((float) ($variation['price'] ?? 0), 0, ',', ' ') }} FCFA</td>
                                                        <td class="px-2 py-1.5">{{ $variation['quantity'] ?? 0 }}</td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Paliers Vente en Gros --}}
        @if (count($wholesales) > 0)
            <div class="rounded-xl border border-gray-200/80 bg-white p-6 shadow-xs">
                <h2 class="mb-4 text-lg font-bold text-purple-800">Vente en Gros</h2>
                <div class="space-y-2.5">
                    @foreach ($wholesales as $idx => $wp)
                        <div class="flex items-center justify-between rounded-lg border border-gray-200 bg-gray-50 p-4">
                            <div class="flex items-center gap-3">
                                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-purple-600 text-xs font-bold text-white">{{ $idx + 1 }}</span>
                                <div>
                                    <div class="font-semibold text-gray-900">{{ number_format((float) ($wp['wholesale_price'] ?? 0), 0, ',', ' ') }} FCFA</div>
                                    <div class="text-xs text-gray-500">à partir de {{ $wp['min_quantity'] ?? 0 }} unités</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Galerie complète --}}
        <div class="rounded-xl border border-gray-200/80 bg-white p-6 shadow-xs">
            <h2 class="mb-4 text-lg font-semibold text-gray-900">Galerie d'images</h2>
            <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
                <img src="{{ $mainImage }}" alt="" @click="lightbox = @js($mainImage)" class="aspect-square w-full cursor-pointer rounded-lg object-cover">
                @foreach ($variations as $var)
                    @foreach ($var['images'] ?? [] as $vImg)
                        @php $src = is_array($vImg) ? ($vImg['path'] ?? '') : $vImg; @endphp
                        @if ($src)
                            <img src="{{ $src }}" alt="" @click="lightbox = @js($src)" class="aspect-square w-full cursor-pointer rounded-lg object-cover">
                        @endif
                    @endforeach
                @endforeach
                @foreach ($productImages as $pImg)
                    @php $src = is_array($pImg) ? ($pImg['path'] ?? $pImg['url'] ?? '') : $pImg; @endphp
                    @if ($src)
                        <img src="{{ $src }}" alt="" @click="lightbox = @js($src)" class="aspect-square w-full cursor-pointer rounded-lg object-cover">
                    @endif
                @endforeach
            </div>
        </div>

        {{-- Modale rejet produit --}}
        <div x-show="rejectOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-xs" @keydown.escape.window="rejectOpen = false">
            <div @click.outside="rejectOpen = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
                <h3 class="text-lg font-semibold text-gray-900">Rejeter ce produit</h3>
                <p class="mt-1 text-sm text-gray-500">Veuillez expliquer le motif du rejet. Cette information sera envoyée au vendeur.</p>
                <form method="POST" action="{{ route('admin.products.publish', $pid) }}" class="mt-4 space-y-4">
                    @csrf
                    <input type="hidden" name="action" value="reject">
                    <input type="hidden" name="user_id" value="{{ $product['user_id'] ?? '' }}">
                    <textarea name="message" rows="4" required placeholder="Saisissez le motif du rejet..." class="w-full rounded-xl border border-gray-200 p-3 text-sm focus:border-red-400 focus:outline-none"></textarea>
                    <div class="flex justify-end gap-3">
                        <button type="button" @click="rejectOpen = false" class="cursor-pointer rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Annuler</button>
                        <button type="submit" class="cursor-pointer rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">Confirmer le rejet</button>
                    </div>
                </form>
            </div>
        </div>

        <div x-show="lightbox" x-cloak @click="lightbox = null" class="fixed inset-0 z-50 flex items-center justify-center bg-black/85 p-4">
            <img :src="lightbox" alt="" class="max-h-[90vh] max-w-full rounded-lg object-contain" @click.stop>
        </div>
    </div>
@endsection
