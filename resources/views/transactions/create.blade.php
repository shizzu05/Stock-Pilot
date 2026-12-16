@extends('layouts.app')
@section('title', 'Record Transaction')

@section('content')
<div class="mb-4"><a href="{{ route('transactions.index') }}" class="text-sm text-gray">← Back to Transactions</a></div>

<div class="sp-card" style="max-width:720px;">
    <h2 class="font-bold mb-4" style="font-size:1.1rem;">📋 Record Custody Transaction</h2>
    <form method="POST" action="{{ route('transactions.store') }}" id="tx-form">
        @csrf
        <div class="grid-2">
            <div class="form-group">
                <label>Item *</label>
                <select name="item_id" required id="item-select" onchange="updateItemInfo(this)">
                    <option value="">Select item…</option>
                    @foreach($items as $item)
                    <option value="{{ $item->id }}"
                        data-avail="{{ $item->quantity_available }}"
                        data-status="{{ $item->status }}"
                        data-name="{{ $item->name }}"
                        {{ request('item_id') == $item->id || old('item_id') == $item->id ? 'selected' : '' }}>
                        {{ $item->asset_code }} — {{ $item->name }} (Avail: {{ $item->quantity_available }})
                    </option>
                    @endforeach
                </select>
                @error('item_id')<div class="error-msg">{{ $message }}</div>@enderror
                <div id="item-info" class="text-sm text-gray mt-4" style="display:none;"></div>
            </div>
            <div class="form-group">
                <label>Transaction Type *</label>
                <select name="transaction_type" required id="tx-type" onchange="toggleFields(this.value)">
                    <option value="">Select type…</option>
                    <option value="assignment" {{ old('transaction_type') == 'assignment' ? 'selected' : '' }}>Assignment</option>
                    <option value="borrowing"  {{ old('transaction_type') == 'borrowing'  ? 'selected' : '' }}>Borrowing</option>
                    <option value="return"     {{ old('transaction_type') == 'return'     ? 'selected' : '' }}>Return</option>
                    <option value="transfer"   {{ old('transaction_type') == 'transfer'   ? 'selected' : '' }}>Transfer</option>
                </select>
                @error('transaction_type')<div class="error-msg">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label>Quantity *</label>
                <input type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" required>
                @error('quantity')<div class="error-msg">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Transaction Date *</label>
                <input type="date" name="transaction_date" value="{{ old('transaction_date', today()->format('Y-m-d')) }}" required>
                @error('transaction_date')<div class="error-msg">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group" id="from-user-group">
                <label>From (User/Custodian)</label>
                <select name="from_user_id">
                    <option value="">— None —</option>
                    @foreach($users as $u)
                    <option value="{{ $u->id }}" {{ old('from_user_id') == $u->id ? 'selected' : '' }}>
                        {{ $u->name }} ({{ ucfirst($u->role) }})
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" id="to-user-group">
                <label>To (Recipient)</label>
                <select name="to_user_id">
                    <option value="">— None —</option>
                    @foreach($users as $u)
                    <option value="{{ $u->id }}" {{ old('to_user_id') == $u->id ? 'selected' : '' }}>
                        {{ $u->name }} ({{ ucfirst($u->role) }})
                    </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid-2" id="return-date-group" style="display:none;">
            <div class="form-group">
                <label>Expected Return Date</label>
                <input type="date" name="expected_return_date" value="{{ old('expected_return_date') }}">
                @error('expected_return_date')<div class="error-msg">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label>Condition Before</label>
                <select name="condition_before">
                    <option value="">— Not recorded —</option>
                    @foreach(['good','fair','damaged','lost'] as $c)
                    <option value="{{ $c }}" {{ old('condition_before') == $c ? 'selected' : '' }}>{{ ucfirst($c) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Condition After</label>
                <select name="condition_after" id="condition-after">
                    <option value="">— Not recorded —</option>
                    @foreach(['good','fair','damaged','lost'] as $c)
                    <option value="{{ $c }}" {{ old('condition_after') == $c ? 'selected' : '' }}>{{ ucfirst($c) }}</option>
                    @endforeach
                </select>
                <div id="damage-warning" class="alert alert-warning mt-4" style="display:none;font-size:.8rem;">
                    ⚠️ Selecting <strong>Damaged</strong> or <strong>Lost</strong> will automatically update item status to <strong>Under Maintenance</strong> or <strong>Unavailable</strong>.
                </div>
            </div>
        </div>

        <div class="form-group">
            <label>Notes</label>
            <textarea name="notes" rows="3" placeholder="Optional notes about this transaction…">{{ old('notes') }}</textarea>
        </div>

        <div class="flex gap-2">
            <button type="submit" class="btn btn-primary">Save Transaction</button>
            <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function toggleFields(type) {
    const returnGroup = document.getElementById('return-date-group');
    returnGroup.style.display = (type === 'borrowing') ? 'grid' : 'none';
}

function updateItemInfo(sel) {
    const opt  = sel.options[sel.selectedIndex];
    const info = document.getElementById('item-info');
    if (!opt.value) { info.style.display = 'none'; return; }
    info.style.display = 'block';
    info.innerHTML = `Status: <strong>${opt.dataset.status.replace('_',' ')}</strong> · Available: <strong>${opt.dataset.avail}</strong>`;
}

document.getElementById('condition-after').addEventListener('change', function() {
    const warn = document.getElementById('damage-warning');
    warn.style.display = ['damaged','lost'].includes(this.value) ? 'block' : 'none';
});

// Init on load
toggleFields(document.getElementById('tx-type').value);
</script>
@endpush
