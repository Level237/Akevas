@extends('layouts.seller-public')

@section('title', 'Guide du vendeur — Akevas')

@section('content')
    <div class="bg-[#6e0a13] text-white py-12 sm:py-16">
        <div class="max-w-5xl mx-auto px-4 sm:px-6">
            <h1 class="text-3xl sm:text-4xl font-bold mb-3">Guide pour vendre sur Akevas</h1>
            <p class="text-white/85 max-w-2xl">
                Les étapes essentielles pour ouvrir votre boutique, publier un catalogue soigné et recevoir vos premières commandes.
            </p>
        </div>
    </div>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 py-12 space-y-12">
        <section class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach ([
                ['step' => '1', 'title' => 'Créer votre dossier vendeur', 'body' => 'Renseignez vos coordonnées, le nom de votre boutique, votre ville et quartier ainsi que les catégories de produits que vous proposez.'],
                ['step' => '2', 'title' => 'Validation de votre identité', 'body' => 'Transmettez votre logo et votre pièce d\'identité (recto, verso et photo avec la pièce). Notre équipe examine le dossier sous 24 à 48h.'],
                ['step' => '3', 'title' => 'Publier vos produits', 'body' => 'Ajoutez des photos nettes, un titre clair, un prix juste et le stock exact. Précisez les variantes (couleurs, tailles) et les prix de gros si applicable.'],
                ['step' => '4', 'title' => 'Gérer les commandes et boosts', 'body' => 'Suivez les commandes depuis votre espace, rechargez vos coins via Mobile Money et boostez vos produits ou votre boutique pour gagner en visibilité.'],
            ] as $item)
                <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-[#ed7e0f]/10 text-[#ed7e0f] font-bold text-sm mb-3">
                        {{ $item['step'] }}
                    </span>
                    <h2 class="text-lg font-semibold text-slate-900 mb-2">{{ $item['title'] }}</h2>
                    <p class="text-sm text-slate-600 leading-relaxed">{{ $item['body'] }}</p>
                </div>
            @endforeach
        </section>

        @if (!empty($subscriptions))
            <section>
                <h2 class="text-2xl font-bold text-slate-900 mb-2">Formules de visibilité disponibles</h2>
                <p class="text-sm text-slate-600 mb-6">Tarifs récupérés directement depuis Akevas pour mettre votre boutique en avant.</p>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($subscriptions as $sub)
                        <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between">
                            <div>
                                <h3 class="text-lg font-bold text-slate-900">{{ $sub['subscription_name'] ?? $sub['name'] ?? 'Formule' }}</h3>
                                <p class="text-2xl font-bold text-[#ed7e0f] mt-2">
                                    {{ number_format((float) ($sub['subscription_price'] ?? $sub['price'] ?? 0), 0, ',', ' ') }} coins
                                </p>
                                <p class="text-xs text-slate-500 mt-1">
                                    Durée : {{ $sub['subscription_duration'] ?? $sub['duration'] ?? 30 }} jours
                                </p>
                                @if (!empty($sub['description']))
                                    <p class="text-sm text-slate-600 mt-4">{{ $sub['description'] }}</p>
                                @endif
                            </div>
                            <a href="{{ route('seller.register') }}" class="mt-6 block text-center rounded-xl bg-slate-900 py-2.5 text-sm font-medium text-white hover:bg-slate-800 transition">
                                Ouvrir ma boutique
                            </a>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <section class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Besoin d'accompagnement ?</h2>
                <p class="text-sm text-slate-600 mt-1">Consultez les réponses aux questions fréquentes ou démarrez votre inscription.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('seller.help') }}" class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Centre d'aide</a>
                <a href="{{ route('seller.register') }}" class="rounded-xl bg-[#ed7e0f] px-5 py-2.5 text-sm font-medium text-white hover:bg-[#d97100]">S'inscrire</a>
            </div>
        </section>
    </div>
@endsection
