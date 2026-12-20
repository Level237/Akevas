@extends('layouts.base')

@section('title', 'Connexion — Administration Akevas')
@section('body_class', 'min-h-screen bg-white text-slate-900 antialiased')

@section('layout')
    <div class="min-h-screen w-full overflow-hidden bg-white">
        <div class="mx-auto grid min-h-screen md:grid-cols-2">
            {{-- Colonne gauche : Formulaire (fidèle à AdminLoginForm.tsx) --}}
            <div class="flex flex-col justify-center px-6 py-10 sm:px-10">
                <div class="mx-auto w-full max-w-md space-y-6">
                    <div class="flex items-center justify-center gap-3">
                        <img src="{{ asset('images/favicon.png') }}" alt="Akevas" class="h-20 w-auto object-contain">
                        <h1 class="text-3xl font-semibold tracking-tight text-gray-900">Connexion</h1>
                    </div>

                    @if ($errors->any())
                        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-center text-sm text-red-600">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-5" x-data="{ showPassword: false }">
                        @csrf

                        <div class="space-y-2">
                            <label for="phone_number" class="block text-sm font-medium text-gray-700">Numéro de Téléphone</label>
                            <div class="flex items-center rounded-xl border border-gray-200 bg-white/80 shadow-xs transition focus-within:border-[#ed7e0f]">
                                <span class="flex h-12 w-10 items-center justify-center rounded-l-xl text-sm" aria-label="Cameroun">🇨🇲</span>
                                <span class="select-none bg-gray-50 px-3 py-3 text-sm font-semibold text-gray-700">+237</span>
                                <input
                                    id="phone_number"
                                    name="phone_number"
                                    type="tel"
                                    required
                                    autocomplete="tel"
                                    value="{{ old('phone_number') }}"
                                    placeholder="6XX XXX XXX"
                                    class="h-12 flex-1 rounded-r-xl border-0 bg-transparent px-3 text-sm text-gray-900 placeholder:text-gray-400 focus:outline-none"
                                >
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label for="password" class="block text-sm font-medium text-gray-700">Mot de passe</label>
                            <div class="relative">
                                <input
                                    id="password"
                                    name="password"
                                    :type="showPassword ? 'text' : 'password'"
                                    required
                                    placeholder="Entrez votre mot de passe"
                                    class="h-12 w-full rounded-xl border border-gray-200 bg-white px-4 pr-12 text-sm text-gray-900 placeholder:text-gray-400 focus:border-[#ed7e0f] focus:outline-none"
                                >
                                <button
                                    type="button"
                                    @click="showPassword = !showPassword"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 cursor-pointer text-gray-400 hover:text-gray-700"
                                    aria-label="Afficher ou masquer le mot de passe"
                                >
                                    <x-admin.icon name="eye" class="h-5 w-5" x-show="!showPassword" />
                                    <x-admin.icon name="eye-off" class="h-5 w-5" x-show="showPassword" x-cloak />
                                </button>
                            </div>
                        </div>

                        <button
                            type="submit"
                            class="mt-6 h-12 w-full cursor-pointer rounded-xl bg-[#ed7e0f] text-sm font-semibold text-white shadow-xs transition hover:bg-[#ed7e0f]/90"
                        >
                            Connexion
                        </button>
                    </form>

                    <p class="text-center text-xs text-gray-400">
                        Accès réservé à l'équipe d'administration Akevas.
                    </p>
                </div>
            </div>

            {{-- Colonne droite : Image admin.jpg (fidèle à AdminLoginPage.tsx) --}}
            <div class="relative hidden overflow-hidden md:block">
                <img
                    src="{{ asset('images/admin.jpg') }}"
                    alt="Administration Akevas"
                    class="h-full w-full object-cover"
                >
                <div class="absolute inset-0 bg-black/20"></div>
            </div>
        </div>
    </div>
@endsection
