@extends('layouts.app')
@section('title',$category->exists ? 'Edit category' : 'Add category')
@section('content')
<form method="post" action="{{ $category->exists ? route('categories.update',$category) : route('categories.store') }}">
@csrf @if($category->exists) @method('PUT') @endif
<label for="category-name" class="form-label">Category name</label>
<input class="form-control" id="category-name" name="name" value="{{ $category->name }}" required maxlength="255">
<div class="form-actions mt-3"><button class="btn btn-primary mt-3">Save category</button> <button type="button" class="btn btn-light" data-close-dialog>Cancel</button></div>
</form>
@endsection
