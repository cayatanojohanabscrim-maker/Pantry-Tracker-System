@if(request()->ajax())
<div data-page-title="@yield('title','Community Pantry')">@yield('content')</div>
@else
<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','Community Pantry') · Community Pantry</title>
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600&family=Literata:wght@500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="{{ asset('css/app.css') }}" rel="stylesheet">
<script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script defer src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}"></script>
</head><body data-login-url="{{ route('login') }}">
<div id="progress" hidden></div>
@include('partials.sidebar')
<div class="harvest-main">
@include('partials.topbar')
@php($resource = \Illuminate\Support\Str::before(request()->route()?->getName() ?? '', '.'))
<main id="app-content" class="container-fluid p-3 p-md-4" tabindex="-1">
@if(in_array($resource, ['items','categories','donations','donors','users']) && request()->routeIs('*.create','*.edit'))
<template id="initial-form" data-list="{{ route($resource.'.index') }}"><div data-page-title="@yield('title')">@yield('content')</div></template>
@else
<div data-page-title="@yield('title','Community Pantry')">@yield('content')</div>
@endif
</main>
</div>
@include('partials.modals')
</body></html>
@endif
