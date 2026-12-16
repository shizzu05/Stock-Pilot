@extends('layouts.app')
@section('title', 'Edit Item — ' . $item->asset_code)

@section('content')
<div class="mb-4"><a href="{{ route('items.show', $item) }}" class="text-sm text-gray">← Back to Item</a></div>

<div class="sp-card" style="max-width:680px;">
    <h2 class="font-bold mb-4" style="font-size:1.1rem;">✏ Edit Item — <code>{{ $item->asset_code }}</code></h2>
    <form method="POST" action="{{ route('items.update', $item) }}">
        @csrf @method('PUT')
        <div class="grid-2">
            <div class="form-group">
                <label>Item Name *</label>
                <input type="text" name="name" value="{{ old('name', $item->name) }}" required>
                @error('name')<div class="error-msg">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Category *</label>
                <select name="category" required>
                    @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ old('category', $item->category) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
                @error('category')<div class="error-msg">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="grid-2">
            <div class="form-group">
                <label>Total Quantity *</label>
                <input type="number" name="quantity_total" value="{{ old('quantity_total', $item->quantity_total) }}" min="1" required>
                @error('quantity_total')<div class="error-msg">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Status *</label>
                <select name="status" required>
                    @foreach(\App\Models\Item::STATUSES as $s)
                    <option value="{{ $s }}" {{ old('status', $item->status) == $s ? 'selected' : '' }}>
                        {{ ucfirst(str_replace('_', ' ', $s)) }}
                    </option>
                    @endforeach
                </select>
                @error('status')<div class="error-msg">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="form-group">
            <label>Recorded Location</label>
            <input type="text" name="recorded_location" value="{{ old('recorded_location', $item->recorded_location) }}">
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="3">{{ old('description', $item->description) }}</textarea>
        </div>
        <div style="background:#fef3c7;border-radius:6px;padding:10px;font-size:.85rem;color:#92400e;margin-bottom:16px;">
            ⚠️ Changing status to <strong>Under Maintenance</strong> or <strong>Unavailable</strong> will prevent members from requesting this item.
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="{{ route('items.show', $item) }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
