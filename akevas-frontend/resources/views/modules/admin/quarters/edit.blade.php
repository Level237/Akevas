@extends('layouts.admin')

@section('title', 'Modifier le quartier — Administration Akevas')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.quarters.index') }}" class="rounded-lg p-2 text-gray-500 hover:bg-gray-100"><x-admin.icon name="arrow-left" class="h-5 w-5" /></a>
            <h1 class="text-2xl font-bold text-gray-900">Modifier le quartier</h1>
        </div>

        <div class="rounded-xl border border-gray-200/80 bg-white p-6 shadow-xs">
            <h2 class="mb-5 text-lg font-semibold text-gray-900">Informations du quartier</h2>
            <form method="POST" action="{{ route('admin.quarters.update', $quarter['id'] ?? '') }}" class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <label for="quarter_name" class="mb-1.5 block text-sm font-medium text-gray-700">Nom du quartier</label>
                        <input id="quarter_name" name="quarter_name" type="text" required value="{{ old('quarter_name', $quarter['quarter_name'] ?? '') }}" class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:outline-none">
                    </div>
                    <div>
                        <label for="town_id" class="mb-1.5 block text-sm font-medium text-gray-700">Ville</label>
                        <select id="town_id" name="town_id" required class="w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:outline-none">
                            @foreach ($towns as $town)
                                <option value="{{ $town['id'] ?? '' }}" @selected((string) old('town_id', $quarter['town_id'] ?? '') === (string) ($town['id'] ?? ''))>{{ $town['town_name'] ?? '' }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="flex justify-end gap-3">
                    <a href="{{ route('admin.quarters.index') }}" class="rounded-lg border border-gray-200 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">Annuler</a>
                    <button type="submit" class="cursor-pointer rounded-lg bg-[#ed7e0f] px-5 py-2.5 text-sm font-medium text-white hover:bg-[#d66d00]">Mettre à jour</button>
                </div>
            </form>
        </div>
    </div>
@endsection
