@extends('layouts.app')
@section('title', $item->name)

@section('content')
<div class="flex justify-between items-center mb-4" style="flex-wrap:wrap;gap:12px;">
    <div>
        <a href="{{ route('items.index') }}" class="text-sm text-gray">← Back to Registry</a>
        <h2 class="font-bold" style="font-size:1.2rem;margin-top:4px;">{{ $item->name }}</h2>
        <code style="font-size:.85rem;background:#f3f4f6;padding:2px 8px;border-radius:4px;">{{ $item->asset_code }}</code>
    </div>
    @if(auth()->user()->canManageItems())
    <div class="flex gap-2" style="flex-wrap:wrap;">
        <a href="{{ route('items.edit', $item) }}" class="btn btn-secondary">✏ Edit</a>
        <a href="{{ route('transactions.create') }}?item_id={{ $item->id }}" class="btn btn-primary">📋 Record Transaction</a>
        <a href="{{ route('inspections.create', $item) }}" class="btn btn-secondary">🔍 Record Inspection</a>
    </div>
    @endif
</div>

<div class="grid-2">
    {{-- Item Info --}}
    <div class="sp-card">
        <h3 class="font-bold mb-4">Item Information</h3>
        <table>
            <tr><th style="width:140px;">Asset Code</th><td><code>{{ $item->asset_code }}</code></td></tr>
            <tr><th>Name</th><td>{{ $item->name }}</td></tr>
            <tr><th>Category</th><td>{{ $item->category }}</td></tr>
            <tr><th>Description</th><td>{{ $item->description ?? '—' }}</td></tr>
            <tr><th>Total Qty</th><td>{{ $item->quantity_total }}</td></tr>
            <tr><th>Available Qty</th><td>{{ $item->quantity_available }}</td></tr>
            <tr><th>Status</th><td><span class="badge {{ $item->statusBadgeClass() }}">{{ $item->statusLabel() }}</span></td></tr>
            <tr><th>Location</th><td>{{ $item->recorded_location ?? '—' }}</td></tr>
            <tr><th>Custodian</th><td>{{ $item->custodian?->name ?? '—' }}</td></tr>
            <tr><th>Registered By</th><td>{{ $item->registeredBy->name }}</td></tr>
            <tr><th>Registered On</th><td>{{ $item->created_at->format('M d, Y') }}</td></tr>
        </table>
    </div>

    {{-- QR Code --}}
    <div class="sp-card" style="text-align:center;">
        <h3 class="font-bold mb-4">QR Code</h3>
        @if($item->qrCode)
        <img src="{{ asset('storage/' . $item->qrCode->qr_image_path) }}" alt="QR Code" style="width:200px;height:200px;object-fit:contain;border:1px solid #e5e7eb;border-radius:8px;padding:8px;">
        <div class="flex gap-2 mt-4" style="justify-content:center;">
            <a href="{{ route('items.qr.download', $item) }}" class="btn btn-secondary">⬇ Download PNG</a>
            <a href="{{ route('items.qr', $item) }}" class="btn btn-secondary">🖨 Print</a>
        </div>
        @else
        <p class="text-gray text-sm">QR code not yet generated.</p>
        @if(auth()->user()->canManageItems())
        <a href="{{ route('items.qr', $item) }}" class="btn btn-primary mt-4">Generate QR</a>
        @endif
        @endif
    </div>
</div>

{{-- Transaction History --}}
<div class="sp-card mt-4">
    <div class="flex justify-between items-center mb-4">
        <h3 class="font-bold">📋 Transaction History</h3>
        @if(auth()->user()->canManageItems())
        <a href="{{ route('transactions.create') }}?item_id={{ $item->id }}" class="btn btn-primary btn-sm">+ Record</a>
        @endif
    </div>
    <table>
        <thead><tr><th>Date</th><th>Type</th><th>Qty</th><th>From</th><th>To / By</th><th>Condition After</th><th>Notes</th></tr></thead>
        <tbody>
        @forelse($item->custodyTransactions as $t)
        <tr>
            <td class="text-sm">{{ $t->transaction_date->format('M d, Y') }}</td>
            <td><span class="badge badge-info">{{ ucfirst($t->transaction_type) }}</span></td>
            <td>{{ $t->quantity }}</td>
            <td class="text-sm">{{ $t->fromUser?->name ?? '—' }}</td>
            <td class="text-sm">{{ $t->toUser?->name ?? $t->recorder->name }}</td>
            <td class="text-sm">{{ ucfirst($t->condition_after ?? '—') }}</td>
            <td class="text-sm text-gray">{{ Str::limit($t->notes, 40) }}</td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-gray text-sm" style="text-align:center;padding:24px;">No transactions yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

{{-- Condition Inspections --}}
@if(auth()->user()->canManageItems())
<div class="sp-card mt-4">
    <h3 class="font-bold mb-4">🔍 Condition Inspections</h3>
    <table>
        <thead><tr><th>Date</th><th>Result</th><th>Inspector</th><th>Status Changed?</th><th>Notes</th></tr></thead>
        <tbody>
        @forelse($item->conditionInspections as $ci)
        <tr>
            <td>{{ $ci->inspection_date->format('M d, Y') }}</td>
            <td><span class="badge {{ in_array($ci->condition_result,['damaged','lost','unavailable']) ? 'badge-danger' : 'badge-success' }}">{{ ucfirst(str_replace('_',' ',$ci->condition_result)) }}</span></td>
            <td>{{ $ci->inspector->name }}</td>
            <td>{{ $ci->triggers_status_change ? '✅ Yes' : 'No' }}</td>
            <td class="text-sm text-gray">{{ $ci->notes ?? '—' }}</td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-gray text-sm" style="text-align:center;padding:24px;">No inspections recorded.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endif
@endsection
