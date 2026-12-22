@props(['title' => null])
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#5228a1">
<title>{{ $title ? $title.' · ' : '' }}Techonika × LinkingRoad</title>
<link rel="icon" type="image/png" href="{{ asset('images/linkingroad-logo.png') }}">
@fonts
@vite(['resources/css/app.css', 'resources/js/app.js'])
