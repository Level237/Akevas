@extends('layouts.seller')

@section('title', 'Documents de vérification — Espace Vendeur')
@section('page_title', 'Documents KYC')

@section('content')
    <div class="max-w-3xl mx-auto space-y-6">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Mise à jour de vos documents</h2>
            <p class="text-sm text-slate-600 mt-1">
                Transmettez des photos nettes et lisibles pour accélérer la validation de votre boutique.
            </p>
        </div>

        <form method="POST" action="{{ route('seller.docs.update') }}" enctype="multipart/form-data" class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 space-y-6 shadow-xs">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <label class="block rounded-xl border-2 border-dashed border-slate-300 hover:border-[#ed7e0f] p-4 cursor-pointer space-y-2">
                    <span class="block text-sm font-semibold text-slate-900">Logo de la boutique</span>
                    @if (!empty($shop['shop_profile']))
                        <img src="{{ $shop['shop_profile'] }}" alt="Logo actuel" class="w-24 h-24 object-cover rounded-lg border border-slate-200">
                    @endif
                    <input type="file" name="shop_profile" accept="image/*" @change="window.akevasCompressInput && window.akevasCompressInput($event.target, { maxSizeMB: 1.0, maxFiles: 1 })" class="block w-full text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-orange-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#ed7e0f]">
                </label>

                <label class="block rounded-xl border-2 border-dashed border-slate-300 hover:border-[#ed7e0f] p-4 cursor-pointer space-y-2">
                    <span class="block text-sm font-semibold text-slate-900">CNI Recto</span>
                    <span class="block text-xs text-slate-500">Face avant de votre pièce d'identité</span>
                    <input type="file" name="identity_card_in_front" accept="image/*" @change="window.akevasCompressInput && window.akevasCompressInput($event.target, { maxSizeMB: 1.0, maxFiles: 1 })" class="block w-full text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-orange-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#ed7e0f]">
                </label>

                <label class="block rounded-xl border-2 border-dashed border-slate-300 hover:border-[#ed7e0f] p-4 cursor-pointer space-y-2">
                    <span class="block text-sm font-semibold text-slate-900">CNI Verso</span>
                    <span class="block text-xs text-slate-500">Face arrière de votre pièce d'identité</span>
                    <input type="file" name="identity_card_in_back" accept="image/*" @change="window.akevasCompressInput && window.akevasCompressInput($event.target, { maxSizeMB: 1.0, maxFiles: 1 })" class="block w-full text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-orange-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#ed7e0f]">
                </label>

                <label class="block rounded-xl border-2 border-dashed border-slate-300 hover:border-[#ed7e0f] p-4 cursor-pointer space-y-2">
                    <span class="block text-sm font-semibold text-slate-900">Photo avec la CNI</span>
                    <span class="block text-xs text-slate-500">Selfie tenant votre pièce d'identité visible</span>
                    <input type="file" name="identity_card_with_the_person" accept="image/*" @change="window.akevasCompressInput && window.akevasCompressInput($event.target, { maxSizeMB: 1.0, maxFiles: 1 })" class="block w-full text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-orange-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#ed7e0f]">
                </label>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('seller.dashboard') }}" class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Annuler
                </a>
                <button type="submit" class="rounded-xl bg-[#ed7e0f] px-6 py-2.5 text-sm font-semibold text-white hover:bg-[#d97100] cursor-pointer">
                    Envoyer les documents
                </button>
            </div>
        </form>
    </div>
@endsection
