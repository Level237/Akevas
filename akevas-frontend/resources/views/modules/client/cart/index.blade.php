@extends('layouts.client')

@section('title', 'Mon Panier | Akevas')

@section('content')
    <div class="mx-auto max-w-[1120px] px-4 py-5 pb-24 sm:px-6 sm:py-8 lg:px-8 lg:pb-10">
        @livewire(\App\Modules\Client\Livewire\CartPage::class)
    </div>
@endsection
