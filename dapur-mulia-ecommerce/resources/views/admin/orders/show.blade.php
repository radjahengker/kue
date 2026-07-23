@extends('admin.layouts.admin')
@section('title', 'Detail Pesanan')
@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="admin-card"><h5>Detail Pesanan: {{ $order->invoice_number }}</h5>
            <div class="order-meta d-flex gap-3 mt-3">Status: {!! $order->status_label !!} | Pembayaran: {!! $order->payment_status_label !!} | Tanggal: {{ $order->created_at->format('d M Y H:i') }}</div>
            <table class="table mt-3"><thead><tr><th>Produk</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr></thead><tbody>@foreach($order->details as $d)<tr><td>{{ $d->product_name }}</td><td>{{ $d->price_formatted }}</td><td>{{ $d->quantity }}</td><td>{{ $d->subtotal_formatted }}</td></tr>@endforeach</tbody></table>
            <div class="row mt-3"><div class="col-md-6"><strong>Subtotal:</strong> {{ $order->total_amount_formatted }}<br><strong>Ongkir:</strong> {{ $order->shipping_cost_formatted }}</div><div class="col-md-6 text-end"><h4 class="text-primary">Total: {{ $order->grand_total_formatted }}</h4></div></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="admin-card"><h5>Informasi Pelanggan</h5><p><strong>Nama:</strong> {{ $order->customer_name }}<br><strong>Telp:</strong> {{ $order->customer_phone }}<br><strong>Email:</strong> {{ $order->customer_email ?? '-' }}</p><p><strong>Alamat:</strong> {{ $order->shipping_address }}</p>@if($order->notes)<p><strong>Catatan:</strong> {{ $order->notes }}</p>@endif</div>
        <div class="admin-card mt-3"><h5>Update Status</h5>
            <form action="{{ route('admin.orders.status', $order->id) }}" method="POST">@csrf
                <label class="form-label">Status Pesanan</label><select name="status" class="form-select mb-2"><option value="pending" {{ $order->status=='pending'?'selected':'' }}>Pending</option><option value="processing" {{ $order->status=='processing'?'selected':'' }}>Processing</option><option value="shipped" {{ $order->status=='shipped'?'selected':'' }}>Shipped</option><option value="completed" {{ $order->status=='completed'?'selected':'' }}>Completed</option><option value="cancelled" {{ $order->status=='cancelled'?'selected':'' }}>Cancelled</option></select>
                <label class="form-label">Status Pembayaran</label><select name="payment_status" class="form-select mb-2"><option value="unpaid" {{ $order->payment_status=='unpaid'?'selected':'' }}>Unpaid</option><option value="paid" {{ $order->payment_status=='paid'?'selected':'' }}>Paid</option><option value="confirmed" {{ $order->payment_status=='confirmed'?'selected':'' }}>Confirmed</option></select>
                <button type="submit" class="btn btn-primary w-100">Update Status</button>
            </form>
        </div>
        @if($order->payment && $order->payment->transfer_proof)
        <div class="admin-card mt-3"><h5>Bukti Pembayaran</h5><a href="{{ $order->payment->transfer_proof_url }}" target="_blank"><img src="{{ $order->payment->transfer_proof_url }}" class="img-fluid rounded" style="max-height:200px;"></a><p class="mt-2"><small>{{ $order->payment->bank_name }} - {{ $order->payment->account_name }} ({{ $order->payment->account_number }})</small></p></div>
        @endif
    </div>
</div>
<style>.admin-card{background:white;border-radius:12px;padding:20px;box-shadow:0 2px 8px rgba(0,0,0,0.06);}.order-meta{font-size:14px;}.table{font-size:14px;}.form-select{border:2px solid #eee;border-radius:8px;padding:10px;}</style>
@endsection

