@extends('layouts.client')

@section('title', 'Finaliser ma commande | Akevas')

@section('content')
    <div class="mx-auto max-w-[1440px] px-4 py-8 sm:px-6 lg:px-8">
        @livewire(\App\Modules\Client\Livewire\CheckoutFlow::class)
    </div>
@endsection
