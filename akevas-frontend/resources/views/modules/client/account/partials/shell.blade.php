@extends('layouts.client')

@section('content')
    @php
        $shellUser = $user ?? ($portalUser ?? []);
        $displayName = trim((string) ($shellUser['userName'] ?? $shellUser['name'] ?? 'Client'));
        $displayEmail = trim((string) ($shellUser['email'] ?? ''));
        $displayPhone = trim((string) ($shellUser['phone_number'] ?? ''));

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
                class="inline-flex shrink-0 items-center gap-2 rounded-lg border px-3.5 py-2 text-xs font-medium transition {{ $isDashboard ? 'border-[#ed7e0f] bg-[#ed7e0f] text-white' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50' }}"
            >
                <i class="fa-solid fa-gauge-high" aria-hidden="true"></i>
                <span>Tableau de bord</span>
            </a>
            <a
                href="{{ route('client.orders') }}"
                wire:navigate
                class="inline-flex shrink-0 items-center gap-2 rounded-lg border px-3.5 py-2 text-xs font-medium transition {{ $isOrders ? 'border-[#ed7e0f] bg-[#ed7e0f] text-white' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50' }}"
            >
                <i class="fa-solid fa-box" aria-hidden="true"></i>
                <span>Mes commandes</span>
            </a>
            <a
                href="{{ route('client.profile') }}"
                wire:navigate
                class="inline-flex shrink-0 items-center gap-2 rounded-lg border px-3.5 py-2 text-xs font-medium transition {{ $isProfile ? 'border-[#ed7e0f] bg-[#ed7e0f] text-white' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50' }}"
            >
                <i class="fa-solid fa-user" aria-hidden="true"></i>
                <span>Mon profil</span>
            </a>
            <a
                href="{{ route('client.cart') }}"
                wire:navigate
                class="inline-flex shrink-0 items-center gap-2 rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50"
            >
                <i class="fa-solid fa-cart-shopping" aria-hidden="true"></i>
                <span>Panier</span>
            </a>
        </nav>

        <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12">
            {{-- Sidebar Desktop (>= lg) --}}
            <aside class="hidden lg:col-span-3 lg:block">
                <div class="sticky top-28 rounded-xl border border-slate-200/70 bg-white p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
                    {{-- Identité utilisateur --}}
                    <div class="flex items-center gap-3.5 border-b border-slate-100 pb-4">
                        <x-user.avatar :user="$shellUser" size="md" bg="bg-[#6E0A13]" />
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
                            <i class="fa-solid fa-gauge-high w-4 text-center" aria-hidden="true"></i>
                            <span>Tableau de bord</span>
                        </a>

                        <a
                            href="{{ route('client.orders') }}"
                            wire:navigate
                            class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ $isOrders ? 'bg-orange-50 text-[#ed7e0f]' : 'text-slate-700 hover:bg-slate-50 hover:text-slate-900' }}"
                        >
                            <i class="fa-solid fa-box w-4 text-center" aria-hidden="true"></i>
                            <span>Mes commandes</span>
                        </a>

                        <a
                            href="{{ route('client.cart') }}"
                            wire:navigate
                            class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50 hover:text-slate-900"
                        >
                            <i class="fa-solid fa-cart-shopping w-4 text-center" aria-hidden="true"></i>
                            <span>Mon panier</span>
                        </a>

                        <a
                            href="{{ route('client.profile') }}"
                            wire:navigate
                            class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ $isProfile ? 'bg-orange-50 text-[#ed7e0f]' : 'text-slate-700 hover:bg-slate-50 hover:text-slate-900' }}"
                        >
                            <i class="fa-solid fa-user w-4 text-center" aria-hidden="true"></i>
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
                            <i class="fa-solid fa-right-from-bracket w-4 text-center" aria-hidden="true"></i>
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
