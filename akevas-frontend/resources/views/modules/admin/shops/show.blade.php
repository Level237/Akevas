@extends('layouts.admin')

@section('title', 'Détails de la boutique — Administration Akevas')

@section('content')
    @php
        $shopId = (string) ($shop['shop_id'] ?? $shop['id'] ?? $seller['id'] ?? '');
        $state = (string) ($shop['state'] ?? '0');
        $images = is_array($shop['images'] ?? null) ? $shop['images'] : [];
        $categories = is_array($shop['categories'] ?? null) ? $shop['categories'] : [];
        $docs = array_filter([
            $seller['identity_card_in_front'] ?? null,
            $seller['identity_card_in_back'] ?? null,
            $seller['identity_card_with_the_person'] ?? null,
        ]);
    @endphp

    <div x-data="{ rejectOpen: false, lightbox: null }" class="space-y-6">
        <a href="{{ route('admin.shops.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-gray-600 transition hover:text-gray-900">
            <x-admin.icon name="arrow-left" class="h-4 w-4" />
            Retour à la liste des boutiques
        </a>

        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <h1 class="text-2xl font-bold text-gray-900">Détails de la boutique</h1>

            <div class="flex flex-wrap items-center gap-2">
                @if ($state !== '2')
                    <button
                        type="button"
                        @click="rejectOpen = true"
                        class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-red-200 bg-red-100 px-4 py-2 text-sm font-medium text-red-600 transition hover:bg-red-200"
                    >
                        <x-admin.icon name="x" class="h-4 w-4" />
                        Rejeter
                    </button>
                @endif

                @if ($state !== '1')
                    <form method="POST" action="{{ route('admin.shops.confirm', $shopId) }}">
                        @csrf
                        <input type="hidden" name="action" value="approve">
                        <button
                            type="submit"
                            class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-green-200 bg-green-100 px-4 py-2 text-sm font-medium text-green-600 transition hover:bg-green-200"
                        >
                            <x-admin.icon name="check" class="h-4 w-4" />
                            Approuver
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            <div class="space-y-6 rounded-xl border border-gray-200/80 bg-white p-6 shadow-xs md:col-span-2">
                <div>
                    <h2 class="text-xl font-bold text-gray-900">{{ $shop['shop_name'] ?? 'Boutique' }}</h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Nom de la boutique visible : <span class="font-bold text-gray-900">{{ $shop['shop_key'] ?? $shop['shop_name'] ?? '' }}</span>
                    </p>
                </div>

                @if (!empty($shop['shop_profile']))
                    <img
                        src="{{ $shop['shop_profile'] }}"
                        alt="{{ $shop['shop_name'] ?? '' }}"
                        @click="lightbox = @js($shop['shop_profile'])"
                        class="h-64 w-full cursor-pointer rounded-lg object-cover"
                    >
                @endif

                @if (!empty($images))
                    <div>
                        <h3 class="mb-3 text-lg font-semibold text-gray-900">Galerie de la boutique</h3>
                        <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                            @foreach ($images as $img)
                                @php $imgSrc = is_array($img) ? ($img['path'] ?? $img['url'] ?? '') : $img; @endphp
                                @if ($imgSrc)
                                    <img src="{{ $imgSrc }}" alt="" @click="lightbox = @js($imgSrc)" class="h-32 w-full cursor-pointer rounded-lg object-cover">
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif

                <div>
                    <h3 class="mb-3 text-lg font-semibold text-gray-900">Document personnel du vendeur</h3>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        @forelse ($docs as $doc)
                            <img src="{{ $doc }}" alt="Document KYC" @click="lightbox = @js($doc)" class="h-32 w-full cursor-pointer rounded-lg border border-gray-100 object-cover">
                        @empty
                            <p class="text-sm text-gray-400">Aucun document fourni.</p>
                        @endforelse
                    </div>
                </div>

                <div class="space-y-3 pt-2">
                    <h3 class="text-lg font-semibold text-gray-900">À propos de {{ $shop['shop_name'] ?? '' }}</h3>
                    <p class="text-sm leading-relaxed text-gray-600">{{ $shop['shop_description'] ?? '' }}</p>
                    <div class="grid gap-2 text-sm text-gray-700">
                        <p class="flex items-center gap-2"><x-admin.icon name="phone" class="h-4 w-4 text-gray-400" /> {{ $seller['phone_number'] ?? '' }}</p>
                        <p class="flex items-center gap-2"><x-admin.icon name="mail" class="h-4 w-4 text-gray-400" /> {{ $seller['email'] ?? '' }}</p>
                        <p class="flex items-center gap-2"><x-admin.icon name="map-pin" class="h-4 w-4 text-gray-400" /> {{ $shop['town'] ?? '' }}</p>
                        <p class="flex items-center gap-2"><x-admin.icon name="globe" class="h-4 w-4 text-gray-400" /> {{ $shop['quarter'] ?? '' }}</p>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="rounded-xl border border-gray-200/80 bg-white p-6 shadow-xs">
                    <h3 class="mb-3 text-base font-semibold text-gray-900">Informations du propriétaire</h3>
                    <div class="space-y-1">
                        <p class="font-semibold text-gray-900">{{ $seller['firstName'] ?? '' }} {{ $seller['lastName'] ?? '' }}</p>
                        <p class="text-sm text-gray-500">{{ $seller['email'] ?? '' }}</p>
                        <p class="text-sm text-gray-500">{{ $seller['phone_number'] ?? '' }}</p>
                    </div>
                </div>

                <div class="rounded-xl border border-gray-200/80 bg-white p-6 shadow-xs">
                    <h3 class="mb-3 text-base font-semibold text-gray-900">Statut de la boutique</h3>
                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium text-white {{ $state === '1' ? 'bg-green-500' : ($state === '2' ? 'bg-red-500' : 'bg-orange-500') }}">
                        {{ $state === '1' ? 'Approuvé' : ($state === '2' ? 'Rejeté' : 'Non approuvé') }}
                    </span>
                </div>

                <div class="rounded-xl border border-gray-200/80 bg-white p-6 shadow-xs">
                    <h3 class="mb-3 text-base font-semibold text-gray-900">Catégories de la boutique</h3>
                    <div class="flex flex-wrap gap-2">
                        @forelse ($categories as $cat)
                            <span class="rounded-md bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700">{{ $cat['category_name'] ?? '' }}</span>
                        @empty
                            <span class="text-xs text-gray-400">Aucune catégorie</span>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- Modale Rejet --}}
        <div x-show="rejectOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-xs" @keydown.escape.window="rejectOpen = false">
            <div @click.outside="rejectOpen = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
                <h3 class="text-lg font-semibold text-gray-900">Rejeter la boutique</h3>
                <p class="mt-1 text-sm text-gray-500">
                    Veuillez expliquer le motif du rejet de cette boutique. Cette information sera envoyée au vendeur.
                </p>
                <form method="POST" action="{{ route('admin.shops.confirm', $shopId) }}" class="mt-4 space-y-4">
                    @csrf
                    <input type="hidden" name="action" value="reject">
                    <input type="hidden" name="user_id" value="{{ $seller['id'] ?? '' }}">
                    <textarea
                        name="message"
                        rows="4"
                        required
                        placeholder="Saisissez le motif du rejet..."
                        class="w-full rounded-xl border border-gray-200 p-3 text-sm focus:border-red-400 focus:outline-none"
                    ></textarea>
                    <div class="flex justify-end gap-3">
                        <button type="button" @click="rejectOpen = false" class="cursor-pointer rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Annuler</button>
                        <button type="submit" class="cursor-pointer rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">Confirmer le rejet</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Lightbox --}}
        <div x-show="lightbox" x-cloak @click="lightbox = null" class="fixed inset-0 z-50 flex items-center justify-center bg-black/85 p-4">
            <button type="button" @click="lightbox = null" class="absolute right-6 top-6 cursor-pointer rounded-full bg-white/10 p-2 text-white hover:bg-white/20">
                <x-admin.icon name="x" class="h-6 w-6" />
            </button>
            <img :src="lightbox" alt="" class="max-h-[90vh] max-w-full rounded-lg object-contain" @click.stop>
        </div>
    </div>
@endsection
