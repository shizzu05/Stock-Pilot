@extends('layouts.app')
@section('title', 'Borrow Request Detail')

@section('content')
<div class="mb-4"><a href="{{ route('borrow-requests.index') }}" class="text-sm text-gray">← Back to Requests</a></div>

<div class="grid-2">
    <div class="sp-card">
        <h2 class="font-bold mb-4">Request #BR-{{ str_pad($borrowRequest->id, 4, '0', STR_PAD_LEFT) }}</h2>
        <table>
            <tr><th style="width:130px;">Requestor</th><td>{{ $borrowRequest->requester->name }}</td></tr>
            <tr><th>Submitted</th><td>{{ $borrowRequest->created_at->format('M d, Y H:i') }}</td></tr>
            <tr><th>Event</th><td>{{ $borrowRequest->event_name }}</td></tr>
            <tr><th>Event Date</th><td>{{ $borrowRequest->event_date->format('M d, Y') }}</td></tr>
            <tr><th>Return By</th><td>{{ $borrowRequest->expected_return_date->format('M d, Y') }}</td></tr>
            <tr><th>Status</th><td><span class="badge {{ $borrowRequest->statusBadgeClass() }}">{{ ucfirst($borrowRequest->status) }}</span></td></tr>
            @if($borrowRequest->reviewer)
            <tr><th>Reviewed By</th><td>{{ $borrowRequest->reviewer->name }}</td></tr>
            <tr><th>Reviewed At</th><td>{{ $borrowRequest->reviewed_at?->format('M d, Y H:i') }}</td></tr>
            @endif
            @if($borrowRequest->review_notes)
            <tr><th>Notes</th><td>{{ $borrowRequest->review_notes }}</td></tr>
            @endif
        </table>

        <h3 class="font-bold mt-4 mb-4">Items Requested</h3>
        <table>
            <thead><tr><th>Item</th><th>Qty Requested</th><th>Qty Approved</th></tr></thead>
            <tbody>
            @foreach($borrowRequest->items as $line)
            <tr>
                <td><a href="{{ route('items.show', $line->item) }}">{{ $line->item->name }}</a>
                    <br><code style="font-size:.75rem;color:#6b7280;">{{ $line->item->asset_code }}</code>
                </td>
                <td>{{ $line->quantity_requested }}</td>
                <td>{{ $line->quantity_approved ?? '—' }}</td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    {{-- Director Actions --}}
    @if(auth()->user()->isDirector() && $borrowRequest->status === 'pending')
    <div class="sp-card">
        <h3 class="font-bold mb-4">📋 Review Request</h3>

        <form method="POST" action="{{ route('borrow-requests.approve', $borrowRequest) }}" class="mb-4">
            @csrf @method('PATCH')
            <div class="form-group">
                <label>Director Notes (optional)</label>
                <textarea name="review_notes" rows="3" placeholder="Optional notes for approval…"></textarea>
            </div>
            <button type="submit" class="btn btn-success w-full" style="justify-content:center;">
                ✅ Approve Request
            </button>
        </form>

        <form method="POST" action="{{ route('borrow-requests.decline', $borrowRequest) }}">
            @csrf @method('PATCH')
            <div class="form-group">
                <label>Reason for Declining</label>
                <textarea name="review_notes" rows="3" placeholder="Explain why the request is declined…"></textarea>
            </div>
            <button type="submit" class="btn btn-danger w-full" style="justify-content:center;">
                ❌ Decline Request
            </button>
        </form>
    </div>
    @endif

    {{-- Borrower / Staff Return Action --}}
    @if($borrowRequest->status === 'approved' && (auth()->id() === $borrowRequest->requester_id || auth()->user()->canManageItems()))
    <div class="sp-card">
        <h3 class="font-bold mb-4">📦 Return Borrowed Items</h3>
        <p class="text-sm text-gray mb-4">
            Confirm that all items from this approved request are being returned and select their current condition.
        </p>

        <form method="POST" action="{{ route('borrow-requests.return', $borrowRequest) }}">
            @csrf @method('PATCH')
            <div class="form-group">
                <label>Condition on Return *</label>
                <select name="condition_after" required onchange="toggleReturnWarning(this.value)">
                    <option value="good">Good</option>
                    <option value="fair">Fair</option>
                    <option value="damaged">Damaged</option>
                    <option value="lost">Lost</option>
                </select>
            </div>
            <div id="return-damage-alert" class="alert alert-danger" style="display:none;font-size:.82rem;">
                ⚠️ Marking items as <strong>Damaged</strong> or <strong>Lost</strong> will automatically update item status to <strong>Under Maintenance</strong> or <strong>Lost</strong>.
            </div>
            <div class="form-group">
                <label>Return Notes (optional)</label>
                <textarea name="notes" rows="3" placeholder="Note any missing accessories, scratches, or handoff details…"></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-full" style="justify-content:center;">
                ✅ Return Borrowed Items
            </button>
        </form>
    </div>
    @endif
</div>

@push('scripts')
<script>
function toggleReturnWarning(val) {
    const el = document.getElementById('return-damage-alert');
    if (el) el.style.display = ['damaged', 'lost'].includes(val) ? 'block' : 'none';
}
</script>
@endpush
@endsection
