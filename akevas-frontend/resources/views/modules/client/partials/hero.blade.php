@php
    $sellerUrl = 'https://' . config('akevas.domains.seller');
    $deliveryUrl = 'https://' . config('akevas.domains.delivery');

    $heroShops = !empty($profileShops ?? []) ? $profileShops : ($shops ?? []);

    $slides = [
        [
            'badge' => 'Vendeur',
            'title' => 'Devenez Vendeur',
            'description' => 'Lancez votre boutique en ligne et développez votre business avec nous',
            'cta' => 'Créer mon compte vendeur',
            'href' => $sellerUrl,
            'image' => asset('images/seller.png'),
            'bg' => 'bg-[#9A3412]',
            'type' => 'seller',
        ],
        [
            'badge' => 'Livreur',
            'title' => 'Devenir Livreur',
            'description' => 'Rejoignez notre équipe de livraison et gagnez en flexibilité',
            'cta' => 'Devenir livreur',
            'href' => $deliveryUrl,
            'image' => asset('images/delivery-slider.png'),
            'bg' => 'bg-[#ed7e0f]',
            'type' => 'delivery',
        ],
        [
            'badge' => 'Marketplace',
            'title' => 'Découvrez Notre Marketplace',
            'description' => 'Des milliers de produits de qualité à portée de clic',
            'cta' => 'Explorer les boutiques',
            'href' => url('/shops'),
            'image' => asset('images/marketplace.jpg'),
            'bg' => 'bg-gradient-to-r from-[#9A3412] to-[#ed7e0f]',
            'type' => 'marketplace',
        ],
    ];
@endphp

<section
    class="w-full bg-[#F8F9FC] pt-0 pb-0 md:pt-7 md:pb-14"
    x-data="{
        current: 0,
        total: {{ count($slides) }},
        paused: false,
        start() {
            setInterval(() => {
                if (!this.paused) {
                    this.current = (this.current + 1) % this.total;
                }
            }, 8000);
        },
        go(index) {
            this.current = index;
        }
    }"
    x-init="start()"
>
    {{-- VERSION MOBILE (calquée sur StoreHero.tsx : un seul slide visible dans h-[480px]) --}}
    <div class="relative h-[480px] w-full overflow-hidden md:hidden">
        @foreach($slides as $index => $slide)
            <div
                x-show="current === {{ $index }}"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @if($index !== 0) x-cloak @endif
                class="absolute inset-0 h-full w-full {{ $slide['bg'] }}"
            >
                <div class="pointer-events-none absolute inset-0 z-0 bg-gradient-to-b from-black/40 via-transparent to-black/20"></div>

                <div class="relative z-10 flex h-full flex-col px-5 pt-5 pb-11 text-white sm:px-6 sm:pt-6">
                    <span class="mb-3 self-start rounded-full bg-white/15 px-3 py-1 text-xs font-medium text-white/95">
                        {{ $slide['badge'] }}
                    </span>

                    <div class="flex flex-1 flex-col justify-between">
                        <div>
                            <h1 class="mb-2 text-xl font-bold leading-snug tracking-tight text-white sm:text-2xl">
                                {{ $slide['title'] }}
                            </h1>
                            <p class="text-xs leading-relaxed text-white/85 sm:text-sm">
                                {{ $slide['description'] }}
                            </p>
                        </div>

                        <div class="my-4 h-44 sm:h-48">
                            @if(!empty($heroShops))
                                <div class="grid h-full grid-cols-2 gap-3">
                                    @foreach(array_slice($heroShops, 0, 4) as $shopTile)
                                        @php
                                            $tileId = $shopTile['id'] ?? $shopTile['shop_id'] ?? $shopTile['url'] ?? '';
                                            $tileImg = $shopTile['shop_profile'] ?? $shopTile['profile'] ?? asset('images/favicon.png');
                                            $tileName = $shopTile['shop_name'] ?? 'Boutique Akevas';
                                        @endphp
                                        <a href="{{ route('client.shops.show', ['id' => $tileId]) }}" wire:navigate class="relative h-full overflow-hidden rounded-xl bg-white/10 shadow-md">
                                            <img src="{{ $tileImg }}" alt="{{ $tileName }}" class="h-full w-full object-cover" loading="lazy" decoding="async">
                                        </a>
                                    @endforeach
                                </div>
                            @else
                                <div class="flex h-full items-center justify-center">
                                    <img src="{{ $slide['image'] }}" alt="{{ $slide['title'] }}" class="max-h-full w-auto object-contain" loading="lazy" decoding="async">
                                </div>
                            @endif
                        </div>

                        <a
                            href="{{ $slide['href'] }}"
                            class="inline-flex w-full items-center justify-center rounded-xl bg-white px-5 py-3 text-sm font-semibold text-[#ed7e0f] shadow-md transition active:scale-95"
                        >
                            {{ $slide['cta'] }}
                        </a>
                    </div>
                </div>
            </div>
        @endforeach

        {{-- Dots mobile --}}
        <div class="absolute bottom-3 left-1/2 z-20 flex -translate-x-1/2 gap-2">
            @foreach($slides as $index => $slide)
                <button
                    type="button"
                    @click="go({{ $index }})"
                    :class="current === {{ $index }} ? 'w-6 bg-white' : 'w-2 bg-white/50'"
                    class="h-2 rounded-full transition-all duration-300"
                    aria-label="Slide {{ $index + 1 }}"
                ></button>
            @endforeach
        </div>
    </div>

    {{-- VERSION DESKTOP (2 colonnes asymétriques alignées sur max-w-[1440px]) --}}
    <div class="mx-auto hidden max-w-[1440px] items-stretch gap-5 px-4 sm:px-6 md:flex lg:px-8">
        {{-- Colonne gauche (~73%) : Slider Principal --}}
        <div
            class="relative h-[380px] w-full overflow-hidden rounded-3xl lg:w-[73%]"
            @mouseenter="paused = true"
            @mouseleave="paused = false"
        >
            @foreach($slides as $index => $slide)
                <div
                    x-show="current === {{ $index }}"
                    x-transition:enter="transition ease-out duration-400"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition ease-in duration-300"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    @if($index !== 0) x-cloak @endif
                    class="absolute inset-0 {{ $slide['bg'] }}"
                >
                    @if($slide['type'] === 'marketplace')
                        <div class="flex h-full items-center">
                            <div class="flex w-1/2 flex-col justify-center p-8 lg:p-10">
                                <h1 class="text-2xl font-bold leading-tight text-white md:text-3xl xl:text-4xl">{{ $slide['title'] }}</h1>
                                <p class="mt-3 text-sm leading-relaxed text-white/85 lg:text-base">{{ $slide['description'] }}</p>
                                <a
                                    href="{{ $slide['href'] }}"
                                    class="mt-6 w-fit rounded-full bg-white px-7 py-3 text-sm font-semibold text-[#ed7e0f] shadow-sm transition hover:bg-slate-50"
                                >
                                    {{ $slide['cta'] }}
                                </a>
                            </div>
                            <div class="flex h-full w-1/2 items-center justify-center pr-6">
                                @if(!empty($heroShops))
                                    <div class="grid grid-cols-3 gap-3 p-4">
                                        @foreach(array_slice($heroShops, 0, 6) as $shopTile)
                                            @php
                                                $tileId = $shopTile['id'] ?? $shopTile['shop_id'] ?? $shopTile['url'] ?? '';
                                                $tileImg = $shopTile['shop_profile'] ?? $shopTile['profile'] ?? asset('images/favicon.png');
                                                $tileName = $shopTile['shop_name'] ?? 'Boutique Akevas';
                                            @endphp
                                            <a
                                                href="{{ route('client.shops.show', ['id' => $tileId]) }}"
                                                wire:navigate
                                                title="{{ $tileName }}"
                                                class="group/tile relative aspect-square overflow-hidden rounded-xl bg-white/10 shadow-md ring-1 ring-white/20"
                                            >
                                                <img
                                                    src="{{ $tileImg }}"
                                                    alt="{{ $tileName }}"
                                                    class="h-full w-full object-cover transition duration-300 group-hover/tile:scale-110"
                                                    loading="lazy"
                                                >
                                                <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent opacity-0 transition-opacity duration-300 group-hover/tile:opacity-100"></div>
                                            </a>
                                        @endforeach
                                    </div>
                                @else
                                    <img src="{{ $slide['image'] }}" alt="{{ $slide['title'] }}" class="max-h-72 rounded-2xl object-cover shadow-lg">
                                @endif
                            </div>
                        </div>
                    @else
                        <div
                            class="flex h-full items-center"
                            style="background-image: url('{{ $slide['image'] }}'); background-position: right bottom; background-size: contain; background-repeat: no-repeat;"
                        >
                            <div class="flex w-3/5 flex-col justify-center p-8 lg:p-10">
                                <h1 class="text-2xl font-bold leading-tight text-white md:text-3xl xl:text-4xl">{{ $slide['title'] }}</h1>
                                <p class="mt-3 max-w-md text-sm leading-relaxed text-white/85 lg:text-base">{{ $slide['description'] }}</p>
                                <a
                                    href="{{ $slide['href'] }}"
                                    class="mt-6 w-fit rounded-full bg-white px-7 py-3 text-sm font-semibold text-[#ed7e0f] shadow-sm transition hover:bg-slate-50"
                                >
                                    {{ $slide['cta'] }}
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach

            {{-- Contrôles dots en bas au centre --}}
            <div class="absolute bottom-4 left-1/2 z-20 flex -translate-x-1/2 gap-2">
                @foreach($slides as $index => $slide)
                    <button
                        type="button"
                        @click="go({{ $index }})"
                        :class="current === {{ $index }} ? 'w-6 bg-white' : 'w-2 bg-white/50 hover:bg-white/80'"
                        class="h-2 rounded-full transition-all duration-300"
                        aria-label="Aller à la slide {{ $index + 1 }}"
                    ></button>
                @endforeach
            </div>
        </div>

        {{-- Colonne droite (~27%) : Carte promotionnelle Marketplace fixe --}}
        <div class="hidden h-[380px] lg:block lg:w-[27%]">
            <div class="group relative h-full w-full overflow-hidden rounded-3xl bg-pink-300 shadow-sm transition duration-300 hover:scale-[1.01]">
                <img
                    src="{{ asset('images/marketplace.jpg') }}"
                    alt="Découvrez notre marketplace de boutiques"
                    class="absolute inset-0 h-full w-full object-cover object-top transition duration-500 group-hover:scale-105"
                >
                <div class="absolute inset-x-0 bottom-0 z-20 rounded-b-3xl bg-black/25 p-5 text-center backdrop-blur-md">
                    <p class="mb-3.5 text-sm font-medium leading-snug text-white">
                        Découvrez notre marketplace de boutiques
                    </p>
                    <a
                        href="{{ url('/shops') }}"
                        class="block w-full rounded-full bg-white px-6 py-2.5 text-sm font-semibold text-slate-900 shadow-md transition hover:bg-slate-100"
                    >
                        En savoir plus
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
