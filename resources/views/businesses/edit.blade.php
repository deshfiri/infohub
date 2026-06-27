@extends('layouts.app')
@section('title', 'Edit Business')

@section('content')
<div class="page-header">
    <div>
        <h4>Edit Business</h4>
        <small>{{ $business->client_name }} &mdash; {{ $business->dfid_number }}</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('businesses.show', $business) }}" class="btn btn-outline-info btn-sm"><i class="bi bi-eye me-1"></i>View</a>
        <a href="{{ route('businesses.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back</a>
    </div>
</div>

<form action="{{ route('businesses.update', $business) }}" method="POST">
    @csrf @method('PUT')
    @include('businesses._form')
    <div class="d-flex gap-2 mt-3">
        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Update</button>
        <a href="{{ route('businesses.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>
@endsection
