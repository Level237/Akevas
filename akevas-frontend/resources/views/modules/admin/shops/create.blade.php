@extends('layouts.admin')

@section('title', 'Ajouter une boutique — Administration Akevas')

@section('content')
    <div
        class="mx-auto max-w-5xl space-y-6"
        x-data="{
            towns: @js($towns),
            quarters: @js($quarters),
            townId: @js((string) old('town_id', '')),
            quarterId: @js((string) old('quarter_id', '')),
            get filteredQuarters() {
                if (!this.townId) return [];
                return this.quarters.filter((q) => String(q.town_id) === String(this.townId));
            }
        }"
    >
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.shops.index') }}" class="rounded-lg p-2 text-gray-500 transition hover:bg-gray-100">
                <x-admin.icon name="arrow-left" class="h-5 w-5" />
            </a>
            <h1 class="text-2xl font-bold text-gray-900">Ajouter une nouvelle boutique</h1>
        </div>

        <form method="POST" action="{{ route('admin.shops.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            {{-- 1. Informations du vendeur --}}
            <div class="rounded-xl border border-gray-200/80 bg-white p-6 shadow-xs">
                <h2 class="mb-5 text-lg font-semibold text-gray-900">Informations du vendeur</h2>
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">Prénom</label>
                        <input type="text" name="firstName" required value="{{ old('firstName') }}" class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:outline-none">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">Nom</label>
                        <input type="text" name="lastName" required value="{{ old('lastName') }}" class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:outline-none">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email" required value="{{ old('email') }}" class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:outline-none">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">Téléphone</label>
                        <input type="text" name="phone_number" required value="{{ old('phone_number') }}" class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:outline-none">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">Date de naissance</label>
                        <input type="date" name="birthDate" required value="{{ old('birthDate') }}" class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:outline-none">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">Nationalité</label>
                        <input type="text" name="nationality" required value="{{ old('nationality') }}" class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:outline-none">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">Mot de passe</label>
                        <input type="password" name="password" required minlength="6" class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:outline-none">
                    </div>
                    <div class="flex items-center gap-3 pt-6">
                        <input id="isWholesaler" type="checkbox" name="isWholesaler" value="1" @checked(old('isWholesaler')) class="h-4 w-4 rounded border-gray-300 text-[#ed7e0f] focus:ring-[#ed7e0f]">
                        <label for="isWholesaler" class="text-sm font-medium text-gray-700">Grossiste</label>
                    </div>
                </div>
            </div>

            {{-- 2. Informations de la boutique --}}
            <div class="rounded-xl border border-gray-200/80 bg-white p-6 shadow-xs">
                <h2 class="mb-5 text-lg font-semibold text-gray-900">Informations de la boutique</h2>
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">Nom de la boutique</label>
                        <input type="text" name="shop_name" required value="{{ old('shop_name') }}" class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:outline-none">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">Type de produit</label>
                        <input type="text" name="product_type" required value="{{ old('product_type') }}" class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:outline-none">
                    </div>
                    <div class="md:col-span-2">
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">Description</label>
                        <textarea name="shop_description" rows="3" class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:outline-none">{{ old('shop_description') }}</textarea>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">Ville</label>
                        <select name="town_id" x-model="townId" @change="quarterId = ''" required class="w-full rounded-lg border border-gray-200 bg-gray-50 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:outline-none">
                            <option value="">Sélectionnez une ville</option>
                            @foreach ($towns as $town)
                                <option value="{{ $town['id'] ?? '' }}">{{ $town['town_name'] ?? '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">Quartier</label>
                        <select name="quarter_id" x-model="quarterId" :disabled="!townId" required class="w-full rounded-lg border border-gray-200 bg-gray-50 px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:outline-none disabled:opacity-50">
                            <option value="">Sélectionnez un quartier</option>
                            <template x-for="quarter in filteredQuarters" :key="quarter.id">
                                <option :value="String(quarter.id)" x-text="quarter.quarter_name"></option>
                            </template>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">Genre de la boutique</label>
                        <select name="shop_gender" required class="w-full rounded-lg border border-gray-200 bg-white px-3.5 py-2.5 text-sm focus:border-[#ed7e0f] focus:outline-none">
                            <option value="">Sélectionnez un genre</option>
                            <option value="homme" @selected(old('shop_gender') === 'homme')>Homme</option>
                            <option value="femme" @selected(old('shop_gender') === 'femme')>Femme</option>
                            <option value="enfant" @selected(old('shop_gender') === 'enfant')>Enfant</option>
                            <option value="mixte" @selected(old('shop_gender') === 'mixte')>Mixte</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">Logo de la boutique</label>
                        <input type="file" name="shop_profile" accept="image/*" @change="window.akevasCompressInput?.($event.target, { maxFiles: 1 })" class="block w-full text-xs text-gray-500 file:mr-3 file:rounded-lg file:border-0 file:bg-orange-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-[#ed7e0f]">
                    </div>
                </div>
            </div>

            {{-- 3. Documents d'identité --}}
            <div class="rounded-xl border border-gray-200/80 bg-white p-6 shadow-xs">
                <h2 class="mb-5 text-lg font-semibold text-gray-900">Documents d'identité</h2>
                <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                    @foreach ([
                        'identity_card_in_front' => 'CNI Recto',
                        'identity_card_in_back' => 'CNI Verso',
                        'identity_card_with_the_person' => 'Photo avec CNI',
                    ] as $field => $label)
                        <label class="flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-gray-200 p-5 text-center transition hover:border-[#ed7e0f]">
                            <x-admin.icon name="upload" class="mb-2 h-7 w-7 text-gray-400" />
                            <span class="text-sm font-medium text-gray-700">{{ $label }}</span>
                            <input type="file" name="{{ $field }}" accept="image/*" @change="window.akevasCompressInput?.($event.target, { maxFiles: 1 })" class="mt-2 block w-full text-xs text-gray-500">
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- 4. Images de la boutique --}}
            <div class="rounded-xl border border-gray-200/80 bg-white p-6 shadow-xs">
                <h2 class="mb-4 text-lg font-semibold text-gray-900">Images de la boutique</h2>
                <label class="flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-gray-200 p-6 text-center transition hover:border-[#ed7e0f]">
                    <x-admin.icon name="upload" class="mb-2 h-8 w-8 text-gray-400" />
                    <span class="text-sm text-gray-600">Cliquez pour télécharger les images</span>
                    <input type="file" name="images[]" accept="image/*" multiple @change="window.akevasCompressInput?.($event.target, { maxFiles: 6 })" class="mt-3 block text-xs text-gray-500">
                </label>
            </div>

            {{-- 5. Catégories --}}
            <div class="rounded-xl border border-gray-200/80 bg-white p-6 shadow-xs">
                <h2 class="mb-4 text-lg font-semibold text-gray-900">Catégories</h2>
                <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
                    @foreach ($categories as $cat)
                        <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-gray-100 p-2.5 text-sm hover:bg-gray-50">
                            <input type="checkbox" name="categories[]" value="{{ $cat['id'] ?? '' }}" @checked(in_array((string) ($cat['id'] ?? ''), array_map('strval', (array) old('categories', [])), true)) class="h-4 w-4 rounded border-gray-300 text-[#ed7e0f] focus:ring-[#ed7e0f]">
                            <span class="text-gray-700">{{ $cat['category_name'] ?? '' }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.shops.index') }}" class="rounded-lg border border-gray-200 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">Annuler</a>
                <button type="submit" class="cursor-pointer rounded-lg bg-[#ed7e0f] px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-[#ed7e0f]/90">
                    Créer la boutique
                </button>
            </div>
        </form>
    </div>
@endsection
