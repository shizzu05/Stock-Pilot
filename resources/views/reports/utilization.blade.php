@extends('layouts.app')
@section('title', 'Monthly Asset Utilization Report')

@section('content')
<h2 class="font-bold mb-4" style="font-size:1.1rem;">📊 Monthly Asset Utilization Report</h2>

{{-- Report Nav --}}
<div class="sp-card mb-4 no-print">
    <div class="flex gap-2" style="flex-wrap:wrap;">
        <a href="{{ route('reports.utilization') }}" class="btn {{ request()->routeIs('reports.utilization') ? 'btn-primary' : 'btn-secondary' }}">📊 Utilization</a>
        <a href="{{ route('reports.lost-damaged') }}" class="btn {{ request()->routeIs('reports.lost-damaged') ? 'btn-primary' : 'btn-secondary' }}">💔 Lost/Damaged</a>
        <a href="{{ route('reports.custody-ledger') }}" class="btn {{ request()->routeIs('reports.custody-ledger') ? 'btn-primary' : 'btn-secondary' }}">📋 Custody Ledger</a>
    </div>
</div>

<div class="sp-card">
    <div class="flex justify-between items-center mb-4 no-print" style="flex-wrap:wrap;gap:12px;">
        <form method="GET" class="flex gap-2 items-center">
            <label style="margin:0;font-weight:500;">Month:</label>
            <input type="month" name="month" value="{{ $month }}" style="width:160px;">
            <button type="submit" class="btn btn-primary btn-sm">Apply</button>
        </form>
        <div class="flex gap-2">
            <button type="button" onclick="window.print()" class="btn btn-secondary btn-sm">🖨 Print / PDF</button>
            <a href="{{ route('reports.utilization.export') }}?month={{ $month }}" class="btn btn-secondary btn-sm">⬇ Export CSV</a>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Asset Code</th>
                <th>Item Name</th>
                <th>Category</th>
                <th style="text-align:center;">Times Borrowed</th>
                <th>Current Status</th>
            </tr>
        </thead>
        <tbody>
        @forelse($items as $item)
        <tr>
            <td><code style="font-size:.8rem;">{{ $item->asset_code }}</code></td>
            <td><a href="{{ route('items.show', $item) }}">{{ $item->name }}</a></td>
            <td class="text-sm text-gray">{{ $item->category }}</td>
            <td style="text-align:center;">
                <span class="badge {{ $item->borrow_count > 0 ? 'badge-info' : 'badge-secondary' }}">
                    {{ $item->borrow_count }}
                </span>
            </td>
            <td><span class="badge {{ $item->statusBadgeClass() }}">{{ $item->statusLabel() }}</span></td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-gray text-sm" style="text-align:center;padding:32px;">No items found.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
