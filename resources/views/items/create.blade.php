@extends('layouts.app')
@section('title', 'Register New Item')

@section('content')
<div class="mb-4"><a href="{{ route('items.index') }}" class="text-sm text-gray">← Back to Registry</a></div>

<div class="sp-card" style="max-width:680px;">
    <h2 class="font-bold mb-4" style="font-size:1.1rem;">📦 Register New Item</h2>
    <form method="POST" action="{{ route('items.store') }}">
        @csrf
        <div class="grid-2">
            <div class="form-group">
                <label>Item Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g., Ring Light">
                @error('name')<div class="error-msg">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Category *</label>
                <select name="category" required>
                    <option value="">Select category…</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
                @error('category')<div class="error-msg">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="grid-2">
            <div class="form-group">
                <label>Total Quantity *</label>
                <input type="number" name="quantity_total" value="{{ old('quantity_total', 1) }}" min="1" required>
                @error('quantity_total')<div class="error-msg">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Recorded Location</label>
                <input type="text" name="recorded_location" value="{{ old('recorded_location') }}" placeholder="e.g., Storage Room A">
                @error('recorded_location')<div class="error-msg">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="form-group">
            <label>Description (optional)</label>
            <textarea name="description" rows="3" placeholder="Brief description of the item…">{{ old('description') }}</textarea>
        </div>
        <div style="background:#f9fafb;border-radius:6px;padding:12px;margin-bottom:16px;font-size:.85rem;color:#6b7280;">
            ℹ️ An <strong>Asset Code</strong> (e.g., SP-EQP-0001) and <strong>QR Code</strong> will be auto-generated after registration.
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn btn-primary">Register Item</button>
            <a href="{{ route('items.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
