@extends('layouts.seller-public')

@section('title', 'Vendre sur Akevas — Espace Vendeur')

@section('content')
    {{-- Hero Section pleine largeur avec léger margin externe et bords arrondis --}}
    <div class="bg-white px-3 pb-3 sm:px-4 sm:pb-4">
        <section class="relative flex h-[calc(100svh-84px)] min-h-[540px] max-h-[820px] w-full items-center overflow-hidden rounded-2xl bg-[#141720] sm:rounded-3xl">
            {{-- Image de fond --}}
            <img
                src="{{ asset('images/hero-seller.jpg') }}"
                alt="Entrepreneure vendeuse sur Akevas"
                fetchpriority="high"
                class="absolute inset-0 h-full w-full object-cover object-[center_20%]"
            >

            {{-- Voile sombre progressif à gauche, transparent à droite --}}
            <div class="absolute inset-0 bg-gradient-to-r from-[#0e1525]/85 via-[#0e1525]/45 to-transparent"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent md:hidden"></div>

            {{-- Contenu aligné dans le même conteneur que le header --}}
            <div class="relative z-10 mx-auto w-full max-w-7xl px-6 sm:px-8 lg:px-12">
                <div class="max-w-[540px]">
                    {{-- Pilule double ton compacte --}}
                    <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/12 p-1 pr-3.5 backdrop-blur-md">
                        <span class="rounded-full bg-[#ed7e0f] px-2.5 py-0.5 text-xs font-bold text-white">50k+</span>
                        <span class="text-xs font-medium text-white/95">Vendeurs actifs sur Akevas.</span>
                    </div>

                    <h1 class="text-3xl font-semibold leading-[1.1] tracking-tight text-white sm:text-5xl lg:text-[52px]">
                        Développez votre business avec Akevas
                    </h1>

                    <p class="mt-3 max-w-md text-xs leading-relaxed text-white/85 sm:text-sm">
                        Rejoignez la marketplace qui connecte plus de 2 millions d'acheteurs à des vendeurs de confiance
                    </p>

                    {{-- CTA simple --}}
                    <div class="mt-6">
                        <a
                            href="{{ route('seller.register.personal') }}"
                            class="inline-flex items-center gap-2.5 rounded-full bg-[#ed7e0f] px-7 py-3.5 text-sm font-semibold text-white shadow-lg shadow-black/20 transition hover:bg-[#d97009]"
                        >
                            <span>Commencer maintenant</span>
                            <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </div>

    {{-- Section 2 : Avantages (3 cartes épurées) --}}
    <section id="avantages" class="bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-6 sm:px-8 lg:px-12">
            <div class="mb-10 flex flex-col justify-between gap-4 md:flex-row md:items-end">
                <div class="max-w-xl">
                    <span class="inline-flex items-center rounded-full bg-slate-100 px-3.5 py-1 text-xs font-medium text-slate-700">
                        Pourquoi choisir Akevas
                    </span>
                    <h2 class="mt-3 text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl lg:text-4xl">
                        Tout ce qu'il faut pour vendre sereinement
                    </h2>
                </div>
                <p class="max-w-md text-sm leading-relaxed text-slate-600">
                    Des outils pensés pour les commerçants camerounais : visibilité nationale, livraison suivie et paiements fiables.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                <div class="rounded-2xl border border-slate-200/70 bg-[#F7F8FA] p-7 transition hover:border-slate-300/80 sm:p-8">
                    <div class="mb-5 flex h-11 w-11 items-center justify-center rounded-full border border-slate-200/80 bg-white text-[#ed7e0f]">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-slate-900">Vendez sans limites</h3>
                    <p class="mt-2.5 text-sm leading-relaxed text-slate-600">
                        Accédez à des millions de clients potentiels et développez votre activité sans contraintes géographiques.
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200/70 bg-[#F7F8FA] p-7 transition hover:border-slate-300/80 sm:p-8">
                    <div class="mb-5 flex h-11 w-11 items-center justify-center rounded-full border border-slate-200/80 bg-white text-[#ed7e0f]">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-slate-900">Logistique simplifiée</h3>
                    <p class="mt-2.5 text-sm leading-relaxed text-slate-600">
                        Profitez de notre réseau de livraison optimisé et de nos outils de gestion des commandes intégrés.
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200/70 bg-[#F7F8FA] p-7 transition hover:border-slate-300/80 sm:p-8">
                    <div class="mb-5 flex h-11 w-11 items-center justify-center rounded-full border border-slate-200/80 bg-white text-[#ed7e0f]">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-slate-900">Paiements sécurisés</h3>
                    <p class="mt-2.5 text-sm leading-relaxed text-slate-600">
                        Recevez vos paiements de manière rapide et sécurisée tous les 7 jours.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 3 : Mise en avant éditoriale --}}
    <section class="bg-white py-12 sm:py-16">
        <div class="mx-auto max-w-7xl px-6 sm:px-8 lg:px-12">
            <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-14">
                <div class="lg:col-span-6">
                    <div class="overflow-hidden rounded-2xl bg-slate-100 sm:rounded-3xl">
                        <img
                            src="{{ asset('images/vendor.jpg') }}"
                            alt="Vendeur sur Akevas"
                            class="aspect-[4/3] w-full object-cover"
                        >
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <span class="inline-flex items-center rounded-full bg-slate-100 px-3.5 py-1 text-xs font-medium text-slate-700">
                        Votre boutique en ligne
                    </span>

                    <h2 class="mt-3 text-2xl font-semibold leading-tight tracking-tight text-slate-900 sm:text-3xl lg:text-4xl">
                        Transformez votre passion en succès commercial
                    </h2>

                    <p class="mt-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                        Que vous soyez artisan, créateur ou commerçant, Akevas vous offre tous les outils nécessaires pour développer votre activité en ligne. Profitez de notre marketplace en pleine croissance et atteignez des millions de clients potentiels.
                    </p>

                    <ul class="mt-6 space-y-3 border-t border-slate-100 pt-6 text-sm text-slate-700">
                        <li class="flex items-center gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-orange-50 text-[#ed7e0f]">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                            </span>
                            <span>Inscription gratuite et rapide</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-orange-50 text-[#ed7e0f]">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                            </span>
                            <span>Commission compétitive</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-orange-50 text-[#ed7e0f]">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                            </span>
                            <span>Support dédié 7j/7</span>
                        </li>
                    </ul>

                    <div class="mt-7">
                        <a
                            href="{{ route('seller.register.personal') }}"
                            class="inline-flex items-center gap-2.5 rounded-full bg-[#ed7e0f] px-7 py-3.5 text-sm font-semibold text-white transition hover:bg-[#d97009]"
                        >
                            <span>Commencer maintenant</span>
                            <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 4 : Chiffres clés (carte encadrée cohérente avec le Hero) --}}
    <div class="bg-white px-3 py-6 sm:px-4 sm:py-8">
        <section class="w-full overflow-hidden rounded-2xl bg-[#0e1525] py-14 sm:rounded-3xl sm:py-16">
            <div class="mx-auto max-w-7xl px-6 sm:px-8 lg:px-12">
                <div class="grid grid-cols-2 gap-y-10 text-center md:grid-cols-4 md:divide-x md:divide-white/10">
                    @foreach ([
                        ['value' => '2M+', 'label' => 'Clients actifs'],
                        ['value' => '50k+', 'label' => 'Vendeurs satisfaits'],
                        ['value' => '500M+', 'label' => 'Ventes mensuelles'],
                        ['value' => '24/7', 'label' => 'Support dédié'],
                    ] as $stat)
                        <div class="px-4">
                            <h3 class="text-3xl font-semibold tracking-tight text-white tabular-nums sm:text-4xl lg:text-[44px]">
                                {{ $stat['value'] }}
                            </h3>
                            <p class="mt-2 text-xs font-medium text-slate-300 sm:text-sm">{{ $stat['label'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </div>

    {{-- Section 5 : CTA final sobre --}}
    <section class="bg-white py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-6 sm:px-8 lg:px-12">
            <div class="flex flex-col justify-between gap-8 rounded-2xl border border-slate-200/80 bg-[#F7F8FA] p-8 sm:rounded-3xl sm:p-12 lg:flex-row lg:items-center">
                <div class="max-w-xl">
                    <h2 class="text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl">
                        Prêt à développer votre business ?
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base">
                        Commencez à vendre sur Akevas dès aujourd'hui et rejoignez notre communauté de vendeurs prospères.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <a
                        href="{{ route('seller.register.personal') }}"
                        class="inline-flex items-center gap-2 rounded-full bg-[#ed7e0f] px-7 py-3.5 text-sm font-semibold text-white transition hover:bg-[#d97009]"
                    >
                        <span>Devenir vendeur</span>
                        <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i>
                    </a>
                    <a
                        href="{{ route('seller.guide') }}"
                        class="inline-flex items-center rounded-full border border-slate-300 bg-white px-7 py-3.5 text-sm font-medium text-slate-800 transition hover:bg-slate-50"
                    >
                        En savoir plus
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
