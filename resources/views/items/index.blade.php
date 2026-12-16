@extends('layouts.app')
@section('title', 'Item Registry')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h2 class="font-bold" style="font-size:1.1rem;">📦 Item Registry</h2>
    @if(auth()->user()->canManageItems())
    <a href="{{ route('items.create') }}" class="btn btn-primary">+ Register Item</a>
    @endif
</div>

{{-- Filters --}}
<div class="sp-card mb-4">
    <form method="GET" action="{{ route('items.index') }}" class="flex gap-4 items-center" style="flex-wrap:wrap;">
        <div style="flex:2;min-width:180px;">
            <input type="text" name="search" placeholder="Search by name or asset code…"
                   value="{{ request('search') }}">
        </div>
        <div style="flex:1;min-width:140px;">
            <select name="category">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
        </div>
        <div style="flex:1;min-width:140px;">
            <select name="status">
                <option value="">All Statuses</option>
                @foreach($statuses as $s)
                <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">🔍 Filter</button>
        <a href="{{ route('items.index') }}" class="btn btn-secondary">Clear</a>
    </form>
</div>

{{-- Desktop Table --}}
<div class="sp-card" style="display:none;" id="desktop-table">
    <table>
        <thead>
            <tr>
                <th>Asset Code</th>
                <th>Name</th>
                <th>Category</th>
                <th style="text-align:center;">Total</th>
                <th style="text-align:center;">Available</th>
                <th>Status</th>
                <th>Custodian</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        @forelse($items as $item)
        <tr>
            <td><code style="font-size:.8rem;background:#f3f4f6;padding:2px 6px;border-radius:4px;">{{ $item->asset_code }}</code></td>
            <td class="font-bold">{{ $item->name }}</td>
            <td class="text-sm text-gray">{{ $item->category }}</td>
            <td style="text-align:center;">{{ $item->quantity_total }}</td>
            <td style="text-align:center;">{{ $item->quantity_available }}</td>
            <td><span class="badge {{ $item->statusBadgeClass() }}">{{ $item->statusLabel() }}</span></td>
            <td class="text-sm">{{ $item->custodian?->name ?? '—' }}</td>
            <td>
                <a href="{{ route('items.show', $item) }}" class="btn btn-secondary btn-sm">View</a>
                <a href="{{ route('items.qr', $item) }}" class="btn btn-secondary btn-sm">QR</a>
            </td>
        </tr>
        @empty
        <tr><td colspan="8" class="text-gray text-sm" style="text-align:center;padding:32px;">No items found.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="mt-4">{{ $items->links() }}</div>
</div>

{{-- Mobile Cards --}}
<div id="mobile-cards">
    @forelse($items as $item)
    <div class="sp-card mb-4">
        <div class="flex justify-between items-center">
            <code style="font-size:.8rem;background:#f3f4f6;padding:2px 6px;border-radius:4px;">{{ $item->asset_code }}</code>
            <span class="badge {{ $item->statusBadgeClass() }}">{{ $item->statusLabel() }}</span>
        </div>
        <div class="font-bold mt-4" style="font-size:1rem;">{{ $item->name }}</div>
        <div class="text-sm text-gray">{{ $item->category }} · Qty: {{ $item->quantity_available }}/{{ $item->quantity_total }}</div>
        <div class="flex gap-2 mt-4">
            <a href="{{ route('items.show', $item) }}" class="btn btn-primary btn-sm">View</a>
            <a href="{{ route('items.qr', $item) }}" class="btn btn-secondary btn-sm">QR</a>
        </div>
    </div>
    @empty
    <div class="sp-card text-gray text-sm" style="text-align:center;padding:32px;">No items found.</div>
    @endforelse
    <div class="mt-4">{{ $items->links() }}</div>
</div>

@push('scripts')
<script>
    // Show table on wider screens, cards on mobile
    function applyLayout(){
        const isWide = window.innerWidth >= 768;
        document.getElementById('desktop-table').style.display = isWide ? 'block' : 'none';
        document.getElementById('mobile-cards').style.display  = isWide ? 'none'  : 'block';
    }
    applyLayout();
    window.addEventListener('resize', applyLayout);
</script>
@endpush
@endsection
