@extends('layouts.app')
@section('title','Categories')
@section('content')
<div class="page-heading"><h1 class="h3">Categories</h1>
@can('create', \App\Models\Category::class)<a class="btn btn-primary" href="{{ route('categories.create') }}"><i class="bi bi-plus-lg"></i> Add category</a>@endcan
</div>
<div class="card table-responsive"><table class="table align-middle mb-0">
<thead><tr><th scope="col">Name</th><th scope="col" class="numeric">Items</th><th scope="col">Actions</th></tr></thead><tbody>
@forelse($categories as $category)
<tr><td>{{ $category->name }}</td><td>{{ $category->items_count }}</td><td>
@can('update',$category)<a class="btn btn-sm btn-light" href="{{ route('categories.edit',$category) }}">Edit</a>@endcan
@can('delete',$category)<button aria-label="Delete" title="Delete" class="btn btn-sm btn-outline-danger" title="Delete" aria-label="Delete" data-delete-url="{{ route('categories.destroy',$category) }}" data-confirm-title="Delete {{ $category->name }}?">Delete</button>@endcan
</td></tr>
@empty<tr><td colspan="3" class="empty-state">No categories found.</td></tr>@endforelse
</tbody></table></div>
@endsection
