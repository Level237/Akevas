@php
    $minPrice = $filters['min_price'] ?? '';
    $maxPrice = $filters['max_price'] ?? '';
    $activeMode = $filters['mode'] ?? 'normal';
    $activeGender = $filters['gender'] ?? '';
    $activeCategories = $filters['categories'] ?? [];
    $activeColors = $filters['colors'] ?? [];
    $activeSort = $filters['sort'] ?? 'popular';

    $pricePresets = [
        ['label' => '0 – 10k CFA', 'min' => 0, 'max' => 10000],
        ['label' => '10k – 25k CFA', 'min' => 10000, 'max' => 25000],
        ['label' => '25k – 50k CFA', 'min' => 25000, 'max' => 50000],
        ['label' => '50k – 100k CFA', 'min' => 50000, 'max' => 100000],
        ['label' => '100k – 250k CFA', 'min' => 100000, 'max' => 250000],
        ['label' => '250k – 500k CFA', 'min' => 250000, 'max' => 500000],
        ['label' => '+ 500k CFA', 'min' => 500000, 'max' => ''],
    ];

    $colorSwatches = [
        ['name' => 'Noir', 'hex' => '#111827'],
        ['name' => 'Blanc', 'hex' => '#ffffff'],
        ['name' => 'Rouge', 'hex' => '#ef4444'],
        ['name' => 'Bleu', 'hex' => '#3b82f6'],
        ['name' => 'Vert', 'hex' => '#22c55e'],
        ['name' => 'Jaune', 'hex' => '#eab308'],
        ['name' => 'Orange', 'hex' => '#ed7e0f'],
        ['name' => 'Rose', 'hex' => '#ec4899'],
    ];

    $genderOptions = !empty($genders)
        ? $genders
        : [
            ['id' => 1, 'gender_name' => 'Homme'],
            ['id' => 2, 'gender_name' => 'Femme'],
            ['id' => 3, 'gender_name' => 'Enfant'],
            ['id' => 4, 'gender_name' => 'Mixte'],
        ];
@endphp

<div class="mx-auto max-w-[1280px] px-4 py-6 sm:px-6 lg:px-8" x-data="{ viewMode: 'grid' }">
    {{-- Barre supérieure : Tri + Switch Grille / Liste --}}
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <form method="GET" action="{{ route('client.products.index') }}" class="inline-flex items-center">
                @if($minPrice !== '') <input type="hidden" name="min_price" value="{{ $minPrice }}"> @endif
                @if($maxPrice !== '') <input type="hidden" name="max_price" value="{{ $maxPrice }}"> @endif
                @if($activeGender !== '') <input type="hidden" name="gender" value="{{ $activeGender }}"> @endif
                @if($activeMode === 'wholesale') <input type="hidden" name="mode" value="wholesale"> @endif
                @foreach($activeCategories as $catId)
                    <input type="hidden" name="categories[]" value="{{ $catId }}">
                @endforeach
                @foreach($activeColors as $col)
                    <input type="hidden" name="colors[]" value="{{ $col }}">
                @endforeach
                <select
                    name="sort"
                    onchange="this.form.submit()"
                    class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 shadow-2xs focus:border-[#ed7e0f] focus:outline-none"
                >
                    <option value="popular" @selected($activeSort === 'popular')>Plus populaires</option>
                    <option value="price_asc" @selected($activeSort === 'price_asc')>Prix croissant</option>
                    <option value="price_desc" @selected($activeSort === 'price_desc')>Prix décroissant</option>
                </select>
            </form>

            <div class="inline-flex items-center rounded-xl border border-slate-200 bg-white p-0.5 shadow-2xs">
                <button
                    type="button"
                    @click="viewMode = 'grid'"
                    :class="viewMode === 'grid' ? 'bg-slate-100 text-slate-900' : 'text-slate-400 hover:text-slate-700'"
                    class="rounded-lg p-1.5 transition"
                    aria-label="Vue grille"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" /></svg>
                </button>
                <button
                    type="button"
                    @click="viewMode = 'list'"
                    :class="viewMode === 'list' ? 'bg-slate-100 text-slate-900' : 'text-slate-400 hover:text-slate-700'"
                    class="rounded-lg p-1.5 transition"
                    aria-label="Vue liste"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0ZM3.75 12h.007v.008H3.75V12Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm-.375 5.25h.007v.008H3.75v-.008Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" /></svg>
                </button>
            </div>
        </div>

        @if($minPrice !== '' || $maxPrice !== '' || $activeMode === 'wholesale' || $activeGender !== '' || !empty($activeCategories) || !empty($activeColors))
            <a href="{{ route('client.products.index') }}" wire:navigate class="text-xs font-semibold text-[#ed7e0f] hover:underline">
                Réinitialiser les filtres
            </a>
        @endif
    </div>

    {{-- Grille principale : Sidebar Filtres à gauche (3 cols) + Produits Infinite Scroll à droite (9 cols) --}}
    <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12">
        {{-- SIDEBAR FILTRES À GAUCHE --}}
        <aside class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs lg:sticky lg:top-28 lg:col-span-3">
            <form method="GET" action="{{ route('client.products.index') }}" class="space-y-5" x-data="{ openMode: true, openGender: true, openPrice: true, openCats: true, openColors: true }">
                <input type="hidden" name="sort" value="{{ $activeSort }}">

                <h1 class="text-base font-bold text-slate-900">Filtres</h1>

                {{-- 1. Mode de vente --}}
                <div class="border-t border-slate-100 pt-4">
                    <button type="button" @click="openMode = !openMode" class="flex w-full items-center justify-between text-sm font-semibold text-slate-800">
                        <span>Mode de vente</span>
                        <svg :class="openMode ? 'rotate-180' : ''" class="h-4 w-4 text-slate-400 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg>
                    </button>
                    <div x-show="openMode" class="mt-3 grid grid-cols-2 gap-2">
                        <label class="cursor-pointer rounded-xl border px-3 py-2 text-center text-xs font-semibold transition {{ $activeMode === 'normal' ? 'border-[#ed7e0f] bg-orange-50/70 text-[#ed7e0f]' : 'border-slate-200 text-slate-700 hover:border-slate-300' }}">
                            <input type="radio" name="mode" value="normal" class="sr-only" @checked($activeMode === 'normal') onchange="this.form.submit()">
                            Prix normal
                        </label>
                        <label class="cursor-pointer rounded-xl border px-3 py-2 text-center text-xs font-semibold transition {{ $activeMode === 'wholesale' ? 'border-[#ed7e0f] bg-orange-50/70 text-[#ed7e0f]' : 'border-slate-200 text-slate-700 hover:border-slate-300' }}">
                            <input type="radio" name="mode" value="wholesale" class="sr-only" @checked($activeMode === 'wholesale') onchange="this.form.submit()">
                            Prix de gros
                        </label>
                    </div>
                </div>

                {{-- 2. Genre --}}
                <div class="border-t border-slate-100 pt-4">
                    <button type="button" @click="openGender = !openGender" class="flex w-full items-center justify-between text-sm font-semibold text-slate-800">
                        <span>Genre</span>
                        <svg :class="openGender ? 'rotate-180' : ''" class="h-4 w-4 text-slate-400 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg>
                    </button>
                    <div x-show="openGender" class="mt-3 flex flex-wrap gap-1.5">
                        @foreach($genderOptions as $g)
                            @php
                                $gVal = (string) ($g['id'] ?? '');
                                $gLabel = $g['gender_name'] ?? $g['name'] ?? '';
                            @endphp
                            <label class="cursor-pointer rounded-lg border px-2.5 py-1.5 text-xs font-medium transition {{ (string) $activeGender === $gVal ? 'border-[#ed7e0f] bg-orange-50 text-[#ed7e0f] font-semibold' : 'border-slate-200 text-slate-700 hover:border-slate-300' }}">
                                <input type="radio" name="gender" value="{{ $gVal }}" class="sr-only" @checked((string) $activeGender === $gVal) onchange="this.form.submit()">
                                {{ $gLabel }}
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- 3. Prix + tranches rapides --}}
                <div class="border-t border-slate-100 pt-4">
                    <button type="button" @click="openPrice = !openPrice" class="flex w-full items-center justify-between text-sm font-semibold text-slate-800">
                        <span>Prix</span>
                        <svg :class="openPrice ? 'rotate-180' : ''" class="h-4 w-4 text-slate-400 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg>
                    </button>
                    <div x-show="openPrice" class="mt-3 space-y-3">
                        <div class="grid grid-cols-2 gap-2">
                            <input type="number" name="min_price" min="0" value="{{ $minPrice }}" placeholder="0 CFA" class="w-full rounded-xl border border-orange-200 px-2.5 py-1.5 text-center text-xs font-semibold text-[#ed7e0f] placeholder:text-slate-400 focus:border-[#ed7e0f] focus:outline-none">
                            <input type="number" name="max_price" min="0" value="{{ $maxPrice }}" placeholder="500 000 CFA" class="w-full rounded-xl border border-orange-200 px-2.5 py-1.5 text-center text-xs font-semibold text-[#ed7e0f] placeholder:text-slate-400 focus:border-[#ed7e0f] focus:outline-none">
                        </div>

                        <div class="grid grid-cols-2 gap-1.5">
                            @foreach($pricePresets as $preset)
                                @php $presetActive = (string) $minPrice === (string) $preset['min'] && (string) $maxPrice === (string) $preset['max']; @endphp
                                <a
                                    href="{{ route('client.products.index', array_filter([
                                        'min_price' => $preset['min'],
                                        'max_price' => $preset['max'],
                                        'mode' => $activeMode === 'wholesale' ? 'wholesale' : null,
                                        'gender' => $activeGender ?: null,
                                        'categories' => !empty($activeCategories) ? $activeCategories : null,
                                        'colors' => !empty($activeColors) ? $activeColors : null,
                                        'sort' => $activeSort !== 'popular' ? $activeSort : null,
                                    ], fn ($v) => $v !== null && $v !== '')) }}"
                                    wire:navigate
                                    class="rounded-lg border px-2 py-1.5 text-center text-[11px] font-medium transition {{ $presetActive ? 'border-[#ed7e0f] bg-orange-50 text-[#ed7e0f] font-semibold' : 'border-slate-200 text-slate-600 hover:border-slate-300' }}"
                                >
                                    {{ $preset['label'] }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- 4. Catégories --}}
                @if(!empty($categories))
                    <div class="border-t border-slate-100 pt-4">
                        <button type="button" @click="openCats = !openCats" class="flex w-full items-center justify-between text-sm font-semibold text-slate-800">
                            <span>Catégories</span>
                            <svg :class="openCats ? 'rotate-180' : ''" class="h-4 w-4 text-slate-400 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg>
                        </button>
                        <div x-show="openCats" class="mt-3 max-h-44 space-y-1.5 overflow-y-auto pr-1 text-xs">
                            @foreach($categories as $cat)
                                @php $cid = (string) ($cat['id'] ?? ''); @endphp
                                <label class="flex cursor-pointer items-center gap-2 rounded-lg px-1.5 py-1 text-slate-700 hover:bg-slate-50">
                                    <input type="checkbox" name="categories[]" value="{{ $cid }}" @checked(in_array($cid, $activeCategories, true)) class="rounded border-slate-300 text-[#ed7e0f] focus:ring-[#ed7e0f]">
                                    <span class="truncate">{{ $cat['category_name'] ?? $cat['name'] ?? '' }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- 5. Couleur --}}
                <div class="border-t border-slate-100 pt-4">
                    <button type="button" @click="openColors = !openColors" class="flex w-full items-center justify-between text-sm font-semibold text-slate-800">
                        <span>Couleur</span>
                        <svg :class="openColors ? 'rotate-180' : ''" class="h-4 w-4 text-slate-400 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg>
                    </button>
                    <div x-show="openColors" class="mt-3 flex flex-wrap gap-2">
                        @foreach($colorSwatches as $swatch)
                            @php $isColorChecked = in_array($swatch['name'], $activeColors, true); @endphp
                            <label title="{{ $swatch['name'] }}" class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-full border-2 transition {{ $isColorChecked ? 'border-[#ed7e0f] scale-110' : 'border-slate-200 hover:scale-105' }}">
                                <input type="checkbox" name="colors[]" value="{{ $swatch['name'] }}" class="sr-only" @checked($isColorChecked)>
                                <span class="h-5 w-5 rounded-full border border-black/10" style="background-color: {{ $swatch['hex'] }};"></span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <button type="submit" class="w-full rounded-xl bg-[#ed7e0f] px-4 py-2.5 text-xs font-bold text-white shadow-xs transition hover:bg-[#d66a00]">
                    Appliquer les filtres
                </button>
            </form>
        </aside>

        {{-- GRILLE PRODUITS + INFINITE SCROLL --}}
        <div class="space-y-6 lg:col-span-9">
            @if(empty($products))
                <div class="rounded-2xl border border-slate-200 bg-white p-12 text-center text-sm text-slate-500">
                    Aucun produit ne correspond à vos filtres pour le moment.
                </div>
            @else
                <div
                    :class="viewMode === 'grid'
                        ? 'grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3'
                        : 'space-y-4'"
                >
                    @foreach($products as $product)
                        @php
                            $pUrl = $product['product_url'] ?? $product['id'] ?? '';
                            $pName = $product['product_name'] ?? 'Produit';
                            $pImg = $product['product_profile'] ?? asset('images/favicon.png');
                            $pStock = $product['product_quantity'] ?? 0;

                            $swatches = [];
                            $variations = is_array($product['variations'] ?? null) ? $product['variations'] : [];
                            foreach ($variations as $var) {
                                $hex = $var['color']['hex'] ?? null;
                                if ($hex && !isset($swatches[$hex]) && count($swatches) < 4) {
                                    $swatches[$hex] = $var['color']['name'] ?? '';
                                }
                            }

                            $displayPrice = (float) ($product['product_price'] ?? 0);
                        @endphp

                        <div
                            wire:key="prod-{{ $product['id'] ?? $loop->index }}"
                            :class="viewMode === 'list' ? 'flex items-center gap-5' : 'flex flex-col'"
                            class="group overflow-hidden rounded-2xl border border-slate-200/70 bg-white p-4 shadow-xs transition hover:shadow-md"
                        >
                            <a
                                href="{{ route('client.products.show', ['productUrl' => $pUrl]) }}"
                                wire:navigate
                                :class="viewMode === 'list' ? 'h-32 w-32 shrink-0' : 'h-52 w-full'"
                                class="relative block overflow-hidden rounded-xl bg-white"
                            >
                                <img
                                    src="{{ $pImg }}"
                                    alt="{{ $pName }}"
                                    class="h-full w-full object-contain transition duration-300 group-hover:scale-105"
                                    loading="lazy"
                                    decoding="async"
                                >

                                @if(!empty($swatches))
                                    <div class="absolute bottom-2.5 left-1/2 flex -translate-x-1/2 items-center gap-1.5 rounded-full bg-white px-3 py-1.5 shadow-md ring-1 ring-slate-100">
                                        @foreach($swatches as $hex => $cName)
                                            <span title="{{ $cName }}" class="h-3.5 w-3.5 rounded-full border border-slate-200" style="background-color: {{ $hex }};"></span>
                                        @endforeach
                                    </div>
                                @endif
                            </a>

                            <div class="mt-3 flex flex-1 flex-col justify-between">
                                <div>
                                    <a href="{{ route('client.products.show', ['productUrl' => $pUrl]) }}" wire:navigate class="block truncate text-sm font-semibold text-slate-900 hover:text-[#ed7e0f]">
                                        {{ $pName }}
                                    </a>
                                    <p class="mt-1 text-xs text-slate-500">
                                        Stock: {{ $pStock }} disponibles
                                    </p>
                                </div>

                                <div class="mt-3.5 flex items-center justify-between gap-2">
                                    <span class="text-sm font-bold text-slate-900 sm:text-base">
                                        {{ $displayPrice > 0 ? number_format($displayPrice, 0, ',', ' ') . ' Fcfa' : 'Voir prix' }}
                                    </span>
                                    <button
                                        type="button"
                                        x-on:click="Livewire.dispatch('quick-add-to-cart', { product: @js($product) })"
                                        class="shrink-0 rounded-lg bg-[#ed7e0f] px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-[#d66a00]"
                                    >
                                        Ajouter au panier
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Sentinelle Infinite Scroll (Loader visuel uniquement, sans texte) --}}
                @if($hasMorePages)
                    <div
                        class="py-6"
                        x-data="{
                            observe() {
                                const observer = new IntersectionObserver((entries) => {
                                    entries.forEach((entry) => {
                                        if (entry.isIntersecting) {
                                            $wire.loadMore();
                                        }
                                    });
                                }, { rootMargin: '250px' });
                                observer.observe($el);
                            }
                        }"
                        x-init="observe()"
                    >
                        {{-- Cartes skeleton animées pendant le chargement --}}
                        <div wire:loading.grid wire:target="loadMore" class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                            @for($s = 0; $s < 3; $s++)
                                <div class="animate-pulse overflow-hidden rounded-2xl border border-slate-200/70 bg-white p-4">
                                    <div class="h-52 w-full rounded-xl bg-slate-200"></div>
                                    <div class="mt-4 h-4 w-3/4 rounded bg-slate-200"></div>
                                    <div class="mt-2 h-3 w-1/3 rounded bg-slate-100"></div>
                                    <div class="mt-4 flex items-center justify-between">
                                        <div class="h-5 w-20 rounded bg-slate-200"></div>
                                        <div class="h-8 w-28 rounded-lg bg-slate-200"></div>
                                    </div>
                                </div>
                            @endfor
                        </div>

                        {{-- Spinner discret au repos avant intersection --}}
                        <div wire:loading.remove wire:target="loadMore" class="flex justify-center py-2">
                            <span class="h-7 w-7 animate-spin rounded-full border-[3px] border-[#ed7e0f]/25 border-t-[#ed7e0f]" aria-label="Chargement"></span>
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
