@extends('layouts.base')

@section('title', 'Créer un compte | Akevas')
@section('body_class', 'min-h-screen bg-white text-slate-900 antialiased')

@section('layout')
    <div class="flex min-h-screen w-full bg-white">
        {{-- Colonne gauche bordeaux (#6E0A13) avec image de fond subtile — Desktop uniquement --}}
        <aside class="relative hidden w-1/2 flex-col justify-between overflow-hidden bg-[#6E0A13] p-12 text-white lg:flex xl:p-16">
            {{-- Image de fond + voile bordeaux --}}
            <img
                src="{{ asset('images/dress.jpg') }}"
                alt=""
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 h-full w-full object-cover object-center opacity-25"
                decoding="async"
            >
            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#4a050b]/90 via-[#6E0A13]/75 to-[#6E0A13]/65"></div>

            {{-- Marque --}}
            <a href="{{ route('client.home') }}" wire:navigate class="relative z-10 inline-flex w-fit items-center gap-3">
                <img src="{{ asset('images/favicon.png') }}" alt="Akevas" class="h-10 w-auto object-contain">
                <span class="text-xl font-bold tracking-tight text-white">Akevas</span>
            </a>

            {{-- Avis client --}}
            <div class="relative z-10 max-w-lg">
                <div class="mb-5 flex items-center gap-1 text-[#ed7e0f]" aria-label="5 sur 5">
                    @for($i = 0; $i < 5; $i++)
                        <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                    @endfor
                </div>

                <blockquote class="text-2xl font-medium leading-relaxed text-white/95">
                    « J'ai commandé mes articles chez deux boutiques différentes à Douala et tout est arrivé le lendemain en parfait état. Le paiement par Mobile Money est simple et le suivi de livraison rassure vraiment. »
                </blockquote>

                <div class="mt-7 flex items-center gap-3.5">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-white/15 text-sm font-semibold text-white">
                        AC
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-white">Amina Chantal</p>
                        <p class="text-xs text-white/70">Cliente à Douala · Bonapriso</p>
                    </div>
                </div>
            </div>

            {{-- Pied discret --}}
            <p class="relative z-10 text-xs text-white/60">
                &copy; {{ date('Y') }} Akevas · Boutiques vérifiées au Cameroun
            </p>
        </aside>

        {{-- Colonne droite : Formulaire d'inscription --}}
        <div class="flex flex-1 flex-col bg-white lg:w-1/2">
            {{-- Lien retour discret --}}
            <div class="flex items-center justify-between px-5 pt-5 sm:px-8 sm:pt-6">
                <a
                    href="{{ route('client.home') }}"
                    wire:navigate
                    class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500 transition hover:text-slate-900"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                    <span>Retour à la boutique</span>
                </a>

                <a href="{{ route('client.home') }}" wire:navigate class="lg:hidden">
                    <img src="{{ asset('images/favicon.png') }}" alt="Akevas" class="h-8 w-auto">
                </a>
            </div>

            {{-- Formulaire centré verticalement --}}
            <div class="flex flex-1 items-center justify-center px-5 py-8 sm:px-8 lg:px-12">
                <div class="w-full max-w-[460px]">
                    <div class="mb-7">
                        <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-[28px]">
                            Créer un compte
                        </h1>
                        <p class="mt-1.5 text-sm text-slate-500">
                            Déjà inscrit ?
                            <a href="{{ route('client.login') }}" wire:navigate class="font-medium text-[#ed7e0f] hover:underline">
                                Se connecter
                            </a>
                        </p>
                    </div>

                    <form
                        method="POST"
                        action="{{ route('client.register.submit') }}"
                        class="space-y-4"
                        x-data="{
                            showPassword: false,
                            showConfirm: false,
                            submitting: false,
                            phone: @js(old('phone_number', '')),
                            towns: @js($towns ?? []),
                            quarters: @js($quarters ?? []),
                            selectedTownId: @js((string) old('town_id', '')),
                            selectedResidence: @js((string) old('residence', '')),
                            loadingLocations: false,
                            locationsError: false,
                            locationsUrl: @js(route('client.geo.locations')),
                            get filteredQuarters() {
                                if (!this.selectedTownId) return [];
                                return this.quarters.filter(q => String(q.town_id ?? '') === String(this.selectedTownId));
                            },
                            async loadLocations() {
                                this.loadingLocations = true;
                                this.locationsError = false;
                                try {
                                    const res = await fetch(this.locationsUrl, { headers: { 'Accept': 'application/json' } });
                                    if (!res.ok) throw new Error('HTTP ' + res.status);
                                    const data = await res.json();
                                    this.towns = Array.isArray(data.towns) ? data.towns : [];
                                    this.quarters = Array.isArray(data.quarters) ? data.quarters : [];
                                    if (this.towns.length === 0) {
                                        this.locationsError = true;
                                    }
                                    this.resyncSelection();
                                } catch (e) {
                                    this.locationsError = true;
                                } finally {
                                    this.loadingLocations = false;
                                }
                            },
                            resyncSelection() {
                                const town = this.selectedTownId;
                                const residence = this.selectedResidence;
                                this.$nextTick(() => {
                                    if (town) this.selectedTownId = town;
                                    this.$nextTick(() => {
                                        if (residence) this.selectedResidence = residence;
                                    });
                                });
                            },
                            sanitizePhone() {
                                this.phone = this.phone.replace(/^\+?237\s?/, '').replace(/\D/g, '').slice(0, 9);
                            }
                        }"
                        x-init="
                            if (towns.length === 0 || quarters.length === 0) {
                                loadLocations();
                            } else if (selectedTownId || selectedResidence) {
                                resyncSelection();
                            }
                        "
                        @submit="submitting = true"
                    >
                        @csrf

                        {{-- Nom complet & Email --}}
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="userName" class="block text-xs font-medium text-slate-700">Nom complet</label>
                                <input
                                    id="userName"
                                    name="userName"
                                    type="text"
                                    value="{{ old('userName') }}"
                                    required
                                    autocomplete="name"
                                    placeholder="Paul Mbarga"
                                    class="mt-1.5 h-11 w-full rounded-lg border border-slate-300 bg-white px-3.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/15"
                                >
                                @error('userName') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-xs font-medium text-slate-700">Adresse email</label>
                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    value="{{ old('email') }}"
                                    required
                                    autocomplete="email"
                                    placeholder="paul@exemple.com"
                                    class="mt-1.5 h-11 w-full rounded-lg border border-slate-300 bg-white px-3.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/15"
                                >
                                @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        {{-- Téléphone (+237) --}}
                        <div>
                            <label for="phone_number" class="block text-xs font-medium text-slate-700">Numéro de téléphone</label>
                            <div class="mt-1.5 flex items-center rounded-lg border border-slate-300 bg-white transition focus-within:border-[#ed7e0f] focus-within:ring-2 focus-within:ring-[#ed7e0f]/15">
                                <span class="flex h-11 shrink-0 items-center border-r border-slate-200 bg-slate-50 px-3 text-xs font-semibold text-slate-600 select-none rounded-l-lg">
                                    +237
                                </span>
                                <input
                                    id="phone_number"
                                    name="phone_number"
                                    type="tel"
                                    inputmode="numeric"
                                    autocomplete="tel"
                                    required
                                    x-model="phone"
                                    @input="sanitizePhone()"
                                    placeholder="6XX XXX XXX"
                                    class="h-11 flex-1 rounded-r-lg border-0 bg-transparent px-3.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-0"
                                >
                            </div>
                            @error('phone_number') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        {{-- Ville & Quartier côte à côte (toujours des selects alimentés par l'API) --}}
                        <div>
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="town_id" class="block text-xs font-medium text-slate-700">Ville</label>
                                    <select
                                        id="town_id"
                                        name="town_id"
                                        x-model="selectedTownId"
                                        @change="selectedResidence = ''"
                                        required
                                        :disabled="loadingLocations || towns.length === 0"
                                        class="mt-1.5 h-11 w-full rounded-lg border border-slate-300 bg-white px-3 text-sm text-slate-900 transition focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/15 disabled:cursor-not-allowed disabled:bg-slate-50 disabled:text-slate-400"
                                    >
                                        <option value="" x-text="loadingLocations ? 'Chargement des villes...' : 'Sélectionnez une ville'">Sélectionnez une ville</option>
                                        <template x-for="town in towns" :key="String(town.id)">
                                            <option :value="String(town.id)" :selected="String(town.id) === String(selectedTownId)" x-text="town.town_name ?? town.name"></option>
                                        </template>
                                    </select>
                                    @error('town_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label for="residence" class="block text-xs font-medium text-slate-700">Quartier</label>
                                    <select
                                        id="residence"
                                        name="residence"
                                        x-model="selectedResidence"
                                        required
                                        :disabled="loadingLocations || !selectedTownId || filteredQuarters.length === 0"
                                        class="mt-1.5 h-11 w-full rounded-lg border border-slate-300 bg-white px-3 text-sm text-slate-900 transition focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/15 disabled:cursor-not-allowed disabled:bg-slate-50 disabled:text-slate-400"
                                    >
                                        <option
                                            value=""
                                            x-text="loadingLocations ? 'Chargement...' : (!selectedTownId ? 'Sélectionnez d\'abord une ville' : (filteredQuarters.length === 0 ? 'Aucun quartier disponible' : 'Sélectionnez un quartier'))"
                                        >Sélectionnez d'abord une ville</option>
                                        <template x-for="quarter in filteredQuarters" :key="String(quarter.id)">
                                            <option :value="String(quarter.id)" :selected="String(quarter.id) === String(selectedResidence)" x-text="quarter.quarter_name ?? quarter.name"></option>
                                        </template>
                                    </select>
                                    @error('residence') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div x-show="locationsError && towns.length === 0" x-cloak class="mt-2 flex items-center justify-between gap-2 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-800">
                                <span>Impossible de charger la liste des villes et quartiers pour le moment.</span>
                                <button
                                    type="button"
                                    @click="loadLocations()"
                                    :disabled="loadingLocations"
                                    class="shrink-0 font-semibold text-[#ed7e0f] hover:underline disabled:opacity-60"
                                >
                                    Réessayer
                                </button>
                            </div>
                        </div>

                        {{-- Mot de passe & Confirmation --}}
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="password" class="block text-xs font-medium text-slate-700">Mot de passe</label>
                                <div class="relative mt-1.5">
                                    <input
                                        id="password"
                                        name="password"
                                        :type="showPassword ? 'text' : 'password'"
                                        required
                                        autocomplete="new-password"
                                        placeholder="6 caractères min."
                                        class="h-11 w-full rounded-lg border border-slate-300 bg-white pl-3.5 pr-10 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/15"
                                    >
                                    <button
                                        type="button"
                                        @click="showPassword = !showPassword"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"
                                        tabindex="-1"
                                        aria-label="Afficher le mot de passe"
                                    >
                                        <svg x-show="!showPassword" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        </svg>
                                        <svg x-show="showPassword" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                        </svg>
                                    </button>
                                </div>
                                @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="password_confirmation" class="block text-xs font-medium text-slate-700">Confirmer</label>
                                <div class="relative mt-1.5">
                                    <input
                                        id="password_confirmation"
                                        name="password_confirmation"
                                        :type="showConfirm ? 'text' : 'password'"
                                        required
                                        autocomplete="new-password"
                                        placeholder="Répéter le mot de passe"
                                        class="h-11 w-full rounded-lg border border-slate-300 bg-white pl-3.5 pr-10 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/15"
                                    >
                                    <button
                                        type="button"
                                        @click="showConfirm = !showConfirm"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"
                                        tabindex="-1"
                                        aria-label="Afficher la confirmation"
                                    >
                                        <svg x-show="!showConfirm" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        </svg>
                                        <svg x-show="showConfirm" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Acceptation CGU --}}
                        <label class="flex cursor-pointer items-start gap-2.5 pt-1 text-xs leading-relaxed text-slate-600">
                            <input
                                type="checkbox"
                                name="accept_terms"
                                value="1"
                                required
                                class="mt-0.5 h-4 w-4 rounded border-slate-300 text-[#ed7e0f] focus:ring-[#ed7e0f]"
                            >
                            <span>
                                J'accepte les
                                <a href="{{ url('/terms-of-use') }}" class="text-slate-800 underline hover:text-[#ed7e0f]">conditions d'utilisation</a>
                                et la
                                <a href="{{ url('/privacy-policy') }}" class="text-slate-800 underline hover:text-[#ed7e0f]">politique de confidentialité</a>.
                            </span>
                        </label>

                        <button
                            type="submit"
                            :disabled="submitting"
                            class="mt-2 flex h-11 w-full items-center justify-center rounded-lg bg-[#ed7e0f] px-4 text-sm font-semibold text-white transition hover:bg-[#d66a00] disabled:opacity-70"
                        >
                            <span x-show="!submitting">Créer mon compte</span>
                            <span x-show="submitting" x-cloak class="h-4 w-4 animate-spin rounded-full border-2 border-white border-t-transparent"></span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
