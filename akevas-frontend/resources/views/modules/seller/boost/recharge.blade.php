@extends('layouts.seller')

@section('title', 'Recharger des coins — Espace Vendeur')
@section('page_title', 'Recharge de coins')

@section('content')
    <div class="max-w-5xl mx-auto">
        @livewire(\App\Modules\Seller\Livewire\CoinRechargeFlow::class, ['initialCoins' => $coins])
    </div>
@endsection
