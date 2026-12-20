<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $currentPortal?->label() ?? 'Akevas')</title>
    <meta name="description" content="@yield('meta_description', 'Akevas — La marketplace camerounaise qui connecte acheteurs, boutiques de confiance et livreurs.')">
    <meta property="og:title" content="@yield('title', $currentPortal?->label() ?? 'Akevas')">
    <meta property="og:description" content="@yield('meta_description', 'Akevas — La marketplace camerounaise de référence.')">
    <meta property="og:image" content="@yield('og_image', asset('images/favicon.png'))">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="@yield('body_class', 'min-h-screen bg-[#F8F9FC] text-slate-900 antialiased')">
    @yield('layout')
    @livewireScripts
</body>
</html>
