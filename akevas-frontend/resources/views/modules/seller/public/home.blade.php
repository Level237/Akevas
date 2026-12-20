@extends('layouts.seller-public')

@section('title', 'Vendre sur Akevas — Espace Vendeur')

@section('content')
    {{-- Hero Section (fidèle à Homepage.tsx et à la capture) --}}
    <section class="relative bg-gradient-to-r from-[#ed7e0f] to-[#6e0a13] py-20">
        <div class="mx-auto max-w-7xl px-4">
            <div class="mx-auto max-w-3xl text-center text-white">
                <h1 class="mb-6 text-3xl font-bold leading-tight sm:text-5xl">
                    Développez votre business avec Akevas
                </h1>
                <p class="mx-auto mb-8 max-w-2xl text-sm text-white/95 sm:text-xl">
                    Rejoignez la marketplace qui connecte plus de 2 millions d'acheteurs à des vendeurs de confiance
                </p>
                <a
                    href="{{ route('seller.register.personal') }}"
                    class="inline-flex items-center justify-center rounded-xl bg-white px-8 py-4 text-sm font-medium text-[#ed7e0f] transition-colors hover:bg-gray-100 sm:text-base"
                >
                    Commencer maintenant
                </a>
            </div>
        </div>
    </section>

    {{-- Benefits Section (3 cartes) --}}
    <section class="mx-auto max-w-6xl px-4 py-16">
        <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
            <div class="rounded-2xl bg-white p-8 shadow-sm transition-shadow hover:shadow-md">
                <div class="mb-6 flex h-14 w-14 items-center justify-center rounded-xl bg-orange-100/80 text-[#ed7e0f]">
                    <i class="fa-solid fa-cube text-2xl" aria-hidden="true"></i>
                </div>
                <h3 class="mb-4 text-xl font-semibold text-gray-900">Vendez sans limites</h3>
                <p class="text-sm leading-relaxed text-gray-600 sm:text-base">
                    Accédez à des millions de clients potentiels et développez votre activité sans contraintes géographiques.
                </p>
            </div>

            <div class="rounded-2xl bg-white p-8 shadow-sm transition-shadow hover:shadow-md">
                <div class="mb-6 flex h-14 w-14 items-center justify-center rounded-xl bg-orange-100/80 text-[#ed7e0f]">
                    <i class="fa-solid fa-truck text-2xl" aria-hidden="true"></i>
                </div>
                <h3 class="mb-4 text-xl font-semibold text-gray-900">Logistique simplifiée</h3>
                <p class="text-sm leading-relaxed text-gray-600 sm:text-base">
                    Profitez de notre réseau de livraison optimisé et de nos outils de gestion des commandes intégrés.
                </p>
            </div>

            <div class="rounded-2xl bg-white p-8 shadow-sm transition-shadow hover:shadow-md">
                <div class="mb-6 flex h-14 w-14 items-center justify-center rounded-xl bg-orange-100/80 text-[#ed7e0f]">
                    <i class="fa-regular fa-credit-card text-2xl" aria-hidden="true"></i>
                </div>
                <h3 class="mb-4 text-xl font-semibold text-gray-900">Paiements sécurisés</h3>
                <p class="text-sm leading-relaxed text-gray-600 sm:text-base">
                    Recevez vos paiements de manière rapide et sécurisée tous les 7 jours.
                </p>
            </div>
        </div>
    </section>

    {{-- Illustration Section --}}
    <section class="bg-white py-20">
        <div class="mx-auto max-w-7xl px-4">
            <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-2">
                <div class="relative hidden lg:block">
                    <div class="absolute -left-6 -top-6 h-24 w-24 rounded-full bg-orange-100 opacity-50"></div>
                    <img
                        src="{{ asset('images/vendor.jpg') }}"
                        alt="Vendeur sur Akevas"
                        class="relative z-10 mx-auto w-full max-w-lg rounded-2xl object-cover"
                    >
                    <div class="absolute -bottom-6 -right-6 h-32 w-32 rounded-full bg-orange-50 opacity-50"></div>
                </div>

                <div class="space-y-6">
                    <h2 class="text-center text-2xl font-bold text-gray-900 sm:text-left md:text-4xl">
                        Transformez votre passion en succès commercial
                    </h2>

                    <div class="relative lg:hidden">
                        <div class="absolute -left-4 -top-4 h-20 w-20 rounded-full bg-orange-100 opacity-50"></div>
                        <img
                            src="{{ asset('images/vendor.jpg') }}"
                            alt="Vendeur sur Akevas"
                            class="relative z-10 mx-auto w-full max-w-md rounded-2xl object-cover"
                        >
                        <div class="absolute -bottom-4 -right-4 h-24 w-24 rounded-full bg-orange-50 opacity-50"></div>
                    </div>

                    <p class="text-base leading-relaxed text-gray-600 sm:text-lg">
                        Que vous soyez artisan, créateur ou commerçant, Akevas vous offre tous les outils nécessaires pour développer votre activité en ligne. Profitez de notre marketplace en pleine croissance et atteignez des millions de clients potentiels.
                    </p>

                    <ul class="space-y-4">
                        <li class="flex items-center gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-green-100 text-green-600">
                                <i class="fa-solid fa-check text-xs" aria-hidden="true"></i>
                            </span>
                            <span class="text-gray-700">Inscription gratuite et rapide</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-green-100 text-green-600">
                                <i class="fa-solid fa-check text-xs" aria-hidden="true"></i>
                            </span>
                            <span class="text-gray-700">Commission compétitive</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-green-100 text-green-600">
                                <i class="fa-solid fa-check text-xs" aria-hidden="true"></i>
                            </span>
                            <span class="text-gray-700">Support dédié 7j/7</span>
                        </li>
                    </ul>

                    <div class="pt-4">
                        <a
                            href="{{ route('seller.register.personal') }}"
                            class="inline-flex items-center gap-2 rounded-xl bg-[#ed7e0f] px-8 py-4 font-medium text-white transition-colors hover:bg-[#ed7e0f]/90"
                        >
                            <span>Commencer maintenant</span>
                            <i class="fa-solid fa-arrow-right text-sm" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Stats Section --}}
    <section class="bg-[#ed7e0f] py-16">
        <div class="mx-auto max-w-7xl px-4">
            <div class="grid grid-cols-2 gap-8 text-center md:grid-cols-4">
                @foreach ([
                    ['value' => '2M+', 'label' => 'Clients actifs'],
                    ['value' => '50k+', 'label' => 'Vendeurs satisfaits'],
                    ['value' => '500M+', 'label' => 'Ventes mensuelles'],
                    ['value' => '24/7', 'label' => 'Support dédié'],
                ] as $stat)
                    <div class="rounded-xl py-8 transition-all duration-300 hover:scale-105 hover:bg-white/10">
                        <h3 class="mb-2 text-4xl font-extrabold text-white drop-shadow-lg md:text-5xl">
                            {{ $stat['value'] }}
                        </h3>
                        <p class="text-base font-medium text-white/90 md:text-lg">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA Section --}}
    <section class="mx-auto max-w-4xl px-4 py-20 text-center">
        <h2 class="mb-6 text-2xl font-bold text-gray-900 sm:text-3xl">Prêt à développer votre business ?</h2>
        <p class="mb-8 text-gray-600">
            Commencez à vendre sur Akevas dès aujourd'hui et rejoignez notre communauté de vendeurs prospères
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            <a
                href="{{ route('seller.register.personal') }}"
                class="rounded-xl bg-[#ed7e0f] px-8 py-4 font-medium text-white transition-colors hover:bg-[#ed7e0f]/90"
            >
                Devenir vendeur
            </a>
            <a
                href="{{ route('seller.guide') }}"
                class="rounded-xl bg-gray-100 px-8 py-4 font-medium text-gray-800 transition-colors hover:bg-gray-200"
            >
                En savoir plus
            </a>
        </div>
    </section>
@endsection
