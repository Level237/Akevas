@extends('layouts.admin')

@section('title', 'Commentaires Produits — Administration Akevas')

@section('content')
    @php $clientDomain = config('akevas.domains.client'); @endphp
    <div class="space-y-6">
        <h1 class="text-2xl font-bold text-gray-900">Commentaires produits</h1>

        <div class="overflow-hidden rounded-xl bg-white shadow-md">
            @if (empty($reviews))
                <div class="py-12 text-center">
                    <x-admin.icon name="users" class="mx-auto mb-3 h-12 w-12 text-gray-300" />
                    <p class="text-sm text-gray-500">Aucun commentaire trouvé</p>
                </div>
            @else
                <div class="hidden overflow-x-auto lg:block">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-gray-100 bg-gray-50/70 text-xs uppercase text-gray-500">
                            <tr>
                                <th class="px-5 py-3.5">Client</th>
                                <th class="px-5 py-3.5">Téléphone</th>
                                <th class="px-5 py-3.5">Appréciation</th>
                                <th class="px-5 py-3.5">Commentaire</th>
                                <th class="px-5 py-3.5">Statut</th>
                                <th class="px-5 py-3.5">Nom du Produit</th>
                                <th class="px-5 py-3.5">Date</th>
                                <th class="px-5 py-3.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($reviews as $review)
                                @php
                                    $user = is_array($review['user'] ?? null) ? $review['user'] : [];
                                    $product = is_array($review['product'] ?? null) ? $review['product'] : [];
                                    $rating = (int) ($review['rating'] ?? 0);
                                    $approved = !empty($review['is_approved']);
                                @endphp
                                <tr class="hover:bg-gray-50/60">
                                    <td class="px-5 py-3.5">
                                        <div class="flex items-center gap-2.5">
                                            <x-user.avatar :user="['userName' => $user['userName'] ?? 'U']" size="sm" bg="bg-gray-100 text-gray-700" />
                                            <span class="font-medium text-gray-900">{{ $user['userName'] ?? 'Client' }}</span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-3.5 text-xs text-gray-600">{{ $user['phone_number'] ?? '' }}</td>
                                    <td class="px-5 py-3.5">
                                        <div class="flex items-center gap-0.5">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <x-admin.icon name="star" class="h-3.5 w-3.5 {{ $i <= $rating ? 'text-amber-400' : 'text-gray-300' }}" />
                                            @endfor
                                            <span class="ml-1 text-xs text-gray-500">({{ $rating }}/5)</span>
                                        </div>
                                    </td>
                                    <td class="max-w-xs truncate px-5 py-3.5 text-xs text-gray-600">{{ $review['comment'] ?? '' }}</td>
                                    <td class="px-5 py-3.5">
                                        <span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ $approved ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                            {{ $approved ? 'En ligne' : 'Non approuvé' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-xs text-gray-700">{{ $product['product_name'] ?? '' }}</td>
                                    <td class="px-5 py-3.5 text-xs text-gray-500">{{ !empty($review['created_at']) ? \Illuminate\Support\Carbon::parse($review['created_at'])->format('d/m/Y') : '' }}</td>
                                    <td class="px-5 py-3.5 text-right">
                                        <div class="inline-flex items-center gap-1">
                                            <form method="POST" action="{{ route('admin.reviews.products.moderate', ['id' => $review['id'] ?? '', 'status' => $approved ? 0 : 1]) }}">
                                                @csrf
                                                <button type="submit" class="inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg {{ $approved ? 'text-red-500 hover:bg-red-50' : 'text-green-600 hover:bg-green-50' }}" title="{{ $approved ? 'Rejeter' : 'Approuver' }}">
                                                    <x-admin.icon :name="$approved ? 'x' : 'check'" class="h-4 w-4" />
                                                </button>
                                            </form>
                                            @if (!empty($product['product_url']))
                                                <a href="http://{{ $clientDomain }}/produit/{{ $product['product_url'] }}" target="_blank" rel="noopener" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-blue-500 hover:bg-blue-50" title="Voir le produit">
                                                    <x-admin.icon name="eye" class="h-4 w-4" />
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="space-y-4 p-4 lg:hidden">
                    @foreach ($reviews as $review)
                        @php
                            $user = is_array($review['user'] ?? null) ? $review['user'] : [];
                            $product = is_array($review['product'] ?? null) ? $review['product'] : [];
                            $rating = (int) ($review['rating'] ?? 0);
                            $approved = !empty($review['is_approved']);
                        @endphp
                        <div class="rounded-xl border border-gray-200 p-4 space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-semibold text-gray-900">{{ $user['userName'] ?? 'Client' }}</span>
                                <span class="rounded-full px-2 py-0.5 text-[11px] font-medium {{ $approved ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ $approved ? 'En ligne' : 'Non approuvé' }}</span>
                            </div>
                            <p class="text-xs font-medium text-gray-700">{{ $product['product_name'] ?? '' }} • {{ $rating }}/5</p>
                            <p class="text-xs italic text-gray-600">"{{ $review['comment'] ?? '' }}"</p>
                            <form method="POST" action="{{ route('admin.reviews.products.moderate', ['id' => $review['id'] ?? '', 'status' => $approved ? 0 : 1]) }}">
                                @csrf
                                <button type="submit" class="h-9 w-full cursor-pointer rounded-lg border text-xs font-medium {{ $approved ? 'border-red-200 text-red-600 hover:bg-red-50' : 'border-green-200 text-green-600 hover:bg-green-50' }}">
                                    {{ $approved ? 'Rejeter' : 'Approuver' }}
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
