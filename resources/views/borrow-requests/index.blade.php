@extends('layouts.app')
@section('title', 'Borrow Requests')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h2 class="font-bold" style="font-size:1.1rem;">📝 Borrow Requests</h2>
    @if(auth()->user()->isMember())
    <a href="{{ route('borrow-requests.create') }}" class="btn btn-primary">+ New Request</a>
    @endif
</div>

<div class="sp-card">
    <table>
        <thead>
            <tr>
                <th>#</th>
                @if(!auth()->user()->isMember())
                <th>Requestor</th>
                @endif
                <th>Event</th>
                <th>Event Date</th>
                <th>Return By</th>
                <th>Items</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        @forelse($requests as $req)
        <tr>
            <td class="text-sm text-gray">#BR-{{ str_pad($req->id, 4, '0', STR_PAD_LEFT) }}</td>
            @if(!auth()->user()->isMember())
            <td>{{ $req->requester->name }}</td>
            @endif
            <td class="font-bold">{{ $req->event_name }}</td>
            <td class="text-sm">{{ $req->event_date->format('M d, Y') }}</td>
            <td class="text-sm">{{ $req->expected_return_date->format('M d, Y') }}</td>
            <td class="text-sm">{{ $req->items->count() }} item(s)</td>
            <td><span class="badge {{ $req->statusBadgeClass() }}">{{ ucfirst($req->status) }}</span></td>
            <td>
                <a href="{{ route('borrow-requests.show', $req) }}" class="btn {{ $req->status === 'approved' && (auth()->id() === $req->requester_id || auth()->user()->canManageItems()) ? 'btn-primary' : 'btn-secondary' }} btn-sm">
                    {{ $req->status === 'approved' && (auth()->id() === $req->requester_id || auth()->user()->canManageItems()) ? 'Return / View ↗' : 'View ↗' }}
                </a>
            </td>
        </tr>
        @empty
        <tr><td colspan="8" class="text-gray text-sm" style="text-align:center;padding:32px;">No borrow requests.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="mt-4">{{ $requests->links() }}</div>
</div>
@endsection
