@extends(auth()->check() ? 'layouts.app' : 'layouts.guest')
@section('title','Page not found')
@section('content')
<section class="card p-4">
    <h1 class="h3">Page not found</h1>
    <p class="text-muted">This page may have moved or the record may have been removed.</p>
    <div><a class="btn btn-primary" data-no-ajax href="{{ route(auth()->check() ? 'dashboard' : 'login') }}">Go back to the pantry</a></div>
</section>
@endsection
