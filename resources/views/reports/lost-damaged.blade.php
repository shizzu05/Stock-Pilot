@extends('layouts.app')
@section('title', 'Lost / Damaged Goods Report')

@section('content')
<h2 class="font-bold mb-4" style="font-size:1.1rem;">💔 Lost / Damaged Goods Report</h2>

<div class="sp-card mb-4 no-print">
    <div class="flex gap-2" style="flex-wrap:wrap;">
        <a href="{{ route('reports.utilization') }}" class="btn btn-secondary">📊 Utilization</a>
        <a href="{{ route('reports.lost-damaged') }}" class="btn btn-primary">💔 Lost/Damaged</a>
        <a href="{{ route('reports.custody-ledger') }}" class="btn btn-secondary">📋 Custody Ledger</a>
    </div>
</div>

<div class="sp-card mb-4">
    <div class="flex justify-between items-center mb-4">
        <h3 class="font-bold">Items with Problematic Status</h3>
        <div class="flex gap-2 no-print">
            <button type="button" onclick="window.print()" class="btn btn-secondary btn-sm">🖨 Print / PDF</button>
            <a href="{{ route('reports.lost-damaged.export') }}" class="btn btn-secondary btn-sm">⬇ Export CSV</a>
        </div>
    </div>
    <table>
        <thead><tr><th>Asset Code</th><th>Name</th><th>Category</th><th>Status</th><th>Custodian</th></tr></thead>
        <tbody>
        @forelse($items as $item)
        <tr>
            <td><code style="font-size:.8rem;">{{ $item->asset_code }}</code></td>
            <td><a href="{{ route('items.show', $item) }}">{{ $item->name }}</a></td>
            <td class="text-sm text-gray">{{ $item->category }}</td>
            <td><span class="badge {{ $item->statusBadgeClass() }}">{{ $item->statusLabel() }}</span></td>
            <td class="text-sm">{{ $item->custodian?->name ?? '—' }}</td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-gray text-sm" style="text-align:center;padding:24px;">No items with problematic status. ✅</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="sp-card">
    <h3 class="font-bold mb-4">Inspection Records — Damaged / Lost</h3>
    <table>
        <thead><tr><th>Date</th><th>Item</th><th>Result</th><th>Inspector</th><th>Notes</th></tr></thead>
        <tbody>
        @forelse($damageRecords as $r)
        <tr>
            <td class="text-sm">{{ $r->inspection_date->format('M d, Y') }}</td>
            <td><a href="{{ route('items.show', $r->item) }}">{{ $r->item->name }}</a></td>
            <td><span class="badge badge-danger">{{ ucfirst($r->condition_result) }}</span></td>
            <td class="text-sm">{{ $r->inspector->name }}</td>
            <td class="text-sm text-gray">{{ Str::limit($r->notes, 60) }}</td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-gray text-sm" style="text-align:center;padding:24px;">No damage records found. ✅</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
