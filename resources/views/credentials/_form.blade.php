{{-- ── TXT Upload / Auto-fill ─────────────────────────────────────────────── --}}
<div class="data-card mb-3 border-primary" style="border-width:2px!important">
    <div class="card-header fw-semibold d-flex align-items-center justify-content-between"
         style="background:linear-gradient(135deg,#dbeafe,#eff6ff)">
        <span><i class="bi bi-file-arrow-up me-2 text-primary"></i>Import from TXT File <span class="badge bg-primary ms-1">Auto-fill</span></span>
        <button type="button" class="btn btn-sm btn-link p-0 text-secondary"
                data-bs-toggle="collapse" data-bs-target="#txtUploadBox">
            <i class="bi bi-chevron-down"></i>
        </button>
    </div>
    <div id="txtUploadBox" class="collapse show">
        <div class="card-body">
            <p class="small text-secondary mb-3">
                Upload a previously generated InfoHub <code>.txt</code> file — the system will parse it and
                auto-fill all credential fields below. You can review and adjust before saving.
            </p>
            <div class="d-flex align-items-center gap-3 flex-wrap">
                <div class="flex-grow-1" style="max-width:420px">
                    <input type="file" id="txtUploadInput" accept=".txt"
                           class="form-control form-control-sm">
                </div>
                <button type="button" class="btn btn-primary btn-sm" id="txtParseBtn" disabled>
                    <i class="bi bi-magic me-1"></i>Extract &amp; Fill
                </button>
                <span id="txtParseStatus" class="small"></span>
            </div>
        </div>
    </div>
</div>

{{-- Pre-filled read-only business info --}}
<div class="data-card mb-3">
    <div class="card-header fw-semibold"><i class="bi bi-building me-2 text-primary"></i>Business Info (from record)</div>
    <div class="card-body">
        <div class="row g-3 small">
            <div class="col-md-4">
                <div class="text-secondary mb-1">Business Name</div>
                <div class="fw-semibold">{{ $business->business_name ?? '—' }}</div>
            </div>
            <div class="col-md-4">
                <div class="text-secondary mb-1">Business Website</div>
                <div>{{ $business->business_website ?? '—' }}</div>
            </div>
            <div class="col-md-4">
                <div class="text-secondary mb-1">DFID Number</div>
                <div class="font-monospace">{{ $business->dfid_number ?? '—' }}</div>
            </div>
        </div>
    </div>
</div>

{{-- Hosting --}}
<div class="data-card mb-3">
    <div class="card-header fw-semibold"><i class="bi bi-server me-2 text-primary"></i>Domain &amp; Hosting</div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-medium">Hosting Email</label>
                <input type="email" name="hosting_email" id="f_hosting_email"
                       class="form-control @error('hosting_email') is-invalid @enderror"
                       value="{{ old('hosting_email', $cred->hosting_email ?? '') }}">
                @error('hosting_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Hosting Password</label>
                <div class="input-group">
                    <input type="password" name="hosting_password" id="f_hp"
                           class="form-control @error('hosting_password') is-invalid @enderror"
                           placeholder="{{ isset($cred) && $cred->exists ? 'Leave blank to keep current' : '' }}">
                    <button class="btn btn-outline-secondary" type="button" onclick="togglePwd('f_hp')"><i class="bi bi-eye"></i></button>
                </div>
                @error('hosting_password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
</div>

{{-- Database --}}
<div class="data-card mb-3">
    <div class="card-header fw-semibold"><i class="bi bi-database me-2 text-primary"></i>Database Credentials</div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-medium">DB Name</label>
                <input type="text" name="db_name" id="f_db_name"
                       class="form-control font-monospace @error('db_name') is-invalid @enderror"
                       value="{{ old('db_name', $cred->db_name ?? '') }}">
                @error('db_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label fw-medium">DB Username</label>
                <input type="text" name="db_username" id="f_db_username"
                       class="form-control font-monospace @error('db_username') is-invalid @enderror"
                       value="{{ old('db_username', $cred->db_username ?? '') }}">
                @error('db_username')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label fw-medium">DB Password</label>
                <div class="input-group">
                    <input type="password" name="db_password" id="f_dbp"
                           class="form-control font-monospace @error('db_password') is-invalid @enderror"
                           placeholder="{{ isset($cred) && $cred->exists ? 'Leave blank to keep current' : '' }}">
                    <button class="btn btn-outline-secondary" type="button" onclick="togglePwd('f_dbp')"><i class="bi bi-eye"></i></button>
                </div>
                @error('db_password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
</div>

{{-- Website --}}
<div class="data-card mb-3">
    <div class="card-header fw-semibold"><i class="bi bi-globe2 me-2 text-primary"></i>Website Credentials</div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-medium">Website URL</label>
                <input type="text" name="website_url" id="f_website_url"
                       class="form-control @error('website_url') is-invalid @enderror"
                       value="{{ old('website_url', $cred->website_url ?? '') }}">
                @error('website_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Login URL</label>
                <input type="text" name="login_url" id="f_login_url"
                       class="form-control @error('login_url') is-invalid @enderror"
                       value="{{ old('login_url', $cred->login_url ?? '') }}">
                @error('login_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Website Email</label>
                <input type="email" name="website_email" id="f_website_email"
                       class="form-control @error('website_email') is-invalid @enderror"
                       value="{{ old('website_email', $cred->website_email ?? '') }}">
                @error('website_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Website Password</label>
                <div class="input-group">
                    <input type="password" name="website_password" id="f_wp"
                           class="form-control @error('website_password') is-invalid @enderror"
                           placeholder="{{ isset($cred) && $cred->exists ? 'Leave blank to keep current' : '' }}">
                    <button class="btn btn-outline-secondary" type="button" onclick="togglePwd('f_wp')"><i class="bi bi-eye"></i></button>
                </div>
                @error('website_password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function togglePwd(id) {
    const el = document.getElementById(id);
    el.type = el.type === 'password' ? 'text' : 'password';
}

// ── TXT Upload & Auto-fill ────────────────────────────────────────────────────
(function () {
    const fileInput  = document.getElementById('txtUploadInput');
    const parseBtn   = document.getElementById('txtParseBtn');
    const statusEl   = document.getElementById('txtParseStatus');

    // Field map: parsed key → input id
    const fieldMap = {
        hosting_email:    'f_hosting_email',
        hosting_password: 'f_hp',
        db_name:          'f_db_name',
        db_username:      'f_db_username',
        db_password:      'f_dbp',
        website_url:      'f_website_url',
        login_url:        'f_login_url',
        website_email:    'f_website_email',
        website_password: 'f_wp',
    };

    fileInput.addEventListener('change', function () {
        parseBtn.disabled = !this.files.length;
        statusEl.textContent = '';
    });

    parseBtn.addEventListener('click', async function () {
        if (!fileInput.files.length) return;

        parseBtn.disabled = true;
        statusEl.innerHTML = '<span class="text-secondary"><i class="bi bi-hourglass-split"></i> Parsing…</span>';

        const formData = new FormData();
        formData.append('txt_file', fileInput.files[0]);
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

        try {
            const res  = await fetch('{{ route("credentials.parse-txt") }}', {
                method: 'POST',
                body:   formData,
            });
            const json = await res.json();

            if (!res.ok || !json.success) {
                statusEl.innerHTML = '<span class="text-danger"><i class="bi bi-x-circle"></i> ' + (json.message || 'Parse failed.') + '</span>';
                parseBtn.disabled = false;
                return;
            }

            const data   = json.data;
            let filled   = 0;

            // Fill form fields
            Object.entries(fieldMap).forEach(([key, id]) => {
                const el = document.getElementById(id);
                if (el && data[key] !== undefined) {
                    el.value = data[key];
                    el.type  = 'text'; // reveal password fields
                    el.classList.add('border-success');
                    setTimeout(() => el.classList.remove('border-success'), 2000);
                    filled++;
                }
            });

            const skipped = Object.keys(fieldMap).length - filled;
            statusEl.innerHTML =
                `<span class="text-success"><i class="bi bi-check-circle-fill"></i> ${filled} field(s) filled` +
                (skipped ? `, ${skipped} not found in file` : '') + '.</span>';

        } catch (err) {
            statusEl.innerHTML = '<span class="text-danger"><i class="bi bi-x-circle"></i> Network error.</span>';
        }

        parseBtn.disabled = false;
    });
})();
</script>
@endpush
