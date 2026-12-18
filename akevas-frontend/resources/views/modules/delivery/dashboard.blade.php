@extends('layouts.delivery')

@section('page_title', 'Tableau de bord Livreur')

@section('content')
    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h1 class="text-xl font-bold text-slate-900">Portail Livreur</h1>
        <p class="mt-1 text-sm text-slate-600">Domaine isolé : {{ config('akevas.domains.delivery') }} (role_id = 4).</p>
    </div>
@endsection
