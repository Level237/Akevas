<section class="relative w-full bg-[#6e0a13] py-16 text-white sm:py-20" x-data>
    <div class="mx-auto max-w-[1440px] px-4 sm:px-6 lg:px-8">
        <div class="mb-10 flex flex-wrap items-end justify-between gap-4">
            <div>
                <span class="inline-block rounded-full bg-[#ed7e0f]/20 px-4 py-1 text-xs font-semibold text-[#ed7e0f]">
                    {{ $sectionBadge ?? 'Catégories' }}
                </span>
                <h2 class="mt-3 text-2xl font-bold tracking-tight sm:text-4xl">
                    {{ $sectionTitle ?? 'Découvrez nos catégories' }}
                </h2>
            </div>

            <div class="flex items-center gap-2">
                <button
                    type="button"
                    @click="$refs.categoriesTrack.scrollBy({ left: -324, behavior: 'smooth' })"
                    class="rounded-full bg-white/10 p-3 transition hover:bg-white/20 active:scale-95"
                    aria-label="Catégories précédentes"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" /></svg>
                </button>
                <button
                    type="button"
                    @click="$refs.categoriesTrack.scrollBy({ left: 324, behavior: 'smooth' })"
                    class="rounded-full bg-white/10 p-3 transition hover:bg-white/20 active:scale-95"
                    aria-label="Catégories suivantes"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                </button>
            </div>
        </div>

        @if(empty($categories))
            <div class="rounded-2xl border border-white/15 bg-white/5 px-6 py-10 text-center text-sm text-white/80">
                Les catégories apparaîtront ici dès que l'API sera connectée.
            </div>
        @else
            <div
                x-ref="categoriesTrack"
                class="no-scrollbar flex snap-x snap-mandatory gap-5 overflow-x-auto pb-4"
            >
                @foreach($categories as $category)
                    @php
                        $catUrl = $category['category_url'] ?? $category['id'] ?? '';
                        $catName = $category['category_name'] ?? $category['name'] ?? 'Catégorie';
                        $catImage = $category['category_profile'] ?? $category['image'] ?? asset('images/favicon.png');
                        $catDesc = $category['description'] ?? '';
                    @endphp
                    <a
                        href="{{ url('/c/' . $catUrl) }}"
                        class="group relative aspect-square w-[210px] shrink-0 snap-start overflow-hidden rounded-2xl bg-black/30 shadow-lg sm:w-[290px]"
                    >
                        <img
                            src="{{ $catImage }}"
                            alt="{{ $catName }}"
                            class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-110"
                            loading="lazy"
                            decoding="async"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/35 to-transparent"></div>
                        <div class="absolute inset-x-0 bottom-0 p-5">
                            <h3 class="text-lg font-bold text-white transition group-hover:-translate-y-1 sm:text-xl">
                                {{ $catName }}
                            </h3>
                            @if($catDesc)
                                <p class="mt-1 line-clamp-2 text-xs text-white/80 sm:text-sm">{{ $catDesc }}</p>
                            @endif
                            <span class="mt-3 inline-flex items-center text-xs font-semibold text-[#ed7e0f] sm:text-sm">
                                Explorer
                                <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>
