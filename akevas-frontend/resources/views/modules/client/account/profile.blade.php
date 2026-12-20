@extends('modules.client.account.partials.shell')

@section('title', 'Mon profil | Akevas')

@section('account_content')
    @php
        $userName = trim((string) ($user['userName'] ?? $user['name'] ?? 'Client'));
        $email = trim((string) ($user['email'] ?? ''));
        $rawPhone = trim((string) ($user['phone_number'] ?? ''));
        $cleanPhone = preg_replace('/^\+?237\s*/', '', $rawPhone) ?? $rawPhone;
    @endphp

    <div class="space-y-6">
        <div>
            <h1 class="text-xl font-bold text-slate-900 sm:text-2xl">Mon profil</h1>
            <p class="mt-0.5 text-sm text-slate-500">Mettez à jour vos coordonnées personnelles.</p>
        </div>

        <div class="max-w-2xl rounded-xl border border-slate-200/70 bg-white p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)] sm:p-7">
            {{-- Résumé identité --}}
            <div class="mb-6 flex items-center gap-4 border-b border-slate-100 pb-6">
                <x-user.avatar :user="$user" size="xl" bg="bg-[#6E0A13]" />
                <div class="min-w-0">
                    <p class="truncate text-base font-semibold text-slate-900">{{ $userName }}</p>
                    @if($email !== '')
                        <p class="mt-0.5 flex items-center gap-1.5 truncate text-xs text-slate-500">
                            <i class="fa-regular fa-envelope text-[11px]" aria-hidden="true"></i>
                            <span class="truncate">{{ $email }}</span>
                        </p>
                    @endif
                    @if($rawPhone !== '')
                        <p class="mt-0.5 flex items-center gap-1.5 truncate text-xs text-slate-500">
                            <i class="fa-solid fa-phone text-[10px]" aria-hidden="true"></i>
                            <span class="truncate">{{ $rawPhone }}</span>
                        </p>
                    @endif
                </div>
            </div>

            @if(session('success'))
                <div class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('client.profile.update') }}"
                class="space-y-4"
                x-data="{
                    submitting: false,
                    phone: @js(old('phone_number', $cleanPhone)),
                    sanitizePhone() {
                        this.phone = this.phone.replace(/^\+?237\s?/, '').replace(/\D/g, '').slice(0, 9);
                    }
                }"
                @submit="submitting = true"
            >
                @csrf

                <div>
                    <label for="userName" class="block text-xs font-medium text-slate-700">Nom complet</label>
                    <input
                        id="userName"
                        name="userName"
                        type="text"
                        value="{{ old('userName', $user['userName'] ?? $user['name'] ?? '') }}"
                        required
                        class="mt-1.5 h-11 w-full rounded-lg border border-slate-300 bg-white px-3.5 text-sm text-slate-900 focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/15"
                    >
                    @error('userName') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="block text-xs font-medium text-slate-700">Adresse email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email', $email) }}"
                        required
                        class="mt-1.5 h-11 w-full rounded-lg border border-slate-300 bg-white px-3.5 text-sm text-slate-900 focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/15"
                    >
                    @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="phone_number" class="block text-xs font-medium text-slate-700">Numéro de téléphone</label>
                    <div class="mt-1.5 flex items-center rounded-lg border border-slate-300 bg-white transition focus-within:border-[#ed7e0f] focus-within:ring-2 focus-within:ring-[#ed7e0f]/15">
                        <span class="flex h-11 shrink-0 items-center rounded-l-lg border-r border-slate-200 bg-slate-50 px-3 text-xs font-semibold text-slate-600 select-none">
                            +237
                        </span>
                        <input
                            id="phone_number"
                            name="phone_number"
                            type="tel"
                            inputmode="numeric"
                            required
                            x-model="phone"
                            @input="sanitizePhone()"
                            class="h-11 flex-1 rounded-r-lg border-0 bg-transparent px-3.5 text-sm text-slate-900 focus:outline-none focus:ring-0"
                        >
                    </div>
                    @error('phone_number') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="pt-2">
                    <button
                        type="submit"
                        :disabled="submitting"
                        class="inline-flex h-11 w-full items-center justify-center rounded-lg bg-[#ed7e0f] px-6 text-sm font-semibold text-white transition hover:bg-[#d66a00] disabled:opacity-70 sm:w-auto"
                    >
                        <span x-show="!submitting" class="inline-flex items-center gap-2">
                            <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i>
                            <span>Enregistrer les modifications</span>
                        </span>
                        <span x-show="submitting" x-cloak class="h-4 w-4 animate-spin rounded-full border-2 border-white border-t-transparent"></span>
                    </button>
                </div>
            </form>
        </div>

        {{-- Déconnexion mobile --}}
        <form method="POST" action="{{ route('client.logout') }}" class="lg:hidden">
            @csrf
            <button
                type="submit"
                class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-red-200 bg-white px-4 py-2.5 text-sm font-medium text-red-600 transition hover:bg-red-50"
            >
                <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
                <span>Se déconnecter</span>
            </button>
        </form>
    </div>
@endsection
