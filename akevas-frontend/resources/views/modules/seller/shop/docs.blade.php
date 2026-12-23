@extends('layouts.seller')

@section('title', 'Documents de vérification — Espace Vendeur')
@section('page_title', 'Documents KYC')

@section('content')
    @php
        $profileUrl = $shopProfile ?? \App\Core\Support\ProductNormalizer::validImageUrl($shop['shop_profile'] ?? null);
        $previews = $kycPreviews ?? [
            'identity_card_in_front' => \App\Core\Support\ProductNormalizer::validImageUrl($sellerData['identity_card_in_front'] ?? null),
            'identity_card_in_back' => \App\Core\Support\ProductNormalizer::validImageUrl($sellerData['identity_card_in_back'] ?? null),
            'identity_card_with_the_person' => \App\Core\Support\ProductNormalizer::validImageUrl($sellerData['identity_card_with_the_person'] ?? null),
        ];
        $shopState = (string) ($shop['state'] ?? '0');
        $stateMeta = match ($shopState) {
            '1' => ['label' => 'Dossier validé', 'cls' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
            '2' => ['label' => 'Documents à corriger', 'cls' => 'bg-rose-50 text-rose-700 border-rose-200'],
            default => ['label' => 'En cours de vérification', 'cls' => 'bg-amber-50 text-amber-700 border-amber-200'],
        };
    @endphp

    <div class="mx-auto max-w-4xl space-y-6">
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Mise à jour de vos documents</h2>
                <p class="mt-1 text-sm text-slate-600">
                    Consultez vos pièces déjà enregistrées et transmettez des photos nettes si une mise à jour est nécessaire.
                </p>
            </div>
            <span class="inline-flex w-fit rounded-full border px-3 py-1 text-xs font-medium {{ $stateMeta['cls'] }}">
                {{ $stateMeta['label'] }}
            </span>
        </div>

        <form method="POST" action="{{ route('seller.docs.update') }}" enctype="multipart/form-data" class="space-y-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
            @csrf

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <label class="block cursor-pointer space-y-3 rounded-xl border-2 border-dashed border-slate-200 p-4 transition hover:border-[#ed7e0f]">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-sm font-semibold text-slate-900">Logo de la boutique</span>
                        <span class="rounded-full px-2 py-0.5 text-[11px] font-medium {{ $profileUrl ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                            {{ $profileUrl ? 'Enregistré' : 'Non fourni' }}
                        </span>
                    </div>
                    @if ($profileUrl)
                        <img src="{{ $profileUrl }}" alt="Logo actuel" onerror="this.classList.add('hidden')" class="h-28 w-28 rounded-lg border border-slate-200 object-cover">
                    @endif
                    <input type="file" name="shop_profile" accept="image/*" @change="window.akevasCompressInput && window.akevasCompressInput($event.target, { maxSizeMB: 1.0, maxFiles: 1 })" class="block w-full text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-orange-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#ed7e0f]">
                </label>

                @foreach ([
                    ['field' => 'identity_card_in_front', 'label' => 'CNI Recto', 'hint' => 'Face avant de votre pièce d\'identité'],
                    ['field' => 'identity_card_in_back', 'label' => 'CNI Verso', 'hint' => 'Face arrière de votre pièce d\'identité'],
                    ['field' => 'identity_card_with_the_person', 'label' => 'Photo avec la CNI', 'hint' => 'Selfie tenant votre pièce d\'identité visible'],
                ] as $doc)
                    @php $docUrl = $previews[$doc['field']] ?? null; @endphp
                    <label class="block cursor-pointer space-y-3 rounded-xl border-2 border-dashed border-slate-200 p-4 transition hover:border-[#ed7e0f]">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-sm font-semibold text-slate-900">{{ $doc['label'] }}</span>
                            <span class="rounded-full px-2 py-0.5 text-[11px] font-medium {{ $docUrl ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                {{ $docUrl ? 'Enregistré' : 'Non fourni' }}
                            </span>
                        </div>
                        <span class="block text-xs text-slate-500">{{ $doc['hint'] }}</span>
                        @if ($docUrl)
                            <img src="{{ $docUrl }}" alt="{{ $doc['label'] }}" onerror="this.classList.add('hidden')" class="h-28 w-full rounded-lg border border-slate-200 object-cover">
                        @endif
                        <input type="file" name="{{ $doc['field'] }}" accept="image/*" @change="window.akevasCompressInput && window.akevasCompressInput($event.target, { maxSizeMB: 1.0, maxFiles: 1 })" class="block w-full text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-orange-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#ed7e0f]">
                    </label>
                @endforeach
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-4">
                <a href="{{ route('seller.dashboard') }}" class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Annuler
                </a>
                <button type="submit" class="cursor-pointer rounded-xl bg-[#ed7e0f] px-6 py-2.5 text-sm font-semibold text-white hover:bg-[#d97100]">
                    Envoyer les documents
                </button>
            </div>
        </form>
    </div>
@endsection
