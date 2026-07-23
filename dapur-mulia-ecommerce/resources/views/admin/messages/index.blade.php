@extends('admin.layouts.admin')
@section('title', 'Pesan Masuk')
@section('content')
<div class="admin-card"><h4 class="fw-bold mb-3">Pesan Masuk</h4>
    <div class="table-responsive"><table class="table"><thead><tr><th>#</th><th>Nama</th><th>Email</th><th>Subjek</th><th>Pesan</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead>
        <tbody>@forelse($messages as $m)<tr><td>{{ $loop->iteration }}</td><td>{{ $m->name }}</td><td>{{ $m->email }}</td><td>{{ $m->subject ?? '-' }}</td><td>{{ Str::limit($m->message, 50) }}</td><td>{!! $m->status_label !!}</td><td>{{ $m->created_at->format('d/m/Y') }}</td>
            <td><form action="{{ route('admin.messages.read', $m->id) }}" method="POST" class="d-inline">@csrf<button class="btn btn-sm btn-{{ $m->is_read ? 'secondary' : 'success' }}"><i class="fas fa-{{ $m->is_read ? 'check-double' : 'envelope' }}"></i></button></form>
            <form action="{{ route('admin.messages.destroy', $m->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pesan?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></form></td></tr>@empty<tr><td colspan="8" class="text-center py-4">Belum ada pesan</td></tr>@endforelse</tbody></table></div>
    {{ $messages->links() }}
</div>
<style>.admin-card{background:white;border-radius:12px;padding:20px;}.table{font-size:13px;}</style>
@endsection
