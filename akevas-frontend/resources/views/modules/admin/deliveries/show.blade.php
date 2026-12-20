@extends('layouts.admin')

@section('title', 'Détails du livreur — Administration Akevas')

@section('content')
    @php
        $did = (string) ($delivery['id'] ?? '');
        $isActive = !empty($delivery['isDelivery']);
        $quarters = is_array($vehicle['quarters'] ?? null) ? $vehicle['quarters'] : [];
    @endphp

    <div x-data="{ rejectOpen: false, lightbox: null }" class="space-y-6">
        <a href="{{ route('admin.deliveries.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-gray-600 hover:text-gray-900">
            <x-admin.icon name="arrow-left" class="h-4 w-4" />
            Retour à la liste des livreurs
        </a>

        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <h1 class="text-2xl font-bold text-gray-900">Détails du livreur</h1>
            <div class="flex flex-wrap gap-2">
                <button type="button" @click="rejectOpen = true" class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-red-200 bg-red-100 px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-200">
                    <x-admin.icon name="x" class="h-4 w-4" />
                    Rejeter
                </button>
                <form method="POST" action="{{ route('admin.deliveries.confirm', $did) }}">
                    @csrf
                    <input type="hidden" name="action" value="approve">
                    <button type="submit" class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-green-200 bg-green-100 px-4 py-2 text-sm font-medium text-green-600 hover:bg-green-200">
                        <x-admin.icon name="check" class="h-4 w-4" />
                        Approuver
                    </button>
                </form>
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            <div class="space-y-6 rounded-xl border border-gray-200/80 bg-white p-6 shadow-xs md:col-span-2">
                <div>
                    <h2 class="text-xl font-bold text-gray-900">{{ $delivery['firstName'] ?? '' }} {{ $delivery['lastName'] ?? '' }}</h2>
                    <p class="text-sm text-gray-500">Email : <span class="font-semibold text-gray-900">{{ $delivery['email'] ?? '' }}</span></p>
                </div>

                @if (!empty($vehicle['vehicle_image']))
                    <img src="{{ $vehicle['vehicle_image'] }}" alt="" @click="lightbox = @js($vehicle['vehicle_image'])" class="h-64 w-full cursor-pointer rounded-lg object-cover">
                @endif

                <div>
                    <h3 class="mb-3 text-lg font-semibold text-gray-900">Documents personnels du livreur</h3>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        @foreach (array_filter([
                            $delivery['identity_card_in_front'] ?? null,
                            $delivery['identity_card_with_the_person'] ?? null,
                            $delivery['drivers_license'] ?? null,
                        ]) as $doc)
                            <img src="{{ $doc }}" alt="Document" @click="lightbox = @js($doc)" class="h-32 w-full cursor-pointer rounded-lg border border-gray-100 object-cover">
                        @endforeach
                    </div>
                </div>

                <div class="space-y-2">
                    <h3 class="text-lg font-semibold text-gray-900">Modèle du véhicule</h3>
                    <p class="text-sm text-gray-700">{{ $vehicle['vehicle_model'] ?? 'Non renseigné' }}</p>
                    <p class="flex items-center gap-2 text-sm text-gray-600"><x-admin.icon name="phone" class="h-4 w-4 text-gray-400" /> {{ $delivery['phone_number'] ?? '' }}</p>
                    <p class="flex items-center gap-2 text-sm text-gray-600"><x-admin.icon name="mail" class="h-4 w-4 text-gray-400" /> {{ $delivery['email'] ?? '' }}</p>
                    <p class="flex items-center gap-2 text-sm text-gray-600"><x-admin.icon name="globe" class="h-4 w-4 text-gray-400" /> {{ $vehicle['vehicle_number'] ?? '' }}</p>
                </div>
            </div>

            <div class="space-y-6">
                <div class="rounded-xl border border-gray-200/80 bg-white p-6 shadow-xs">
                    <h3 class="mb-3 text-base font-semibold text-gray-900">Informations du propriétaire</h3>
                    <p class="font-semibold text-gray-900">{{ $delivery['firstName'] ?? '' }}</p>
                    <p class="text-sm text-gray-500">{{ $delivery['email'] ?? '' }}</p>
                    <p class="text-sm text-gray-500">{{ $delivery['phone_number'] ?? '' }}</p>
                </div>

                <div class="rounded-xl border border-gray-200/80 bg-white p-6 shadow-xs">
                    <h3 class="mb-3 text-base font-semibold text-gray-900">Statut du livreur</h3>
                    <span class="inline-flex rounded-md px-3 py-1 text-xs font-medium {{ $isActive ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $isActive ? 'Approuvé' : 'non approuvé' }}
                    </span>
                </div>

                <div class="rounded-xl border border-gray-200/80 bg-white p-6 shadow-xs">
                    <h3 class="mb-3 text-base font-semibold text-gray-900">Quartiers de livraison</h3>
                    <div class="flex flex-wrap gap-2">
                        @forelse ($quarters as $quarter)
                            <span class="rounded-md bg-gray-100 px-2.5 py-1 text-xs text-gray-700">{{ $quarter['quarter_name'] ?? '' }}</span>
                        @empty
                            <span class="text-xs text-gray-400">Aucun quartier renseigné</span>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div x-show="rejectOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-xs" @keydown.escape.window="rejectOpen = false">
            <div @click.outside="rejectOpen = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
                <h3 class="text-lg font-semibold text-gray-900">Rejeter le livreur</h3>
                <p class="mt-1 text-sm text-gray-500">Veuillez expliquer le motif du rejet de ce livreur.</p>
                <form method="POST" action="{{ route('admin.deliveries.confirm', $did) }}" class="mt-4 space-y-4">
                    @csrf
                    <input type="hidden" name="action" value="reject">
                    <textarea name="message" rows="4" required placeholder="Saisissez le motif du rejet..." class="w-full rounded-xl border border-gray-200 p-3 text-sm focus:border-red-400 focus:outline-none"></textarea>
                    <div class="flex justify-end gap-3">
                        <button type="button" @click="rejectOpen = false" class="cursor-pointer rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Annuler</button>
                        <button type="submit" class="cursor-pointer rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">Confirmer le rejet</button>
                    </div>
                </form>
            </div>
        </div>

        <div x-show="lightbox" x-cloak @click="lightbox = null" class="fixed inset-0 z-50 flex items-center justify-center bg-black/85 p-4">
            <img :src="lightbox" alt="" class="max-h-[90vh] max-w-full rounded-lg object-contain" @click.stop>
        </div>
    </div>
@endsection
