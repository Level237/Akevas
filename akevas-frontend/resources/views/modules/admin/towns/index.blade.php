@extends('layouts.admin')

@section('title', 'Villes — Administration Akevas')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-2xl font-bold text-gray-900">Villes</h1>
            <a href="{{ route('admin.towns.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-[#ed7e0f] px-4 py-2.5 text-sm font-medium text-white hover:bg-[#d66d00]">
                <x-admin.icon name="plus" class="h-4 w-4" />
                <span>Ajouter une ville</span>
            </a>
        </div>

        <div class="overflow-hidden rounded-xl bg-white shadow-md">
            @if (empty($towns))
                <div class="py-12 text-center">
                    <x-admin.icon name="map" class="mx-auto mb-3 h-12 w-12 text-gray-300" />
                    <p class="text-sm text-gray-500">Aucune ville trouvée</p>
                </div>
            @else
                <div class="divide-y divide-gray-100">
                    @foreach ($towns as $town)
                        <div class="flex items-center justify-between px-5 py-4 hover:bg-gray-50/60">
                            <span class="font-medium text-gray-900">{{ $town['town_name'] ?? '' }}</span>
                            <div class="inline-flex items-center gap-1">
                                <a href="{{ route('admin.towns.edit', $town['id'] ?? '') }}" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-gray-500 hover:bg-gray-100" title="Modifier">
                                    <x-admin.icon name="edit" class="h-4 w-4" />
                                </a>
                                <form method="POST" action="{{ route('admin.towns.destroy', $town['id'] ?? '') }}" onsubmit="return confirm('Supprimer cette ville ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg text-red-500 hover:bg-red-50" title="Supprimer">
                                        <x-admin.icon name="trash" class="h-4 w-4" />
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
