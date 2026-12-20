@extends('modules.seller.auth.registration.layout')

@section('title', 'Adresse — Inscription Vendeur Akevas')
@section('progress', '83.5')

@section('step_content')
    <form
        method="POST"
        action="{{ route('seller.register.address.store') }}"
        class="space-y-8"
        x-data="{
            submitting: false,
            towns: @js($towns ?? []),
            quarters: @js($quarters ?? []),
            townId: @js((string) old('town_id', $address['town_id'] ?? '')),
            quarterId: @js((string) old('quarter_id', $address['quarter_id'] ?? '')),
            loadingLocations: false,
            locationsError: false,
            locationsUrl: @js(route('seller.register.locations')),
            get filteredQuarters() {
                if (!this.townId) return [];
                return this.quarters.filter(q => String(q.town_id ?? '') === String(this.townId));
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
                    if (this.towns.length === 0) this.locationsError = true;
                } catch (e) {
                    this.locationsError = true;
                } finally {
                    this.loadingLocations = false;
                }
            }
        }"
        x-init="if (towns.length === 0 || quarters.length === 0) loadLocations()"
        @submit="submitting = true"
    >
        @csrf

        <div class="space-y-2">
            <h2 class="text-2xl font-semibold tracking-tight text-gray-900">Adresse</h2>
            <p class="text-sm text-gray-500">
                Renseignez l'adresse de votre boutique ou votre residence personnelle
            </p>
        </div>

        <div class="rounded-xl bg-white p-6 shadow-sm">
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div class="space-y-2">
                    <label for="town_id" class="block text-sm font-medium text-gray-900">Ville</label>
                    <select
                        id="town_id"
                        name="town_id"
                        required
                        x-model="townId"
                        @change="quarterId = ''"
                        :disabled="loadingLocations || towns.length === 0"
                        class="h-12 w-full rounded-lg border border-gray-200 bg-white px-4 text-sm text-gray-900 focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/15 disabled:bg-gray-50 disabled:text-gray-400"
                    >
                        <option value="" x-text="loadingLocations ? 'Chargement des villes...' : 'Choisir une ville'">Choisir une ville</option>
                        <template x-for="town in towns" :key="String(town.id)">
                            <option :value="String(town.id)" :selected="String(town.id) === String(townId)" x-text="town.town_name ?? town.name"></option>
                        </template>
                    </select>
                </div>

                <div class="space-y-2">
                    <label for="quarter_id" class="block text-sm font-medium text-gray-900">Quartier</label>
                    <select
                        id="quarter_id"
                        name="quarter_id"
                        required
                        x-model="quarterId"
                        :disabled="loadingLocations || !townId || filteredQuarters.length === 0"
                        class="h-12 w-full rounded-lg border border-gray-200 bg-white px-4 text-sm text-gray-900 focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/15 disabled:bg-gray-50 disabled:text-gray-400"
                    >
                        <option
                            value=""
                            x-text="loadingLocations ? 'Chargement des quartiers...' : (!townId ? 'Choisir d\'abord une ville' : (filteredQuarters.length === 0 ? 'Aucun quartier trouvé, veuillez vérifier votre ville' : 'Choisir un quartier'))"
                        >Choisir un quartier</option>
                        <template x-for="quarter in filteredQuarters" :key="String(quarter.id)">
                            <option :value="String(quarter.id)" :selected="String(quarter.id) === String(quarterId)" x-text="quarter.quarter_name ?? quarter.name"></option>
                        </template>
                    </select>
                </div>
            </div>

            <div x-show="locationsError && towns.length === 0" x-cloak class="mt-4 flex items-center justify-between rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-800">
                <span>Impossible de charger la liste des villes et quartiers pour le moment.</span>
                <button type="button" @click="loadLocations()" class="font-semibold text-[#ed7e0f] hover:underline">Réessayer</button>
            </div>
        </div>

        <div class="space-y-1 text-sm text-gray-500">
            <p>* Cette adresse sera utilisée pour la facturation et la correspondance</p>
            <p>* Assurez-vous que l'adresse est valide et complète</p>
        </div>

        <div class="mt-8 flex justify-between">
            <a
                href="{{ route('seller.register.type') }}"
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
                <span x-text="submitting ? 'Validation...' : 'Suivant'">Suivant</span>
            </button>
        </div>
    </form>
@endsection
