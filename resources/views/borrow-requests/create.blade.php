@extends('layouts.app')
@section('title', 'Submit Borrow Request')

@section('content')
<div class="mb-4"><a href="{{ route('borrow-requests.index') }}" class="text-sm text-gray">← Back to Requests</a></div>

<div class="sp-card" style="max-width:760px;">
    <h2 class="font-bold mb-4" style="font-size:1.1rem;">📝 Submit Borrow Request</h2>
    <form method="POST" action="{{ route('borrow-requests.store') }}" id="borrow-form">
        @csrf
        <div class="grid-2">
            <div class="form-group">
                <label>Event Name *</label>
                <input type="text" name="event_name" value="{{ old('event_name') }}" required placeholder="e.g., Game Night 2026">
                @error('event_name')<div class="error-msg">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Event Date *</label>
                <input type="date" name="event_date" value="{{ old('event_date') }}" required min="{{ today()->format('Y-m-d') }}">
                @error('event_date')<div class="error-msg">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="grid-2">
            <div class="form-group">
                <label>Expected Return Date *</label>
                <input type="date" name="expected_return_date" value="{{ old('expected_return_date') }}" required>
                @error('expected_return_date')<div class="error-msg">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Notes (optional)</label>
                <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Any special notes…">
            </div>
        </div>

        <h3 class="font-bold mb-4 mt-4">Select Items to Request</h3>
        <div style="background:#f9fafb;border-radius:8px;padding:12px;max-height:360px;overflow-y:auto;border:1px solid #e5e7eb;">
            @forelse($items as $item)
            <div class="flex items-center gap-4" style="padding:10px;border-bottom:1px solid #f3f4f6;" id="item-row-{{ $item->id }}">
                <input type="checkbox" name="items[{{ $loop->index }}][item_id]" value="{{ $item->id }}"
                       id="chk-{{ $item->id }}"
                       onchange="toggleQty({{ $item->id }}, {{ $item->quantity_available }}, this.checked)">
                <label for="chk-{{ $item->id }}" style="flex:1;margin:0;cursor:pointer;">
                    <span class="font-bold text-sm">{{ $item->name }}</span>
                    <span class="text-gray text-sm"> · {{ $item->category }} · Available: {{ $item->quantity_available }}</span>
                </label>
                <input type="number" name="items[{{ $loop->index }}][quantity]" id="qty-{{ $item->id }}"
                       min="1" max="{{ $item->quantity_available }}" value="1"
                       style="width:70px;display:none;" disabled>
            </div>
            @empty
            <p class="text-gray text-sm text-center" style="padding:24px;">No items currently available for request.</p>
            @endforelse
        </div>
        @error('items')<div class="error-msg mt-4">{{ $message }}</div>@enderror

        <div style="background:#eff6ff;border-radius:6px;padding:12px;margin-top:12px;font-size:.85rem;color:#1e40af;">
            ℹ️ The Director will be notified by email upon submission.
        </div>

        <div class="flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">Submit Request</button>
            <a href="{{ route('borrow-requests.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function toggleQty(itemId, maxQty, checked) {
    const qtyInput = document.getElementById('qty-' + itemId);
    qtyInput.style.display = checked ? 'block' : 'none';
    qtyInput.disabled = !checked;
}
</script>
@endpush
