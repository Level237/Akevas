@extends('layouts.base')

@section('title', 'Créer ma boutique — Akevas Vendeur')
@section('body_class', 'min-h-screen bg-[#F8F9FC] antialiased')

@section('layout')
    <div class="min-h-screen flex flex-col">
        {{-- Compact top bar --}}
        <header class="bg-white border-b border-slate-200 px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="{{ route('seller.home') }}" class="flex items-center gap-2">
                <x-brand.logo />
                <span class="hidden sm:inline text-xs font-semibold text-[#6e0a13] bg-[#6e0a13]/10 px-2 py-0.5 rounded-md">Inscription Vendeur</span>
            </a>
            <a href="{{ route('seller.login') }}" class="text-sm font-medium text-slate-600 hover:text-[#ed7e0f]">
                Déjà inscrit ? Se connecter
            </a>
        </header>

        <main class="flex-1 py-8 sm:py-12 px-4 sm:px-6"
              x-data="{
                  step: 1,
                  totalSteps: 5,
                  townId: @js(old('town_id', '')),
                  quarters: @js($quarters),
                  get filteredQuarters() {
                      if (!this.townId) return this.quarters;
                      const list = this.quarters.filter(q => String(q.town_id ?? q.city_id ?? '') === String(this.townId));
                      return list.length ? list : this.quarters;
                  },
                  next() { if (this.step < this.totalSteps) this.step++; window.scrollTo({ top: 0, behavior: 'smooth' }); },
                  prev() { if (this.step > 1) this.step--; window.scrollTo({ top: 0, behavior: 'smooth' }); }
              }">
            <div class="max-w-3xl mx-auto">
                <div class="mb-8 text-center">
                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Ouvrir votre boutique Akevas</h1>
                    <p class="text-sm text-slate-600 mt-1.5">Complétez les 5 étapes ci-dessous pour soumettre votre dossier.</p>
                </div>

                {{-- Step indicator --}}
                <div class="mb-8">
                    <div class="grid grid-cols-5 gap-2">
                        @foreach ([
                            1 => 'Compte',
                            2 => 'Boutique',
                            3 => 'Adresse',
                            4 => 'Catalogue',
                            5 => 'Documents',
                        ] as $num => $label)
                            <button type="button" @click="step = {{ $num }}" class="text-left focus:outline-none">
                                <div class="h-1.5 rounded-full transition-colors mb-1.5" :class="step >= {{ $num }} ? 'bg-[#ed7e0f]' : 'bg-slate-200'"></div>
                                <span class="text-[11px] font-medium block truncate" :class="step === {{ $num }} ? 'text-[#ed7e0f]' : 'text-slate-500'">
                                    {{ $num }}. {{ $label }}
                                </span>
                            </button>
                        @endforeach
                    </div>
                </div>

                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700 space-y-1">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('seller.register.submit') }}" enctype="multipart/form-data" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-6">
                    @csrf

                    {{-- Step 1: Infos personnelles --}}
                    <div x-show="step === 1" class="space-y-5">
                        <div class="border-b border-slate-100 pb-3">
                            <h2 class="text-lg font-bold text-slate-900">1. Informations personnelles</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Ces informations serviront à sécuriser votre accès vendeur.</p>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="firstName" class="block text-sm font-medium text-slate-700 mb-1">Prénom *</label>
                                <input id="firstName" name="firstName" type="text" value="{{ old('firstName') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:ring-2 focus:ring-[#ed7e0f]/20 outline-none">
                            </div>
                            <div>
                                <label for="lastName" class="block text-sm font-medium text-slate-700 mb-1">Nom</label>
                                <input id="lastName" name="lastName" type="text" value="{{ old('lastName') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:ring-2 focus:ring-[#ed7e0f]/20 outline-none">
                            </div>
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Adresse e-mail *</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:ring-2 focus:ring-[#ed7e0f]/20 outline-none">
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="phone_number" class="block text-sm font-medium text-slate-700 mb-1">Téléphone (+237) *</label>
                                <input id="phone_number" name="phone_number" type="tel" value="{{ old('phone_number') }}" required placeholder="6XX XXX XXX" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:ring-2 focus:ring-[#ed7e0f]/20 outline-none">
                            </div>
                            <div>
                                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Mot de passe *</label>
                                <input id="password" name="password" type="password" required minlength="6" placeholder="Min. 6 caractères" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:ring-2 focus:ring-[#ed7e0f]/20 outline-none">
                            </div>
                        </div>
                    </div>

                    {{-- Step 2: Identité de la boutique --}}
                    <div x-show="step === 2" x-cloak class="space-y-5">
                        <div class="border-b border-slate-100 pb-3">
                            <h2 class="text-lg font-bold text-slate-900">2. Votre boutique</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Choisissez un nom clair qui représente votre activité.</p>
                        </div>
                        <div>
                            <label for="shop_name" class="block text-sm font-medium text-slate-700 mb-1">Nom de la boutique *</label>
                            <input id="shop_name" name="shop_name" type="text" value="{{ old('shop_name') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:ring-2 focus:ring-[#ed7e0f]/20 outline-none">
                        </div>
                        <div>
                            <label for="shop_type" class="block text-sm font-medium text-slate-700 mb-1">Type de vente</label>
                            <select id="shop_type" name="shop_type" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:ring-2 focus:ring-[#ed7e0f]/20 outline-none bg-white">
                                <option value="retail" @selected(old('shop_type') === 'retail')>Détail</option>
                                <option value="wholesale" @selected(old('shop_type') === 'wholesale')>Vente en gros</option>
                                <option value="both" @selected(old('shop_type') === 'both')>Détail et gros</option>
                            </select>
                        </div>
                        <div>
                            <label for="shop_description" class="block text-sm font-medium text-slate-700 mb-1">Description de la boutique</label>
                            <textarea id="shop_description" name="shop_description" rows="4" placeholder="Présentez brièvement ce que vous vendez..." class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:ring-2 focus:ring-[#ed7e0f]/20 outline-none">{{ old('shop_description') }}</textarea>
                        </div>
                    </div>

                    {{-- Step 3: Localisation --}}
                    <div x-show="step === 3" x-cloak class="space-y-5">
                        <div class="border-b border-slate-100 pb-3">
                            <h2 class="text-lg font-bold text-slate-900">3. Localisation</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Indiquez la ville et le quartier où se situe votre boutique ou point de retrait.</p>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="town_id" class="block text-sm font-medium text-slate-700 mb-1">Ville *</label>
                                <select id="town_id" name="town_id" x-model="townId" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:border-[#ed7e0f] outline-none">
                                    <option value="">Sélectionner une ville</option>
                                    @foreach ($towns as $town)
                                        <option value="{{ $town['id'] ?? '' }}">{{ $town['town_name'] ?? $town['name'] ?? '' }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="quarter_id" class="block text-sm font-medium text-slate-700 mb-1">Quartier *</label>
                                <select id="quarter_id" name="quarter_id" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:border-[#ed7e0f] outline-none">
                                    <option value="">Sélectionner un quartier</option>
                                    <template x-for="q in filteredQuarters" :key="q.id">
                                        <option :value="q.id" x-text="q.quarter_name || q.name"></option>
                                    </template>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label for="street" class="block text-sm font-medium text-slate-700 mb-1">Repère / Rue</label>
                            <input id="street" name="street" type="text" value="{{ old('street') }}" placeholder="Ex : Face pharmacie, immeuble bleu" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] outline-none">
                        </div>
                    </div>

                    {{-- Step 4: Genres / Catégories --}}
                    <div x-show="step === 4" x-cloak class="space-y-5">
                        <div class="border-b border-slate-100 pb-3">
                            <h2 class="text-lg font-bold text-slate-900">4. Public cible</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Sélectionnez les univers correspondant à vos articles.</p>
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            @forelse ($genders as $gender)
                                @php $gid = (string) ($gender['id'] ?? ''); @endphp
                                <label class="flex items-center gap-2.5 p-3.5 rounded-xl border border-slate-200 hover:border-[#ed7e0f] cursor-pointer text-sm">
                                    <input type="checkbox" name="genders[]" value="{{ $gid }}" class="rounded text-[#ed7e0f] focus:ring-[#ed7e0f]" @checked(in_array($gid, old('genders', [])))>
                                    <span class="font-medium text-slate-800">{{ $gender['gender_name'] ?? $gender['name'] ?? 'Genre' }}</span>
                                </label>
                            @empty
                                <p class="col-span-full text-sm text-slate-500">Vous pourrez préciser vos catégories depuis l'éditeur de boutique après inscription.</p>
                            @endforelse
                        </div>
                    </div>

                    {{-- Step 5: Logo & Documents KYC --}}
                    <div x-show="step === 5" x-cloak class="space-y-5">
                        <div class="border-b border-slate-100 pb-3">
                            <h2 class="text-lg font-bold text-slate-900">5. Logo et documents de vérification</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Vous pouvez les ajouter dès maintenant ou les compléter plus tard depuis votre espace.</p>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                            <label class="block rounded-xl border-2 border-dashed border-slate-300 hover:border-[#ed7e0f] p-4 cursor-pointer">
                                <span class="block font-medium text-slate-800 mb-1">Logo de la boutique</span>
                                <input type="file" name="shop_profile" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-orange-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#ed7e0f]">
                            </label>
                            <label class="block rounded-xl border-2 border-dashed border-slate-300 hover:border-[#ed7e0f] p-4 cursor-pointer">
                                <span class="block font-medium text-slate-800 mb-1">CNI Recto</span>
                                <input type="file" name="identity_card_in_front" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-orange-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#ed7e0f]">
                            </label>
                            <label class="block rounded-xl border-2 border-dashed border-slate-300 hover:border-[#ed7e0f] p-4 cursor-pointer">
                                <span class="block font-medium text-slate-800 mb-1">CNI Verso</span>
                                <input type="file" name="identity_card_in_back" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-orange-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#ed7e0f]">
                            </label>
                            <label class="block rounded-xl border-2 border-dashed border-slate-300 hover:border-[#ed7e0f] p-4 cursor-pointer">
                                <span class="block font-medium text-slate-800 mb-1">Photo avec votre CNI</span>
                                <input type="file" name="identity_card_with_the_person" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-orange-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#ed7e0f]">
                            </label>
                        </div>
                    </div>

                    {{-- Navigation buttons --}}
                    <div class="pt-5 border-t border-slate-100 flex items-center justify-between gap-3">
                        <button type="button" x-show="step > 1" @click="prev()" class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 cursor-pointer">
                            ← Précédent
                        </button>
                        <div x-show="step === 1"></div>

                        <button type="button" x-show="step < totalSteps" @click="next()" class="rounded-xl bg-[#ed7e0f] px-6 py-2.5 text-sm font-semibold text-white hover:bg-[#d97100] cursor-pointer">
                            Suivant →
                        </button>

                        <button type="submit" x-show="step === totalSteps" x-cloak class="rounded-xl bg-[#6e0a13] px-7 py-2.5 text-sm font-semibold text-white hover:bg-[#55070e] cursor-pointer">
                            Soumettre ma boutique
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
@endsection
