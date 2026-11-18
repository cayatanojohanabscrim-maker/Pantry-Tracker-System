@extends('layouts.guest')
@section('title', $register ? 'Register' : 'Sign in')
@section('content')
<h2>{{ $register ? 'Create an account' : 'Sign in' }}</h2>
<p class="text-muted">{{ $register ? 'Create an account to help keep the pantry up to date.' : 'Check stock or record a donation.' }}</p>
@if(session('error'))<p class="text-danger">{{ session('error') }}</p>@endif
<form method="post" data-auth-form action="{{ route($register ? 'register.store' : 'login.store') }}">
    @csrf
    @if($register)<label class="form-label mt-3" for="name">Name</label><input class="form-control" id="name" name="name" required maxlength="255" autocomplete="name">@endif
    <label class="form-label mt-3" for="email">Email</label>
    <input class="form-control" type="email" id="email" name="email" required autocomplete="email">
    <label class="form-label mt-3" for="password">Password</label>
    <div class="input-group"><input class="form-control" type="password" id="password" name="password" required autocomplete="{{ $register ? 'new-password' : 'current-password' }}"><button class="btn btn-outline-secondary" type="button" data-password-toggle="password" aria-label="Show password" aria-pressed="false"><i class="bi bi-eye" aria-hidden="true"></i></button></div>
    @if($register)
    <meter class="w-100" min="0" max="4" value="0" data-strength aria-label="Password strength"></meter>
    <label class="form-label mt-3" for="password_confirmation">Confirm password</label>
    <input class="form-control" type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
    @else
    <label class="mt-3"><input type="checkbox" name="remember" value="1"> Remember me</label>
    @endif
    <p class="text-danger mt-2" role="alert" aria-live="polite" data-form-message></p>
    <button class="btn btn-primary w-100">{{ $register ? 'Register' : 'Sign in' }}</button>
</form>
<a class="mt-3" href="{{ route($register ? 'login' : 'register') }}">{{ $register ? 'Already registered? Sign in' : 'Create an account' }}</a>
@endsection
