@extends('layouts.client')

@section('title', 'Tous les produits | Akevas')
@section('meta_description', 'Parcourez tous les produits disponibles sur Akevas Marketplace avec filtres de prix, genre, catégories, couleurs et vente en gros.')

@section('content')
    @livewire(\App\Modules\Client\Livewire\ProductCatalog::class, [
        'products' => $products,
        'meta' => $meta,
        'filters' => $filters,
        'genders' => $genders,
        'categories' => $categories,
    ])
@endsection
