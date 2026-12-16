@extends('layouts.app')
@section('title', 'Add New User')

@section('content')
<div class="mb-4"><a href="{{ route('users.index') }}" class="text-sm text-gray">← Back to Users</a></div>

<div class="sp-card" style="max-width:560px;">
    <h2 class="font-bold mb-4" style="font-size:1.1rem;">👤 Add New User</h2>
    <form method="POST" action="{{ route('users.store') }}">
        @csrf
        <div class="form-group">
            <label>Full Name *</label>
            <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g., Maria Santos">
            @error('name')<div class="error-msg">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label>Email Address *</label>
            <input type="email" name="email" value="{{ old('email') }}" required placeholder="user@example.com">
            @error('email')<div class="error-msg">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label>Role *</label>
            <select name="role" required>
                <option value="">Select role…</option>
                <option value="director" {{ old('role') == 'director' ? 'selected' : '' }}>Director of Property Management</option>
                <option value="officer"  {{ old('role') == 'officer'  ? 'selected' : '' }}>Officer</option>
                <option value="member"   {{ old('role') == 'member'   ? 'selected' : '' }}>Member / Borrower</option>
                <option value="adviser"  {{ old('role') == 'adviser'  ? 'selected' : '' }}>Adviser / Reviewer</option>
            </select>
            @error('role')<div class="error-msg">{{ $message }}</div>@enderror
        </div>
        <div class="grid-2">
            <div class="form-group">
                <label>Password *</label>
                <input type="password" name="password" required minlength="8" placeholder="Min. 8 characters">
                @error('password')<div class="error-msg">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Confirm Password *</label>
                <input type="password" name="password_confirmation" required>
            </div>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn btn-primary">Create Account</button>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
