@extends('layouts.app')
@section('title','Activity log')
@section('content')
<h1 class="h3">Activity log</h1>
<form class="filter-card d-flex flex-wrap gap-2 mb-3">
<input class="form-control" name="search" placeholder="Search activity" value="{{ request('search') }}">
<select class="form-select" name="user_id"><option value="">All users</option>@foreach($users as $user)<option value="{{ $user->id }}" @selected(request('user_id') == $user->id)>{{ $user->name }}</option>@endforeach</select>
<select class="form-select" name="action"><option value="">All actions</option>@foreach(['create','update','delete','login','logout'] as $action)<option @selected(request('action') === $action)>{{ $action }}</option>@endforeach</select>
<button class="btn btn-primary">Filter</button><a class="btn btn-light" href="{{ route('activity.index') }}">Clear</a>
</form>
<div class="card table-responsive"><table class="table entry-table"><thead><tr><th scope="col">When</th><th scope="col">User</th><th scope="col">Action</th><th scope="col">Details</th><th scope="col">IP</th></tr></thead><tbody>
@forelse($logs as $log)<tr><td data-column="When">{{ $log->created_at }}</td><td data-column="User">{{ $log->user?->name ?? 'Guest' }}</td><td data-column="Action">{{ $log->action }}</td><td data-column="Details">{{ $log->description }}</td><td data-column="IP">{{ $log->ip_address }}</td></tr>@empty<tr><td colspan="5">No activity found.</td></tr>@endforelse
</tbody></table>{{ $logs->links() }}</div>
@endsection
