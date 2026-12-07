@extends('layouts.app')

@section('title', 'Audit Log — CargoTrace')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Audit Log Sistem</h1>
    <p class="text-sm text-slate-500">Rekam jejak seluruh perubahan data penting dan aktivitas operasional pengguna.</p>
</div>

<form method="GET" action="{{ route('audit-logs.index') }}" class="mb-4 flex flex-wrap gap-2">
    <input type="text" name="action" value="{{ request('action') }}" placeholder="Filter aksi (misal: APPROVE, EXCEPTION)..."
           class="w-full sm:w-72 border border-slate-300 rounded-md px-3 py-2 text-sm">
    <input type="text" name="table_name" value="{{ request('table_name') }}" placeholder="Nama tabel (misal: shipments)..."
           class="w-full sm:w-56 border border-slate-300 rounded-md px-3 py-2 text-sm">
    <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white text-sm px-4 py-2 rounded-md">Filter</button>
    @if(request('action') || request('table_name'))
        <a href="{{ route('audit-logs.index') }}" class="bg-slate-200 hover:bg-slate-300 text-slate-700 text-sm px-3 py-2 rounded-md">Reset</a>
    @endif
</form>

<div class="bg-white rounded-lg shadow border border-slate-200 overflow-x-auto">
    <table class="w-full text-left border-collapse text-xs">
        <thead class="bg-slate-100 text-slate-700 uppercase border-b border-slate-200">
            <tr>
                <th class="py-3 px-4">Waktu</th>
                <th class="py-3 px-4">Pengguna</th>
                <th class="py-3 px-4">Aksi</th>
                <th class="py-3 px-4">Tabel / ID</th>
                <th class="py-3 px-4">IP Address</th>
                <th class="py-3 px-4">Detail Perubahan</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse($logs as $log)
                <tr class="hover:bg-slate-50 align-top">
                    <td class="py-3 px-4 whitespace-nowrap text-slate-500">{{ $log->created_at->format('d M Y H:i:s') }}</td>
                    <td class="py-3 px-4 font-semibold text-slate-800">{{ $log->user->name ?? 'System' }}</td>
                    <td class="py-3 px-4 font-mono font-bold text-sky-700">{{ $log->action }}</td>
                    <td class="py-3 px-4 font-mono">{{ $log->table_name }} #{{ $log->record_id }}</td>
                    <td class="py-3 px-4 font-mono text-slate-500">{{ $log->ip_address ?? '-' }}</td>
                    <td class="py-3 px-4 font-mono text-[11px] text-slate-600 max-w-md break-all">
                        @if($log->old_values)
                            <div class="text-rose-700">Old: {{ json_encode($log->old_values) }}</div>
                        @endif
                        @if($log->new_values)
                            <div class="text-emerald-700">New: {{ json_encode($log->new_values) }}</div>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="py-6 px-4 text-center text-slate-500">Belum ada catatan audit log.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $logs->links() }}</div>
@endsection
