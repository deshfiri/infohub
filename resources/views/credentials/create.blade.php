@extends('layouts.app')
@section('title', 'Create TXT — ' . $business->client_name)

@section('content')
<div class="page-header">
    <div>
        <h4>Create TXT Credentials</h4>
        <small>{{ $business->client_name }} &mdash; {{ $business->business_name }}</small>
    </div>
    <a href="{{ route('businesses.show', $business) }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<form action="{{ route('credentials.store', $business) }}" method="POST">
    @csrf
    @php $cred = null; @endphp
    @include('credentials._form')
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary"><i class="bi bi-floppy me-1"></i>Save &amp; View TXT</button>
        <a href="{{ route('businesses.show', $business) }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>
@endsection
