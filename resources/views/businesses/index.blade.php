@extends('layouts.app')
@section('title', 'Businesses')

@section('content')
<div class="page-header">
    <div>
        <h4>All Businesses</h4>
        @isset($q)<small class="text-secondary">Search: <strong>{{ $q }}</strong></small>@endisset
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('businesses.import.form') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-file-earmark-excel"></i> Import
        </a>
        <a href="{{ route('businesses.zip') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-file-zip"></i> All TXT
        </a>
        <a href="{{ route('businesses.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> Add
        </a>
    </div>
</div>

<div class="data-card">
    <div class="table-responsive">
        <table id="bizTable" class="table table-hover align-middle mb-0" style="width:100%">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Client Name</th>
                    <th>Business Name</th>
                    <th>Business Website</th>
                    <th>Country</th>
                    <th>WhatsApp</th>
                    <th>DFID</th>
                    <th>Payment</th>
                    <th>Category</th>
                    <th>Joining Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($businesses as $b)
                <tr>
                    <td class="text-secondary small">{{ $loop->iteration }}</td>
                    <td>
                        <div class="fw-semibold">{{ $b->client_name }}</div>
                        @if($b->whatsapp_number)
                            <small class="text-secondary"><i class="bi bi-whatsapp text-success"></i> {{ $b->whatsapp_number }}</small>
                        @endif
                    </td>
                    <td>{{ $b->business_name ?? '—' }}</td>
                    <td>
                        @if($b->business_website)
                            <a href="{{ $b->business_website }}" target="_blank" class="text-primary text-decoration-none small">
                                <i class="bi bi-box-arrow-up-right"></i> {{ $b->business_website }}
                            </a>
                        @else
                            <span class="text-secondary">—</span>
                        @endif
                    </td>
                    <td>{{ $b->country ?? '—' }}</td>
                    <td class="font-monospace small">{{ $b->whatsapp_number ?? '—' }}</td>
                    <td class="font-monospace small text-secondary">{{ $b->dfid_number ?? '—' }}</td>
                    <td>
                        @if($b->payment)
                            <span class="badge badge-{{ strtolower($b->payment) }}">{{ ucfirst($b->payment) }}</span>
                        @else
                            <span class="text-secondary">—</span>
                        @endif
                    </td>
                    <td>
                        @if($b->category)
                            <span class="badge bg-secondary bg-opacity-10 text-secondary">{{ $b->category }}</span>
                        @else
                            <span class="text-secondary">—</span>
                        @endif
                    </td>
                    <td class="small text-secondary">
                        {{ $b->joining_date ? $b->joining_date->format('d M Y') : '—' }}
                    </td>
                    <td>
                        <div class="d-flex gap-1 flex-nowrap">
                            <a href="{{ route('businesses.show', $b) }}"
                               class="btn btn-sm btn-outline-info px-2" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('businesses.edit', $b) }}"
                               class="btn btn-sm btn-outline-warning px-2" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @if($b->credential)
                                <a href="{{ route('credentials.download', $b) }}"
                                   class="btn btn-sm btn-outline-success px-2" title="Download TXT">
                                    <i class="bi bi-file-text"></i>
                                </a>
                            @else
                                <a href="{{ route('credentials.create', $b) }}"
                                   class="btn btn-sm btn-outline-primary px-2" title="Create TXT">
                                    <i class="bi bi-file-plus"></i>
                                </a>
                            @endif
                            <form action="{{ route('businesses.destroy', $b) }}" method="POST"
                                  onsubmit="return confirm('Delete {{ addslashes($b->client_name) }}? This cannot be undone.')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger px-2" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    $('#bizTable').DataTable({
        pageLength: 25,
        dom: "<'row mb-2'<'col-sm-12 col-md-6'B><'col-sm-12 col-md-6'f>>" +
             "<'row'<'col-sm-12'tr>>" +
             "<'row mt-2'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
        buttons: [
            { extend: 'copy',  className: 'btn btn-sm btn-outline-secondary me-1', text: '<i class="bi bi-clipboard"></i> Copy' },
            { extend: 'csv',   className: 'btn btn-sm btn-outline-secondary me-1', text: '<i class="bi bi-filetype-csv"></i> CSV' },
            { extend: 'excel', className: 'btn btn-sm btn-outline-success me-1',   text: '<i class="bi bi-file-earmark-excel"></i> Excel' },
            { extend: 'print', className: 'btn btn-sm btn-outline-secondary',      text: '<i class="bi bi-printer"></i> Print' },
        ],
        columnDefs: [{ orderable: false, targets: [-1, 0] }],
        language: { search: '', searchPlaceholder: 'Filter table...' },
        order: [[0, 'asc']],
    });
});
</script>
@endpush
