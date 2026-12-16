@extends('layouts.app')
@section('title', 'My Dashboard')

@section('content')
<div class="grid-4 mb-4">
    <div class="sp-card stat-card">
        <div class="label">Available Assets</div>
        <div class="flex items-center gap-2" style="margin-bottom:14px;">
            <span class="number">{{ $stats['available'] }}</span>
            <span class="badge badge-success">Ready to Borrow</span>
        </div>
        <a href="{{ route('items.index', ['status' => 'available']) }}" class="btn btn-secondary btn-sm">Browse Catalog →</a>
    </div>

    <div class="sp-card stat-card">
        <div class="label">My Active Borrows</div>
        <div class="flex items-center gap-2" style="margin-bottom:14px;">
            <span class="number">{{ $myActive->count() }}</span>
            <span class="badge badge-warning">In Possession</span>
        </div>
        <a href="{{ route('scan') }}" class="btn btn-secondary btn-sm">Scan QR Tag →</a>
    </div>

    <div class="sp-card stat-card">
        <div class="label">Pending Requests</div>
        <div class="flex items-center gap-2" style="margin-bottom:14px;">
            <span class="number">{{ $myBorrows->where('status', 'pending')->count() }}</span>
            <span class="badge badge-info">Awaiting Review</span>
        </div>
        <a href="{{ route('borrow-requests.create') }}" class="btn btn-primary btn-sm">+ New Request</a>
    </div>
</div>

<div class="grid-2 mb-4">
    <div class="sp-card">
        <h3 class="font-bold mb-4" style="font-size:0.98rem;">My Active Borrows</h3>
        @forelse($myActive as $t)
        <div style="padding:10px 0;border-bottom:1px solid rgba(17,24,39,0.06);">
            <div class="flex justify-between items-center">
                <span class="font-bold text-sm">{{ $t->item->name }}</span>
                @if($t->isOverdue())
                    <span class="badge badge-danger">Overdue</span>
                @else
                    <span class="badge badge-warning">Borrowed</span>
                @endif
            </div>
            <div class="text-sm text-gray" style="margin-top:2px;">Return by {{ $t->expected_return_date?->format('M d, Y') ?? '—' }}</div>
            <div class="flex gap-2" style="margin-top:8px;flex-wrap:wrap;">
                <a href="{{ route('items.show', $t->item) }}" class="btn btn-secondary btn-sm">View Item →</a>
                @if($t->borrow_request_id)
                    <a href="{{ route('borrow-requests.show', $t->borrow_request_id) }}" class="btn btn-primary btn-sm">Return Items →</a>
                @endif
            </div>
        </div>
        @empty
        <p class="text-sm text-gray">No active borrows.</p>
        @endforelse
    </div>

    <div class="sp-card">
        <h3 class="font-bold mb-4" style="font-size:0.98rem;">My Pending Requests</h3>
        @forelse($myBorrows->where('status','pending') as $req)
        <div style="padding:10px 0;border-bottom:1px solid rgba(17,24,39,0.06);">
            <div class="flex justify-between items-center">
                <span class="font-bold text-sm">{{ $req->event_name }}</span>
                <span class="badge badge-warning">Pending</span>
            </div>
            <div class="text-sm text-gray" style="margin-top:2px;">{{ $req->event_date->format('M d, Y') }}</div>
        </div>
        @empty
        <p class="text-sm text-gray">No pending requests.</p>
        @endforelse
        <div class="mt-4">
            <a href="{{ route('borrow-requests.create') }}" class="btn btn-primary w-full" style="justify-content:center;">
                + New Borrow Request
            </a>
        </div>
    </div>
</div>

<div class="sp-card">
    <div class="flex justify-between items-center mb-4">
        <h3 class="font-bold" style="font-size:0.98rem;">My Request History</h3>
        <a href="{{ route('borrow-requests.index') }}" class="btn btn-secondary btn-sm">View All</a>
    </div>
    <table>
        <thead><tr><th>Event</th><th>Date</th><th>Items</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse($myBorrows as $req)
        <tr>
            <td class="font-bold">{{ $req->event_name }}</td>
            <td class="text-sm">{{ $req->event_date->format('M d, Y') }}</td>
            <td class="text-sm">{{ $req->items->count() }} item(s)</td>
            <td><span class="badge {{ $req->statusBadgeClass() }}">{{ ucfirst($req->status) }}</span></td>
            <td><a href="{{ route('borrow-requests.show', $req) }}" class="btn btn-secondary btn-sm">View</a></td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-gray text-sm">No requests yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
