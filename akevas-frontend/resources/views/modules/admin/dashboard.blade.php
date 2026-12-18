@extends('layouts.admin')

@section('page_title', 'Tableau de bord Admin')

@section('content')
    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h1 class="text-xl font-bold text-slate-900">Portail Administration</h1>
        <p class="mt-1 text-sm text-slate-600">Domaine isolé : {{ config('akevas.domains.admin') }} (role_id = 1).</p>
    </div>
@endsection
