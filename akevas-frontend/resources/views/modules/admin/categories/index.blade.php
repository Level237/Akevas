@extends('layouts.admin')

@section('title', 'Catégories — Administration Akevas')

@section('content')
    @php $clientDomain = config('akevas.domains.client'); @endphp
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-2xl font-bold text-gray-900">Catégories</h1>
            <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-[#ed7e0f] px-4 py-2.5 text-sm font-medium text-white transition hover:bg-[#d66d00]">
                <x-admin.icon name="plus" class="h-4 w-4" />
                <span>Ajouter une catégorie</span>
            </a>
        </div>

        <div class="overflow-hidden rounded-xl bg-white shadow-md">
            @if (empty($categories))
                <div class="py-12 text-center">
                    <x-admin.icon name="folder" class="mx-auto mb-3 h-12 w-12 text-gray-300" />
                    <p class="text-sm text-gray-500">Aucune catégorie trouvée</p>
                </div>
            @else
                <div class="hidden overflow-x-auto lg:block">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-gray-100 bg-gray-50/70 text-xs uppercase text-gray-500">
                            <tr>
                                <th class="px-5 py-3.5">Catégorie</th>
                                <th class="px-5 py-3.5">Nombre de produits</th>
                                <th class="px-5 py-3.5">URL</th>
                                <th class="px-5 py-3.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($categories as $cat)
                                <tr class="hover:bg-gray-50/60">
                                    <td class="px-5 py-3.5">
                                        <div class="flex items-center gap-3">
                                            <x-user.avatar :user="['userName' => $cat['category_name'] ?? 'C', 'profile' => $cat['category_profile'] ?? null]" size="sm" bg="bg-gray-100 text-gray-600" />
                                            <span class="font-medium text-gray-900">{{ $cat['category_name'] ?? '' }}</span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <span class="rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-700">{{ $cat['products_count'] ?? 0 }} produits</span>
                                    </td>
                                    <td class="px-5 py-3.5 font-mono text-xs text-gray-500">{{ $cat['category_url'] ?? '' }}</td>
                                    <td class="px-5 py-3.5 text-right">
                                        <div class="inline-flex items-center gap-1">
                                            <a href="{{ route('admin.categories.edit', $cat['id'] ?? '') }}" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-gray-500 hover:bg-gray-100" title="Modifier">
                                                <x-admin.icon name="edit" class="h-4 w-4" />
                                            </a>
                                            <form method="POST" action="{{ route('admin.categories.destroy', $cat['id'] ?? '') }}" onsubmit="return confirm('Supprimer cette catégorie ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg text-red-500 hover:bg-red-50" title="Supprimer">
                                                    <x-admin.icon name="trash" class="h-4 w-4" />
                                                </button>
                                            </form>
                                            <a href="http://{{ $clientDomain }}/c/{{ $cat['category_url'] ?? '' }}" target="_blank" rel="noopener" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-blue-500 hover:bg-blue-50" title="Voir">
                                                <x-admin.icon name="eye" class="h-4 w-4" />
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="space-y-4 p-4 lg:hidden">
                    @foreach ($categories as $cat)
                        <div class="rounded-xl border border-gray-200 p-4 space-y-3">
                            <div class="flex items-center gap-3">
                                <x-user.avatar :user="['userName' => $cat['category_name'] ?? 'C', 'profile' => $cat['category_profile'] ?? null]" size="md" bg="bg-gray-100 text-gray-600" />
                                <div>
                                    <h3 class="font-semibold text-gray-900">{{ $cat['category_name'] ?? '' }}</h3>
                                    <span class="rounded-full bg-blue-100 px-2 py-0.5 text-[11px] font-medium text-blue-700">{{ $cat['products_count'] ?? 0 }} produits</span>
                                </div>
                            </div>
                            <p class="inline-block rounded bg-gray-100 px-2 py-1 font-mono text-xs text-gray-600">{{ $cat['category_url'] ?? '' }}</p>
                            <div class="flex gap-2">
                                <a href="{{ route('admin.categories.edit', $cat['id'] ?? '') }}" class="flex h-9 flex-1 items-center justify-center gap-1.5 rounded-lg border border-gray-200 text-xs font-medium text-gray-700">Modifier</a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $cat['id'] ?? '') }}" onsubmit="return confirm('Supprimer cette catégorie ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="flex h-9 cursor-pointer items-center justify-center gap-1 rounded-lg border border-red-200 px-3 text-xs font-medium text-red-600">Supprimer</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
