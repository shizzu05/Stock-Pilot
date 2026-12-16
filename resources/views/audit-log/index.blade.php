@extends('layouts.app')
@section('title', 'Audit Log')

@section('content')
<h2 class="font-bold mb-4" style="font-size:1.1rem;">📜 Audit Log</h2>

<div class="sp-card mb-4">
    <form method="GET" class="flex gap-2 items-center" style="flex-wrap:wrap;">
        <input type="text" name="action" placeholder="Filter by action (e.g. item.created)" value="{{ request('action') }}" style="width:240px;">
        <select name="user_id" style="width:200px;">
            <option value="">All Users</option>
            @foreach($users as $u)
            <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary btn-sm">🔍 Filter</button>
        <a href="{{ route('audit-log.index') }}" class="btn btn-secondary btn-sm">Clear</a>
    </form>
</div>

<div class="sp-card">
    <table>
        <thead>
            <tr>
                <th>Timestamp</th>
                <th>User</th>
                <th>Action</th>
                <th>Record</th>
                <th>IP</th>
                <th>Changes</th>
            </tr>
        </thead>
        <tbody>
        @forelse($logs as $log)
        <tr>
            <td class="text-sm" style="white-space:nowrap;">{{ $log->created_at->format('M d, Y H:i:s') }}</td>
            <td class="text-sm">{{ $log->user?->name ?? '<system>' }}</td>
            <td>
                <code style="font-size:.78rem;background:#f3f4f6;padding:2px 6px;border-radius:4px;">{{ $log->action }}</code>
            </td>
            <td class="text-sm text-gray">
                {{ class_basename($log->auditable_type) }} #{{ $log->auditable_id }}
            </td>
            <td class="text-sm text-gray">{{ $log->ip_address ?? '—' }}</td>
            <td>
                @if($log->new_values)
                <details>
                    <summary style="cursor:pointer;font-size:.78rem;color:#6b7280;">View diff</summary>
                    <pre style="font-size:.7rem;background:#f9fafb;padding:8px;border-radius:4px;margin-top:4px;overflow:auto;max-width:300px;">{{ json_encode($log->new_values, JSON_PRETTY_PRINT) }}</pre>
                </details>
                @else —
                @endif
            </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-gray text-sm" style="text-align:center;padding:32px;">No audit log entries.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="mt-4">{{ $logs->links() }}</div>
</div>
@endsection
