@extends('layouts.client')

@php
    $titles = [
        'success' => 'Paiement confirmé | Akevas',
        'cancel' => 'Paiement annulé | Akevas',
        'error' => 'Erreur de paiement | Akevas',
    ];
    $headings = [
        'success' => 'Paiement confirmé',
        'cancel' => 'Paiement annulé',
        'error' => 'Échec du paiement',
    ];
@endphp

@section('title', $titles[$status] ?? 'Statut du paiement | Akevas')

@section('content')
    <div class="mx-auto max-w-xl px-4 py-12 pb-24 sm:px-6 sm:py-20">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-xs sm:p-10">
            @if($status === 'success')
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                </div>
            @elseif($status === 'cancel')
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-amber-100 text-amber-600">
                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                    </svg>
                </div>
            @else
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-red-100 text-red-600">
                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </div>
            @endif

            <h1 class="mt-5 text-2xl font-bold text-slate-900">{{ $headings[$status] ?? 'Statut du paiement' }}</h1>
            <p class="mt-2 text-sm text-slate-600">{{ $message }}</p>

            @if(!empty($ref))
                <div class="mt-5 rounded-lg bg-slate-50 px-4 py-3 text-xs text-slate-600">
                    Référence : <span class="font-mono font-semibold text-slate-900">{{ $ref }}</span>
                </div>
            @endif

            <div class="mt-7 flex flex-col justify-center gap-3 sm:flex-row">
                @if($status === 'success' && !empty($ref))
                    <a
                        href="{{ route('client.orders.receipt', ['ref' => $ref]) }}"
                        class="inline-flex items-center justify-center rounded-lg bg-[#ed7e0f] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#d66a00]"
                    >
                        Voir le reçu
                    </a>
                @elseif($status !== 'success')
                    <a
                        href="{{ route('client.checkout') }}"
                        class="inline-flex items-center justify-center rounded-lg bg-[#ed7e0f] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#d66a00]"
                    >
                        Réessayer le paiement
                    </a>
                @endif

                <a
                    href="{{ route('client.home') }}"
                    wire:navigate
                    class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-5 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
                >
                    Retour à l'accueil
                </a>
            </div>
        </div>
    </div>
@endsection
