@extends('layouts.seller')

@section('title', 'Avis clients — Espace Vendeur')
@section('page_title', 'Avis sur la boutique')

@section('content')
    <div class="max-w-5xl mx-auto space-y-6">
        {{-- Summary card --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-6 grid grid-cols-1 md:grid-cols-3 gap-6 items-center">
            <div class="text-center md:text-left md:border-r md:border-slate-100 md:pr-6">
                <p class="text-4xl font-bold text-slate-900">{{ number_format($averageRating, 1, ',', ' ') }}<span class="text-lg text-slate-400"> / 5</span></p>
                <div class="flex justify-center md:justify-start gap-1 text-[#ed7e0f] my-2">
                    @for ($i = 1; $i <= 5; $i++)
                        <svg class="w-5 h-5 {{ $i <= round($averageRating) ? 'fill-current' : 'text-slate-200 fill-current' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                </div>
                <p class="text-xs text-slate-500">Basé sur {{ $totalReviews }} avis vérifié(s)</p>
            </div>

            <div class="md:col-span-2 space-y-2">
                @foreach ([5, 4, 3, 2, 1] as $star)
                    @php
                        $count = $ratingsCount[$star] ?? 0;
                        $pct = $totalReviews > 0 ? round(($count / $totalReviews) * 100) : 0;
                    @endphp
                    <div class="flex items-center gap-3 text-xs">
                        <span class="w-10 text-slate-600 font-medium">{{ $star }} ★</span>
                        <div class="flex-1 h-2 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-[#ed7e0f] rounded-full" style="width: {{ $pct }}%"></div>
                        </div>
                        <span class="w-8 text-right text-slate-500">{{ $count }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Reviews list --}}
        <div class="space-y-3">
            @forelse ($reviews as $review)
                @php $rating = max(1, min(5, (int) round((float) ($review['rating'] ?? $review['note'] ?? 5)))); @endphp
                <div class="bg-white rounded-2xl border border-slate-200 p-5">
                    <div class="flex items-center justify-between gap-3 mb-2">
                        <p class="font-semibold text-sm text-slate-900">
                            {{ $review['user']['userName'] ?? $review['user_name'] ?? $review['author'] ?? 'Client Akevas' }}
                        </p>
                        <span class="text-xs text-slate-400">{{ substr((string) ($review['created_at'] ?? ''), 0, 10) }}</span>
                    </div>
                    <div class="flex gap-0.5 text-[#ed7e0f] mb-2">
                        @for ($i = 1; $i <= 5; $i++)
                            <svg class="w-4 h-4 {{ $i <= $rating ? 'fill-current' : 'text-slate-200 fill-current' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                    <p class="text-sm text-slate-700 leading-relaxed">{{ $review['comment'] ?? $review['content'] ?? $review['message'] ?? '' }}</p>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-500">
                    Aucun avis client n'a encore été publié pour votre boutique.
                </div>
            @endforelse
        </div>
    </div>
@endsection
