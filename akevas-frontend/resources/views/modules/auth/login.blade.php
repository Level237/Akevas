@extends('layouts.auth')

@section('title', 'Connexion — ' . $portal->label())

@section('content')
    <div class="mb-6 text-center">
        <p class="text-xs font-semibold uppercase tracking-wider text-amber-600">{{ $portal->domain() }}</p>
        <h1 class="mt-1 text-2xl font-bold text-slate-900">{{ $portal->label() }}</h1>
        <p class="mt-1 text-sm text-slate-500">Connectez-vous avec votre numéro de téléphone.</p>
    </div>

    @if(session('error'))
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if(session('success'))
        <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route($portal->value . '.login.submit') }}" class="space-y-4">
        @csrf

        <div>
            <label for="phone_number" class="block text-sm font-medium text-slate-700">Numéro de téléphone</label>
            <input
                id="phone_number"
                name="phone_number"
                type="text"
                value="{{ old('phone_number') }}"
                required
                autofocus
                class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200"
            >
            @error('phone_number')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-700">Mot de passe</label>
            <input
                id="password"
                name="password"
                type="password"
                required
                class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200"
            >
            @error('password')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <button
            type="submit"
            class="w-full rounded-lg bg-[#ed7e0f] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#d66a00]"
        >
            Se connecter
        </button>
    </form>

    @if($portal === \App\Core\Auth\Portal::Client)
        <div class="mt-5 flex items-center justify-between text-xs text-slate-500">
            <a href="{{ route('client.password.forgot') }}" class="hover:text-[#ed7e0f] hover:underline">Mot de passe oublié ?</a>
            <a href="{{ route('client.register') }}" class="font-semibold text-[#ed7e0f] hover:underline">Créer un compte</a>
        </div>
    @endif
@endsection
