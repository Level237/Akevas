@extends('layouts.admin')

@section('title', 'Livreurs — Administration Akevas')

@section('content')
    <div class="space-y-6">
        <h1 class="text-2xl font-bold text-gray-900">Livreurs</h1>

        <div class="overflow-hidden rounded-xl bg-white shadow-md">
            @if (empty($deliveries))
                <div class="py-12 text-center">
                    <x-admin.icon name="truck" class="mx-auto mb-3 h-12 w-12 text-gray-300" />
                    <p class="text-sm text-gray-500">Aucun livreur trouvé</p>
                </div>
            @else
                {{-- Desktop Table --}}
                <div class="hidden overflow-x-auto lg:block">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-gray-100 bg-gray-50/70 text-xs uppercase text-gray-500">
                            <tr>
                                <th class="px-5 py-3.5">Profil Véhicule</th>
                                <th class="px-5 py-3.5">Nom et Prénom</th>
                                <th class="px-5 py-3.5">Email</th>
                                <th class="px-5 py-3.5">Téléphone</th>
                                <th class="px-5 py-3.5">Status</th>
                                <th class="px-5 py-3.5">Date d'inscription</th>
                                <th class="px-5 py-3.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($deliveries as $delivery)
                                @php $veh = is_array($delivery['vehicle'] ?? null) ? $delivery['vehicle'] : []; @endphp
                                <tr class="hover:bg-gray-50/60">
                                    <td class="px-5 py-3.5">
                                        <x-user.avatar :user="['userName' => $delivery['firstName'] ?? 'L', 'profile' => $veh['vehicle_image'] ?? null]" size="sm" bg="bg-gray-100 text-gray-600" />
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <div class="font-medium text-gray-900">{{ $delivery['firstName'] ?? '' }} {{ $delivery['lastName'] ?? '' }}</div>
                                        @if (!empty($veh['vehicle_type']))
                                            <div class="text-xs text-gray-500">{{ $veh['vehicle_type'] }}</div>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 text-gray-600">{{ $delivery['email'] ?? '' }}</td>
                                    <td class="px-5 py-3.5 text-gray-600">{{ $delivery['phone_number'] ?? '' }}</td>
                                    <td class="px-5 py-3.5">
                                        @if (!empty($delivery['isDelivery']))
                                            <span class="rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-700">Active</span>
                                        @else
                                            <span class="rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-medium text-red-700">Inactive</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 text-xs text-gray-500">
                                        {{ !empty($delivery['created_at']) ? \Illuminate\Support\Carbon::parse($delivery['created_at'])->format('d/m/Y') : 'N/A' }}
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <a href="{{ route('admin.deliveries.show', $delivery['id'] ?? '') }}" class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-medium text-blue-600 hover:bg-blue-50">
                                            <x-admin.icon name="external-link" class="h-3.5 w-3.5" />
                                            Visualiser
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Cards --}}
                <div class="space-y-4 p-4 lg:hidden">
                    @foreach ($deliveries as $delivery)
                        @php $veh = is_array($delivery['vehicle'] ?? null) ? $delivery['vehicle'] : []; @endphp
                        <div class="rounded-xl border border-gray-200 p-4">
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <x-user.avatar :user="['userName' => $delivery['firstName'] ?? 'L', 'profile' => $veh['vehicle_image'] ?? null]" size="md" bg="bg-gray-100 text-gray-600" />
                                    <div>
                                        <h3 class="font-semibold text-gray-900">{{ $delivery['firstName'] ?? '' }} {{ $delivery['lastName'] ?? '' }}</h3>
                                        @if (!empty($veh['vehicle_type']))
                                            <p class="flex items-center gap-1 text-xs text-gray-500"><x-admin.icon name="car" class="h-3 w-3" /> {{ $veh['vehicle_type'] }}</p>
                                        @endif
                                    </div>
                                </div>
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ !empty($delivery['isDelivery']) ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ !empty($delivery['isDelivery']) ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                            <div class="mt-3 space-y-1 text-xs text-gray-600">
                                <p class="flex items-center gap-1.5"><x-admin.icon name="mail" class="h-3.5 w-3.5 text-gray-400" /> {{ $delivery['email'] ?? '' }}</p>
                                <p class="flex items-center gap-1.5"><x-admin.icon name="phone" class="h-3.5 w-3.5 text-gray-400" /> {{ $delivery['phone_number'] ?? '' }}</p>
                            </div>
                            <a href="{{ route('admin.deliveries.show', $delivery['id'] ?? '') }}" class="mt-4 flex h-9 w-full items-center justify-center gap-1.5 rounded-lg border border-blue-200 text-xs font-medium text-blue-600 hover:bg-blue-50">
                                <x-admin.icon name="external-link" class="h-3.5 w-3.5" />
                                Voir le profil complet
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
