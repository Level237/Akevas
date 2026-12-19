@extends('layouts.client')

@section('title', 'Contact | Akevas')
@section('meta_description', 'Contactez l\'équipe support Akevas Marketplace pour toute question sur vos commandes, boutiques ou livraisons.')

@section('content')
    <div class="mx-auto max-w-[1120px] px-4 py-8 pb-24 sm:px-6 sm:py-12 lg:px-8 lg:pb-16">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-slate-900 sm:text-3xl">Contactez le support</h1>
            <p class="mt-1.5 text-sm text-slate-500">Une question sur une commande, un paiement ou une boutique ? Écrivez-nous.</p>
        </div>

        <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12">
            {{-- Formulaire --}}
            <div class="rounded-xl border border-slate-200/70 bg-white p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)] sm:p-7 lg:col-span-8">
                @if(session('success'))
                    <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('client.contact.submit') }}" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="name" class="block text-xs font-medium text-slate-700">Votre nom</label>
                            <input
                                id="name"
                                name="name"
                                type="text"
                                value="{{ old('name') }}"
                                required
                                placeholder="Paul Mbarga"
                                class="mt-1.5 h-11 w-full rounded-lg border border-slate-300 bg-white px-3.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/15"
                            >
                            @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-medium text-slate-700">Votre email</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                required
                                placeholder="paul@exemple.com"
                                class="mt-1.5 h-11 w-full rounded-lg border border-slate-300 bg-white px-3.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/15"
                            >
                            @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="subject" class="block text-xs font-medium text-slate-700">Sujet</label>
                        <input
                            id="subject"
                            name="subject"
                            type="text"
                            value="{{ old('subject') }}"
                            required
                            placeholder="Suivi de commande, paiement, assistance boutique..."
                            class="mt-1.5 h-11 w-full rounded-lg border border-slate-300 bg-white px-3.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/15"
                        >
                        @error('subject') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="message" class="block text-xs font-medium text-slate-700">Votre message</label>
                        <textarea
                            id="message"
                            name="message"
                            rows="5"
                            required
                            placeholder="Décrivez votre demande en quelques lignes..."
                            class="mt-1.5 w-full resize-y rounded-lg border border-slate-300 bg-white p-3.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/15"
                        >{{ old('message') }}</textarea>
                        @error('message') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <button
                        type="submit"
                        class="inline-flex h-11 w-full items-center justify-center rounded-lg bg-[#ed7e0f] px-6 text-sm font-semibold text-white transition hover:bg-[#d66a00] sm:w-auto"
                    >
                        Envoyer le message
                    </button>
                </form>
            </div>

            {{-- Coordonnées --}}
            <aside class="rounded-xl border border-slate-200/70 bg-white p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)] sm:p-6 lg:col-span-4">
                <h2 class="text-sm font-semibold text-slate-900">Coordonnées</h2>

                <div class="mt-5 space-y-4 text-sm text-slate-600">
                    <div class="flex items-start gap-3">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#ed7e0f]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                        </svg>
                        <div>
                            <p class="font-medium text-slate-900">Email</p>
                            <a href="mailto:support@akevas.com" class="text-xs text-slate-600 hover:text-[#ed7e0f]">support@akevas.com</a>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#ed7e0f]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                        <div>
                            <p class="font-medium text-slate-900">Adresse</p>
                            <p class="text-xs text-slate-600">Douala, Cameroun</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#ed7e0f]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <div>
                            <p class="font-medium text-slate-900">Horaires</p>
                            <p class="text-xs text-slate-600">Lun – Sam · 08h00 – 19h00</p>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
@endsection
