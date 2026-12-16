@extends('layouts.app')
@section('title', 'Record Inspection — ' . $item->asset_code)

@section('content')
<div class="mb-4"><a href="{{ route('items.show', $item) }}" class="text-sm text-gray">← Back to Item</a></div>

<div class="sp-card" style="max-width:580px;">
    <h2 class="font-bold mb-4" style="font-size:1.1rem;">🔍 Record Condition Inspection</h2>
    <p class="text-sm text-gray mb-4">
        Item: <strong>{{ $item->name }}</strong> · <code>{{ $item->asset_code }}</code>
        · Current Status: <span class="badge {{ $item->statusBadgeClass() }}">{{ $item->statusLabel() }}</span>
    </p>

    <form method="POST" action="{{ route('inspections.store', $item) }}">
        @csrf
        <div class="grid-2">
            <div class="form-group">
                <label>Inspection Date *</label>
                <input type="date" name="inspection_date" value="{{ old('inspection_date', today()->format('Y-m-d')) }}" required>
                @error('inspection_date')<div class="error-msg">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Condition Result *</label>
                <select name="condition_result" required id="condition-sel" onchange="checkAutoChange(this.value)">
                    <option value="">Select result…</option>
                    <option value="good"            {{ old('condition_result') == 'good'            ? 'selected' : '' }}>Good</option>
                    <option value="fair"            {{ old('condition_result') == 'fair'            ? 'selected' : '' }}>Fair</option>
                    <option value="damaged"         {{ old('condition_result') == 'damaged'         ? 'selected' : '' }}>Damaged</option>
                    <option value="lost"            {{ old('condition_result') == 'lost'            ? 'selected' : '' }}>Lost</option>
                    <option value="under_maintenance" {{ old('condition_result') == 'under_maintenance' ? 'selected' : '' }}>Under Maintenance</option>
                    <option value="unavailable"     {{ old('condition_result') == 'unavailable'     ? 'selected' : '' }}>Unavailable</option>
                </select>
                @error('condition_result')<div class="error-msg">{{ $message }}</div>@enderror
            </div>
        </div>

        <div id="status-change-warning" class="alert alert-warning" style="display:none;">
            ⚠️ This result will automatically update the item status:
            <ul style="margin:6px 0 0;padding-left:16px;">
                <li><strong>Damaged / Under Maintenance</strong> → Status: <strong>Under Maintenance</strong></li>
                <li><strong>Lost / Unavailable</strong> → Status: <strong>Lost / Unavailable</strong></li>
            </ul>
            Members will no longer be able to request this item.
        </div>

        <div class="form-group">
            <label>Inspection Notes</label>
            <textarea name="notes" rows="4" placeholder="Describe the item's condition, any visible damage, missing parts, etc.">{{ old('notes') }}</textarea>
            @error('notes')<div class="error-msg">{{ $message }}</div>@enderror
        </div>

        <div class="flex gap-2">
            <button type="submit" class="btn btn-primary">Save Inspection</button>
            <a href="{{ route('items.show', $item) }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
function checkAutoChange(val) {
    const warn = document.getElementById('status-change-warning');
    const triggering = ['damaged', 'lost', 'under_maintenance', 'unavailable'];
    warn.style.display = triggering.includes(val) ? 'block' : 'none';
}
</script>
@endpush
@endsection
