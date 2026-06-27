@extends('layouts.app')
@section('title', $business->client_name)

@section('content')
<div class="page-header">
    <div>
        <h4>{{ $business->client_name }}</h4>
        <small class="font-monospace text-secondary">{{ $business->dfid_number }}</small>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        @if($business->credential)
            <a href="{{ route('credentials.show', $business) }}" class="btn btn-success btn-sm">
                <i class="bi bi-file-text me-1"></i>View TXT
            </a>
            <a href="{{ route('credentials.download', $business) }}" class="btn btn-outline-success btn-sm">
                <i class="bi bi-download me-1"></i>Download TXT
            </a>
        @else
            <a href="{{ route('credentials.create', $business) }}" class="btn btn-primary btn-sm">
                <i class="bi bi-file-plus me-1"></i>Create TXT
            </a>
        @endif
        <a href="{{ route('businesses.edit', $business) }}" class="btn btn-warning btn-sm">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
        <a href="{{ route('businesses.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="data-card h-100">
            <div class="card-header fw-semibold"><i class="bi bi-person-badge me-2 text-primary"></i>Client Details</div>
            <div class="card-body">
                <dl class="row mb-0 small">
                    <dt class="col-5 text-secondary">Client Name</dt>
                    <dd class="col-7 fw-semibold">{{ $business->client_name }}</dd>

                    <dt class="col-5 text-secondary">Country</dt>
                    <dd class="col-7">{{ $business->country ?? '—' }}</dd>

                    <dt class="col-5 text-secondary">WhatsApp</dt>
                    <dd class="col-7">{{ $business->whatsapp_number ?? '—' }}</dd>

                    <dt class="col-5 text-secondary">DFID Number</dt>
                    <dd class="col-7 font-monospace">{{ $business->dfid_number ?? '—' }}</dd>

                    <dt class="col-5 text-secondary">Serial</dt>
                    <dd class="col-7">{{ $business->serial ?? '—' }}</dd>

                    <dt class="col-5 text-secondary">Joining Date</dt>
                    <dd class="col-7">{{ $business->joining_date ? $business->joining_date->format('d M Y') : '—' }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="data-card h-100">
            <div class="card-header fw-semibold"><i class="bi bi-building me-2 text-primary"></i>Business Details</div>
            <div class="card-body">
                <dl class="row mb-0 small">
                    <dt class="col-5 text-secondary">Business Name</dt>
                    <dd class="col-7 fw-semibold">{{ $business->business_name ?? '—' }}</dd>

                    <dt class="col-5 text-secondary">Business Website</dt>
                    <dd class="col-7">
                        @if($business->business_website)
                            <a href="{{ $business->business_website }}" target="_blank">{{ $business->business_website }}</a>
                        @else —
                        @endif
                    </dd>

                    <dt class="col-5 text-secondary">Payment</dt>
                    <dd class="col-7">
                        @if($business->payment)
                            <span class="badge badge-{{ strtolower($business->payment) }}">{{ ucfirst($business->payment) }}</span>
                        @else <span class="text-secondary">—</span>
                        @endif
                    </dd>

                    <dt class="col-5 text-secondary">Category</dt>
                    <dd class="col-7">{{ $business->category ?? '—' }}</dd>
                </dl>

                @if($business->note)
                    <hr class="my-2">
                    <div class="small text-secondary fw-semibold mb-1">Note</div>
                    <p class="small mb-0" style="white-space:pre-wrap">{{ $business->note }}</p>
                @endif
            </div>
        </div>
    </div>

    {{-- Credentials summary --}}
    <div class="col-12">
        <div class="data-card">
            <div class="card-header d-flex align-items-center justify-content-between fw-semibold">
                <span><i class="bi bi-key-fill me-2 text-primary"></i>Credentials / TXT Module</span>
                @if($business->credential)
                    <div class="d-flex gap-2">
                        <a href="{{ route('credentials.edit', $business) }}" class="btn btn-sm btn-outline-warning">
                            <i class="bi bi-pencil me-1"></i>Edit
                        </a>
                        <a href="{{ route('credentials.show', $business) }}" class="btn btn-sm btn-outline-success">
                            <i class="bi bi-eye me-1"></i>View TXT
                        </a>
                    </div>
                @else
                    <a href="{{ route('credentials.create', $business) }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-plus-lg me-1"></i>Create TXT
                    </a>
                @endif
            </div>
            <div class="card-body">
                @if($business->credential)
                    @php $c = $business->credential; @endphp
                    <div class="row g-3 small">
                        <div class="col-md-4">
                            <div class="fw-semibold text-secondary mb-1">Hosting</div>
                            <div>{{ $c->hosting_email ?? '—' }}</div>
                        </div>
                        <div class="col-md-4">
                            <div class="fw-semibold text-secondary mb-1">Database</div>
                            <div class="font-monospace">{{ $c->db_name ?? '—' }} / {{ $c->db_username ?? '—' }}</div>
                        </div>
                        <div class="col-md-4">
                            <div class="fw-semibold text-secondary mb-1">Website</div>
                            <div>{{ $c->website_url ?? '—' }}</div>
                        </div>
                    </div>
                @else
                    <div class="text-center py-4 text-secondary small">
                        <i class="bi bi-key display-6 d-block mb-2 opacity-25"></i>
                        No credentials yet.
                        <a href="{{ route('credentials.create', $business) }}">Create TXT credentials</a> to generate a downloadable TXT file.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
