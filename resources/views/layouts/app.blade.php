<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'InfoHub') — InfoHub</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">

    <style>
        :root {
            --sidebar-w: 240px;
            --primary: #1a56db;
        }

        /* ── Layout ── */
        body { font-family: 'Segoe UI', system-ui, sans-serif; }
        #sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            position: fixed;
            top: 0; left: 0;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            background: var(--bs-body-bg);
            border-right: 1px solid var(--bs-border-color);
            transition: transform .25s;
        }
        #main { margin-left: var(--sidebar-w); min-height: 100vh; display: flex; flex-direction: column; }

        /* ── Sidebar brand ── */
        .sb-brand {
            padding: 1rem 1.25rem;
            background: var(--primary);
            color: #fff;
            font-size: 1.15rem;
            font-weight: 700;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: .5rem;
            letter-spacing: .3px;
        }

        /* ── Sidebar nav ── */
        .sb-nav { padding: .75rem 0; flex: 1; overflow-y: auto; }
        .sb-section {
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--bs-secondary-color);
            padding: .75rem 1.1rem .3rem;
        }
        .sb-nav .nav-link {
            color: var(--bs-body-color);
            border-radius: 8px;
            margin: 1px .6rem;
            padding: .55rem .85rem;
            font-size: .88rem;
            display: flex;
            align-items: center;
            gap: .6rem;
            transition: background .15s, color .15s;
        }
        .sb-nav .nav-link i { font-size: 1.05rem; opacity: .75; }
        .sb-nav .nav-link:hover { background: var(--bs-tertiary-bg); color: var(--primary); }
        .sb-nav .nav-link.active { background: #dbeafe; color: var(--primary); font-weight: 600; }
        [data-bs-theme="dark"] .sb-nav .nav-link.active { background: #1e3a5f; }

        .sb-footer {
            padding: .75rem 1.1rem;
            border-top: 1px solid var(--bs-border-color);
            font-size: .75rem;
            color: var(--bs-secondary-color);
        }

        /* ── Topbar ── */
        #topbar {
            background: var(--bs-body-bg);
            border-bottom: 1px solid var(--bs-border-color);
            padding: .6rem 1.25rem;
            display: flex;
            align-items: center;
            gap: .75rem;
            position: sticky;
            top: 0;
            z-index: 1030;
        }
        #topbar .search-wrap { flex: 1; max-width: 380px; }

        /* ── Page ── */
        .page-body { padding: 1.5rem; flex: 1; }
        .page-header { margin-bottom: 1.25rem; display: flex; align-items: flex-start; justify-content: space-between; flex-wrap: wrap; gap: .75rem; }
        .page-header h4 { font-weight: 700; margin: 0; }
        .page-header small { color: var(--bs-secondary-color); }

        /* ── Stat cards ── */
        .stat-card {
            border-radius: 12px;
            padding: 1.1rem 1.25rem;
            border: 1px solid var(--bs-border-color);
            background: var(--bs-body-bg);
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .stat-icon {
            width: 48px; height: 48px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
        }
        .stat-val { font-size: 1.7rem; font-weight: 700; line-height: 1; }
        .stat-lbl { font-size: .78rem; color: var(--bs-secondary-color); margin-top: 2px; }

        /* ── Table card ── */
        .data-card { border: 1px solid var(--bs-border-color); border-radius: 12px; overflow: hidden; }
        .data-card .card-header { background: var(--bs-body-bg); border-bottom: 1px solid var(--bs-border-color); padding: .85rem 1.1rem; }

        /* ── Badge helpers ── */
        .badge-paid   { background: #dcfce7; color: #166534; }
        .badge-unpaid { background: #fee2e2; color: #991b1b; }
        [data-bs-theme="dark"] .badge-paid   { background: #14532d; color: #86efac; }
        [data-bs-theme="dark"] .badge-unpaid { background: #7f1d1d; color: #fca5a5; }

        /* ── Copy btn flash ── */
        .copy-flash { animation: flash .4s; }
        @keyframes flash { 50% { opacity: .35; } }

        /* ── Responsive ── */
        @media (max-width: 767.98px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.open { transform: translateX(0); box-shadow: 0 0 0 100vw rgba(0,0,0,.35); }
            #main { margin-left: 0; }
        }
    </style>

    @stack('styles')
</head>
<body>

{{-- ── Sidebar ────────────────────────────────── --}}
<aside id="sidebar">
    <a class="sb-brand" href="{{ route('dashboard') }}">
        <i class="bi bi-database-fill-gear"></i> InfoHub
    </a>

    <nav class="sb-nav">
        <div class="sb-section">Main</div>
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
           href="{{ route('dashboard') }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <div class="sb-section">Businesses</div>
        <a class="nav-link {{ request()->routeIs('businesses.index','businesses.show') ? 'active' : '' }}"
           href="{{ route('businesses.index') }}">
            <i class="bi bi-building-fill"></i> All Businesses
        </a>
        <a class="nav-link {{ request()->routeIs('businesses.create') ? 'active' : '' }}"
           href="{{ route('businesses.create') }}">
            <i class="bi bi-plus-circle-fill"></i> Add Business
        </a>
        <a class="nav-link {{ request()->routeIs('businesses.import*') ? 'active' : '' }}"
           href="{{ route('businesses.import.form') }}">
            <i class="bi bi-file-earmark-excel-fill"></i> Import Excel
        </a>

        <div class="sb-section">Export</div>
        <a class="nav-link" href="{{ route('businesses.zip') }}">
            <i class="bi bi-file-zip-fill"></i> Download All TXT
        </a>
    </nav>

    <div class="sb-footer">
        &copy; {{ date('Y') }} Deshfiri &mdash; InfoHub
    </div>
</aside>

{{-- ── Main ─────────────────────────────────── --}}
<div id="main">
    {{-- Topbar --}}
    <header id="topbar">
        <button class="btn btn-sm btn-outline-secondary d-md-none border-0"
                onclick="document.getElementById('sidebar').classList.toggle('open')">
            <i class="bi bi-list fs-5"></i>
        </button>

        <form class="search-wrap" action="{{ route('businesses.search') }}" method="GET">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-transparent"><i class="bi bi-search text-secondary"></i></span>
                <input type="search" name="q" class="form-control border-start-0 ps-0"
                       placeholder="Search businesses, DFID, mobile..."
                       value="{{ request('q') }}">
            </div>
        </form>

        <div class="ms-auto d-flex align-items-center gap-2">
            <a href="{{ route('businesses.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg"></i> Add
            </a>
            {{-- Dark mode toggle --}}
            <button class="btn btn-sm btn-outline-secondary border-0" id="themeToggle" title="Toggle dark mode">
                <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
            </button>
        </div>
    </header>

    {{-- Flash messages --}}
    <div class="px-4 pt-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show py-2" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show py-2" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('info'))
            <div class="alert alert-info alert-dismissible fade show py-2" role="alert">
                <i class="bi bi-info-circle-fill me-2"></i>{{ session('info') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('import_errors') && count(session('import_errors')) > 0)
            <div class="alert alert-warning alert-dismissible fade show py-2" role="alert">
                <strong>Import warnings:</strong> {{ count(session('import_errors')) }} row(s) had errors.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <div class="page-body">
        @yield('content')
    </div>
</div>

{{-- Click outside sidebar closes it on mobile --}}
<script>
    document.addEventListener('click', function (e) {
        const sb = document.getElementById('sidebar');
        if (sb.classList.contains('open') && !sb.contains(e.target)) {
            sb.classList.remove('open');
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

<script>
(function () {
    const html     = document.documentElement;
    const icon     = document.getElementById('themeIcon');
    const btn      = document.getElementById('themeToggle');
    const stored   = localStorage.getItem('ih_theme') || 'light';

    function apply(theme) {
        html.setAttribute('data-bs-theme', theme);
        if (icon) icon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
        localStorage.setItem('ih_theme', theme);
    }

    apply(stored);

    btn && btn.addEventListener('click', function () {
        apply(html.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark');
    });
})();

function copyToClipboard(text, btn) {
    navigator.clipboard.writeText(text).then(function () {
        var orig = btn.innerHTML;
        btn.innerHTML = '<i class="bi bi-check-lg"></i>';
        btn.classList.add('btn-success');
        btn.classList.remove('btn-outline-secondary');
        setTimeout(function () {
            btn.innerHTML = orig;
            btn.classList.remove('btn-success');
            btn.classList.add('btn-outline-secondary');
        }, 1500);
    });
}
</script>

@stack('scripts')
</body>
</html>
