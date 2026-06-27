@extends('layouts.app')
@section('title', 'TXT — ' . $business->client_name)

@section('content')
<div class="page-header">
    <div>
        <h4><i class="bi bi-file-text me-2 text-success"></i>TXT File</h4>
        <small>{{ $business->client_name }} &mdash; {{ $business->dfid_number }}</small>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('credentials.download', $business) }}" class="btn btn-success btn-sm">
            <i class="bi bi-download me-1"></i>Download TXT
        </a>
        <a href="{{ route('credentials.edit', $business) }}" class="btn btn-warning btn-sm">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
        <a href="{{ route('businesses.show', $business) }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
    </div>
</div>

<div class="row g-3">
    {{-- TXT Preview --}}
    <div class="col-lg-7">
        <div class="data-card">
            <div class="card-header d-flex align-items-center justify-content-between fw-semibold">
                <span><i class="bi bi-code-square me-2 text-success"></i>TXT Preview</span>
                <button class="btn btn-sm btn-outline-secondary"
                        onclick="copyToClipboard(document.getElementById('txtPreview').textContent, this)"
                        title="Copy all">
                    <i class="bi bi-clipboard"></i> Copy All
                </button>
            </div>
            <div class="card-body p-0">
                <pre id="txtPreview"
                     class="m-0 p-3 small font-monospace"
                     style="white-space:pre-wrap;background:transparent;border:none;max-height:520px;overflow-y:auto">{{ $preview }}</pre>
            </div>
        </div>
    </div>

    {{-- Credentials detail --}}
    <div class="col-lg-5">
        <div class="data-card mb-3">
            <div class="card-header fw-semibold"><i class="bi bi-server me-2 text-primary"></i>Hosting</div>
            <div class="card-body small">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <div class="text-secondary">Email</div>
                        <div class="font-monospace">{{ $cred->hosting_email ?? '—' }}</div>
                    </div>
                    @if($cred->hosting_email)
                    <button class="btn btn-sm btn-outline-secondary ms-2"
                            onclick="copyToClipboard('{{ addslashes($cred->hosting_email) }}', this)">
                        <i class="bi bi-clipboard"></i>
                    </button>
                    @endif
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-secondary">Password</div>
                        <div class="font-monospace reveal-field" data-val="{{ addslashes($cred->hosting_password ?? '') }}">
                            <span class="masked">••••••••</span>
                            <span class="plain d-none">{{ $cred->hosting_password ?? '—' }}</span>
                        </div>
                    </div>
                    <div class="d-flex gap-1 ms-2">
                        <button class="btn btn-sm btn-outline-secondary" onclick="toggleReveal(this.closest('.reveal-field'))"><i class="bi bi-eye"></i></button>
                        @if($cred->hosting_password)
                        <button class="btn btn-sm btn-outline-secondary" onclick="copyToClipboard('{{ addslashes($cred->hosting_password) }}', this)"><i class="bi bi-clipboard"></i></button>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="data-card mb-3">
            <div class="card-header fw-semibold"><i class="bi bi-database me-2 text-primary"></i>Database</div>
            <div class="card-body small">
                @foreach([['DB Name','db_name'],['DB Username','db_username'],['DB Password','db_password']] as [$label,$field])
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <div class="text-secondary">{{ $label }}</div>
                        @if($field === 'db_password')
                            <div class="font-monospace reveal-field" data-val="{{ addslashes($cred->$field ?? '') }}">
                                <span class="masked">••••••••</span>
                                <span class="plain d-none">{{ $cred->$field ?? '—' }}</span>
                            </div>
                        @else
                            <div class="font-monospace">{{ $cred->$field ?? '—' }}</div>
                        @endif
                    </div>
                    @if($cred->$field)
                    <div class="d-flex gap-1 ms-2">
                        @if($field === 'db_password')
                        <button class="btn btn-sm btn-outline-secondary" onclick="toggleReveal(this.closest('.d-flex').previousElementSibling.querySelector('.reveal-field'))"><i class="bi bi-eye"></i></button>
                        @endif
                        <button class="btn btn-sm btn-outline-secondary" onclick="copyToClipboard('{{ addslashes($cred->$field) }}', this)"><i class="bi bi-clipboard"></i></button>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>

        <div class="data-card">
            <div class="card-header fw-semibold"><i class="bi bi-globe2 me-2 text-primary"></i>Website</div>
            <div class="card-body small">
                @foreach([['URL','website_url'],['Login URL','login_url'],['Email','website_email'],['Password','website_password']] as [$label,$field])
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <div class="text-secondary">{{ $label }}</div>
                        @if($field === 'website_password')
                            <div class="font-monospace reveal-field">
                                <span class="masked">••••••••</span>
                                <span class="plain d-none">{{ $cred->$field ?? '—' }}</span>
                            </div>
                        @else
                            <div class="font-monospace">{{ $cred->$field ?? '—' }}</div>
                        @endif
                    </div>
                    @if($cred->$field)
                    <div class="d-flex gap-1 ms-2">
                        @if($field === 'website_password')
                        <button class="btn btn-sm btn-outline-secondary" onclick="toggleReveal(this.closest('.d-flex').previousElementSibling.querySelector('.reveal-field'))"><i class="bi bi-eye"></i></button>
                        @endif
                        <button class="btn btn-sm btn-outline-secondary" onclick="copyToClipboard('{{ addslashes($cred->$field) }}', this)"><i class="bi bi-clipboard"></i></button>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function toggleReveal(el) {
    if (!el) return;
    el.querySelector('.masked').classList.toggle('d-none');
    el.querySelector('.plain').classList.toggle('d-none');
}
</script>
@endpush
