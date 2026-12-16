@extends('layouts.app')
@section('title', 'Custody Transactions')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h2 class="font-bold" style="font-size:1.1rem;">📋 Custody Transactions</h2>
    @if(auth()->user()->canManageItems())
    <a href="{{ route('transactions.create') }}" class="btn btn-primary">+ Record Transaction</a>
    @endif
</div>

<div class="sp-card">
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Item</th>
                <th>Type</th>
                <th>Qty</th>
                <th>From</th>
                <th>To</th>
                <th>Condition After</th>
                <th>Recorded By</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        @forelse($transactions as $t)
        <tr>
            <td class="text-sm">{{ $t->transaction_date->format('M d, Y') }}</td>
            <td>
                <a href="{{ route('items.show', $t->item) }}" class="font-bold">{{ $t->item->name }}</a>
                <br><code style="font-size:.7rem;color:#9ca3af;">{{ $t->item->asset_code }}</code>
            </td>
            <td>
                <span class="badge {{ match($t->transaction_type) {
                    'borrowing'  => 'badge-warning',
                    'return'     => 'badge-success',
                    'assignment' => 'badge-info',
                    'transfer'   => 'badge-secondary',
                    default      => 'badge-light'
                } }}">{{ ucfirst($t->transaction_type) }}</span>
            </td>
            <td>{{ $t->quantity }}</td>
            <td class="text-sm">{{ $t->fromUser?->name ?? '—' }}</td>
            <td class="text-sm">{{ $t->toUser?->name ?? '—' }}</td>
            <td class="text-sm">
                @if($t->condition_after)
                <span class="badge {{ in_array($t->condition_after, ['damaged','lost']) ? 'badge-danger' : 'badge-success' }}">
                    {{ ucfirst($t->condition_after) }}
                </span>
                @else —
                @endif
            </td>
            <td class="text-sm">{{ $t->recorder->name }}</td>
            <td>
                @if($t->transaction_type === 'borrowing' && is_null($t->actual_return_date))
                    @if($t->isOverdue())
                        <span class="badge badge-danger">Overdue</span>
                    @else
                        <span class="badge badge-warning">Active</span>
                    @endif
                @elseif($t->actual_return_date)
                    <span class="badge badge-success">Returned</span>
                @else
                    <span class="badge badge-secondary">—</span>
                @endif
            </td>
            <td>
                <a href="{{ route('transactions.show', $t) }}" class="btn btn-secondary btn-sm">View</a>
            </td>
        </tr>
        @empty
        <tr><td colspan="10" class="text-gray text-sm" style="text-align:center;padding:32px;">No transactions recorded.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="mt-4">{{ $transactions->links() }}</div>
</div>
@endsection
