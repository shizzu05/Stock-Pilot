<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'StockPilot') — StockPilot</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --sp-primary: #1a56db;
            --sp-dark:    #1e2939;
            --sp-sidebar: #111827;
        }
        body { font-family: 'Inter', sans-serif; background: #f3f4f6; }

        /* Sidebar */
        .sp-sidebar { width: 240px; min-height: 100vh; background: var(--sp-sidebar); color:#e5e7eb; flex-shrink:0; }
        .sp-sidebar a { display:flex; align-items:center; gap:10px; padding:10px 20px; color:#9ca3af; text-decoration:none; border-left:3px solid transparent; transition:.15s; }
        .sp-sidebar a:hover, .sp-sidebar a.active { color:#fff; background:#1f2937; border-left-color:var(--sp-primary); }
        .sp-sidebar .logo { padding:20px; font-size:1.2rem; font-weight:700; color:#fff; border-bottom:1px solid #374151; }

        /* Topbar */
        .sp-topbar { background:#fff; border-bottom:1px solid #e5e7eb; padding:0 24px; height:56px; display:flex; align-items:center; justify-content:space-between; }

        /* Cards */
        .sp-card { background:#fff; border-radius:8px; box-shadow:0 1px 3px rgba(0,0,0,.08); padding:20px; }
        .stat-card { text-align:center; }
        .stat-card .number { font-size:2rem; font-weight:700; color:var(--sp-primary); }
        .stat-card .label { color:#6b7280; font-size:.85rem; }

        /* Badge helpers */
        .badge { display:inline-block; padding:2px 10px; border-radius:999px; font-size:.75rem; font-weight:600; }
        .badge-success   { background:#d1fae5; color:#065f46; }
        .badge-warning   { background:#fef3c7; color:#92400e; }
        .badge-danger    { background:#fee2e2; color:#991b1b; }
        .badge-secondary { background:#e5e7eb; color:#374151; }
        .badge-info      { background:#dbeafe; color:#1e40af; }
        .badge-dark      { background:#1f2937; color:#f9fafb; }

        /* Tables */
        table { width:100%; border-collapse:collapse; }
        th { background:#f9fafb; text-align:left; padding:10px 12px; font-size:.8rem; color:#6b7280; text-transform:uppercase; letter-spacing:.05em; }
        td { padding:10px 12px; border-top:1px solid #f3f4f6; font-size:.9rem; }
        tr:hover td { background:#f9fafb; }

        /* Buttons */
        .btn { display:inline-flex; align-items:center; gap:6px; padding:8px 16px; border-radius:6px; font-size:.875rem; font-weight:500; cursor:pointer; border:none; text-decoration:none; transition:.15s; }
        .btn-primary { background:var(--sp-primary); color:#fff; }
        .btn-primary:hover { background:#1648c7; }
        .btn-danger  { background:#ef4444; color:#fff; }
        .btn-danger:hover { background:#dc2626; }
        .btn-secondary { background:#e5e7eb; color:#374151; }
        .btn-secondary:hover { background:#d1d5db; }
        .btn-success { background:#10b981; color:#fff; }
        .btn-success:hover { background:#059669; }
        .btn-sm { padding:4px 10px; font-size:.8rem; }

        /* Forms */
        .form-group { margin-bottom:16px; }
        label { display:block; font-size:.875rem; font-weight:500; color:#374151; margin-bottom:4px; }
        input[type=text], input[type=email], input[type=password], input[type=date], input[type=number], select, textarea {
            width:100%; padding:8px 12px; border:1px solid #d1d5db; border-radius:6px; font-size:.875rem; transition:.15s;
        }
        input:focus, select:focus, textarea:focus { outline:none; border-color:var(--sp-primary); box-shadow:0 0 0 3px rgba(26,86,219,.15); }
        .error-msg { color:#ef4444; font-size:.8rem; margin-top:4px; }

        /* Alerts */
        .alert { padding:12px 16px; border-radius:6px; margin-bottom:16px; font-size:.875rem; }
        .alert-success { background:#d1fae5; color:#065f46; border:1px solid #a7f3d0; }
        .alert-danger  { background:#fee2e2; color:#991b1b; border:1px solid #fca5a5; }
        .alert-warning { background:#fef3c7; color:#92400e; border:1px solid #fde68a; }

        /* Layout helpers */
        .flex { display:flex; } .items-center { align-items:center; }
        .justify-between { justify-content:space-between; }
        .gap-4 { gap:16px; } .gap-2 { gap:8px; }
        .grid-4 { display:grid; grid-template-columns:repeat(auto-fit,minmax(160px,1fr)); gap:16px; }
        .grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
        .mt-4 { margin-top:16px; } .mb-4 { margin-bottom:16px; }
        .p-4 { padding:16px; } .p-6 { padding:24px; }
        .text-sm { font-size:.875rem; } .text-gray { color:#6b7280; }
        .font-bold { font-weight:700; } .w-full { width:100%; }
        @media(max-width:768px){
            .sp-sidebar { display:none; }
            .grid-2, .grid-4 { grid-template-columns:1fr; }
        }
        @media print {
            .sp-sidebar, .sp-topbar, .no-print { display:none !important; }
            body { background:#fff; }
            .sp-card { box-shadow:none; border:1px solid #e5e7eb; }
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="flex">
    {{-- SIDEBAR --}}
    @auth
    <nav class="sp-sidebar">
        <div class="logo">🏷 StockPilot</div>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            🏠 Dashboard
        </a>
        <a href="{{ route('items.index') }}" class="{{ request()->routeIs('items.*') ? 'active' : '' }}">
            📦 Item Registry
        </a>
        @if(auth()->user()->canManageItems())
        <a href="{{ route('transactions.index') }}" class="{{ request()->routeIs('transactions.*') ? 'active' : '' }}">
            📋 Transactions
        </a>
        @endif
        <a href="{{ route('borrow-requests.index') }}" class="{{ request()->routeIs('borrow-requests.*') ? 'active' : '' }}">
            📝 Borrow Requests
        </a>
        <a href="{{ route('scan') }}">📷 Scan QR</a>
        @if(auth()->user()->isDirector() || auth()->user()->isAdviser())
        <a href="{{ route('reports.utilization') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
            📊 Reports
        </a>
        <a href="{{ route('audit-log.index') }}" class="{{ request()->routeIs('audit-log.*') ? 'active' : '' }}">
            📜 Audit Log
        </a>
        @endif
        @if(auth()->user()->isDirector())
        <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
            👥 Users
        </a>
        @endif
    </nav>
    @endauth

    {{-- MAIN AREA --}}
    <div style="flex:1; min-width:0;">
        @auth
        <div class="sp-topbar">
            <span class="font-bold" style="color:#374151;">@yield('title', 'Dashboard')</span>
            <div class="flex items-center gap-4">
                <span class="text-sm text-gray">{{ auth()->user()->name }}
                    <span class="badge badge-info">{{ ucfirst(auth()->user()->role) }}</span>
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-secondary btn-sm">Logout</button>
                </form>
            </div>
        </div>
        @endauth

        <div class="p-6">
            @if(session('success'))
                <div class="alert alert-success">✅ {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">❌ {{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul style="margin:0;padding-left:16px;">
                        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</div>
@stack('scripts')
</body>
</html>
