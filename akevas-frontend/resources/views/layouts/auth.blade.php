@extends('layouts.base')

@section('body_class', 'min-h-screen bg-slate-100 text-slate-900 antialiased flex items-center justify-center p-4')

@section('layout')
    <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
        @yield('content')
    </div>
@endsection
