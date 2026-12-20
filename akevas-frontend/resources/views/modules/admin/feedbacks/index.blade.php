@extends('layouts.admin')

@section('title', 'Feedbacks — Administration Akevas')

@section('content')
    <div class="space-y-6">
        <h1 class="text-2xl font-bold text-gray-900">Feedbacks</h1>

        <div class="overflow-hidden rounded-xl bg-white shadow-md">
            @if (empty($feedbacks))
                <div class="py-12 text-center">
                    <x-admin.icon name="message" class="mx-auto mb-3 h-12 w-12 text-gray-300" />
                    <p class="text-sm text-gray-500">Aucun feedback trouvé</p>
                </div>
            @else
                <div class="hidden overflow-x-auto lg:block">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-gray-100 bg-gray-50/70 text-xs uppercase text-gray-500">
                            <tr>
                                <th class="px-5 py-3.5">Utilisateur</th>
                                <th class="px-5 py-3.5">Téléphone</th>
                                <th class="px-5 py-3.5">Message</th>
                                <th class="px-5 py-3.5">Type</th>
                                <th class="px-5 py-3.5">Statut</th>
                                <th class="px-5 py-3.5">Date</th>
                                <th class="px-5 py-3.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($feedbacks as $fb)
                                @php
                                    $user = is_array($fb['user'] ?? null) ? $fb['user'] : [];
                                    $shop = is_array($fb['shop'] ?? null) ? $fb['shop'] : [];
                                    $role = (int) ($fb['role'] ?? 0);
                                    $roleMeta = match ($role) {
                                        2 => ['label' => 'Vendeur', 'cls' => 'bg-blue-100 text-blue-700'],
                                        4 => ['label' => 'Livreur', 'cls' => 'bg-purple-100 text-purple-700'],
                                        default => ['label' => 'Utilisateur', 'cls' => 'bg-gray-100 text-gray-700'],
                                    };
                                    $treated = (int) ($fb['status'] ?? 0) === 1;
                                @endphp
                                <tr class="hover:bg-gray-50/60">
                                    <td class="px-5 py-3.5">
                                        <div class="flex items-center gap-2.5">
                                            <x-user.avatar :user="['userName' => $user['firstName'] ?? 'U']" size="sm" bg="bg-gray-100 text-gray-700" />
                                            <span class="font-medium text-gray-900">{{ $user['firstName'] ?? 'Utilisateur' }}</span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-3.5 text-xs text-gray-600">{{ $user['phone_number'] ?? '' }}</td>
                                    <td class="max-w-xs truncate px-5 py-3.5 text-xs text-gray-600">{{ $fb['message'] ?? '' }}</td>
                                    <td class="px-5 py-3.5"><span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ $roleMeta['cls'] }}">{{ $roleMeta['label'] }}</span></td>
                                    <td class="px-5 py-3.5"><span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ $treated ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ $treated ? 'Traité' : 'Non traité' }}</span></td>
                                    <td class="px-5 py-3.5 text-xs text-gray-500">{{ !empty($fb['created_at']) ? \Illuminate\Support\Carbon::parse($fb['created_at'])->format('d/m/Y') : '' }}</td>
                                    <td class="px-5 py-3.5 text-right">
                                        @if ($role === 2 && !empty($shop['id']))
                                            <a href="{{ route('admin.shops.show', $shop['id']) }}" class="inline-flex items-center gap-1 rounded-lg px-3 py-1.5 text-xs font-medium text-blue-600 hover:bg-blue-50">
                                                <x-admin.icon name="external-link" class="h-3.5 w-3.5" /> Visualiser
                                            </a>
                                        @elseif ($role === 4 && !empty($user['id']))
                                            <a href="{{ route('admin.deliveries.show', $user['id']) }}" class="inline-flex items-center gap-1 rounded-lg px-3 py-1.5 text-xs font-medium text-blue-600 hover:bg-blue-50">
                                                <x-admin.icon name="external-link" class="h-3.5 w-3.5" /> Visualiser
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="space-y-4 p-4 lg:hidden">
                    @foreach ($feedbacks as $fb)
                        @php
                            $user = is_array($fb['user'] ?? null) ? $fb['user'] : [];
                            $shop = is_array($fb['shop'] ?? null) ? $fb['shop'] : [];
                            $role = (int) ($fb['role'] ?? 0);
                            $treated = (int) ($fb['status'] ?? 0) === 1;
                        @endphp
                        <div class="rounded-xl border border-gray-200 p-4 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="font-semibold text-gray-900">{{ $user['firstName'] ?? 'Utilisateur' }}</span>
                                <span class="rounded-full px-2 py-0.5 text-[11px] font-medium {{ $treated ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ $treated ? 'Traité' : 'Non traité' }}</span>
                            </div>
                            <p class="text-xs italic text-gray-600">"{{ $fb['message'] ?? '' }}"</p>
                            @if ($role === 2 && !empty($shop['id']))
                                <a href="{{ route('admin.shops.show', $shop['id']) }}" class="block rounded-lg border border-blue-200 py-2 text-center text-xs font-medium text-blue-600">Voir la boutique</a>
                            @elseif ($role === 4 && !empty($user['id']))
                                <a href="{{ route('admin.deliveries.show', $user['id']) }}" class="block rounded-lg border border-blue-200 py-2 text-center text-xs font-medium text-blue-600">Voir le livreur</a>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
