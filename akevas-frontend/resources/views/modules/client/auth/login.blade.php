@extends('layouts.base')

@section('title', 'Connexion | Akevas')
@section('body_class', 'min-h-screen bg-white text-slate-900 antialiased')

@section('layout')
    @php
        $apiBase = rtrim((string) config('akevas.api.base_url'), '/');
        $googleAuthUrl = $apiBase . '/auth/google?origin_url=' . urlencode(url('/'));
        $code = request()->query('code');
    @endphp

    <div class="grid min-h-screen w-full bg-white lg:grid-cols-2">
        {{-- Colonne gauche : Formulaire de connexion --}}
        <div class="relative flex flex-col px-4 py-6 sm:px-8">
            <a
                href="{{ route('client.home') }}"
                wire:navigate
                class="inline-flex w-fit items-center gap-2 text-sm font-medium text-[#ed7e0f] transition hover:underline"
            >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                <span class="hidden sm:inline">Retour</span>
            </a>

            <div class="mx-auto flex w-full max-w-md flex-1 flex-col justify-center py-6">
                {{-- Logo + Titre --}}
                <div class="mb-6 flex items-center justify-center gap-2">
                    <img src="{{ asset('images/favicon.png') }}" alt="Akevas" class="h-14 w-auto sm:h-20">
                    <h1 class="text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl">Connexion</h1>
                </div>

                @if($code === '500')
                    <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-center text-sm text-red-600">
                        Cette adresse email n'est pas autorisée dans l'espace client.
                    </div>
                @elseif($code === '401')
                    <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-center text-sm text-red-600">
                        Ce compte n'existe pas dans notre base de données. Veuillez vous enregistrer d'abord.
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ session('error') }}
                    </div>
                @endif

                @if(session('success'))
                    <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                        {{ session('success') }}
                    </div>
                @endif

                <form
                    method="POST"
                    action="{{ route('client.login.submit') }}"
                    class="space-y-5"
                    x-data="{
                        showPassword: false,
                        submitting: false,
                        phone: @js(old('phone_number', '')),
                        sanitizePhone() {
                            this.phone = this.phone.replace(/^\+?237\s?/, '').replace(/\D/g, '').slice(0, 9);
                        }
                    }"
                    @submit="submitting = true"
                >
                    @csrf

                    {{-- Numéro de Téléphone (+237) --}}
                    <div class="space-y-1.5">
                        <label for="phone_number" class="block text-sm font-medium text-slate-700">
                            Numéro de Téléphone
                        </label>
                        <div class="flex items-center rounded-xl border border-slate-200 bg-white shadow-2xs transition focus-within:border-[#ed7e0f] focus-within:ring-2 focus-within:ring-[#ed7e0f]/20">
                            <span class="flex h-12 w-11 shrink-0 items-center justify-center rounded-l-xl border-r border-slate-200 bg-slate-50 text-base select-none" aria-label="Cameroun">
                                🇨🇲
                            </span>
                            <span class="flex h-12 shrink-0 items-center bg-slate-50 px-3 text-sm font-semibold text-slate-700 select-none">
                                +237
                            </span>
                            <input
                                id="phone_number"
                                name="phone_number"
                                type="tel"
                                inputmode="numeric"
                                autocomplete="tel"
                                required
                                autofocus
                                x-model="phone"
                                @input="sanitizePhone()"
                                placeholder="6XX XXX XXX"
                                class="h-12 flex-1 rounded-r-xl border-0 bg-transparent px-3 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-0"
                            >
                        </div>
                        @error('phone_number')
                            <p class="text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Mot de passe + lien oublié --}}
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between">
                            <label for="password" class="block text-sm font-medium text-slate-700">
                                Mot de passe
                            </label>
                            <a href="{{ route('client.password.forgot') }}" class="text-xs font-medium text-[#ed7e0f] hover:underline sm:text-sm">
                                Mot de passe oublié ?
                            </a>
                        </div>
                        <div class="relative">
                            <input
                                id="password"
                                name="password"
                                :type="showPassword ? 'text' : 'password'"
                                required
                                autocomplete="current-password"
                                placeholder="Entrez votre mot de passe"
                                class="h-12 w-full rounded-xl border border-slate-200 bg-white pl-4 pr-11 text-sm text-slate-900 placeholder:text-slate-400 shadow-2xs transition focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/20"
                            >
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 transition hover:text-slate-600"
                                tabindex="-1"
                                :aria-label="showPassword ? 'Masquer le mot de passe' : 'Afficher le mot de passe'"
                            >
                                <svg x-show="!showPassword" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                                <svg x-show="showPassword" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Bouton principal --}}
                    <div class="space-y-4 pt-1">
                        <button
                            type="submit"
                            :disabled="submitting"
                            class="flex h-12 w-full items-center justify-center rounded-xl bg-[#ed7e0f] px-4 text-sm font-semibold text-white shadow-xs transition hover:bg-[#d66a00] disabled:opacity-70 sm:text-base"
                        >
                            <span x-show="!submitting">Se connecter</span>
                            <span x-show="submitting" x-cloak class="h-5 w-5 animate-spin rounded-full border-2 border-white border-t-transparent"></span>
                        </button>

                        <div class="flex items-center gap-3">
                            <div class="h-px flex-1 bg-slate-200"></div>
                            <span class="text-xs font-medium text-slate-500">ou continuer avec</span>
                            <div class="h-px flex-1 bg-slate-200"></div>
                        </div>

                        <a
                            href="{{ $googleAuthUrl }}"
                            class="flex h-12 w-full items-center justify-center gap-3 rounded-xl border border-slate-200 bg-white px-4 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
                        >
                            <svg width="18" height="18" viewBox="0 0 48 48" aria-hidden="true">
                                <path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.9 32.9 29.4 36 24 36 16.8 36 11 30.2 11 23s5.8-13 13-13c3.3 0 6.3 1.2 8.6 3.2l5.7-5.7C34.7 4.7 29.6 3 24 3 12.3 3 3 12.3 3 24s9.3 21 21 21c10.5 0 19.3-7.6 21-17.5.1-.8.1-1.6.1-2.4 0-1.4-.1-2.3-.5-4.6z" />
                                <path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.7 16.7 18.9 12 24 12c3.3 0 6.3 1.2 8.6 3.2l5.7-5.7C34.7 4.7 29.6 3 24 3 16 3 9.1 7.5 6.3 14.7z" />
                                <path fill="#4CAF50" d="M24 45c5.5 0 10.5-2.1 14.3-5.5l-6.6-5.6C29.5 35.5 26.9 36.5 24 36.5c-5.4 0-10-3.6-11.6-8.5l-6.5 5C9.2 40.3 16.1 45 24 45z" />
                                <path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-.8 2.3-2.3 4.3-4.3 5.7l6.6 5.6C41.5 35.8 45 30.4 45 24c0-1.2-.1-2.3-.4-3.5z" />
                            </svg>
                            <span>Continuer avec Google</span>
                        </a>
                    </div>
                </form>

                <p class="mt-6 text-center text-sm text-slate-600">
                    Vous n'avez pas de compte ?
                    <a href="{{ route('client.register') }}" wire:navigate class="font-semibold text-[#ed7e0f] hover:underline">
                        Créer un compte
                    </a>
                </p>
            </div>
        </div>

        {{-- Colonne droite : Visuel plein cadre --}}
        <div class="relative hidden overflow-hidden bg-slate-900 lg:block">
            <img
                src="{{ asset('images/login.jpg') }}"
                alt="Akevas Marketplace"
                class="h-full w-full object-cover"
                decoding="async"
                fetchpriority="high"
            >
            <div class="absolute inset-0 bg-black/20"></div>
        </div>
    </div>
@endsection
