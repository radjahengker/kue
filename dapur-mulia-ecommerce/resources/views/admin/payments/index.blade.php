@extends('admin.layouts.admin')
@section('title', 'Pembayaran')
@section('content')
<div class="admin-card"><h4 class="fw-bold mb-3">Verifikasi Pembayaran</h4>
    <div class="table-responsive"><table class="table"><thead><tr><th>Invoice</th><th>Customer</th><th>Bank</th><th>Pengirim</th><th>Jumlah</th><th>Bukti</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>@forelse($payments as $p)<tr><td><a href="{{ route('admin.orders.show', $p->order_id) }}">{{ $p->order->invoice_number ?? '-' }}</a></td><td>{{ $p->order->customer_name ?? '-' }}</td><td>{{ $p->bank_name ?? '-' }}</td><td>{{ $p->account_name ?? '-' }}</td><td>{{ $p->amount_formatted ?? '-' }}</td>
            <td>@if($p->transfer_proof_url)<a href="{{ $p->transfer_proof_url }}" target="_blank"><img src="{{ $p->transfer_proof_url }}" width="50" height="50" style="object-fit:cover;border-radius:4px;"></a>@else - @endif</td><td>{!! $p->status_label !!}</td>
            <td>@if($p->status == 'pending')<form action="{{ route('admin.payments.verify', $p->id) }}" method="POST" class="d-inline">@csrf<button class="btn btn-sm btn-success">Setuju</button></form><form action="{{ route('admin.payments.reject', $p->id) }}" method="POST" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Tolak</button></form>@else - @endif</td></tr>@empty<tr><td colspan="8" class="text-center py-4">Belum ada pembayaran</td></tr>@endforelse</tbody></table></div>
    {{ $payments->links() }}
</div>
<script>$('.table').DataTable({paging:false,info:false});</script>
<style>.admin-card{background:white;border-radius:12px;padding:20px;}.table{font-size:13px;}</style>
@endsection

