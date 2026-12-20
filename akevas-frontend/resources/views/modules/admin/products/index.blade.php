@extends('layouts.admin')

@section('title', 'Products — Administration Akevas')

@section('content')
    @php
        $items = array_map(function (array $p): array {
            $vars = is_array($p['variations'] ?? null) ? $p['variations'] : [];
            $isVar = count($vars) > 0;
            $img = null;
            if ($isVar && !empty($vars[0]['images'][0])) {
                $first = $vars[0]['images'][0];
                $img = is_array($first) ? ($first['path'] ?? $first['url'] ?? null) : $first;
            }
            $cats = is_array($p['product_categories'] ?? null) ? $p['product_categories'] : [];

            return [
                'id' => (string) ($p['id'] ?? ''),
                'product_url' => (string) ($p['product_url'] ?? ($p['id'] ?? '')),
                'product_name' => (string) ($p['product_name'] ?? 'Produit'),
                'image' => (string) ($img ?? $p['product_profile'] ?? asset('images/favicon.png')),
                'category_name' => (string) ($cats[0]['category_name'] ?? 'Sans catégorie'),
                'is_variable' => $isVar,
                'product_price' => (float) ($p['product_price'] ?? 0),
                'product_quantity' => (int) ($p['product_quantity'] ?? 0),
                'is_rejet' => !empty($p['isRejet']),
                'status' => (int) ($p['status'] ?? 0),
                'created_at' => (string) ($p['created_at'] ?? ''),
            ];
        }, $products);
    @endphp

    <div
        class="space-y-6"
        x-data="{
            products: @js($items),
            query: @js(trim((string) request()->query('q', ''))),
            statusFilter: 'all',
            detailBaseUrl: @js(route('admin.products.show', '__URL__')),
            get filteredProducts() {
                const q = this.query.trim().toLowerCase();
                return this.products.filter((p) => {
                    if (this.statusFilter === 'active' && (p.is_rejet || p.status !== 1)) return false;
                    if (this.statusFilter === 'inactive' && (p.is_rejet || p.status === 1)) return false;
                    if (this.statusFilter === 'rejected' && !p.is_rejet) return false;
                    if (q !== '') {
                        return p.product_name.toLowerCase().includes(q) || p.category_name.toLowerCase().includes(q);
                    }
                    return true;
                });
            },
            formatDate(raw) {
                if (!raw) return 'N/A';
                const d = new Date(raw);
                return isNaN(d.getTime()) ? String(raw).slice(0, 10) : d.toLocaleDateString('fr-FR');
            }
        }"
    >
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-2xl font-bold text-gray-900">Products</h1>
        </div>

        <div class="overflow-hidden rounded-xl bg-white shadow-md">
            <div class="border-b border-gray-100 p-4">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <div class="relative flex-1">
                        <x-admin.icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" />
                        <input type="text" x-model="query" placeholder="Search products..." class="w-full rounded-lg border border-gray-200 py-2 pl-9 pr-4 text-sm focus:border-[#ed7e0f] focus:outline-none">
                    </div>
                    <select x-model="statusFilter" class="rounded-lg border border-gray-200 bg-white px-3.5 py-2 text-sm text-gray-700 focus:border-[#ed7e0f] focus:outline-none">
                        <option value="all">Tous les statuts</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="rejected">Rejeté</option>
                    </select>
                </div>
            </div>

            <div class="p-6">
                <div x-show="filteredProducts.length === 0" class="py-12 text-center" @if (!empty($products)) x-cloak @endif>
                    <x-admin.icon name="package" class="mx-auto mb-3 h-12 w-12 text-gray-300" />
                    <p class="text-sm text-gray-500">Aucun produit trouvé</p>
                </div>

                <div x-show="filteredProducts.length > 0" class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    <template x-for="product in filteredProducts" :key="product.id">
                        <div class="group flex flex-col overflow-hidden rounded-xl border border-gray-100 bg-white transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
                            <div class="relative h-56 w-full overflow-hidden bg-gray-50">
                                <img :src="product.image" :alt="product.product_name" loading="lazy" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-110">

                                <div class="absolute right-3 top-3">
                                    <span
                                        class="rounded-full px-2.5 py-0.5 text-xs font-medium text-white shadow-xs"
                                        :class="product.is_rejet ? 'bg-red-500' : (product.status === 1 ? 'bg-green-500' : 'bg-red-500')"
                                        x-text="product.is_rejet ? 'Rejeté' : (product.status === 1 ? 'Active' : 'Inactive')"
                                    ></span>
                                </div>

                                <div x-show="product.is_variable" class="absolute left-3 top-3">
                                    <span class="rounded-full bg-white/95 px-2.5 py-0.5 text-xs font-medium text-blue-700 shadow-xs">Variations</span>
                                </div>
                            </div>

                            <div class="flex flex-1 flex-col p-5">
                                <div class="mb-4">
                                    <h3 class="line-clamp-2 text-base font-bold leading-tight text-gray-900 transition-colors group-hover:text-[#ed7e0f]" x-text="product.product_name"></h3>
                                    <p class="mt-1 text-xs font-medium text-gray-500" x-text="product.category_name"></p>
                                </div>

                                <div class="mb-5 mt-auto grid grid-cols-2 gap-3">
                                    <div class="rounded-xl border border-gray-100 bg-gray-50/80 p-3">
                                        <p class="mb-1 text-[10px] font-semibold uppercase tracking-wider text-gray-500">Prix</p>
                                        <span x-show="product.is_variable" class="text-sm font-bold text-blue-600">Variable</span>
                                        <p x-show="!product.is_variable" class="truncate text-sm font-bold text-gray-900">
                                            <span x-text="Number(product.product_price).toLocaleString('fr-FR')"></span>
                                            <span class="text-[11px] font-medium text-gray-500">XAF</span>
                                        </p>
                                    </div>
                                    <div class="rounded-xl border border-gray-100 bg-gray-50/80 p-3">
                                        <p class="mb-1 text-[10px] font-semibold uppercase tracking-wider text-gray-500">Stock</p>
                                        <span x-show="product.is_variable" class="text-sm font-bold text-blue-600">Variable</span>
                                        <p x-show="!product.is_variable" class="text-sm font-bold text-gray-900">
                                            <span x-text="product.product_quantity"></span>
                                            <span class="text-[11px] font-medium text-gray-500">unités</span>
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between border-t border-gray-100 pt-4">
                                    <span class="text-xs text-gray-400" x-text="formatDate(product.created_at)"></span>
                                    <a
                                        :href="detailBaseUrl.replace('__URL__', encodeURIComponent(product.product_url))"
                                        class="inline-flex h-9 items-center gap-1.5 rounded-lg bg-[#ed7e0f]/10 px-4 text-xs font-medium text-[#ed7e0f] transition hover:bg-[#ed7e0f]/20"
                                    >
                                        <x-admin.icon name="eye" class="h-4 w-4" />
                                        Voir
                                    </a>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
@endsection
