<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Travel Pro — عروض الفنادق')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy: #0f172a;
            --navy2: #1e293b;
            --accent: #3b82f6;
            --accent2: #06b6d4;
            --gold: #f59e0b;
            --success: #10b981;
            --bg: #f1f5f9;
            --card-bg: #ffffff;
            --text: #1e293b;
            --muted: #64748b;
            --border: #e2e8f0;
        }
        * { font-family: 'Cairo', sans-serif; }
        body { background: var(--bg); color: var(--text); min-height: 100vh; }

        /* ── Navbar ─────────────────────────────────── */
        .main-navbar {
            background: var(--navy);
            padding: 0;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }
        .navbar-brand-logo {
            font-size: 1.4rem;
            font-weight: 900;
            color: white;
            letter-spacing: -0.5px;
        }
        .navbar-brand-logo span { color: var(--accent); }
        .nav-pill {
            color: rgba(255,255,255,.75) !important;
            padding: 6px 14px !important;
            border-radius: 6px;
            font-size: .85rem;
            font-weight: 600;
            transition: all .2s;
        }
        .nav-pill:hover, .nav-pill.active {
            background: rgba(59,130,246,.2) !important;
            color: #fff !important;
        }
        .nav-pill i { margin-left: 5px; }

        /* ── Supplier Bar ───────────────────────────── */
        .supplier-bar {
            background: var(--navy2);
            padding: 6px 0;
            border-bottom: 2px solid rgba(255,255,255,.05);
        }
        .supplier-chip {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 4px 14px; border-radius: 20px;
            font-size: .78rem; font-weight: 700;
            border: 1.5px solid rgba(255,255,255,.15);
            color: rgba(255,255,255,.6);
            cursor: pointer; transition: all .2s;
            text-decoration: none;
        }
        .supplier-chip:hover { color: #fff; border-color: rgba(255,255,255,.4); }
        .supplier-chip.active { color: #fff; }
        .supplier-dot { width: 8px; height: 8px; border-radius: 50%; }

        /* ── Page Header ────────────────────────────── */
        .page-header {
            background: linear-gradient(135deg, var(--navy) 0%, #1e3a5f 100%);
            color: white; padding: 28px 0 24px;
        }
        .page-header h2 { font-weight: 900; font-size: 1.6rem; margin: 0; }
        .page-header .sub { color: rgba(255,255,255,.6); font-size: .85rem; margin-top: 4px; }

        /* ── Cards ──────────────────────────────────── */
        .hotel-card {
            background: var(--card-bg);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(0,0,0,.07);
            transition: transform .2s, box-shadow .2s;
            border: 1px solid var(--border);
        }
        .hotel-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(0,0,0,.12);
        }
        .hotel-card-img {
            width: 100%; height: 170px; object-fit: cover;
            background: linear-gradient(135deg, #1e3a5f, #0ea5e9);
        }
        .chain-badge {
            font-size: .68rem; font-weight: 700; padding: 3px 9px;
            border-radius: 20px; letter-spacing: .3px;
        }
        .hotel-card-body { padding: 14px 16px 16px; }
        .hotel-name { font-weight: 700; font-size: .95rem; margin-bottom: 4px; }
        .stars .bi-star-fill { color: var(--gold); font-size: .75rem; }
        .price-from { font-size: .75rem; color: var(--muted); }
        .price-num { font-size: 1.2rem; font-weight: 900; color: var(--accent); }

        /* ── Filters ────────────────────────────────── */
        .filter-card {
            background: var(--card-bg);
            border-radius: 12px;
            border: 1px solid var(--border);
            padding: 20px;
            position: sticky; top: 16px;
        }
        .filter-card h6 {
            font-weight: 700; font-size: .82rem;
            color: var(--muted); letter-spacing: .5px;
            text-transform: uppercase; margin-bottom: 10px;
        }
        .filter-btn {
            display: block; width: 100%; text-align: right;
            padding: 7px 12px; border-radius: 8px;
            font-size: .85rem; font-weight: 600;
            color: var(--text); background: transparent;
            border: none; cursor: pointer; transition: all .15s;
            margin-bottom: 3px;
        }
        .filter-btn:hover { background: var(--bg); color: var(--accent); }
        .filter-btn.active { background: rgba(59,130,246,.1); color: var(--accent); font-weight: 700; }
        .filter-btn .count {
            font-size: .72rem; color: var(--muted);
            background: var(--bg); border-radius: 10px;
            padding: 1px 7px; margin-right: 4px; float: left;
        }

        /* ── Form Controls ──────────────────────────── */
        .form-control, .form-select {
            border-radius: 8px; border: 1.5px solid var(--border);
            font-size: .88rem; padding: 10px 14px;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(59,130,246,.12);
        }
        .form-label { font-weight: 700; font-size: .82rem; color: var(--muted); margin-bottom: 5px; }
        .btn-primary {
            background: var(--accent); border-color: var(--accent);
            border-radius: 8px; font-weight: 700; padding: 10px 24px;
        }
        .btn-primary:hover { background: #2563eb; border-color: #2563eb; }
        .btn-success { border-radius: 8px; font-weight: 700; padding: 10px 24px; }

        /* ── Quote Card ─────────────────────────────── */
        .quote-card {
            background: var(--card-bg); border-radius: 14px;
            border: 1px solid var(--border);
            box-shadow: 0 2px 8px rgba(0,0,0,.06);
            overflow: hidden;
        }
        .quote-card-header {
            background: linear-gradient(135deg, var(--navy) 0%, #1e3a5f 100%);
            color: white; padding: 20px 24px;
        }
        .step-badge {
            width: 28px; height: 28px; border-radius: 50%;
            background: rgba(255,255,255,.15);
            display: inline-flex; align-items: center; justify-content: center;
            font-size: .75rem; font-weight: 800; margin-left: 10px;
        }
        .room-row {
            background: var(--bg); border-radius: 10px;
            padding: 14px; margin-bottom: 10px;
            border: 1.5px solid var(--border);
        }
        .total-box {
            background: linear-gradient(135deg, #0f172a, #1e3a5f);
            color: white; border-radius: 12px; padding: 20px 24px;
        }
        .total-label { color: rgba(255,255,255,.6); font-size: .82rem; }
        .total-amount { font-size: 2rem; font-weight: 900; color: #10b981; }
        .total-currency { font-size: 1rem; font-weight: 700; margin-right: 4px; }

        /* ── Tables ─────────────────────────────────── */
        .modern-table { border-radius: 10px; overflow: hidden; }
        .modern-table th {
            background: var(--navy); color: rgba(255,255,255,.85);
            font-size: .78rem; font-weight: 700; letter-spacing: .3px;
            padding: 10px 14px; border: none;
        }
        .modern-table td { padding: 10px 14px; font-size: .88rem; vertical-align: middle; }
        .modern-table tr:hover td { background: #f8fafc; }

        /* ── Alerts ─────────────────────────────────── */
        .alert { border-radius: 10px; border: none; font-size: .88rem; }
        .alert-success { background: #d1fae5; color: #065f46; }
        .alert-danger  { background: #fee2e2; color: #991b1b; }
        .alert-info    { background: #e0f2fe; color: #075985; }

        /* ── Misc ───────────────────────────────────── */
        .section-title {
            font-weight: 800; font-size: 1.1rem;
            display: flex; align-items: center; gap: 8px;
        }
        .section-title::after {
            content: ''; flex: 1; height: 2px;
            background: linear-gradient(to left, transparent, var(--border));
        }
        .empty-state { text-align: center; padding: 60px 20px; color: var(--muted); }
        .empty-state i { font-size: 3rem; margin-bottom: 12px; display: block; opacity: .3; }
        .tag { display: inline-block; padding: 2px 10px; border-radius: 20px; font-size: .72rem; font-weight: 700; }
        .tag-blue { background: #dbeafe; color: #1d4ed8; }
        .tag-green { background: #d1fae5; color: #065f46; }
        .tag-yellow { background: #fef3c7; color: #92400e; }
        .tag-gray { background: #f1f5f9; color: #475569; }

        /* ── Mobile Menu ────────────────────────── */
        .mobile-menu-btn {
            background: rgba(255,255,255,.1);
            border: 1px solid rgba(255,255,255,.15);
            color: #fff;
            border-radius: 8px;
            padding: 6px 10px;
            cursor: pointer;
            transition: background .2s;
        }
        .mobile-menu-btn:hover { background: rgba(255,255,255,.2); }
        .mobile-menu {
            display: none;
            background: #0d1829;
            border-top: 1px solid rgba(255,255,255,.07);
            padding: 8px 0;
        }
        .mobile-menu.open { display: block; }
        .mobile-menu-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 20px;
            color: rgba(255,255,255,.75);
            text-decoration: none;
            font-size: .9rem;
            font-weight: 600;
            transition: background .15s;
        }
        .mobile-menu-item:hover,
        .mobile-menu-item.active {
            background: rgba(59,130,246,.15);
            color: #fff;
        }

        /* ── Supplier Bar scroll ────────────────── */
        .supplier-bar-inner {
            display: flex;
            gap: 8px;
            align-items: center;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            flex-wrap: nowrap;
            white-space: nowrap;
        }
        .supplier-bar-inner::-webkit-scrollbar { display: none; }

        /* ── Mobile tweaks ──────────────────────── */
        @media (max-width: 767px) {
            .container { padding-left: 12px; padding-right: 12px; }
            .page-header h2 { font-size: 1.3rem; }
            .filter-card { position: static; }
            .hotel-card-img { height: 150px; }
            .quote-card-header { padding: 16px 18px; }
            .total-amount { font-size: 1.6rem; }
            .section-title { font-size: .95rem; }
            .p-4 { padding: 1rem !important; }
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- ── Navbar ── --}}
<nav class="navbar main-navbar">
    <div class="container d-flex align-items-center justify-content-between py-2">
        <a href="{{ route('quotes.create') }}" class="text-decoration-none navbar-brand-logo">
            <i class="bi bi-airplane-fill" style="color:var(--accent)"></i>
            Travel<span>Pro</span>
        </a>
        {{-- Desktop links --}}
        <div class="d-none d-md-flex gap-1 flex-wrap">
            <a href="{{ route('quotes.create') }}"    class="nav-pill {{ request()->routeIs('quotes.create') ? 'active' : '' }}"><i class="bi bi-plus-circle"></i>عرض جديد</a>
            <a href="{{ route('quotes.index') }}"     class="nav-pill {{ request()->routeIs('quotes.index') ? 'active' : '' }}"><i class="bi bi-collection"></i>العروض</a>
            <a href="{{ route('hotels.browser') }}"   class="nav-pill {{ request()->routeIs('hotels.browser') ? 'active' : '' }}"><i class="bi bi-building"></i>الفنادق</a>
            <a href="{{ route('hotels.manage.index') }}" class="nav-pill {{ request()->routeIs('hotels.manage.*') ? 'active' : '' }}"><i class="bi bi-gear"></i>إدارة</a>
            <a href="{{ route('import.index') }}"     class="nav-pill {{ request()->routeIs('import.*') ? 'active' : '' }}"><i class="bi bi-upload"></i>استيراد</a>
            <a href="{{ route('documentation') }}"    class="nav-pill {{ request()->routeIs('documentation') ? 'active' : '' }}"><i class="bi bi-book"></i>الدليل</a>
        </div>
        {{-- Mobile hamburger --}}
        <button class="d-md-none mobile-menu-btn" onclick="document.getElementById('mobileMenu').classList.toggle('open')" aria-label="القائمة">
            <i class="bi bi-list fs-4"></i>
        </button>
    </div>
    {{-- Mobile dropdown --}}
    <div id="mobileMenu" class="mobile-menu">
        <a href="{{ route('quotes.create') }}"    class="mobile-menu-item {{ request()->routeIs('quotes.create') ? 'active' : '' }}"><i class="bi bi-plus-circle"></i> عرض جديد</a>
        <a href="{{ route('quotes.index') }}"     class="mobile-menu-item {{ request()->routeIs('quotes.index') ? 'active' : '' }}"><i class="bi bi-collection"></i> العروض</a>
        <a href="{{ route('hotels.browser') }}"   class="mobile-menu-item {{ request()->routeIs('hotels.browser') ? 'active' : '' }}"><i class="bi bi-building"></i> الفنادق</a>
        <a href="{{ route('hotels.manage.index') }}" class="mobile-menu-item {{ request()->routeIs('hotels.manage.*') ? 'active' : '' }}"><i class="bi bi-gear"></i> إدارة</a>
        <a href="{{ route('import.index') }}"     class="mobile-menu-item {{ request()->routeIs('import.*') ? 'active' : '' }}"><i class="bi bi-upload"></i> استيراد</a>
        <a href="{{ route('documentation') }}"    class="mobile-menu-item {{ request()->routeIs('documentation') ? 'active' : '' }}"><i class="bi bi-book"></i> الدليل</a>
    </div>
</nav>

{{-- ── Supplier Bar ── --}}
<div class="supplier-bar">
    <div class="container supplier-bar-inner py-1">
        <span class="text-muted small" style="color:rgba(255,255,255,.4)!important;font-size:.75rem">الشركة:</span>
        @foreach(App\Models\Supplier::all() as $sup)
        <a href="{{ request()->fullUrlWithQuery(['supplier' => $sup->slug]) }}"
           class="supplier-chip {{ request('supplier') == $sup->slug ? 'active' : '' }}"
           style="{{ request('supplier') == $sup->slug ? 'border-color:'.$sup->color.';color:#fff;background:'.str_replace('#','rgba('.implode(',',sscanf($sup->color,'#%02x%02x%02x')).', 0.25)','') : '' }}">
            <span class="supplier-dot" style="background:{{ $sup->color }}"></span>
            {{ $sup->name }}
        </a>
        @endforeach
        @if(request('supplier'))
        <a href="{{ request()->fullUrlWithQuery(['supplier' => null]) }}" class="supplier-chip" style="color:rgba(255,255,255,.4)">
            <i class="bi bi-x"></i> الكل
        </a>
        @endif
    </div>
</div>

{{-- ── Content ── --}}
<div class="container my-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-3">
            <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
