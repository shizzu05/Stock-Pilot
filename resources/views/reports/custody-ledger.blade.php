@extends('layouts.app')
@section('title', 'Current Custody Ledger')

@section('content')
<h2 class="font-bold mb-4" style="font-size:1.1rem;">📋 Current Custody Ledger</h2>

<div class="sp-card mb-4 no-print">
    <div class="flex gap-2" style="flex-wrap:wrap;">
        <a href="{{ route('reports.utilization') }}" class="btn btn-secondary">📊 Utilization</a>
        <a href="{{ route('reports.lost-damaged') }}" class="btn btn-secondary">💔 Lost/Damaged</a>
        <a href="{{ route('reports.custody-ledger') }}" class="btn btn-primary">📋 Custody Ledger</a>
    </div>
</div>

<div class="sp-card">
    <div class="flex justify-between items-center mb-4">
        <h3 class="font-bold">Items Currently Borrowed (Not Yet Returned)</h3>
        <div class="flex gap-2 no-print">
            <button type="button" onclick="window.print()" class="btn btn-secondary btn-sm">🖨 Print / PDF</button>
            <a href="{{ route('reports.custody-ledger.export') }}" class="btn btn-secondary btn-sm">⬇ Export CSV</a>
        </div>
    </div>

    @if($active->isEmpty())
    <div style="text-align:center;padding:40px;" class="text-gray">
        ✅ No items are currently outstanding.
    </div>
    @else
    <table>
        <thead>
            <tr>
                <th>Asset Code</th>
                <th>Item Name</th>
                <th>Category</th>
                <th>Borrower</th>
                <th>Borrowed On</th>
                <th>Expected Return</th>
                <th>Days Overdue</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        @foreach($active as $t)
        @php $overdueDays = $t->expected_return_date ? max(0, now()->startOfDay()->diffInDays($t->expected_return_date->startOfDay(), false) * -1) : 0; @endphp
        <tr>
            <td><code style="font-size:.8rem;">{{ $t->item->asset_code }}</code></td>
            <td><a href="{{ route('items.show', $t->item) }}">{{ $t->item->name }}</a></td>
            <td class="text-sm text-gray">{{ $t->item->category }}</td>
            <td>{{ $t->toUser?->name ?? '—' }}</td>
            <td class="text-sm">{{ $t->transaction_date->format('M d, Y') }}</td>
            <td class="text-sm">{{ $t->expected_return_date?->format('M d, Y') ?? '—' }}</td>
            <td>
                @if($overdueDays > 0)
                    <span class="badge badge-danger">{{ $overdueDays }} days</span>
                @else
                    <span class="badge badge-success">On time</span>
                @endif
            </td>
            <td>
                <a href="{{ route('transactions.show', $t) }}" class="btn btn-secondary btn-sm">View</a>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
    @endif
</div>
@endsection
