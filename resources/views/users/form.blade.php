@extends('layouts.app')
@section('title',$user->exists ? 'Edit user' : 'Add user')
@section('content')
<form method="post" action="{{ $user->exists ? route('users.update',$user) : route('users.store') }}">
@csrf @if($user->exists) @method('PUT') @endif
@foreach(['name'=>'Name','email'=>'Email','password'=>'Password','password_confirmation'=>'Confirm password'] as $field=>$label)
<label class="form-label mt-2" for="account-{{ $field }}">{{ $label }}</label>
<input class="form-control" name="{{ $field }}" id="account-{{ $field }}" type="{{ $field==='email' ? 'email' : ($field==='name' ? 'text' : 'password') }}" value="{{ in_array($field,['name','email']) ? $user->$field : '' }}">
@endforeach
<label class="form-label mt-2" for="account-role">Role</label>
<select class="form-select" name="role" id="account-role">@foreach(\App\Enums\Role::cases() as $role)<option value="{{ $role->value }}" @selected($user->role===$role)>{{ $role->label() }}</option>@endforeach</select>
<label class="form-label mt-2" for="account-active">Status</label>
<select class="form-select" name="is_active" id="account-active"><option value="1" @selected($user->is_active)>Active</option><option value="0" @selected(!$user->is_active)>Inactive</option></select>
<div class="form-actions mt-3"><button class="btn btn-primary mt-3">Save user</button> <button type="button" class="btn btn-light" data-close-dialog>Cancel</button></div>
</form>
@endsection
