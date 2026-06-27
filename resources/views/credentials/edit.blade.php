@extends('layouts.app')
@section('title', 'Edit TXT — ' . $business->client_name)

@section('content')
<div class="page-header">
    <div>
        <h4>Edit TXT Credentials</h4>
        <small>{{ $business->client_name }} &mdash; {{ $business->dfid_number }}</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('credentials.show', $business) }}" class="btn btn-outline-success btn-sm"><i class="bi bi-eye me-1"></i>View TXT</a>
        <a href="{{ route('businesses.show', $business) }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back</a>
    </div>
</div>

<form action="{{ route('credentials.update', $business) }}" method="POST">
    @csrf @method('PUT')
    @include('credentials._form')
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Update</button>
        <a href="{{ route('credentials.show', $business) }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>
@endsection
