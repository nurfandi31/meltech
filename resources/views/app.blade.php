<!DOCTYPE html>
<!--
    ✦ Asta Seal — dibuat oleh PT. ASTA BRATA TEKNOLOGI
      Delapan penjuru, satu karya.
-->
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0b1b33">
    <meta name="generator" content="{{ config('asta.creator.name') }}">
    <meta name="asta:seal" content="Asta Seal · {{ config('asta.creator.monogram') }}">

    <title inertia>{{ config('app.name', 'Meltech Solusindo') }}</title>
    <meta name="description" content="CV. Meltech Solusindo — perusahaan jasa terintegrasi bidang Mekanikal Elektrikal: desain, instalasi, pemeliharaan dan perbaikan.">

    <link rel="icon" href="/images/tumb.png" type="image/png">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800|plus-jakarta-sans:400,500,600,700,800" rel="stylesheet" />

    <script>window.__ASTA_CREATOR__ = @json(config('asta.creator'));</script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @inertiaHead
</head>
<body class="font-sans antialiased">
    @inertia
</body>
</html>
