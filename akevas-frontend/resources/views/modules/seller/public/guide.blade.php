@extends('layouts.seller-public')

@section('title', 'Guide du vendeur Akevas')

@section('content')
    @php
        $faqs = [
            [
                'category' => 'Démarrage',
                'icon' => 'fa-solid fa-store',
                'color' => '#FF6B6B',
                'questions' => [
                    [
                        'question' => 'Comment créer une boutique sur Akevas ?',
                        'answer' => 'Pour créer une boutique, cliquez sur "Devenir vendeur" en haut de la page. Remplissez le formulaire avec vos informations personnelles, les détails de votre boutique et téléchargez les documents requis. Notre équipe examinera votre demande sous 48h.',
                    ],
                    [
                        'question' => 'Quels documents sont nécessaires ?',
                        'answer' => "Vous aurez besoin d'une pièce d'identité valide, d'un justificatif d'adresse de moins de 3 mois, et de votre registre de commerce si vous êtes une entreprise.",
                    ],
                ],
            ],
            [
                'category' => 'Produits',
                'icon' => 'fa-solid fa-cube',
                'color' => '#4ECDC4',
                'questions' => [
                    [
                        'question' => 'Comment ajouter des produits ?',
                        'answer' => 'Dans votre tableau de bord vendeur, cliquez sur "Ajouter un produit". Remplissez les détails du produit, ajoutez des photos de qualité, définissez le prix et le stock disponible.',
                    ],
                    [
                        'question' => 'Quelles sont les règles pour les photos ?',
                        'answer' => 'Les photos doivent être claires, sur fond blanc, montrant le produit sous différents angles. Taille minimale : 800x800px. Format : JPG ou PNG.',
                    ],
                ],
            ],
            [
                'category' => 'Livraison',
                'icon' => 'fa-solid fa-truck',
                'color' => '#45B7D1',
                'questions' => [
                    [
                        'question' => 'Comment gérer les expéditions ?',
                        'answer' => 'Vous pouvez choisir entre utiliser notre réseau de livreurs ou gérer vos propres livraisons. Les commandes doivent être traitées sous 24h.',
                    ],
                ],
            ],
            [
                'category' => 'Paiements',
                'icon' => 'fa-regular fa-credit-card',
                'color' => '#96CEB4',
                'questions' => [
                    [
                        'question' => 'Quand suis-je payé ?',
                        'answer' => 'Les paiements sont effectués tous les 7 jours pour les commandes livrées et non contestées. Le virement est automatique sur votre compte bancaire renseigné.',
                    ],
                ],
            ],
            [
                'category' => 'Performance',
                'icon' => 'fa-regular fa-star',
                'color' => '#FFD93D',
                'questions' => [
                    [
                        'question' => 'Comment améliorer mes ventes ?',
                        'answer' => 'Maintenez un taux de réponse rapide, des photos de qualité, des descriptions détaillées et un excellent service client. Utilisez nos outils de promotion pour plus de visibilité.',
                    ],
                ],
            ],
        ];
    @endphp

    <div class="min-h-screen bg-gray-50">
        {{-- Hero Section --}}
        <section class="bg-gradient-to-r from-[#ed7e0f] to-[#6e0a13] py-20 text-white">
            <div class="mx-auto max-w-7xl px-4">
                <div class="mx-auto max-w-3xl text-center">
                    <h1 class="mb-6 text-3xl font-bold sm:text-4xl">
                        Guide du vendeur Akevas
                    </h1>
                    <p class="text-lg opacity-90 sm:text-xl">
                        Tout ce que vous devez savoir pour réussir sur notre marketplace
                    </p>
                </div>
            </div>
        </section>

        {{-- Stats Section (chevauche le Hero) --}}
        <section class="relative z-10 mx-auto -mt-10 max-w-6xl px-4">
            <div class="mb-12 grid grid-cols-1 gap-6 md:grid-cols-3">
                <div class="rounded-xl bg-white p-6 shadow-sm">
                    <div class="flex items-center gap-4">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-blue-100 text-blue-600">
                            <i class="fa-solid fa-users text-lg" aria-hidden="true"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 sm:text-2xl">2M+</h3>
                            <p class="text-sm text-gray-600">Clients actifs</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl bg-white p-6 shadow-sm">
                    <div class="flex items-center gap-4">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-green-100 text-green-600">
                            <i class="fa-solid fa-store text-lg" aria-hidden="true"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 sm:text-2xl">50k+</h3>
                            <p class="text-sm text-gray-600">Vendeurs satisfaits</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl bg-white p-6 shadow-sm">
                    <div class="flex items-center gap-4">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-purple-100 text-purple-600">
                            <i class="fa-solid fa-money-bill-wave text-lg" aria-hidden="true"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 sm:text-2xl">500M+</h3>
                            <p class="text-sm text-gray-600">Ventes mensuelles</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- FAQ Accordéon imbriqué --}}
        <section class="mx-auto max-w-4xl px-4 py-12 pb-16" x-data="{ openCategory: null, openQuestion: null }">
            @foreach ($faqs as $category)
                @php $catName = $category['category']; @endphp
                <div class="mb-6">
                    <button
                        type="button"
                        @click="openCategory = openCategory === @js($catName) ? null : @js($catName)"
                        class="w-full cursor-pointer rounded-xl bg-white p-6 shadow-sm transition-shadow hover:shadow-md"
                    >
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div
                                    class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full"
                                    style="background-color: {{ $category['color'] }}20"
                                >
                                    <i class="{{ $category['icon'] }} text-lg" style="color: {{ $category['color'] }}" aria-hidden="true"></i>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-900 sm:text-xl">{{ $catName }}</h3>
                            </div>
                            <i
                                class="fa-solid fa-chevron-down text-sm text-gray-600 transition-transform duration-200"
                                :class="openCategory === @js($catName) ? 'rotate-180' : ''"
                                aria-hidden="true"
                            ></i>
                        </div>
                    </button>

                    <div
                        x-show="openCategory === @js($catName)"
                        x-cloak
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 -translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="mt-4 space-y-4"
                    >
                        @foreach ($category['questions'] as $item)
                            @php $qKey = $catName . '::' . $item['question']; @endphp
                            <div class="overflow-hidden rounded-xl bg-white shadow-sm">
                                <button
                                    type="button"
                                    @click="openQuestion = openQuestion === @js($qKey) ? null : @js($qKey)"
                                    class="w-full cursor-pointer px-6 py-4 text-left transition hover:bg-gray-50"
                                >
                                    <div class="flex items-center justify-between gap-4">
                                        <span class="text-sm font-medium text-gray-900 sm:text-base">{{ $item['question'] }}</span>
                                        <i
                                            class="fa-solid fa-chevron-down shrink-0 text-xs text-gray-500 transition-transform duration-200"
                                            :class="openQuestion === @js($qKey) ? 'rotate-180' : ''"
                                            aria-hidden="true"
                                        ></i>
                                    </div>
                                </button>

                                <div
                                    x-show="openQuestion === @js($qKey)"
                                    x-cloak
                                    class="border-t border-gray-100 px-6 py-4 text-sm leading-relaxed text-gray-600 sm:text-base"
                                >
                                    {{ $item['answer'] }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </section>

        {{-- CTA Section sombre --}}
        <section class="border-b border-gray-800 bg-gray-900 py-20 text-white">
            <div class="mx-auto max-w-3xl px-4 text-center">
                <h2 class="mb-6 text-2xl font-bold sm:text-3xl">
                    Prêt à commencer votre aventure ?
                </h2>
                <p class="mb-8 text-gray-400">
                    Rejoignez des milliers de vendeurs qui font confiance à Akevas
                </p>
                <a
                    href="{{ route('seller.register.personal') }}"
                    class="inline-flex items-center justify-center rounded-xl bg-[#ed7e0f] px-8 py-4 font-medium text-white transition-colors hover:bg-[#ed7e0f]/90"
                >
                    Devenir vendeur
                </a>
            </div>
        </section>
    </div>
@endsection
