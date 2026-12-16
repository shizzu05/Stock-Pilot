@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
{{-- Hero Metric Cards (Monochrome Frosted Style) --}}
<div class="grid-4 mb-4">
    <div class="sp-card stat-card" style="grid-column: span 1;">
        <div class="label">Total Registered Assets</div>
        <div class="flex items-center gap-2" style="margin-bottom:14px;">
            <span class="number">{{ $stats['total'] }}</span>
            <span class="badge badge-success">{{ $stats['available'] }} available</span>
        </div>
        @if(auth()->user()->isDirector() || auth()->user()->isAdviser())
            <a href="{{ route('reports.utilization') }}" class="btn btn-secondary btn-sm">See Report →</a>
        @else
            <a href="{{ route('items.index') }}" class="btn btn-secondary btn-sm">View Registry →</a>
        @endif
    </div>

    <div class="sp-card stat-card">
        <div class="label">Currently Borrowed</div>
        <div class="flex items-center gap-2" style="margin-bottom:14px;">
            <span class="number">{{ $stats['borrowed'] }}</span>
            <span class="badge badge-warning">In Custody</span>
        </div>
        <a href="{{ route('transactions.index') }}" class="btn btn-secondary btn-sm">Transactions →</a>
    </div>

    <div class="sp-card stat-card">
        <div class="label">Under Maintenance</div>
        <div class="flex items-center gap-2" style="margin-bottom:14px;">
            <span class="number">{{ $stats['under_maintenance'] }}</span>
            <span class="badge badge-secondary">Needs Check</span>
        </div>
        <a href="{{ route('items.index', ['status' => 'under_maintenance']) }}" class="btn btn-secondary btn-sm">Inspect Items →</a>
    </div>

    <div class="sp-card stat-card">
        <div class="label">Overdue Returns</div>
        <div class="flex items-center gap-2" style="margin-bottom:14px;">
            <span class="number" style="{{ $stats['overdue'] > 0 ? 'color:#B91C1C;' : '' }}">{{ $stats['overdue'] }}</span>
            @if($stats['overdue'] > 0)
                <span class="badge badge-danger">Action Needed</span>
            @else
                <span class="badge badge-success">On Schedule</span>
            @endif
        </div>
        @if(auth()->user()->isDirector() || auth()->user()->isAdviser())
            <a href="{{ route('reports.custody-ledger') }}" class="btn btn-secondary btn-sm">Custody Ledger →</a>
        @else
            <a href="{{ route('borrow-requests.index') }}" class="btn btn-secondary btn-sm">Borrow Requests →</a>
        @endif
    </div>
</div>

{{-- Main Tabbed Activity Workspace --}}
<div class="sp-card">
    <div class="flex justify-between items-center mb-4" style="flex-wrap:wrap;gap:12px;">
        <div>
            <h2 class="font-bold" style="font-size:1.15rem;margin:0;">Operations &amp; Custody</h2>
            <p class="text-sm text-gray" style="margin:2px 0 0;">Review pending approvals, recent custody logs, and overdue equipment.</p>
        </div>
        <div class="flex gap-2">
            @if(auth()->user()->canManageItems())
                <a href="{{ route('items.create') }}" class="btn btn-primary btn-sm">+ Register Item</a>
                <a href="{{ route('transactions.create') }}" class="btn btn-secondary btn-sm">+ Record Transaction</a>
            @endif
        </div>
    </div>

    <div class="sp-tabs" role="tablist">
        <button type="button" class="sp-tab active" onclick="switchDashTab('all', this)">Overview</button>
        <button type="button" class="sp-tab" onclick="switchDashTab('pending', this)">Pending Requests ({{ $pendingRequests->count() }})</button>
        <button type="button" class="sp-tab" onclick="switchDashTab('transactions', this)">Recent Transactions</button>
        @if($overdueItems->count())
        <button type="button" class="sp-tab" onclick="switchDashTab('overdue', this)">Overdue ({{ $overdueItems->count() }})</button>
        @endif
    </div>

    <div style="margin-bottom:14px;max-width:340px;">
        <input type="text" id="dash-filter" placeholder="Search visible records…" oninput="filterDashRows(this.value)">
    </div>

    <div class="grid-2" id="dash-panels">
        {{-- Pending Borrow Requests --}}
        <div class="sp-card" data-panel="pending" style="background:rgba(255,255,255,0.45);box-shadow:none;">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold" style="font-size:0.95rem;">Pending Borrow Requests</h3>
                <a href="{{ route('borrow-requests.index') }}" class="btn btn-secondary btn-sm">View All</a>
            </div>
            @forelse($pendingRequests as $req)
            <div class="dash-row" style="padding:10px 0; border-bottom:1px solid rgba(17,24,39,0.06);">
                <div class="flex justify-between items-center">
                    <span class="font-bold text-sm">{{ $req->event_name }}</span>
                    <span class="badge badge-warning">Pending</span>
                </div>
                <div class="text-sm text-gray" style="margin-top:2px;">
                    By {{ $req->requester->name }} · {{ $req->event_date->format('M d, Y') }}
                </div>
                <a href="{{ route('borrow-requests.show', $req) }}" class="btn btn-primary btn-sm" style="margin-top:8px;">Review →</a>
            </div>
            @empty
            <p class="text-gray text-sm">No pending requests.</p>
            @endforelse
        </div>

        {{-- Recent Transactions --}}
        <div class="sp-card" data-panel="transactions" style="background:rgba(255,255,255,0.45);box-shadow:none;">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold" style="font-size:0.95rem;">Recent Transactions</h3>
                <a href="{{ route('transactions.index') }}" class="btn btn-secondary btn-sm">View All</a>
            </div>
            <table>
                <thead><tr><th>Item</th><th>Type</th><th>By</th></tr></thead>
                <tbody>
                @forelse($recentTransactions as $t)
                <tr class="dash-row">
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
    <div class="sp-card mt-4" data-panel="overdue" style="background:rgba(255,255,255,0.45);box-shadow:none;">
        <h3 class="font-bold mb-4" style="font-size:0.95rem;color:#991B1B;">Overdue Borrows</h3>
        <table>
            <thead><tr><th>Item</th><th>Borrower</th><th>Expected Return</th><th>Days Overdue</th></tr></thead>
            <tbody>
            @foreach($overdueItems as $t)
            <tr class="dash-row">
                <td><a href="{{ route('items.show', $t->item) }}">{{ $t->item->name }}</a></td>
                <td>{{ $t->toUser?->name ?? '—' }}</td>
                <td>{{ $t->expected_return_date?->format('M d, Y') ?? '—' }}</td>
                <td><span class="badge badge-danger">{{ $t->expected_return_date ? now()->startOfDay()->diffInDays($t->expected_return_date->startOfDay(), false) * -1 : 0 }} days</span></td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

@push('scripts')
<script>
function switchDashTab(tab, btn) {
    document.querySelectorAll('.sp-tab').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    const panels = document.querySelectorAll('[data-panel]');
    const grid = document.getElementById('dash-panels');
    if (tab === 'all') {
        grid.style.gridTemplateColumns = '';
        panels.forEach(p => p.style.display = '');
    } else {
        grid.style.gridTemplateColumns = '1fr';
        panels.forEach(p => {
            p.style.display = (p.dataset.panel === tab) ? '' : 'none';
        });
    }
}

function filterDashRows(q) {
    const term = q.toLowerCase().trim();
    document.querySelectorAll('.dash-row').forEach(row => {
        row.style.display = (!term || row.textContent.toLowerCase().includes(term)) ? '' : 'none';
    });
}
</script>
@endpush
@endsection
