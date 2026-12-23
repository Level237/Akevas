@extends('layouts.base')

@section('title', 'Création de votre boutique — Akevas')
@section('body_class', 'min-h-screen bg-gradient-to-b from-blue-50 to-white text-slate-900 antialiased')

@section('layout')
    <div
        class="flex min-h-screen flex-col items-center justify-center bg-gradient-to-b from-blue-50 to-white px-4"
        x-data="{
            steps: [
                'Création de votre boutique...',
                'Configuration de votre espace vendeur...',
                'Préparation de vos outils de vente...',
                'Finalisation de votre compte...'
            ],
            currentStep: 0,
            progress: 0,
            error: null,
            pollTimer: null,
            progressTimer: null,
            pollAttempts: 0,
            maxPollAttempts: 30,
            startUrl: @js(route('seller.register.generating.start')),
            statusUrl: @js(route('seller.register.generating.status')),
            csrfToken: @js(csrf_token()),

            async init() {
                // 1. Lancer immédiatement la création asynchrone côté backend
                try {
                    const res = await fetch(this.startUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': this.csrfToken,
                        },
                    });
                    const data = await res.json().catch(() => ({}));
                    if (!res.ok || data.ok === false) {
                        this.error = data.message || 'Une erreur est survenue lors de la création de votre boutique. Veuillez actualiser la page et réessayer.';
                        return;
                    }
                } catch (e) {
                    this.error = 'Une erreur est survenue lors de la création de votre boutique. Veuillez actualiser la page et réessayer.';
                    return;
                }

                // 2. Animer les 3 premières étapes pendant l'exécution du job (0% -> 75%)
                this.animateProgressTo(75);

                // 3. Poller le statut réel de la boutique toutes les 3.5s
                this.checkStatus();
                this.pollTimer = setInterval(() => this.checkStatus(), 3500);
            },

            animateProgressTo(target) {
                clearInterval(this.progressTimer);
                this.progressTimer = setInterval(() => {
                    if (this.progress >= target) {
                        clearInterval(this.progressTimer);
                        return;
                    }
                    this.progress += 1;
                    if (this.progress < 25) this.currentStep = 0;
                    else if (this.progress < 50) this.currentStep = 1;
                    else if (this.progress < 75) this.currentStep = 2;
                    else this.currentStep = 3;
                }, 120);
            },

            async checkStatus() {
                if (this.error) {
                    clearInterval(this.pollTimer);
                    return;
                }
                this.pollAttempts += 1;
                if (this.pollAttempts > this.maxPollAttempts) {
                    clearInterval(this.pollTimer);
                    clearInterval(this.progressTimer);
                    this.error = 'La création de votre boutique prend plus de temps que prévu. Veuillez réessayer ou vous connecter si votre compte a déjà été créé.';
                    return;
                }
                try {
                    const res = await fetch(this.statusUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': this.csrfToken,
                        },
                    });
                    const data = await res.json().catch(() => ({}));
                    if (data.exists === true && data.redirect) {
                        clearInterval(this.pollTimer);
                        clearInterval(this.progressTimer);
                        this.currentStep = 3;
                        this.progress = 100;
                        setTimeout(() => {
                            window.location.href = data.redirect;
                        }, 1000);
                    }
                } catch (e) {
                    // Réessai automatique au prochain tick
                }
            }
        }"
    >
        {{-- État d'erreur (fidèle à StoreGenerationPage.tsx) --}}
        <template x-if="error">
            <div class="w-full max-w-md rounded-lg bg-red-50 p-6 text-center shadow-lg">
                <h3 class="mb-4 text-xl font-bold text-red-700">Erreur</h3>
                <p class="mb-4 text-red-600" x-text="error"></p>
                <button
                    type="button"
                    @click="window.location.reload()"
                    class="cursor-pointer rounded-lg bg-red-600 px-6 py-2 text-white transition hover:bg-red-700"
                >
                    Actualiser la page
                </button>
            </div>
        </template>

        {{-- État de progression (fidèle à StoreGenerationPage.tsx) --}}
        <template x-if="!error">
            <div class="w-full max-w-2xl space-y-8">
                {{-- Icône Boutique outline fine (fidèle à Lucide Store de StoreGenerationPage.tsx) --}}
                <div class="flex justify-center">
                    <div class="animate-bounce">
                        <svg class="h-24 w-24 text-[#ed7e0f]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7"/>
                            <path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/>
                            <path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4"/>
                            <path d="M2 7h20"/>
                            <path d="M22 7v3a2 2 0 0 1-2 2a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 16 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 12 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 8 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 4 12a2 2 0 0 1-2-2V7"/>
                        </svg>
                    </div>
                </div>

                {{-- Texte de progression --}}
                <div class="space-y-2 text-center">
                    <h2
                        class="text-2xl font-bold text-gray-800"
                        x-text="progress === 100 ? 'Configuration terminée !' : 'Configuration en cours...'"
                    >Configuration en cours...</h2>
                    <p class="text-gray-600" x-text="steps[currentStep]">Création de votre boutique...</p>
                </div>

                {{-- Barre de progression --}}
                <div class="relative pt-1">
                    <div class="mb-2 flex items-center justify-between">
                        <span class="inline-block rounded-full bg-[#ed7e0f]/10 px-2.5 py-1 text-xs font-semibold uppercase text-[#ed7e0f]">
                            Progression
                        </span>
                        <span class="inline-block text-xs font-semibold text-[#ed7e0f]" x-text="`${progress}%`">0%</span>
                    </div>
                    <div class="mb-4 flex h-2 overflow-hidden rounded-full bg-[#ed7e0f]/20">
                        <div
                            class="bg-[#ed7e0f] transition-all duration-300 ease-out"
                            :style="`width: ${progress}%`"
                        ></div>
                    </div>
                </div>

                {{-- Icône de validation à 100% (outline fine) --}}
                <div x-show="progress === 100" x-cloak class="flex justify-center">
                    <svg class="h-16 w-16 text-[#ed7e0f]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                </div>

                {{-- Liste des 4 étapes --}}
                <div class="space-y-2">
                    <template x-for="(label, idx) in steps" :key="label">
                        <div
                            class="flex items-center space-x-3 transition-opacity duration-300"
                            :class="idx <= currentStep ? 'opacity-100' : 'opacity-30'"
                        >
                            <div
                                class="h-2 w-2 rounded-full"
                                :class="idx <= currentStep ? 'bg-[#ed7e0f]' : 'bg-gray-300'"
                            ></div>
                            <span
                                class="text-sm"
                                :class="idx <= currentStep ? 'text-gray-800' : 'text-gray-400'"
                                x-text="label"
                            ></span>
                        </div>
                    </template>
                </div>
            </div>
        </template>
    </div>
@endsection
