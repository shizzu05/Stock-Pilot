@extends('layouts.app')
@section('title', 'Edit User — ' . $user->name)

@section('content')
<div class="mb-4"><a href="{{ route('users.index') }}" class="text-sm text-gray">← Back to Users</a></div>

<div class="sp-card" style="max-width:560px;">
    <h2 class="font-bold mb-4" style="font-size:1.1rem;">✏ Edit User — {{ $user->name }}</h2>
    <form method="POST" action="{{ route('users.update', $user) }}">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Full Name *</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
            @error('name')<div class="error-msg">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label>Email Address *</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
            @error('email')<div class="error-msg">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label>Role *</label>
            <select name="role" required>
                <option value="director" {{ old('role', $user->role) == 'director' ? 'selected' : '' }}>Director of Property Management</option>
                <option value="officer"  {{ old('role', $user->role) == 'officer'  ? 'selected' : '' }}>Officer</option>
                <option value="member"   {{ old('role', $user->role) == 'member'   ? 'selected' : '' }}>Member / Borrower</option>
                <option value="adviser"  {{ old('role', $user->role) == 'adviser'  ? 'selected' : '' }}>Adviser / Reviewer</option>
            </select>
            @error('role')<div class="error-msg">{{ $message }}</div>@enderror
        </div>
        <div style="background:#f9fafb;border-radius:6px;padding:10px;font-size:.85rem;color:#6b7280;margin-bottom:16px;">
            ℹ️ Leave password fields empty to keep the existing password.
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
