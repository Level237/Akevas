@extends('layouts.auth')

@section('title', 'Nouveau mot de passe — Akevas')

@section('content')
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold text-slate-900">Nouveau mot de passe</h1>
        <p class="mt-1 text-sm text-slate-500">Choisissez un mot de passe sécurisé pour {{ $email }}.</p>
    </div>

    <form method="POST" action="{{ route('client.password.reset.submit') }}" class="space-y-4">
        @csrf
        <div>
            <label for="password" class="block text-sm font-medium text-slate-700">Nouveau mot de passe</label>
            <input id="password" name="password" type="password" required autofocus class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:outline-none">
            @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-slate-700">Confirmer le mot de passe</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:outline-none">
        </div>

        <button type="submit" class="w-full rounded-xl bg-[#ed7e0f] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#d66a00]">
            Réinitialiser le mot de passe
        </button>
    </form>
@endsection
