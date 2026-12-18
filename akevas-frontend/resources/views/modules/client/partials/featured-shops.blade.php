<section class="w-full bg-[#6e0a13] py-10 text-white sm:py-14" x-data>
    <div class="mx-auto max-w-[1440px] px-4 sm:px-6 lg:px-8">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight sm:text-3xl">Boutiques en vedette</h2>
                <p class="mt-1 text-sm text-white/80 sm:text-base">Découvrez les boutiques vérifiées qui font vibrer Akevas</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="hidden items-center gap-2 sm:flex">
                    <button
                        type="button"
                        @click="$refs.shopsTrack.scrollBy({ left: -320, behavior: 'smooth' })"
                        class="rounded-full bg-white/10 p-2.5 transition hover:bg-white/20"
                        aria-label="Boutiques précédentes"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" /></svg>
                    </button>
                    <button
                        type="button"
                        @click="$refs.shopsTrack.scrollBy({ left: 320, behavior: 'smooth' })"
                        class="rounded-full bg-white/10 p-2.5 transition hover:bg-white/20"
                        aria-label="Boutiques suivantes"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                    </button>
                </div>
                <a href="{{ url('/shops') }}" class="inline-flex items-center text-sm font-semibold text-amber-300 hover:underline">
                    Voir toutes les boutiques
                    <svg class="ml-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                </a>
            </div>
        </div>

        @if(empty($shops))
            <div class="rounded-2xl border border-white/15 bg-white/5 px-6 py-10 text-center text-sm text-white/80">
                Les boutiques en vedette apparaîtront ici dès que l'API sera connectée.
            </div>
        @else
            <div
                x-ref="shopsTrack"
                class="no-scrollbar flex snap-x snap-mandatory gap-4 overflow-x-auto pb-2"
            >
                @foreach($shops as $shop)
                    @php
                        $shopId = $shop['shop_id'] ?? $shop['id'] ?? '';
                        $shopName = $shop['shop_name'] ?? 'Boutique';
                        $shopProfile = $shop['shop_profile'] ?? asset('images/favicon.png');
                        $shopTown = $shop['town'] ?? 'Cameroun';
                        $productsCount = (int) ($shop['products_count'] ?? 0);
                        $rating = (float) ($shop['review_average'] ?? 0);
                    @endphp
                    <a
                        href="{{ url('/shop/' . $shopId) }}"
                        class="group w-[220px] shrink-0 snap-start overflow-hidden rounded-2xl bg-white text-slate-900 shadow-md transition duration-300 hover:-translate-y-1 hover:shadow-xl sm:w-[250px]"
                    >
                        <div class="relative aspect-[4/3] overflow-hidden bg-slate-100">
                            <img
                                src="{{ $shopProfile }}"
                                alt="{{ $shopName }}"
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                loading="lazy"
                            >
                            @if($rating > 0)
                                <span class="absolute right-2.5 top-2.5 inline-flex items-center gap-1 rounded-full bg-black/70 px-2.5 py-0.5 text-xs font-semibold text-amber-400 backdrop-blur-sm">
                                    ★ {{ number_format($rating, 1) }}
                                </span>
                            @endif
                        </div>
                        <div class="p-4">
                            <h3 class="truncate text-base font-bold text-slate-900 group-hover:text-[#ed7e0f]">
                                {{ $shopName }}
                            </h3>
                            <div class="mt-1.5 flex items-center justify-between text-xs text-slate-500">
                                <span class="truncate">{{ $shopTown }}</span>
                                <span class="shrink-0 font-medium text-slate-700">{{ $productsCount }} article{{ $productsCount > 1 ? 's' : '' }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>
