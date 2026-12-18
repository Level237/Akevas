@extends('layouts.client')

@section('title', 'Mon Profil | Akevas')

@section('content')
    <div class="mx-auto max-w-2xl px-4 py-8 sm:px-6 lg:px-8">
        <a href="{{ route('client.account') }}" class="text-xs font-semibold text-slate-500 hover:text-[#ed7e0f]">← Mon compte</a>

        <div class="mt-4 rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8">
            <h1 class="text-xl font-bold text-slate-900">Informations personnelles</h1>
            <p class="mt-1 text-sm text-slate-500">Mettez à jour votre nom, email et numéro de téléphone.</p>

            @if(session('success'))
                <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('client.profile.update') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="userName" class="block text-sm font-medium text-slate-700">Nom complet</label>
                    <input id="userName" name="userName" type="text" value="{{ old('userName', $user['userName'] ?? $user['name'] ?? '') }}" required class="mt-1 block w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:outline-none">
                    @error('userName') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user['email'] ?? '') }}" required class="mt-1 block w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:outline-none">
                    @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="phone_number" class="block text-sm font-medium text-slate-700">Numéro de téléphone</label>
                    <input id="phone_number" name="phone_number" type="tel" value="{{ old('phone_number', $user['phone_number'] ?? '') }}" required class="mt-1 block w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:outline-none">
                    @error('phone_number') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="rounded-xl bg-[#ed7e0f] px-6 py-2.5 text-sm font-bold text-white transition hover:bg-[#d66a00]">
                    Enregistrer les modifications
                </button>
            </form>
        </div>
    </div>
@endsection
