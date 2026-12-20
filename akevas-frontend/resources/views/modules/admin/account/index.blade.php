@extends('layouts.admin')

@section('title', 'Mon compte — Administration Akevas')

@section('content')
    @php
        $displayName = $adminUser['userName'] ?? $adminUser['firstName'] ?? $adminUser['name'] ?? 'Administrateur';
        $displayEmail = $adminUser['email'] ?? '';
        $displayPhone = $adminUser['phone_number'] ?? '';
    @endphp

    <div class="mx-auto max-w-4xl overflow-hidden rounded-2xl bg-gradient-to-br from-orange-50 via-white to-orange-100 pb-8 shadow-sm">
        {{-- Bannière orange (fidèle à AdminAccountPage.tsx) --}}
        <div class="relative flex h-44 w-full items-end justify-center bg-gradient-to-r from-orange-500 to-orange-600">
            <div class="absolute -bottom-14 z-10 flex h-28 w-28 items-center justify-center rounded-full border-4 border-white bg-gradient-to-br from-orange-200 to-orange-400 text-4xl font-bold text-white shadow-xl">
                {{ mb_strtoupper(mb_substr((string) $displayName, 0, 1)) }}
            </div>
        </div>

        <div class="mx-4 mt-20 rounded-2xl bg-white p-6 pt-16 shadow-xl sm:mx-8 sm:p-8 sm:pt-16 relative" x-data="{ editing: false }">
            <div class="absolute right-6 top-6 flex items-center gap-2.5">
                <a href="{{ route('admin.dashboard') }}" class="rounded-lg p-1.5 text-orange-500 hover:bg-orange-50" title="Retour au tableau de bord">
                    <x-admin.icon name="arrow-left" class="h-5 w-5" />
                </a>
                <span class="inline-flex items-center gap-1 rounded-full border border-orange-200 bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-600">
                    <x-admin.icon name="shield" class="h-3 w-3" />
                    Administrateur
                </span>
            </div>

            <div class="mb-8 space-y-1.5 text-center">
                <h1 class="flex items-center justify-center gap-2 text-2xl font-bold text-gray-900">
                    <x-admin.icon name="user" class="h-5 w-5 text-orange-500" />
                    {{ $displayName }}
                </h1>
                <p class="flex items-center justify-center gap-2 text-sm text-gray-500">
                    <x-admin.icon name="mail" class="h-4 w-4 text-orange-500" />
                    {{ $displayEmail }}
                </p>
                <p class="flex items-center justify-center gap-2 text-sm text-gray-500">
                    <x-admin.icon name="phone" class="h-4 w-4 text-orange-500" />
                    {{ $displayPhone }}
                </p>
            </div>

            <form method="POST" action="{{ route('admin.account.update') }}" class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <label for="userName" class="mb-1.5 block text-sm font-medium text-gray-700">Nom d'utilisateur</label>
                        <div class="relative">
                            <x-admin.icon name="user" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-orange-400" />
                            <input id="userName" name="userName" type="text" required value="{{ old('userName', $displayName) }}" :disabled="!editing" class="w-full rounded-lg border border-gray-300 py-2.5 pl-10 pr-4 text-sm focus:border-orange-400 focus:outline-none disabled:bg-gray-50">
                        </div>
                    </div>
                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700">Email</label>
                        <div class="relative">
                            <x-admin.icon name="mail" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-orange-400" />
                            <input id="email" name="email" type="email" required value="{{ old('email', $displayEmail) }}" :disabled="!editing" class="w-full rounded-lg border border-gray-300 py-2.5 pl-10 pr-4 text-sm focus:border-orange-400 focus:outline-none disabled:bg-gray-50">
                        </div>
                    </div>
                    <div>
                        <label for="phone_number" class="mb-1.5 block text-sm font-medium text-gray-700">Numéro de téléphone</label>
                        <div class="relative">
                            <x-admin.icon name="phone" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-orange-400" />
                            <input id="phone_number" name="phone_number" type="tel" required value="{{ old('phone_number', $displayPhone) }}" :disabled="!editing" class="w-full rounded-lg border border-gray-300 py-2.5 pl-10 pr-4 text-sm focus:border-orange-400 focus:outline-none disabled:bg-gray-50">
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap justify-center gap-3 pt-4">
                    <button type="button" x-show="!editing" @click="editing = true" class="inline-flex cursor-pointer items-center gap-2 rounded-lg bg-gradient-to-r from-orange-500 to-orange-600 px-8 py-2.5 text-sm font-medium text-white shadow-md hover:from-orange-600 hover:to-orange-700">
                        <x-admin.icon name="edit" class="h-4 w-4" />
                        Modifier le profil
                    </button>

                    <button type="submit" x-show="editing" x-cloak class="inline-flex cursor-pointer items-center gap-2 rounded-lg bg-gradient-to-r from-orange-500 to-orange-600 px-8 py-2.5 text-sm font-medium text-white shadow-md hover:from-orange-600 hover:to-orange-700">
                        Enregistrer les modifications
                    </button>
                    <button type="button" x-show="editing" x-cloak @click="editing = false" class="cursor-pointer rounded-lg border border-gray-200 px-6 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Annuler
                    </button>
                </div>
            </form>

            <div class="mt-10 border-t border-gray-100 pt-6 text-center">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex cursor-pointer items-center gap-2 rounded-lg bg-red-500 px-6 py-2.5 text-sm font-medium text-white hover:bg-red-600">
                        <x-admin.icon name="logout" class="h-4 w-4" />
                        Déconnexion
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
