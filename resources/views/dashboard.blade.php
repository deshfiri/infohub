@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <div>
        <h4>Dashboard</h4>
        <small>Deshfiri InfoHub &mdash; Business Records</small>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('businesses.import.form') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-file-earmark-excel"></i> Import Excel
        </a>
        <a href="{{ route('businesses.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> Add Business
        </a>
        <a href="{{ route('businesses.zip') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-file-zip"></i> Export All TXT
        </a>
    </div>
</div>

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#dbeafe;color:#1d4ed8;"><i class="bi bi-building-fill"></i></div>
            <div>
                <div class="stat-val">{{ $totalBusinesses }}</div>
                <div class="stat-lbl">Total Businesses</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#dcfce7;color:#166534;"><i class="bi bi-check-circle-fill"></i></div>
            <div>
                <div class="stat-val">{{ $totalPaid }}</div>
                <div class="stat-lbl">Total Paid</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fee2e2;color:#991b1b;"><i class="bi bi-x-circle-fill"></i></div>
            <div>
                <div class="stat-val">{{ $totalUnpaid }}</div>
                <div class="stat-lbl">Total Unpaid</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fef3c7;color:#92400e;"><i class="bi bi-tags-fill"></i></div>
            <div>
                <div class="stat-val">{{ $categoryCounts->count() }}</div>
                <div class="stat-lbl">Categories</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Recent entries --}}
    <div class="col-xl-8">
        <div class="data-card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span class="fw-semibold"><i class="bi bi-clock-history me-2 text-primary"></i>Recent Entries</span>
                <a href="{{ route('businesses.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Client / Business</th>
                            <th>DFID</th>
                            <th>Payment</th>
                            <th>TXT</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentEntries as $b)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $b->client_name }}</div>
                                <div class="text-secondary">{{ $b->business_name ?? '—' }}</div>
                            </td>
                            <td class="font-monospace text-secondary">{{ $b->dfid_number ?? '—' }}</td>
                            <td>
                                @if($b->payment)
                                    <span class="badge badge-{{ strtolower($b->payment) }}">{{ ucfirst($b->payment) }}</span>
                                @else
                                    <span class="text-secondary">—</span>
                                @endif
                            </td>
                            <td>
                                @if($b->credential)
                                    <a href="{{ route('credentials.download', $b) }}" class="btn btn-xs btn-outline-success py-0 px-1" title="Download TXT">
                                        <i class="bi bi-file-text"></i>
                                    </a>
                                @else
                                    <a href="{{ route('credentials.create', $b) }}" class="btn btn-xs btn-outline-secondary py-0 px-1" title="Create TXT">
                                        <i class="bi bi-plus"></i>
                                    </a>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('businesses.show', $b) }}" class="btn btn-xs btn-outline-info py-0 px-1">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center py-4 text-secondary">
                            <i class="bi bi-inbox display-6 d-block mb-2 opacity-25"></i>
                            No businesses yet. <a href="{{ route('businesses.create') }}">Add one</a> or <a href="{{ route('businesses.import.form') }}">import Excel</a>.
                        </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Category breakdown --}}
    <div class="col-xl-4">
        <div class="data-card h-100">
            <div class="card-header fw-semibold">
                <i class="bi bi-tags me-2 text-primary"></i>Categories
            </div>
            <div class="card-body p-0">
                @forelse($categoryCounts as $cat => $count)
                <div class="d-flex align-items-center justify-content-between px-3 py-2 border-bottom">
                    <span class="small">{{ $cat }}</span>
                    <span class="badge bg-primary rounded-pill">{{ $count }}</span>
                </div>
                @empty
                <div class="text-center text-secondary py-4 small">No categories yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
