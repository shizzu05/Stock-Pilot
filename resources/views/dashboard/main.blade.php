@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="grid-4 mb-4">
    <div class="sp-card stat-card">
        <div class="number">{{ $stats['total'] }}</div>
        <div class="label">Total Items</div>
    </div>
    <div class="sp-card stat-card">
        <div class="number" style="color:#10b981;">{{ $stats['available'] }}</div>
        <div class="label">Available</div>
    </div>
    <div class="sp-card stat-card">
        <div class="number" style="color:#f59e0b;">{{ $stats['borrowed'] }}</div>
        <div class="label">Borrowed</div>
    </div>
    <div class="sp-card stat-card">
        <div class="number" style="color:#6b7280;">{{ $stats['under_maintenance'] }}</div>
        <div class="label">Under Maintenance</div>
    </div>
    <div class="sp-card stat-card">
        <div class="number" style="color:#ef4444;">{{ $stats['overdue'] }}</div>
        <div class="label">Overdue Returns</div>
    </div>
</div>

<div class="grid-2">
    {{-- Pending Borrow Requests --}}
    <div class="sp-card">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-bold">🟡 Pending Borrow Requests</h3>
            <a href="{{ route('borrow-requests.index') }}" class="btn btn-secondary btn-sm">View All</a>
        </div>
        @forelse($pendingRequests as $req)
        <div style="padding:10px 0; border-bottom:1px solid #f3f4f6;">
            <div class="flex justify-between">
                <span class="font-bold text-sm">{{ $req->event_name }}</span>
                <span class="badge badge-warning">Pending</span>
            </div>
            <div class="text-sm text-gray">
                By {{ $req->requester->name }} · {{ $req->event_date->format('M d, Y') }}
            </div>
            <a href="{{ route('borrow-requests.show', $req) }}" class="btn btn-primary btn-sm mt-4">Review →</a>
        </div>
        @empty
        <p class="text-gray text-sm">No pending requests. ✅</p>
        @endforelse
    </div>

    {{-- Recent Transactions --}}
    <div class="sp-card">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-bold">📋 Recent Transactions</h3>
            <a href="{{ route('transactions.index') }}" class="btn btn-secondary btn-sm">View All</a>
        </div>
        <table>
            <thead><tr><th>Item</th><th>Type</th><th>By</th></tr></thead>
            <tbody>
            @forelse($recentTransactions as $t)
            <tr>
                <td><a href="{{ route('items.show', $t->item) }}">{{ $t->item->name }}</a></td>
                <td><span class="badge badge-info">{{ ucfirst($t->transaction_type) }}</span></td>
                <td class="text-sm text-gray">{{ $t->recorder->name }}</td>
            </tr>
            @empty
            <tr><td colspan="3" class="text-gray text-sm">No transactions yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($overdueItems->count())
<div class="sp-card mt-4">
    <h3 class="font-bold mb-4">🔴 Overdue Borrows</h3>
    <table>
        <thead><tr><th>Item</th><th>Borrower</th><th>Expected Return</th><th>Days Overdue</th></tr></thead>
        <tbody>
        @foreach($overdueItems as $t)
        <tr>
            <td><a href="{{ route('items.show', $t->item) }}">{{ $t->item->name }}</a></td>
            <td>{{ $t->toUser->name }}</td>
            <td>{{ $t->expected_return_date->format('M d, Y') }}</td>
            <td><span class="badge badge-danger">{{ now()->diffInDays($t->expected_return_date) }} days</span></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endif
@endsection
