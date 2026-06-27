@extends('layouts.app')
@section('title', 'Add Business')

@section('content')
<div class="page-header">
    <div>
        <h4>Add Business</h4>
        <small>Create a new business record</small>
    </div>
    <a href="{{ route('businesses.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<form action="{{ route('businesses.store') }}" method="POST">
    @csrf
    @include('businesses._form')
    <div class="d-flex gap-2 mt-3">
        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Save</button>
        <a href="{{ route('businesses.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>
@endsection
