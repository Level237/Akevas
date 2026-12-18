@extends('layouts.auth')

@section('title', 'Créer un compte — Akevas')

@section('content')
    <div class="mb-6 text-center">
        <a href="{{ route('client.home') }}" class="inline-block">
            <x-brand.logo size="sm" />
        </a>
        <h1 class="mt-3 text-2xl font-bold text-slate-900">Créer votre compte</h1>
        <p class="mt-1 text-sm text-slate-500">Rejoignez Akevas Marketplace en quelques secondes.</p>
    </div>

    <form method="POST" action="{{ route('client.register.submit') }}" class="space-y-4">
        @csrf

        <div>
            <label for="userName" class="block text-sm font-medium text-slate-700">Nom complet</label>
            <input id="userName" name="userName" type="text" value="{{ old('userName') }}" required class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/20">
            @error('userName') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/20">
            @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="phone_number" class="block text-sm font-medium text-slate-700">Numéro de téléphone</label>
            <input id="phone_number" name="phone_number" type="tel" value="{{ old('phone_number') }}" required placeholder="699000001" class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/20">
            @error('phone_number') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="residence" class="block text-sm font-medium text-slate-700">Ville de résidence</label>
            @if(!empty($towns))
                <select id="residence" name="residence" required class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-[#ed7e0f] focus:outline-none">
                    <option value="">Sélectionnez votre ville...</option>
                    @foreach($towns as $town)
                        @php $tName = $town['town_name'] ?? $town['name'] ?? ''; @endphp
                        @if($tName)
                            <option value="{{ $tName }}" @selected(old('residence') === $tName)>{{ $tName }}</option>
                        @endif
                    @endforeach
                </select>
            @else
                <input id="residence" name="residence" type="text" value="{{ old('residence') }}" required placeholder="Douala" class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-[#ed7e0f] focus:outline-none">
            @endif
            @error('residence') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-700">Mot de passe (8 caractères min.)</label>
            <input id="password" name="password" type="password" required class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-[#ed7e0f] focus:outline-none">
            @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-slate-700">Confirmer le mot de passe</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-[#ed7e0f] focus:outline-none">
        </div>

        <button type="submit" class="w-full rounded-xl bg-[#ed7e0f] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#d66a00]">
            Créer mon compte
        </button>
    </form>

    <p class="mt-5 text-center text-xs text-slate-500">
        Déjà inscrit ?
        <a href="{{ route('client.login') }}" class="font-semibold text-[#ed7e0f] hover:underline">Se connecter</a>
    </p>
@endsection
