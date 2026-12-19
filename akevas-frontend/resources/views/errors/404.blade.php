@extends('layouts.base')

@section('title', 'Page introuvable | Akevas')
@section('body_class', 'min-h-screen bg-[#F8F9FC] text-slate-900 antialiased flex items-center justify-center p-6')

@section('layout')
    <div class="w-full max-w-md text-center">
        <a href="{{ url('/') }}" class="inline-block">
            <img src="{{ asset('images/logo.png') }}" alt="Akevas" class="mx-auto h-14 w-auto object-contain">
        </a>
        <p class="mt-6 text-6xl font-bold tracking-tight text-slate-900">404</p>
        <h1 class="mt-2 text-xl font-semibold text-slate-900">Page introuvable</h1>
        <p class="mt-2 text-sm text-slate-500">
            La page que vous recherchez n'existe pas ou a été déplacée.
        </p>
        <a
            href="{{ url('/') }}"
            class="mt-6 inline-flex items-center justify-center rounded-lg bg-[#ed7e0f] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#d66a00]"
        >
            Retour à l'accueil
        </a>
    </div>
@endsection
