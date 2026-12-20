@extends('layouts.admin')

@section('title', 'Modifier la catégorie — Administration Akevas')

@section('content')
    @php
        $currentGenderId = (string) (
            (is_array($category['genders'] ?? null) && !empty($category['genders'][0]['id']))
                ? $category['genders'][0]['id']
                : ($category['gender_id'] ?? '')
        );
        $currentParentId = (string) ($category['parent']['id'] ?? $category['parent_id'] ?? '');
    @endphp

    <div class="mx-auto max-w-4xl space-y-6">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.categories.index') }}" class="rounded-lg p-2 text-gray-500 hover:bg-gray-100">
                <x-admin.icon name="arrow-left" class="h-5 w-5" />
            </a>
            <h1 class="text-2xl font-bold text-gray-900">Modifier la catégorie</h1>
        </div>

        <div class="rounded-xl border border-gray-200/80 bg-white p-6 shadow-xs">
            <h2 class="mb-5 text-lg font-semibold text-gray-900">Informations de la catégorie</h2>

            <form method="POST" action="{{ route('admin.categories.update', $category['id'] ?? '') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <label for="category_name" class="mb-1.5 block text-sm font-medium text-gray-700">Nom de la catégorie</label>
                        <input id="category_name" name="category_name" type="text" required value="{{ old('category_name', $category['category_name'] ?? '') }}" class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:outline-none">
                    </div>

                    <div>
                        <label for="gender_id" class="mb-1.5 block text-sm font-medium text-gray-700">Genre</label>
                        <select id="gender_id" name="gender_id" required class="w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:outline-none">
                            @foreach ($genders as $gender)
                                <option value="{{ $gender['id'] ?? '' }}" @selected((string) old('gender_id', $currentGenderId) === (string) ($gender['id'] ?? ''))>{{ $gender['gender_name'] ?? $gender['name'] ?? '' }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="parent_id" class="mb-1.5 block text-sm font-medium text-gray-700">Catégorie parente (Optionnel)</label>
                        <select id="parent_id" name="parent_id" class="w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:outline-none">
                            <option value="">Aucune catégorie parente</option>
                            @foreach ($parentCategories as $cat)
                                <option value="{{ $cat['id'] ?? '' }}" @selected((string) old('parent_id', $currentParentId) === (string) ($cat['id'] ?? ''))>{{ $cat['category_name'] ?? '' }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Image de la catégorie</label>
                    @if (!empty($category['category_profile']))
                        <img src="{{ $category['category_profile'] }}" alt="" class="mb-3 h-24 w-24 rounded-lg border border-gray-200 object-cover">
                    @endif
                    <input type="file" name="category_profile" accept="image/*" @change="window.akevasCompressInput?.($event.target, { maxFiles: 1 })" class="block w-full text-xs text-gray-500 file:mr-3 file:rounded-lg file:border-0 file:bg-orange-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-[#ed7e0f]">
                </div>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('admin.categories.index') }}" class="rounded-lg border border-gray-200 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">Annuler</a>
                    <button type="submit" class="cursor-pointer rounded-lg bg-[#ed7e0f] px-5 py-2.5 text-sm font-medium text-white hover:bg-[#d66d00]">Enregistrer les modifications</button>
                </div>
            </form>
        </div>
    </div>
@endsection
