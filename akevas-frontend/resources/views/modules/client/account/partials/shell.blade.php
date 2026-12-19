@extends('layouts.client')

@section('content')
    @php
        $shellUser = $user ?? ($portalUser ?? []);
        $displayName = trim((string) ($shellUser['userName'] ?? $shellUser['name'] ?? 'Client'));
        $displayEmail = trim((string) ($shellUser['email'] ?? ''));
        $displayPhone = trim((string) ($shellUser['phone_number'] ?? ''));

        $words = preg_split('/\s+/', $displayName, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $initials = '';
        foreach (array_slice($words, 0, 2) as $word) {
            $initials .= mb_strtoupper(mb_substr($word, 0, 1));
        }
        $initials = $initials !== '' ? $initials : 'CL';

        $isDashboard = request()->routeIs('client.account');
        $isOrders = request()->routeIs('client.orders') || request()->routeIs('client.orders.show');
        $isProfile = request()->routeIs('client.profile');
    @endphp

    <div class="mx-auto max-w-[1280px] px-4 py-6 pb-24 sm:px-6 sm:py-8 lg:px-8 lg:pb-12">
        {{-- Navigation mobile / tablette (< lg) --}}
        <nav class="no-scrollbar mb-6 flex items-center gap-2 overflow-x-auto pb-1 lg:hidden" aria-label="Menu compte">
            <a
                href="{{ route('client.account') }}"
                wire:navigate
                class="shrink-0 rounded-lg border px-3.5 py-2 text-xs font-medium transition {{ $isDashboard ? 'border-[#ed7e0f] bg-[#ed7e0f] text-white' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50' }}"
            >
                Tableau de bord
            </a>
            <a
                href="{{ route('client.orders') }}"
                wire:navigate
                class="shrink-0 rounded-lg border px-3.5 py-2 text-xs font-medium transition {{ $isOrders ? 'border-[#ed7e0f] bg-[#ed7e0f] text-white' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50' }}"
            >
                Mes commandes
            </a>
            <a
                href="{{ route('client.profile') }}"
                wire:navigate
                class="shrink-0 rounded-lg border px-3.5 py-2 text-xs font-medium transition {{ $isProfile ? 'border-[#ed7e0f] bg-[#ed7e0f] text-white' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50' }}"
            >
                Mon profil
            </a>
            <a
                href="{{ route('client.cart') }}"
                wire:navigate
                class="shrink-0 rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50"
            >
                Panier
            </a>
        </nav>

        <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12">
            {{-- Sidebar Desktop (>= lg) --}}
            <aside class="hidden lg:col-span-3 lg:block">
                <div class="sticky top-28 rounded-xl border border-slate-200/70 bg-white p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
                    {{-- Identité utilisateur --}}
                    <div class="flex items-center gap-3.5 border-b border-slate-100 pb-4">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#6E0A13] text-sm font-semibold text-white">
                            {{ $initials }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-slate-900">{{ $displayName }}</p>
                            @if($displayEmail !== '')
                                <p class="truncate text-xs text-slate-500">{{ $displayEmail }}</p>
                            @elseif($displayPhone !== '')
                                <p class="truncate text-xs text-slate-500">{{ $displayPhone }}</p>
                            @endif
                        </div>
                    </div>

                    {{-- Navigation --}}
                    <nav class="mt-4 space-y-1" aria-label="Navigation espace client">
                        <a
                            href="{{ route('client.account') }}"
                            wire:navigate
                            class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ $isDashboard ? 'bg-orange-50 text-[#ed7e0f]' : 'text-slate-700 hover:bg-slate-50 hover:text-slate-900' }}"
                        >
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                            </svg>
                            <span>Tableau de bord</span>
                        </a>

                        <a
                            href="{{ route('client.orders') }}"
                            wire:navigate
                            class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ $isOrders ? 'bg-orange-50 text-[#ed7e0f]' : 'text-slate-700 hover:bg-slate-50 hover:text-slate-900' }}"
                        >
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                            </svg>
                            <span>Mes commandes</span>
                        </a>

                        <a
                            href="{{ route('client.cart') }}"
                            wire:navigate
                            class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50 hover:text-slate-900"
                        >
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272" />
                            </svg>
                            <span>Mon panier</span>
                        </a>

                        <a
                            href="{{ route('client.profile') }}"
                            wire:navigate
                            class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ $isProfile ? 'bg-orange-50 text-[#ed7e0f]' : 'text-slate-700 hover:bg-slate-50 hover:text-slate-900' }}"
                        >
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                            <span>Mon profil</span>
                        </a>
                    </nav>

                    {{-- Déconnexion --}}
                    <form method="POST" action="{{ route('client.logout') }}" class="mt-4 border-t border-slate-100 pt-4">
                        @csrf
                        <button
                            type="submit"
                            class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-slate-500 transition hover:bg-red-50 hover:text-red-600"
                        >
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                            </svg>
                            <span>Déconnexion</span>
                        </button>
                    </form>
                </div>
            </aside>

            {{-- Contenu principal --}}
            <div class="min-w-0 lg:col-span-9">
                @yield('account_content')
            </div>
        </div>
    </div>
@endsection
