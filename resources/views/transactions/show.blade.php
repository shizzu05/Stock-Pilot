@extends('layouts.app')
@section('title', 'Transaction Detail')

@section('content')
<div class="mb-4"><a href="{{ route('transactions.index') }}" class="text-sm text-gray">← Back to Transactions</a></div>

<div class="grid-2">
    <div class="sp-card">
        <h2 class="font-bold mb-4">Transaction #{{ $transaction->id }}</h2>
        <table>
            <tr><th style="width:150px;">Type</th>
                <td><span class="badge {{ match($transaction->transaction_type) {
                    'borrowing'=>'badge-warning','return'=>'badge-success',
                    'assignment'=>'badge-info','transfer'=>'badge-secondary', default=>'badge-light'
                } }}">{{ ucfirst($transaction->transaction_type) }}</span></td>
            </tr>
            <tr><th>Item</th>
                <td><a href="{{ route('items.show', $transaction->item) }}" class="font-bold">{{ $transaction->item->name }}</a>
                    <br><code style="font-size:.75rem;color:#6b7280;">{{ $transaction->item->asset_code }}</code></td>
            </tr>
            <tr><th>Quantity</th><td>{{ $transaction->quantity }}</td></tr>
            <tr><th>Date</th><td>{{ $transaction->transaction_date->format('M d, Y') }}</td></tr>
            <tr><th>From</th><td>{{ $transaction->fromUser?->name ?? '—' }}</td></tr>
            <tr><th>To</th><td>{{ $transaction->toUser?->name ?? '—' }}</td></tr>
            <tr><th>Recorded By</th><td>{{ $transaction->recorder->name }}</td></tr>
            <tr><th>Condition Before</th><td>{{ ucfirst($transaction->condition_before ?? '—') }}</td></tr>
            <tr><th>Condition After</th>
                <td>
                    @if($transaction->condition_after)
                    <span class="badge {{ in_array($transaction->condition_after, ['damaged','lost']) ? 'badge-danger' : 'badge-success' }}">
                        {{ ucfirst($transaction->condition_after) }}
                    </span>
                    @else —
                    @endif
                </td>
            </tr>
            @if($transaction->transaction_type === 'borrowing')
            <tr><th>Expected Return</th><td>{{ $transaction->expected_return_date?->format('M d, Y') ?? '—' }}</td></tr>
            <tr><th>Actual Return</th>
                <td>
                    @if($transaction->actual_return_date)
                        {{ $transaction->actual_return_date->format('M d, Y') }}
                    @elseif($transaction->isOverdue())
                        <span class="badge badge-danger">⚠ Overdue</span>
                    @else
                        <span class="badge badge-warning">Still Borrowed</span>
                    @endif
                </td>
            </tr>
            @endif
            @if($transaction->borrowRequest)
            <tr><th>Borrow Request</th>
                <td><a href="{{ route('borrow-requests.show', $transaction->borrowRequest) }}">
                    #BR-{{ str_pad($transaction->borrow_request_id, 4, '0', STR_PAD_LEFT) }}
                    — {{ $transaction->borrowRequest->event_name }}
                </a></td>
            </tr>
            @endif
            @if($transaction->notes)
            <tr><th>Notes</th><td>{{ $transaction->notes }}</td></tr>
            @endif
        </table>
    </div>

    {{-- Return recording for active borrowings --}}
    @if($transaction->transaction_type === 'borrowing' && is_null($transaction->actual_return_date) && auth()->user()->canManageItems())
    <div class="sp-card">
        <h3 class="font-bold mb-4">📦 Record Return</h3>
        <form method="POST" action="{{ route('transactions.store') }}">
            @csrf
            <input type="hidden" name="item_id" value="{{ $transaction->item_id }}">
            <input type="hidden" name="transaction_type" value="return">
            <input type="hidden" name="quantity" value="{{ $transaction->quantity }}">
            <input type="hidden" name="from_user_id" value="{{ $transaction->to_user_id }}">
            <input type="hidden" name="borrow_request_id" value="{{ $transaction->borrow_request_id }}">
            <input type="hidden" name="parent_transaction_id" value="{{ $transaction->id }}">

            <div class="form-group">
                <label>Return Date *</label>
                <input type="date" name="transaction_date" value="{{ today()->format('Y-m-d') }}" required>
            </div>
            <div class="form-group">
                <label>Condition on Return *</label>
                <select name="condition_after" required id="return-condition" onchange="checkDamage(this.value)">
                    <option value="good">Good</option>
                    <option value="fair">Fair</option>
                    <option value="damaged">Damaged</option>
                    <option value="lost">Lost</option>
                </select>
            </div>
            <div id="damage-alert" class="alert alert-danger" style="display:none;font-size:.85rem;">
                ⚠️ Item will be marked as <strong>Under Maintenance</strong> (damaged) or <strong>Lost</strong> (lost) automatically.
            </div>
            <div class="form-group">
                <label>Return Notes</label>
                <textarea name="notes" rows="3" placeholder="Any notes about the item's return condition…"></textarea>
            </div>
            <button type="submit" class="btn btn-success w-full" style="justify-content:center;">
                ✅ Confirm Return
            </button>
        </form>
    </div>
    @endif
</div>

@push('scripts')
<script>
function checkDamage(val) {
    document.getElementById('damage-alert').style.display =
        ['damaged','lost'].includes(val) ? 'block' : 'none';
}
</script>
@endpush
@endsection
