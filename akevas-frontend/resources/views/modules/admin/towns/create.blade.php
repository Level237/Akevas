@extends('layouts.admin')

@section('title', 'Ajouter une ville — Administration Akevas')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.towns.index') }}" class="rounded-lg p-2 text-gray-500 hover:bg-gray-100"><x-admin.icon name="arrow-left" class="h-5 w-5" /></a>
            <h1 class="text-2xl font-bold text-gray-900">Créer une nouvelle ville</h1>
        </div>

        <div class="rounded-xl border border-gray-200/80 bg-white p-6 shadow-xs">
            <h2 class="mb-5 text-lg font-semibold text-gray-900">Informations de la ville</h2>
            <form method="POST" action="{{ route('admin.towns.store') }}" class="space-y-6">
                @csrf
                <div>
                    <label for="town_name" class="mb-1.5 block text-sm font-medium text-gray-700">Nom de la ville</label>
                    <input id="town_name" name="town_name" type="text" required value="{{ old('town_name') }}" placeholder="Entrez le nom de la ville" class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:outline-none">
                </div>
                <div class="flex justify-end gap-3">
                    <a href="{{ route('admin.towns.index') }}" class="rounded-lg border border-gray-200 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">Annuler</a>
                    <button type="submit" class="cursor-pointer rounded-lg bg-[#ed7e0f] px-5 py-2.5 text-sm font-medium text-white hover:bg-[#d66d00]">Créer la ville</button>
                </div>
            </form>
        </div>
    </div>
@endsection
