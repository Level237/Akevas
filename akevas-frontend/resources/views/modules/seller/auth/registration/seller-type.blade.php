@extends('modules.seller.auth.registration.layout')

@section('title', 'Informations Vendeur — Inscription Vendeur Akevas')
@section('progress', '66.8')

@section('step_content')
    <form
        method="POST"
        action="{{ route('seller.register.type.store') }}"
        class="space-y-8"
        x-data="{ submitting: false }"
        @submit="submitting = true"
    >
        @csrf

        <div class="space-y-2">
            <h2 class="text-2xl font-semibold tracking-tight text-gray-900">Informations Vendeur</h2>
            <p class="text-sm text-gray-500">
                Ajoutez vos informations en tant que vendeur sur notre plateforme
            </p>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div class="space-y-2">
                <label for="isWholesaler" class="block text-sm font-medium text-gray-900">Quel type de vendeur etes vous?</label>
                <select
                    id="isWholesaler"
                    name="isWholesaler"
                    required
                    class="h-12 w-full rounded-lg border border-gray-200 bg-white px-4 text-sm text-gray-900 focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/15"
                >
                    <option value="">Sélectionnez une reponse</option>
                    <option value="0" @selected((string) old('isWholesaler', $type['isWholesaler'] ?? '') === '0')>Grossiste</option>
                    <option value="1" @selected((string) old('isWholesaler', $type['isWholesaler'] ?? '') === '1')>Detaillant</option>
                    <option value="2" @selected((string) old('isWholesaler', $type['isWholesaler'] ?? '') === '2')>Les deux</option>
                </select>
            </div>

            <div class="space-y-2">
                <label for="product_type" class="block text-sm font-medium text-gray-900">Vos produits sont?</label>
                <select
                    id="product_type"
                    name="product_type"
                    required
                    class="h-12 w-full rounded-lg border border-gray-200 bg-white px-4 text-sm text-gray-900 focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/15"
                >
                    <option value="">Sélectionnez une reponse</option>
                    <option value="0" @selected((string) old('product_type', $type['product_type'] ?? '') === '0')>Boutique</option>
                    <option value="1" @selected((string) old('product_type', $type['product_type'] ?? '') === '1')>Friperie</option>
                    <option value="2" @selected((string) old('product_type', $type['product_type'] ?? '') === '2')>les deux</option>
                </select>
            </div>
        </div>

        <div class="space-y-1 text-sm text-gray-500">
            <p>* Ces informations sont nécessaires pour le versement de vos revenus</p>
            <p>* Assurez-vous que les informations sont correctes pour éviter tout retard de paiement</p>
        </div>

        <div class="mt-8 flex justify-between">
            <a
                href="{{ route('seller.register.shop') }}"
                class="rounded-lg bg-gray-200 px-6 py-3 text-sm font-medium text-gray-700 transition hover:bg-gray-300"
            >
                Retour
            </a>

            <button
                type="submit"
                :disabled="submitting"
                class="inline-flex cursor-pointer items-center gap-2 rounded-lg bg-[#ed7e0f] px-6 py-3 text-sm font-medium text-white transition hover:bg-[#ed7e0f]/90 disabled:cursor-not-allowed disabled:opacity-50"
            >
                <span x-show="submitting" x-cloak class="h-4 w-4 animate-spin rounded-full border-2 border-white border-t-transparent"></span>
                <span x-text="submitting ? 'Validation...' : 'Suivant'">Suivant</span>
            </button>
        </div>
    </form>
@endsection
