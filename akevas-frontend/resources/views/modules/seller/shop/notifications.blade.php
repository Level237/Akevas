@extends('layouts.seller')

@section('title', 'Notifications — Espace Vendeur')
@section('page_title', 'Notifications')

@section('content')
    <div class="max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
            <div class="px-4 py-3 border-b border-slate-100 font-bold text-sm text-slate-900">
                Boîte de réception ({{ count($notifications) }})
            </div>
            <div class="divide-y divide-slate-100 max-h-[65vh] overflow-y-auto">
                @forelse ($notifications as $notif)
                    @php
                        $nid = (string) ($notif['id'] ?? '');
                        $isActive = $selected && (string) ($selected['id'] ?? '') === $nid;
                    @endphp
                    <a href="{{ route('seller.notifications.show', $nid) }}" class="block px-4 py-3.5 transition {{ $isActive ? 'bg-orange-50 border-l-4 border-[#ed7e0f]' : 'hover:bg-slate-50' }}">
                        <p class="text-sm font-semibold text-slate-900 truncate">{{ $notif['title'] ?? $notif['data']['title'] ?? 'Notification' }}</p>
                        <p class="text-xs text-slate-500 mt-0.5 line-clamp-2">{{ $notif['message'] ?? $notif['data']['message'] ?? '' }}</p>
                        <p class="text-[11px] text-slate-400 mt-1">{{ substr((string) ($notif['created_at'] ?? ''), 0, 10) }}</p>
                    </a>
                @empty
                    <p class="p-6 text-sm text-slate-500">Aucune notification pour le moment.</p>
                @endforelse
            </div>
        </div>

        <div class="md:col-span-2 bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
            @if ($selected)
                <h2 class="text-xl font-bold text-slate-900">{{ $selected['title'] ?? $selected['data']['title'] ?? 'Notification' }}</h2>
                <p class="text-xs text-slate-400 mt-1">{{ $selected['created_at'] ?? '' }}</p>
                <div class="mt-5 pt-5 border-t border-slate-100 text-sm text-slate-700 leading-relaxed whitespace-pre-line">
                    {{ $selected['message'] ?? $selected['data']['message'] ?? $selected['body'] ?? '' }}
                </div>
            @else
                <div class="py-12 text-center text-sm text-slate-500">
                    Sélectionnez une notification dans la liste pour lire son contenu.
                </div>
            @endif
        </div>
    </div>
@endsection
