@extends('layouts.client')

@section('title', $pageTitle)

@section('content')
    <section class="bg-slate-900 py-12 text-white sm:py-16">
        <div class="mx-auto max-w-[1120px] px-4 sm:px-6 lg:px-8">
            <h1 class="text-2xl font-bold tracking-tight sm:text-4xl">{{ $heading }}</h1>
            @if(!empty($updatedAt))
                <p class="mt-2 text-sm text-slate-300">{{ $updatedAt }}</p>
            @endif
        </div>
    </section>

    <div class="mx-auto max-w-[1120px] px-4 py-8 pb-24 sm:px-6 sm:py-12 lg:px-8 lg:pb-16">
        <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12">
            {{-- Sommaire latéral --}}
            <aside class="lg:col-span-4">
                <div class="rounded-xl border border-slate-200/70 bg-white p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)] lg:sticky lg:top-28">
                    <h2 class="mb-3 text-xs font-bold uppercase tracking-wider text-slate-500">Sommaire</h2>
                    <nav class="space-y-1.5 text-sm">
                        <a href="#intro" class="block rounded-md px-2 py-1 text-slate-600 transition hover:bg-slate-50 hover:text-slate-900">Introduction</a>
                        @foreach($sections as $section)
                            <a
                                href="#{{ $section['id'] }}"
                                class="block rounded-md px-2 py-1 text-slate-600 transition hover:bg-slate-50 hover:text-[#ed7e0f]"
                            >
                                {{ $section['title'] }}
                            </a>
                        @endforeach
                    </nav>
                </div>
            </aside>

            {{-- Article --}}
            <article class="rounded-xl border border-slate-200/70 bg-white p-6 shadow-[0_1px_3px_rgba(15,23,42,0.03)] sm:p-8 lg:col-span-8">
                <div id="intro" class="border-b border-slate-100 pb-6 text-sm leading-relaxed text-slate-600 sm:text-base">
                    <p>{{ $intro }}</p>
                </div>

                <div class="mt-6 space-y-8">
                    @foreach($sections as $section)
                        <section id="{{ $section['id'] }}" class="scroll-mt-28">
                            <h2 class="text-lg font-bold text-slate-900 sm:text-xl">{{ $section['title'] }}</h2>
                            <div class="mt-3 space-y-3 text-sm leading-relaxed text-slate-600">
                                @foreach($section['body'] as $paragraph)
                                    <p>{{ $paragraph }}</p>
                                @endforeach
                            </div>
                        </section>
                    @endforeach
                </div>
            </article>
        </div>
    </div>
@endsection
