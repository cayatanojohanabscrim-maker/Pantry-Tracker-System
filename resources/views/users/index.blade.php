@extends('layouts.app')
@section('title','User management')
@section('content')
<div class="page-heading"><h1 class="h3">User management</h1><a class="btn btn-primary" href="{{ route('users.create') }}"><i class="bi bi-person-plus"></i> Add user</a></div>
<form class="filter-card d-flex flex-wrap gap-2 mb-3">
<input class="form-control" name="search" value="{{ request('search') }}" placeholder="Name or email">
<select class="form-select" name="role"><option value="">All roles</option>@foreach(\App\Enums\Role::cases() as $role)<option value="{{ $role->value }}" @selected(request('role')===$role->value)>{{ $role->label() }}</option>@endforeach</select>
<select class="form-select" name="status"><option value="">All statuses</option>@foreach(['active','inactive'] as $status)<option @selected(request('status')===$status)>{{ $status }}</option>@endforeach</select>
<button class="btn btn-primary">Filter</button><a class="btn btn-light" href="{{ route('users.index') }}">Clear</a></form>
<div class="card table-responsive"><table class="table entry-table"><thead><tr><th scope="col">Name</th><th scope="col">Email</th><th scope="col">Role</th><th scope="col">Status</th><th scope="col">Actions</th></tr></thead><tbody>
@forelse($users as $user)<tr><td data-column="Name">{{ $user->name }}</td><td data-column="Email">{{ $user->email }}</td><td data-column="Role"><span class="badge {{ $user->role->badgeClass() }}">{{ $user->role->label() }}</span></td><td data-column="Status">{{ $user->is_active ? 'Active' : 'Inactive' }}</td>
<td data-column="Actions"><a href="{{ route('users.edit',$user) }}" class="btn btn-sm btn-light">Edit</a> @unless(auth()->user()->is($user))<button aria-label="Delete" title="Delete" class="btn btn-sm btn-outline-danger" title="Delete" aria-label="Delete" data-delete-url="{{ route('users.destroy',$user) }}" data-confirm-title="Delete {{ $user->name }}?">Delete</button>@endunless</td></tr>
@empty<tr><td class="empty-state" colspan="5">No users found.</td></tr>@endforelse
</tbody></table>{{ $users->links() }}</div>
@endsection
