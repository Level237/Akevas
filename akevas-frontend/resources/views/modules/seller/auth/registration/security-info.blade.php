@extends('modules.seller.auth.registration.layout')

@section('title', 'Sécurité — Inscription Vendeur Akevas')
@section('progress', '100')

@section('step_content')
    @php
        $privacyUrl = 'http://' . config('akevas.domains.client') . '/privacy-policy';
    @endphp

    <form
        method="POST"
        action="{{ route('seller.register.security.store') }}"
        class="mx-auto w-full max-w-2xl space-y-6"
        x-data="{
            submitting: false,
            password: '',
            confirmPassword: '',
            showPassword: false,
            showConfirmPassword: false,
            get passwordStrength() {
                const p = this.password || '';
                const hasLower = /[a-z]/.test(p);
                const hasUpper = /[A-Z]/.test(p);
                const hasNumber = /\d/.test(p);
                const hasSpecial = /[^A-Za-z0-9]/.test(p);
                if (p.length < 8) return 'weak';
                if (hasLower && hasUpper && hasNumber && hasSpecial && p.length >= 12) return 'strong';
                return 'medium';
            }
        }"
        @submit="submitting = true"
    >
        @csrf

        {{-- Overlay de génération pendant la soumission finale --}}
        <div x-show="submitting" x-cloak class="fixed inset-0 z-50 flex flex-col items-center justify-center bg-gradient-to-b from-blue-50 to-white px-4">
            <div class="w-full max-w-md space-y-6 text-center">
                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-2xl bg-orange-100 text-[#ed7e0f]">
                    <i class="fa-solid fa-store animate-pulse text-4xl" aria-hidden="true"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Création de votre boutique...</h2>
                    <p class="mt-2 text-sm text-gray-600">Configuration de votre espace vendeur et envoi de votre dossier.</p>
                </div>
                <div class="h-2 overflow-hidden rounded-full bg-[#ed7e0f]/20">
                    <div class="h-full w-2/3 animate-pulse rounded-full bg-[#ed7e0f]"></div>
                </div>
            </div>
        </div>

        <div class="space-y-2 text-center">
            <i class="fa-solid fa-shield-halved text-4xl text-blue-600" aria-hidden="true"></i>
            <h2 class="text-2xl font-bold text-gray-900">Sécurisez votre compte</h2>
            <p class="text-sm text-gray-500">
                Créez un mot de passe fort pour protéger votre compte vendeur
            </p>
        </div>

        <div class="space-y-6 rounded-xl bg-white p-6 shadow-md">
            <div class="space-y-2">
                <label for="password" class="block text-sm font-medium text-gray-700">
                    Mot de passe <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input
                        id="password"
                        name="password"
                        :type="showPassword ? 'text' : 'password'"
                        x-model="password"
                        required
                        minlength="8"
                        placeholder="Minimum 8 caractères"
                        class="h-12 w-full rounded-xl border-2 border-gray-200 px-4 pr-11 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                    >
                    <button type="button" @click="showPassword = !showPassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700" aria-label="Afficher le mot de passe">
                        <i class="fa-regular" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'" aria-hidden="true"></i>
                    </button>
                </div>

                <div class="space-y-1.5">
                    <div class="flex h-1 gap-2">
                        <div class="flex-1 rounded" :class="passwordStrength === 'weak' && password.length > 0 ? 'bg-red-500' : 'bg-gray-200'"></div>
                        <div class="flex-1 rounded" :class="passwordStrength === 'medium' ? 'bg-yellow-500' : 'bg-gray-200'"></div>
                        <div class="flex-1 rounded" :class="passwordStrength === 'strong' ? 'bg-green-500' : 'bg-gray-200'"></div>
                    </div>
                    <p class="text-xs text-gray-500">
                        Force :
                        <span x-text="passwordStrength === 'weak' ? 'Faible' : (passwordStrength === 'medium' ? 'Moyenne' : 'Forte')">Faible</span>
                    </p>
                </div>
            </div>

            <div class="space-y-2">
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
                    Confirmez le mot de passe <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        :type="showConfirmPassword ? 'text' : 'password'"
                        x-model="confirmPassword"
                        required
                        placeholder="Retapez votre mot de passe"
                        class="h-12 w-full rounded-xl border-2 border-gray-200 px-4 pr-11 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                    >
                    <button type="button" @click="showConfirmPassword = !showConfirmPassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700" aria-label="Afficher la confirmation">
                        <i class="fa-regular" :class="showConfirmPassword ? 'fa-eye-slash' : 'fa-eye'" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <div x-show="confirmPassword && password !== confirmPassword" x-cloak class="flex items-center gap-2 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs text-red-700">
                <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
                <span>Les mots de passe ne correspondent pas</span>
            </div>
        </div>

        <label class="flex cursor-pointer items-start gap-2.5 text-sm text-gray-700">
            <input
                id="accept_terms"
                name="accept_terms"
                type="checkbox"
                value="1"
                required
                class="mt-0.5 h-5 w-5 rounded border-gray-300 text-[#ed7e0f] accent-[#ed7e0f]"
            >
            <span>
                J'ai lu et j'accepte les
                <a href="{{ $privacyUrl }}" target="_blank" rel="noopener" class="text-[#ed7e0f] underline hover:text-[#ed7e0f]/80">
                    conditions générales et la politique de confidentialité
                </a>.
            </span>
        </label>

        <div class="mt-8 flex justify-between">
            <a
                href="{{ route('seller.register.address') }}"
                class="rounded-lg bg-gray-200 px-6 py-3 text-sm font-medium text-gray-700 transition hover:bg-gray-300"
            >
                Précedent
            </a>

            <button
                type="submit"
                :disabled="submitting"
                class="inline-flex cursor-pointer items-center gap-2 rounded-lg bg-[#ed7e0f] px-6 py-3 text-sm font-medium text-white transition hover:bg-[#ed7e0f]/90 disabled:cursor-not-allowed disabled:opacity-50"
            >
                <span x-show="submitting" x-cloak class="h-4 w-4 animate-spin rounded-full border-2 border-white border-t-transparent"></span>
                <span x-text="submitting ? 'Finalisation...' : 'Terminer l\'inscription'">Terminer l'inscription</span>
            </button>
        </div>
    </form>
@endsection
