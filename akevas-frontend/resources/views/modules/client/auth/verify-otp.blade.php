@extends('layouts.auth')

@section('title', 'Vérification OTP — Akevas')

@section('content')
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold text-slate-900">Vérifiez votre code</h1>
        <p class="mt-1 text-sm text-slate-500">Saisissez le code à 6 chiffres reçu par email.</p>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('client.password.verify.submit') }}" class="space-y-4">
        @csrf
        <div>
            <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:outline-none">
            @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="otp" class="block text-sm font-medium text-slate-700">Code OTP (6 chiffres)</label>
            <input id="otp" name="otp" type="text" maxlength="6" required autofocus placeholder="123456" class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-center text-lg font-bold tracking-[0.3em] focus:border-[#ed7e0f] focus:outline-none">
            @error('otp') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="w-full rounded-xl bg-[#ed7e0f] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#d66a00]">
            Vérifier le code
        </button>
    </form>
@endsection
