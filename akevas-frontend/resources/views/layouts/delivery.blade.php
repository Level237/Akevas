@extends('layouts.base')

@section('layout')
    <div class="flex min-h-screen flex-col bg-slate-50">
        <header class="flex h-16 items-center justify-between border-b border-slate-200 bg-blue-950 px-4 text-white sm:px-6">
            <span class="text-base font-bold">Akevas Livreur</span>
            <div class="flex items-center gap-3 text-sm">
                <span class="text-blue-200">{{ $portalUser['name'] ?? 'Livreur' }}</span>
                <form method="POST" action="{{ route('delivery.logout') }}">
                    @csrf
                    <button type="submit" class="rounded-lg bg-blue-800 px-3 py-1.5 text-xs font-medium hover:bg-blue-700">
                        Déconnexion
                    </button>
                </form>
            </div>
        </header>

        <main class="mx-auto w-full max-w-5xl flex-1 p-4 sm:p-6">
            @yield('content')
        </main>
    </div>
@endsection
