@extends('layouts.base')

@section('body_class', 'min-h-screen bg-[#F8F9FC] text-slate-900 antialiased')

@section('layout')
    <div class="min-h-screen bg-[#F8F9FC] px-4 py-8">
        {{-- TopLoader fixe tout en haut (identique à top-loader.tsx) --}}
        <div class="fixed left-0 top-0 z-50 h-1 w-full bg-gray-200">
            <div
                class="h-full bg-[#ed7e0f] transition-all duration-300 ease-out"
                style="width: @yield('progress', '16.7')%"
            ></div>
        </div>

        <div class="mx-auto max-w-5xl pt-4">
            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <ul class="space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('step_content')
        </div>
    </div>
@endsection
