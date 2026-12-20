@extends('layouts.seller-public')

@section('title', 'Centre d\'aide vendeur — Akevas')

@section('content')
    <div class="bg-slate-900 text-white py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6">
            <h1 class="text-3xl font-bold mb-2">Centre d'aide vendeur</h1>
            <p class="text-slate-300 text-sm sm:text-base">
                Réponses claires sur la validation de boutique, l'ajout de produits, les commandes et les recharges de coins.
            </p>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 py-12 space-y-4" x-data="{ open: 0 }">
        @foreach ([
            ['q' => 'Combien de temps prend la validation de ma boutique ?', 'a' => 'Notre équipe vérifie chaque nouveau dossier sous 24 à 48 heures ouvrées. Assurez-vous que vos photos de CNI et le logo de votre boutique soient bien lisibles.'],
            ['q' => 'Comment recharger mon solde de coins ?', 'a' => 'Depuis votre tableau de bord, ouvrez la page Recharge. Sélectionnez un forfait (500, 5 000, 10 000 coins ou un montant personnalisé) et validez le paiement par Orange Money ou MTN Mobile Money.'],
            ['q' => 'À quoi servent les coins Akevas ?', 'a' => 'Les coins permettent d\'activer le boost de votre boutique ou de mettre en avant un produit spécifique en haut des résultats de recherche.'],
            ['q' => 'Pourquoi un produit apparaît-il dans les produits rejetés ?', 'a' => 'Un produit peut être refusé si la photo est floue, la description incomplète ou le prix incohérent. Consultez le motif dans l\'onglet Produits rejetés puis modifiez la fiche pour la soumettre à nouveau.'],
            ['q' => 'Comment mettre à jour mes documents KYC après un refus ?', 'a' => 'Rendez-vous dans Tableau de bord > Mettre à jour mes documents, importez les nouvelles pièces demandées et validez. Votre dossier repassera automatiquement en cours d\'examen.'],
        ] as $idx => $faq)
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
                <button type="button" @click="open = open === {{ $idx }} ? null : {{ $idx }}" class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 font-medium text-slate-900 hover:bg-slate-50 transition">
                    <span>{{ $faq['q'] }}</span>
                    <svg class="w-4 h-4 text-slate-500 shrink-0 transition-transform" :class="open === {{ $idx }} ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open === {{ $idx }}" x-cloak class="px-6 pb-5 text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
                    {{ $faq['a'] }}
                </div>
            </div>
        @endforeach

        <div class="pt-6 text-center">
            <a href="{{ route('seller.login') }}" class="inline-flex items-center justify-center rounded-xl bg-[#ed7e0f] px-6 py-3 text-sm font-medium text-white hover:bg-[#d97100] transition">
                Accéder à mon espace vendeur
            </a>
        </div>
    </div>
@endsection
