@extends('layouts.auth')

@section('title', 'Mot de passe oublié — Akevas')

@section('content')
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold text-slate-900">Mot de passe oublié</h1>
        <p class="mt-1 text-sm text-slate-500">Entrez votre adresse email pour recevoir un code OTP à 6 chiffres.</p>
    </div>

    <form method="POST" action="{{ route('client.password.forgot.submit') }}" class="space-y-4">
        @csrf
        <div>
            <label for="email" class="block text-sm font-medium text-slate-700">Adresse email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:outline-none">
            @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="w-full rounded-xl bg-[#ed7e0f] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#d66a00]">
            Envoyer le code
        </button>
    </form>

    <p class="mt-5 text-center text-xs text-slate-500">
        <a href="{{ route('client.login') }}" class="font-semibold text-slate-700 hover:underline">← Retour à la connexion</a>
    </p>
@endsection
