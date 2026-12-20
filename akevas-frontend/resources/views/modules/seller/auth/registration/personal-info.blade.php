@extends('modules.seller.auth.registration.layout')

@section('title', 'Informations Personnelles — Inscription Vendeur Akevas')
@section('progress', '16.7')

@section('step_content')
    <form
        method="POST"
        action="{{ route('seller.register.personal.store') }}"
        class="space-y-8"
        x-data="{
            submitting: false,
            phone: @js(old('phone_number', $personal['phone_number'] ?? '')),
            sanitizePhone() {
                this.phone = (this.phone || '').replace(/^\+?237\s?/, '').replace(/\D/g, '').slice(0, 9);
            }
        }"
        @submit="submitting = true"
    >
        @csrf

        <div class="space-y-2">
            <h2 class="text-2xl font-semibold tracking-tight text-gray-900">Informations Personnelles</h2>
            <p class="text-sm text-gray-500">
                Remplissez vos informations personnelles pour commencer
            </p>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div class="space-y-2">
                <label for="firstName" class="block text-sm font-medium text-gray-900">Prénom</label>
                <input
                    id="firstName"
                    name="firstName"
                    type="text"
                    required
                    value="{{ old('firstName', $personal['firstName'] ?? '') }}"
                    placeholder="Entrez votre prénom"
                    class="h-12 w-full rounded-lg border border-gray-200 bg-white px-4 text-sm text-gray-900 placeholder:text-gray-400 focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/15"
                >
            </div>

            <div class="space-y-2">
                <label for="lastName" class="block text-sm font-medium text-gray-900">Nom</label>
                <input
                    id="lastName"
                    name="lastName"
                    type="text"
                    required
                    value="{{ old('lastName', $personal['lastName'] ?? '') }}"
                    placeholder="Entrez votre nom"
                    class="h-12 w-full rounded-lg border border-gray-200 bg-white px-4 text-sm text-gray-900 placeholder:text-gray-400 focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/15"
                >
            </div>

            <div class="space-y-2">
                <label for="email" class="block text-sm font-medium text-gray-900">Email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    required
                    value="{{ old('email', $personal['email'] ?? '') }}"
                    placeholder="Entrez votre email"
                    class="h-12 w-full rounded-lg border border-gray-200 bg-white px-4 text-sm text-gray-900 placeholder:text-gray-400 focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/15"
                >
            </div>

            <div class="space-y-2">
                <label for="phone_number" class="block text-sm font-medium text-gray-900">Numéro de téléphone</label>
                <div class="flex items-center rounded-xl border border-gray-200 bg-white shadow-xs transition-all focus-within:border-[#ed7e0f] focus-within:ring-2 focus-within:ring-[#ed7e0f]/15">
                    <span class="flex h-12 w-10 shrink-0 select-none items-center justify-center rounded-l-xl text-sm" aria-label="Cameroun">🇨🇲</span>
                    <span class="flex h-12 shrink-0 select-none items-center bg-gray-50 px-3 text-sm font-semibold text-gray-700">+237</span>
                    <input
                        id="phone_number"
                        name="phone_number"
                        type="tel"
                        inputmode="numeric"
                        required
                        x-model="phone"
                        @input="sanitizePhone()"
                        placeholder="Entrez votre numéro de téléphone"
                        class="h-12 flex-1 rounded-r-xl border-0 bg-transparent px-3 text-sm text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-0"
                    >
                </div>
            </div>

            <div class="space-y-2">
                <label for="birthDate" class="block text-sm font-medium text-gray-900">Date de naissance</label>
                <input
                    id="birthDate"
                    name="birthDate"
                    type="date"
                    min="1950-01-01"
                    max="2008-01-01"
                    required
                    value="{{ old('birthDate', $personal['birthDate'] ?? '') }}"
                    class="h-12 w-full rounded-lg border border-gray-200 bg-white px-4 text-sm text-gray-900 focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/15"
                >
            </div>

            <div class="space-y-2">
                <label for="nationality" class="block text-sm font-medium text-gray-900">Nationalité</label>
                <input
                    id="nationality"
                    name="nationality"
                    type="text"
                    required
                    value="{{ old('nationality', $personal['nationality'] ?? '') }}"
                    placeholder="Entrez votre nationalité"
                    class="h-12 w-full rounded-lg border border-gray-200 bg-white px-4 text-sm text-gray-900 placeholder:text-gray-400 focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/15"
                >
            </div>
        </div>

        <div class="mt-8 flex justify-end">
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
