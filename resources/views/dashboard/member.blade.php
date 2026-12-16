@extends('layouts.app')
@section('title', 'My Dashboard')

@section('content')
<h2 class="font-bold mb-4" style="font-size:1.25rem;">Welcome, {{ auth()->user()->name }}! 👋</h2>

<div class="grid-2 mb-4">
    <div class="sp-card">
        <h3 class="font-bold mb-4">📦 My Active Borrows</h3>
        @forelse($myActive as $t)
        <div style="padding:10px 0;border-bottom:1px solid #f3f4f6;">
            <div class="flex justify-between">
                <span class="font-bold text-sm">{{ $t->item->name }}</span>
                @if($t->isOverdue())
                    <span class="badge badge-danger">Overdue</span>
                @else
                    <span class="badge badge-warning">Borrowed</span>
                @endif
            </div>
            <div class="text-sm text-gray">Return by {{ $t->expected_return_date->format('M d, Y') }}</div>
            <a href="{{ route('items.show', $t->item) }}" class="btn btn-secondary btn-sm mt-4">View Item</a>
        </div>
        @empty
        <p class="text-sm text-gray">No active borrows. ✅</p>
        @endforelse
    </div>

    <div class="sp-card">
        <h3 class="font-bold mb-4">📝 My Pending Requests</h3>
        @forelse($myBorrows->where('status','pending') as $req)
        <div style="padding:10px 0;border-bottom:1px solid #f3f4f6;">
            <div class="flex justify-between">
                <span class="font-bold text-sm">{{ $req->event_name }}</span>
                <span class="badge badge-warning">Pending</span>
            </div>
            <div class="text-sm text-gray">{{ $req->event_date->format('M d, Y') }}</div>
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
        <h3 class="font-bold">📜 My Request History</h3>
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
