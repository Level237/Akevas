@extends('layouts.base')

@section('layout')
    <div class="flex min-h-screen bg-slate-50">
        <aside class="hidden w-64 shrink-0 border-r border-slate-200 bg-white lg:flex lg:flex-col">
            <div class="flex h-16 items-center border-b border-slate-200 px-6 text-lg font-bold text-emerald-700">
                Akevas Vendeur
            </div>
            <nav class="flex-1 space-y-1 p-4 text-sm">
                <a href="{{ route('seller.dashboard') }}" class="block rounded-lg bg-emerald-50 px-3 py-2 font-medium text-emerald-800">
                    Tableau de bord
                </a>
            </nav>
        </aside>

        <div class="flex flex-1 flex-col">
            <header class="flex h-16 items-center justify-between border-b border-slate-200 bg-white px-6">
                <span class="text-sm font-semibold text-slate-800">@yield('page_title', 'Espace Vendeur')</span>
                <div class="flex items-center gap-3 text-sm">
                    <span class="text-slate-600">{{ $portalUser['name'] ?? 'Vendeur' }}</span>
                    <form method="POST" action="{{ route('seller.logout') }}">
                        @csrf
                        <button type="submit" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium hover:bg-slate-100">
                            Déconnexion
                        </button>
                    </form>
                </div>
            </header>
            <main class="flex-1 p-6">
                @yield('content')
            </main>
        </div>
    </div>
@endsection
