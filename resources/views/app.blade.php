@php
    $siteBrand = \App\Support\SiteBrand::current();
@endphp
<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $siteBrand['name'] }} — styliste-modéliste ivoirien, créations contemporaines et couture sur mesure.">
    <title>{{ $siteBrand['name'] }} — L'élégance sur mesure</title>
    <link id="site-favicon" rel="icon" href="{{ $siteBrand['favicon'] }}">
    <link rel="stylesheet" href="{{ asset('admin-sgi/sweetalert2/sweetalert2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin-sgi/feedback.css') }}?v={{ filemtime(public_path('admin-sgi/feedback.css')) }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dm-sans:300,400,500,600|manrope:300,400,500,600|playfair-display:400,500,600" rel="stylesheet" />
    <script>window.SOPHIS_CONFIG = {!! json_encode(config('sophis'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!};</script>
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.jsx'])
</head>
<body><div id="root"></div>@include('admin.layouts.feedback-scripts')</body>
</html>
