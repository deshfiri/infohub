@extends('layouts.app')
@section('title', 'Import Excel')

@section('content')
<div class="page-header">
    <div>
        <h4>Import from Excel</h4>
        <small>Upload an Excel or CSV file. Existing DFID records will be updated.</small>
    </div>
    <a href="{{ route('businesses.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="data-card">
            <div class="card-header fw-semibold"><i class="bi bi-upload me-2 text-primary"></i>Upload File</div>
            <div class="card-body">
                <form action="{{ route('businesses.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-medium">Select File</label>
                        <input type="file" name="file" class="form-control @error('file') is-invalid @enderror"
                               accept=".xlsx,.xls,.csv" required>
                        @error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">Formats: .xlsx, .xls, .csv — Max 10 MB</div>
                    </div>
                    <div class="alert alert-info py-2 small mb-3">
                        <i class="bi bi-info-circle me-1"></i>
                        If a row has the same <strong>DFID NUMBER</strong> as an existing record, it will be <strong>updated</strong> instead of duplicated.
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-cloud-upload me-1"></i>Import Now
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="data-card">
            <div class="card-header fw-semibold"><i class="bi bi-table me-2 text-primary"></i>Required Excel Headers</div>
            <div class="table-responsive">
                <table class="table table-sm mb-0 small">
                    <thead class="table-light">
                        <tr><th>Excel Column Header</th><th>Required</th></tr>
                    </thead>
                    <tbody>
                        @foreach([
                            ['CLIENT NAME', true],
                            ['COUNTRY', false],
                            ["WHAT'SAPP NUMBER", false],
                            ['DFID NUMBER', false],
                            ['SERIAL', false],
                            ['BUSINESS NAME', false],
                            ['BUSINESS WEBSITE', false],
                            ['PAYMENT', false],
                            ['CATEGORY', false],
                            ['NOTE', false],
                            ['JOINING DATE', false],
                        ] as [$col, $req])
                        <tr>
                            <td><code>{{ $col }}</code></td>
                            <td>
                                @if($req)
                                    <span class="badge bg-danger">Required</span>
                                @else
                                    <span class="badge bg-secondary opacity-50">Optional</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
