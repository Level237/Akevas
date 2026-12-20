@extends('layouts.admin')

@section('title', 'Quartiers — Administration Akevas')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-2xl font-bold text-gray-900">Quartiers</h1>
            <a href="{{ route('admin.quarters.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-[#ed7e0f] px-4 py-2.5 text-sm font-medium text-white hover:bg-[#d66d00]">
                <x-admin.icon name="plus" class="h-4 w-4" />
                <span>Ajouter un quartier</span>
            </a>
        </div>

        <div class="overflow-hidden rounded-xl bg-white shadow-md">
            @if (empty($quarters))
                <div class="py-12 text-center">
                    <x-admin.icon name="map-pin" class="mx-auto mb-3 h-12 w-12 text-gray-300" />
                    <p class="text-sm text-gray-500">Aucun quartier trouvé</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-gray-100 bg-gray-50/70 text-xs uppercase text-gray-500">
                            <tr>
                                <th class="px-5 py-3.5">Nom du quartier</th>
                                <th class="px-5 py-3.5">Ville</th>
                                <th class="px-5 py-3.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($quarters as $quarter)
                                <tr class="hover:bg-gray-50/60">
                                    <td class="px-5 py-3.5 font-medium text-gray-900">{{ $quarter['quarter_name'] ?? '' }}</td>
                                    <td class="px-5 py-3.5 text-gray-600">{{ $quarter['town_name'] ?? ($quarter['town']['town_name'] ?? '') }}</td>
                                    <td class="px-5 py-3.5 text-right">
                                        <div class="inline-flex items-center gap-1">
                                            <a href="{{ route('admin.quarters.edit', $quarter['id'] ?? '') }}" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-gray-500 hover:bg-gray-100" title="Modifier">
                                                <x-admin.icon name="edit" class="h-4 w-4" />
                                            </a>
                                            <form method="POST" action="{{ route('admin.quarters.destroy', $quarter['id'] ?? '') }}" onsubmit="return confirm('Supprimer ce quartier ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg text-red-500 hover:bg-red-50" title="Supprimer">
                                                    <x-admin.icon name="trash" class="h-4 w-4" />
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
