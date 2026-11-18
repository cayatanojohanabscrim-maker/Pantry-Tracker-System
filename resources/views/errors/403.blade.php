@extends(auth()->check() ? 'layouts.app' : 'layouts.guest')
@section('title','Access denied')
@section('content')
<section class="card p-4">
    <h1 class="h3">Access denied</h1>
    <p class="text-muted">Your account does not have permission to access this page.</p>
    <div><a href="{{ route(auth()->check() ? 'dashboard' : 'login') }}" class="btn btn-primary">Go back to the pantry</a></div>
</section>
@endsection
