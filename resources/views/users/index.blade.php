@extends('layouts.app')
@section('title', 'User Management')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h2 class="font-bold" style="font-size:1.1rem;">👥 User Management</h2>
    <a href="{{ route('users.create') }}" class="btn btn-primary">+ Add User</a>
</div>

<div class="sp-card">
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Registered</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($users as $user)
        <tr>
            <td class="font-bold">{{ $user->name }}</td>
            <td class="text-sm">{{ $user->email }}</td>
            <td>
                <span class="badge {{ match($user->role) {
                    'director' => 'badge-danger',
                    'officer'  => 'badge-warning',
                    'member'   => 'badge-info',
                    'adviser'  => 'badge-secondary',
                    default    => 'badge-light'
                } }}">{{ ucfirst($user->role) }}</span>
            </td>
            <td>
                <span class="badge {{ $user->is_active ? 'badge-success' : 'badge-secondary' }}">
                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                </span>
            </td>
            <td class="text-sm text-gray">{{ $user->created_at->format('M d, Y') }}</td>
            <td>
                <div class="flex gap-2">
                    <a href="{{ route('users.edit', $user) }}" class="btn btn-secondary btn-sm">Edit</a>
                    @if($user->id !== auth()->id())
                    <form method="POST" action="{{ route('users.toggle-active', $user) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn {{ $user->is_active ? 'btn-danger' : 'btn-success' }} btn-sm">
                            {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                        </button>
                    </form>
                    @endif
                </div>
            </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-gray text-sm" style="text-align:center;padding:32px;">No users found.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="mt-4">{{ $users->links() }}</div>
</div>
@endsection
