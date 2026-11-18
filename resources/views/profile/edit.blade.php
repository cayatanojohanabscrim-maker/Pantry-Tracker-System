@extends('layouts.app')
@section('title','Profile')
@section('content')
<h1 class="h3">Profile</h1>
<form method="post" action="{{ route('profile.update') }}" class="card p-4">
    @csrf @method('PUT')
    @foreach(['name'=>'Name','email'=>'Email','current_password'=>'Current password','password'=>'New password','password_confirmation'=>'Confirm new password'] as $field=>$label)
    <label class="form-label mt-2" for="profile-{{ $field }}">{{ $label }}</label>
    <input class="form-control" id="profile-{{ $field }}" name="{{ $field }}" type="{{ $field === 'name' ? 'text' : ($field === 'email' ? 'email' : 'password') }}" value="{{ in_array($field,['name','email']) ? $user->$field : '' }}">
    @endforeach
    <button class="btn btn-primary mt-3 align-self-start">Save changes</button>
</form>
@endsection
