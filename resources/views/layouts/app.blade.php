<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'StockPilot') — StockPilot</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --sp-canvas:        #D6D8DC;
            --sp-shell:         #EAEBED;
            --sp-panel:         #E5E6E9;
            --sp-card:          #F1F2F4;
            --sp-card-elevated: #F8F9FA;
            --sp-obsidian:      #1B1C1F;
            --sp-obsidian-hov:  #2B2D31;
            --sp-text:          #16181D;
            --sp-muted:         #6B707B;
            --sp-border:        rgba(17, 24, 39, 0.08);
            --sp-highlight:     rgba(255, 255, 255, 0.78);
            --sp-primary:       #1B1C1F;
        }

        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: radial-gradient(circle at top left, #E3E5E8 0%, #CFD2D7 100%);
            color: var(--sp-text);
            margin: 0;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        /* Outer Desktop Workspace Shell */
        .sp-workspace {
            display: flex;
            gap: 14px;
            padding: 14px;
            min-height: 100vh;
            max-width: 1580px;
            margin: 0 auto;
            align-items: stretch;
        }

        /* Far-Left Floating Obsidian Icon Rail */
        .sp-dock-col {
            width: 56px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .sp-dock-pill {
            width: 54px;
            background: linear-gradient(180deg, #232529 0%, #16171A 100%);
            border-radius: 18px;
            padding: 10px 7px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            box-shadow: 0 14px 30px rgba(0, 0, 0, 0.22), inset 0 1px 0 rgba(255,255,255,0.12);
        }
        .sp-dock-btn {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #9CA3AF;
            text-decoration: none;
            transition: all 0.16s ease;
            border: none;
            background: transparent;
            cursor: pointer;
        }
        .sp-dock-btn:hover {
            color: #FFFFFF;
            background: rgba(255, 255, 255, 0.1);
        }
        .sp-dock-btn.active {
            color: #FFFFFF;
            background: rgba(255, 255, 255, 0.18);
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.22);
        }
        .sp-dock-brand {
            color: #FFFFFF;
            margin-bottom: 4px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding-bottom: 10px;
            width: 34px;
            display: flex;
            justify-content: center;
        }
        .sp-dock-label {
            writing-mode: vertical-rl;
            transform: rotate(180deg);
            font-size: 0.65rem;
            letter-spacing: 0.16em;
            font-weight: 600;
            color: #8B909A;
            text-transform: uppercase;
            user-select: none;
            padding: 12px 0;
        }

        /* Frosted Main Window Frame */
        .sp-window {
            flex: 1;
            min-width: 0;
            display: flex;
            background: linear-gradient(145deg, #ECEEF0 0%, #E2E4E7 100%);
            border-radius: 22px;
            border: 1px solid var(--sp-highlight);
            box-shadow: 0 22px 55px rgba(15, 23, 42, 0.10), inset 0 1px 0 rgba(255, 255, 255, 0.9);
            overflow: hidden;
        }

        /* Secondary Left Navigation Panel */
        .sp-sidebar {
            width: 262px;
            flex-shrink: 0;
            background: linear-gradient(180deg, rgba(240,241,243,0.92) 0%, rgba(227,229,232,0.95) 100%);
            border-right: 1px solid var(--sp-border);
            padding: 16px 14px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .sp-traffic-lights {
            display: flex;
            gap: 6px;
            padding: 2px 6px 4px;
        }
        .sp-dot { width: 10px; height: 10px; border-radius: 50%; }
        .sp-dot-r { background: #E76E66; }
        .sp-dot-y { background: #E7B759; }
        .sp-dot-g { background: #65BA7C; }

        .sp-user-box {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 8px 10px;
            border-bottom: 1px solid var(--sp-border);
        }
        .sp-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2B2D31 0%, #151618 100%);
            color: #FFFFFF;
            font-size: 0.8rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 3px 8px rgba(0,0,0,0.16);
        }
        .sp-user-name { font-size: 0.86rem; font-weight: 600; color: var(--sp-text); line-height: 1.2; }
        .sp-user-email { font-size: 0.72rem; color: var(--sp-muted); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 170px; }

        .sp-nav-group-title {
            font-size: 0.72rem;
            font-weight: 600;
            color: #888E99;
            padding: 4px 10px 4px;
            letter-spacing: 0.02em;
        }
        .sp-nav-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 8px 11px;
            border-radius: 11px;
            color: #363940;
            text-decoration: none;
            font-size: 0.84rem;
            font-weight: 500;
            transition: all 0.15s ease;
            border: 1px solid transparent;
        }
        .sp-nav-link-inner { display: flex; align-items: center; gap: 9px; min-width: 0; }
        .sp-nav-link svg { width: 16px; height: 16px; flex-shrink: 0; opacity: 0.75; }
        .sp-nav-link:hover {
            background: rgba(255, 255, 255, 0.48);
            color: var(--sp-text);
        }
        .sp-nav-link.active {
            background: linear-gradient(180deg, #FFFFFF 0%, #F1F2F4 100%);
            color: #111317;
            font-weight: 600;
            border-color: rgba(255, 255, 255, 0.9);
            box-shadow: 0 3px 10px rgba(15, 23, 42, 0.07), inset 0 1px 0 #FFFFFF;
        }
        .sp-nav-link.active svg { opacity: 1; }
        .sp-nav-count {
            font-size: 0.7rem;
            font-weight: 600;
            min-width: 20px;
            height: 20px;
            padding: 0 6px;
            border-radius: 999px;
            background: rgba(17, 24, 39, 0.07);
            color: #525866;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .sp-nav-link.active .sp-nav-count {
            background: #E5E7EB;
            color: #111317;
        }

        /* Sidebar Categories Tree Box */
        .sp-tree-box {
            margin-top: auto;
            padding-top: 12px;
            border-top: 1px solid var(--sp-border);
        }
        .sp-mini-search {
            display: flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.55);
            border: 1px solid rgba(17, 24, 39, 0.08);
            border-radius: 10px;
            padding: 5px 10px;
            margin-bottom: 10px;
        }
        .sp-mini-search input {
            border: none !important;
            background: transparent !important;
            padding: 2px 0 !important;
            font-size: 0.78rem !important;
            box-shadow: none !important;
            width: 100%;
            color: var(--sp-text);
        }
        .sp-tree-card {
            background: rgba(255, 255, 255, 0.35);
            border: 1px solid rgba(255, 255, 255, 0.65);
            border-radius: 12px;
            padding: 8px;
        }
        .sp-tree-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 5px 8px;
            border-radius: 8px;
            font-size: 0.78rem;
            color: #4B505B;
            text-decoration: none;
            transition: background 0.14s;
        }
        .sp-tree-item:hover, .sp-tree-item.active {
            background: rgba(17, 24, 39, 0.07);
            color: #111317;
            font-weight: 600;
        }

        /* Main Panel */
        .sp-main {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            background: linear-gradient(180deg, rgba(242,243,245,0.65) 0%, rgba(232,234,237,0.85) 100%);
        }
        .sp-topbar {
            padding: 18px 28px 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .sp-page-title {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -0.025em;
            color: #14161A;
            margin: 0;
        }
        .sp-page-subtitle {
            font-size: 0.82rem;
            color: var(--sp-muted);
            margin-top: 2px;
        }
        .sp-mobile-toggle {
            display: none;
            background: #FFFFFF;
            border: 1px solid var(--sp-border);
            border-radius: 10px;
            padding: 7px 10px;
            cursor: pointer;
            color: var(--sp-text);
        }

        /* Frosted Cards */
        .sp-card {
            background: linear-gradient(160deg, rgba(255,255,255,0.72) 0%, rgba(240,242,245,0.82) 100%);
            border: 1px solid rgba(255, 255, 255, 0.85);
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05), inset 0 1px 0 rgba(255, 255, 255, 0.9);
            padding: 20px;
        }
        .stat-card { text-align: left; }
        .stat-card .number {
            font-size: 2.35rem;
            font-weight: 500;
            letter-spacing: -0.03em;
            color: #15171C;
            line-height: 1.08;
        }
        .stat-card .label {
            color: var(--sp-muted);
            font-size: 0.82rem;
            font-weight: 500;
            margin-bottom: 10px;
        }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.01em;
        }
        .badge-success   { background: #DCFCE7; color: #166534; }
        .badge-warning   { background: #FEF3C7; color: #92400E; }
        .badge-danger    { background: #FEE2E2; color: #991B1B; }
        .badge-secondary { background: #E5E7EB; color: #374151; }
        .badge-info      { background: #E0E7FF; color: #1E40AF; }
        .badge-dark      { background: #1B1C1F; color: #F9FAFB; }

        /* Tables */
        table { width: 100%; border-collapse: collapse; }
        th {
            background: rgba(17, 24, 39, 0.035);
            text-align: left;
            padding: 10px 12px;
            font-size: 0.74rem;
            font-weight: 600;
            color: #6B707B;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid var(--sp-border);
        }
        td {
            padding: 11px 12px;
            border-top: 1px solid rgba(17, 24, 39, 0.05);
            font-size: 0.875rem;
            color: #262930;
        }
        tr:hover td { background: rgba(255, 255, 255, 0.55); }
        td a { color: #111317; font-weight: 600; text-decoration: none; }
        td a:hover { text-decoration: underline; }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 0.83rem;
            font-weight: 600;
            cursor: pointer;
            border: 1px solid transparent;
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .btn-primary {
            background: var(--sp-obsidian);
            color: #FFFFFF;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.14);
        }
        .btn-primary:hover { background: var(--sp-obsidian-hov); transform: translateY(-1px); }
        .btn-secondary {
            background: rgba(255, 255, 255, 0.78);
            color: #262930;
            border-color: rgba(17, 24, 39, 0.1);
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
        }
        .btn-secondary:hover { background: #FFFFFF; }
        .btn-danger  { background: #DC2626; color: #FFFFFF; }
        .btn-danger:hover { background: #B91C1C; }
        .btn-success { background: #059669; color: #FFFFFF; }
        .btn-success:hover { background: #047857; }
        .btn-sm { padding: 5px 11px; font-size: 0.77rem; border-radius: 8px; }

        /* Forms */
        .form-group { margin-bottom: 16px; }
        label { display: block; font-size: 0.82rem; font-weight: 600; color: #363940; margin-bottom: 5px; }
        input[type=text], input[type=email], input[type=password], input[type=date], input[type=month], input[type=number], select, textarea {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid rgba(17, 24, 39, 0.12);
            background: rgba(255, 255, 255, 0.85);
            border-radius: 10px;
            font-size: 0.85rem;
            color: var(--sp-text);
            transition: all 0.15s;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--sp-obsidian);
            background: #FFFFFF;
            box-shadow: 0 0 0 3px rgba(27, 28, 31, 0.10);
        }
        .error-msg { color: #DC2626; font-size: 0.78rem; margin-top: 4px; }

        /* Alerts */
        .alert { padding: 12px 16px; border-radius: 12px; margin-bottom: 16px; font-size: 0.85rem; font-weight: 500; }
        .alert-success { background: #ECFDF5; color: #065F46; border: 1px solid #A7F3D0; }
        .alert-danger  { background: #FEF2F2; color: #991B1B; border: 1px solid #FECACA; }
        .alert-warning { background: #FFFBEB; color: #92400E; border: 1px solid #FDE68A; }

        /* Layout Helpers */
        .flex { display: flex; } .items-center { align-items: center; }
        .justify-between { justify-content: space-between; }
        .gap-4 { gap: 16px; } .gap-2 { gap: 8px; }
        .grid-4 { display: grid; grid-template-columns: repeat(auto-fit, minmax(175px, 1fr)); gap: 14px; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .mt-4 { margin-top: 16px; } .mb-4 { margin-bottom: 16px; }
        .p-4 { padding: 16px; } .p-6 { padding: 18px 28px 28px; }
        .text-sm { font-size: 0.84rem; } .text-gray { color: var(--sp-muted); }
        .font-bold { font-weight: 700; } .w-full { width: 100%; }

        /* Tabs */
        .sp-tabs {
            display: flex;
            gap: 20px;
            border-bottom: 1px solid var(--sp-border);
            margin-bottom: 14px;
        }
        .sp-tab {
            padding: 8px 2px;
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--sp-muted);
            background: transparent;
            border: none;
            border-bottom: 2px solid transparent;
            cursor: pointer;
            transition: all 0.15s;
        }
        .sp-tab:hover { color: var(--sp-text); }
        .sp-tab.active {
            color: var(--sp-text);
            font-weight: 600;
            border-bottom-color: var(--sp-obsidian);
        }

        /* Mobile Drawer Backdrop & Bottom Bar */
        .sp-mobile-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(17, 24, 39, 0.45);
            backdrop-filter: blur(2px);
            z-index: 55;
        }
        .sp-mobile-backdrop.open { display: block; }
        .sp-sidebar-close {
            display: none;
            background: rgba(255,255,255,0.75);
            border: 1px solid var(--sp-border);
            border-radius: 8px;
            width: 30px;
            height: 30px;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 1rem;
            color: var(--sp-text);
        }
        .sp-mobile-bottom-nav { display: none; }

        @media (max-width: 900px) {
            html, body { overflow-x: hidden; }
            .sp-workspace { padding: 0; gap: 0; }
            .sp-dock-col { display: none; }
            .sp-window { border-radius: 0; border: none; min-height: 100vh; }
            .sp-sidebar {
                display: none;
                position: fixed;
                top: 0; left: 0; bottom: 0;
                width: 280px;
                max-width: 84vw;
                z-index: 60;
                overflow-y: auto;
                box-shadow: 10px 0 30px rgba(0,0,0,0.22);
            }
            .sp-sidebar.open { display: flex; }
            .sp-sidebar-close { display: inline-flex; }
            .sp-mobile-toggle { display: inline-flex; align-items: center; justify-content: center; }
            .sp-topbar { padding: 12px 16px 8px; flex-wrap: wrap; gap: 10px; }
            .sp-page-title { font-size: 1.2rem; }
            .sp-page-subtitle { font-size: 0.74rem; }
            .p-6 { padding: 12px 14px 86px; }
            .sp-card { padding: 15px; border-radius: 14px; overflow-x: auto; }
            .grid-2, .grid-4 { grid-template-columns: 1fr; }
            .stat-card .number { font-size: 1.95rem; }
            .sp-tabs { overflow-x: auto; white-space: nowrap; -webkit-overflow-scrolling: touch; gap: 14px; }
            table { display: block; width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; white-space: nowrap; }

            .sp-mobile-bottom-nav {
                display: flex;
                position: fixed;
                left: 10px; right: 10px; bottom: 10px;
                z-index: 50;
                background: rgba(27, 28, 31, 0.95);
                backdrop-filter: blur(12px);
                border-radius: 18px;
                padding: 6px 8px;
                justify-content: space-around;
                align-items: center;
                box-shadow: 0 12px 28px rgba(0, 0, 0, 0.25), inset 0 1px 0 rgba(255,255,255,0.12);
            }
            .sp-mb-item {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 2px;
                color: #9CA3AF;
                text-decoration: none;
                font-size: 0.65rem;
                font-weight: 500;
                padding: 5px 10px;
                border-radius: 12px;
                border: none;
                background: transparent;
                cursor: pointer;
            }
            .sp-mb-item.active {
                color: #FFFFFF;
                background: rgba(255, 255, 255, 0.14);
            }
        }

        @media print {
            .sp-dock-col, .sp-sidebar, .sp-mobile-backdrop, .sp-mobile-bottom-nav, .sp-topbar, .no-print { display: none !important; }
            body, .sp-workspace, .sp-window, .sp-main { background: #fff !important; padding: 0 !important; margin: 0 !important; box-shadow: none !important; border: none !important; }
            .sp-card { box-shadow: none; border: 1px solid #e5e7eb; background: #fff; }
        }
    </style>
    @stack('styles')
</head>
<body>
@php
    $navCounts = ['items' => 0, 'pending' => 0, 'transactions' => 0, 'categories' => []];
    if (auth()->check()) {
        try {
            $navCounts['items'] = \App\Models\Item::count();
            $navCounts['pending'] = \App\Models\BorrowRequest::where('status', 'pending')->count();
            $navCounts['transactions'] = \App\Models\CustodyTransaction::whereNull('actual_return_date')->where('transaction_type', 'borrowing')->count();
            $navCounts['categories'] = \App\Models\Item::selectRaw('category, COUNT(*) as total')->groupBy('category')->pluck('total', 'category')->toArray();
        } catch (\Throwable $e) {
            // Safe fallback if rendered before migrations
        }
    }
    $initials = auth()->check()
        ? collect(explode(' ', auth()->user()->name))->filter()->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->implode('')
        : 'SP';
@endphp

<div class="sp-workspace">
    {{-- FAR-LEFT OBSIDIAN ICON RAIL --}}
    @auth
    <aside class="sp-dock-col no-print" aria-label="Quick Dock">
        <div class="sp-dock-pill">
            <div class="sp-dock-brand" title="StockPilot">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 2v20M2 12h20M4.93 4.93l14.14 14.14M19.07 4.93L4.93 19.07"/>
                </svg>
            </div>
            <a href="{{ route('dashboard') }}" class="sp-dock-btn {{ request()->routeIs('dashboard') ? 'active' : '' }}" title="Dashboard">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/></svg>
            </a>
            <a href="{{ route('items.index') }}" class="sp-dock-btn {{ request()->routeIs('items.*') ? 'active' : '' }}" title="Item Registry">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><path d="M3.27 6.96L12 12.01l8.73-5.05M12 22.08V12"/></svg>
            </a>
            <a href="{{ route('scan') }}" class="sp-dock-btn {{ request()->routeIs('scan') ? 'active' : '' }}" title="Scan QR">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2"/><rect x="7" y="7" width="4" height="4"/><rect x="13" y="7" width="4" height="4"/><rect x="7" y="13" width="4" height="4"/></svg>
            </a>
            <a href="{{ route('borrow-requests.index') }}" class="sp-dock-btn {{ request()->routeIs('borrow-requests.*') ? 'active' : '' }}" title="Borrow Requests">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="M9 12h6M9 16h4"/></svg>
            </a>
            @if(auth()->user()->canManageItems())
            <a href="{{ route('transactions.index') }}" class="sp-dock-btn {{ request()->routeIs('transactions.*') ? 'active' : '' }}" title="Custody Transactions">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 1l4 4-4 4"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/><path d="M7 23l-4-4 4-4"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/></svg>
            </a>
            @endif
            @if(auth()->user()->isDirector() || auth()->user()->isAdviser())
            <a href="{{ route('reports.utilization') }}" class="sp-dock-btn {{ request()->routeIs('reports.*') ? 'active' : '' }}" title="Reports">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="M18 17V9M13 17V5M8 17v-3"/></svg>
            </a>
            @endif
        </div>

        <div class="sp-dock-label">STOCKPILOT 2026</div>

        <div class="sp-dock-pill">
            @if(auth()->user()->isDirector())
            <a href="{{ route('users.index') }}" class="sp-dock-btn {{ request()->routeIs('users.*') ? 'active' : '' }}" title="User Management">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.604.852.997 1.51 1H21a2 2 0 1 1 0 4h-.09c-.658.003-1.25.396-1.51 1z"/></svg>
            </a>
            @endif
            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button type="submit" class="sp-dock-btn" title="Log Out">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                </button>
            </form>
        </div>
    </aside>
    @endauth

    {{-- MAIN FROSTED APP WINDOW --}}
    <div class="sp-window">
        @auth
        <div class="sp-mobile-backdrop no-print" id="sp-mobile-backdrop" onclick="toggleMobileSidebar(false)"></div>
        <nav class="sp-sidebar no-print" id="sp-sidebar">
            <div style="display:flex;align-items:center;justify-content:space-between;">
                <div class="sp-traffic-lights">
                    <span class="sp-dot sp-dot-r"></span>
                    <span class="sp-dot sp-dot-y"></span>
                    <span class="sp-dot sp-dot-g"></span>
                </div>
                <button type="button" class="sp-sidebar-close" onclick="toggleMobileSidebar(false)" aria-label="Close Menu">✕</button>
            </div>

            <div class="sp-user-box">
                <div class="sp-avatar">{{ $initials }}</div>
                <div style="min-width:0; flex:1;">
                    <div class="sp-user-name">{{ auth()->user()->name }}</div>
                    <div class="sp-user-email">{{ auth()->user()->email }}</div>
                </div>
            </div>

            <div>
                <div class="sp-nav-group-title">Workspace</div>
                <a href="{{ route('dashboard') }}" class="sp-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span class="sp-nav-link-inner">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
                        <span>Dashboard</span>
                    </span>
                </a>
                <a href="{{ route('items.index') }}" class="sp-nav-link {{ request()->routeIs('items.*') ? 'active' : '' }}">
                    <span class="sp-nav-link-inner">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                        <span>Item Registry</span>
                    </span>
                    <span class="sp-nav-count">{{ $navCounts['items'] }}</span>
                </a>
                <a href="{{ route('scan') }}" class="sp-nav-link {{ request()->routeIs('scan') ? 'active' : '' }}">
                    <span class="sp-nav-link-inner">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2"/><circle cx="12" cy="12" r="3"/></svg>
                        <span>Scan QR Code</span>
                    </span>
                </a>
            </div>

            <div>
                <div class="sp-nav-group-title">Operations</div>
                <a href="{{ route('borrow-requests.index') }}" class="sp-nav-link {{ request()->routeIs('borrow-requests.*') ? 'active' : '' }}">
                    <span class="sp-nav-link-inner">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                        <span>Borrow Requests</span>
                    </span>
                    @if($navCounts['pending'] > 0)
                    <span class="sp-nav-count">{{ $navCounts['pending'] }}</span>
                    @endif
                </a>
                @if(auth()->user()->canManageItems())
                <a href="{{ route('transactions.index') }}" class="sp-nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
                    <span class="sp-nav-link-inner">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="17 1 21 5 17 9"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/><polyline points="7 23 3 19 7 15"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/></svg>
                        <span>Transactions</span>
                    </span>
                    @if($navCounts['transactions'] > 0)
                    <span class="sp-nav-count">{{ $navCounts['transactions'] }}</span>
                    @endif
                </a>
                @endif
                @if(auth()->user()->isDirector() || auth()->user()->isAdviser())
                <a href="{{ route('reports.utilization') }}" class="sp-nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    <span class="sp-nav-link-inner">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="M18 17V9M13 17V5M8 17v-3"/></svg>
                        <span>Reports</span>
                    </span>
                </a>
                <a href="{{ route('audit-log.index') }}" class="sp-nav-link {{ request()->routeIs('audit-log.*') ? 'active' : '' }}">
                    <span class="sp-nav-link-inner">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        <span>Audit Log</span>
                    </span>
                </a>
                @endif
                @if(auth()->user()->isDirector())
                <a href="{{ route('users.index') }}" class="sp-nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <span class="sp-nav-link-inner">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        <span>Users</span>
                    </span>
                </a>
                @endif
            </div>

            {{-- Bottom Quick Filter & Categories Tree --}}
            <div class="sp-tree-box">
                <div class="sp-nav-group-title" style="display:flex;justify-content:space-between;align-items:center;">
                    <span>Asset Categories</span>
                    @if(auth()->user()->canManageItems())
                    <a href="{{ route('items.create') }}" title="Register Item" style="color:#363940;text-decoration:none;font-size:1rem;line-height:1;">+</a>
                    @endif
                </div>
                <form method="GET" action="{{ route('items.index') }}" class="sp-mini-search">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#6B707B" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" name="search" placeholder="Search assets…" value="{{ request('search') }}">
                </form>
                <div class="sp-tree-card">
                    <a href="{{ route('items.index') }}" class="sp-tree-item {{ request()->routeIs('items.index') && !request('category') ? 'active' : '' }}">
                        <span>📁 All Inventory</span>
                        <span class="sp-nav-count">{{ $navCounts['items'] }}</span>
                    </a>
                    @foreach(\App\Models\Item::CATEGORIES as $cat)
                    <a href="{{ route('items.index', ['category' => $cat]) }}" class="sp-tree-item {{ request('category') === $cat ? 'active' : '' }}" style="padding-left:16px;">
                        <span>└ {{ $cat }}</span>
                        <span class="sp-nav-count">{{ $navCounts['categories'][$cat] ?? 0 }}</span>
                    </a>
                    @endforeach
                </div>
            </div>
        </nav>
        @endauth

        {{-- MAIN CONTENT PANEL --}}
        <div class="sp-main">
            @auth
            <header class="sp-topbar no-print">
                <div class="flex items-center gap-2">
                    <button type="button" class="sp-mobile-toggle" onclick="toggleMobileSidebar(true)" aria-label="Menu">
                        ☰
                    </button>
                    <div>
                        <h1 class="sp-page-title">@yield('title', 'Dashboard')</h1>
                        <div class="sp-page-subtitle">SME Sarimanok Esport · Property &amp; Asset Management</div>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="badge badge-dark">{{ ucfirst(auth()->user()->role) }}</span>
                    <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm">Logout</button>
                    </form>
                </div>
            </header>
            @endauth

            <main class="p-6">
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
            </main>
        </div>
    </div>
</div>

@auth
<nav class="sp-mobile-bottom-nav no-print" aria-label="Mobile Navigation">
    <a href="{{ route('dashboard') }}" class="sp-mb-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/></svg>
        <span>Home</span>
    </a>
    <a href="{{ route('items.index') }}" class="sp-mb-item {{ request()->routeIs('items.*') ? 'active' : '' }}">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
        <span>Items</span>
    </a>
    <a href="{{ route('scan') }}" class="sp-mb-item {{ request()->routeIs('scan') ? 'active' : '' }}">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2"/><circle cx="12" cy="12" r="3"/></svg>
        <span>Scan QR</span>
    </a>
    <a href="{{ route('borrow-requests.index') }}" class="sp-mb-item {{ request()->routeIs('borrow-requests.*') ? 'active' : '' }}">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        <span>Requests</span>
    </a>
    <button type="button" class="sp-mb-item" onclick="toggleMobileSidebar(true)">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        <span>More</span>
    </button>
</nav>
<script>
function toggleMobileSidebar(open) {
    const sb = document.getElementById('sp-sidebar');
    const bd = document.getElementById('sp-mobile-backdrop');
    if (!sb || !bd) return;
    sb.classList.toggle('open', open);
    bd.classList.toggle('open', open);
}
</script>
@endauth

@stack('scripts')
</body>
</html>
