@extends('layouts.app')
@section('title', 'Checkout - Dapur Mulia')
@section('content')
<div class="page-banner">
    <div class="container">
        <h1>Checkout</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('cart.index') }}">Keranjang</a></li>
                <li class="breadcrumb-item active">Checkout</li>
            </ol>
        </nav>
    </div>

<section class="section-padding">
    <div class="container">
        <form action="{{ route('checkout.process') }}" method="POST" id="checkoutForm">
            @csrf
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="checkout-card">
                        <h5 class="card-title"><i class="fas fa-user me-2 text-primary"></i>Informasi Pelanggan</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name', auth()->user()->name) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">No. Telepon <span class="text-danger">*</span></label>
                                <input type="tel" name="customer_phone" class="form-control" value="{{ old('customer_phone', auth()->user()->phone) }}" required>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Email</label>
                                <input type="email" name="customer_email" class="form-control" value="{{ old('customer_email', auth()->user()->email) }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                                <textarea name="shipping_address" class="form-control" rows="3" required>{{ old('shipping_address', auth()->user()->address) }}</textarea>
                            </div>
                    </div>

                    <div class="checkout-card">
                        <h5 class="card-title"><i class="fas fa-truck me-2 text-primary"></i>Metode Pengiriman</h5>
                        <div class="shipping-options">
                            <label class="shipping-option">
                                <input type="radio" name="shipping_method" value="Reguler" checked>
                                <div class="shipping-info">
                                    <strong>Reguler</strong>
                                    <small>Estimasi 3-5 hari</small>
                                </div>
                                <span class="shipping-cost">@if($subtotal >= $freeShippingMin) GRATIS @else Rp {{ number_format($shippingCost, 0, ',', '.') }} @endif</span>
                            </label>
                            <label class="shipping-option">
                                <input type="radio" name="shipping_method" value="Express">
                                <div class="shipping-info">
                                    <strong>Express</strong>
                                    <small>Estimasi 1-2 hari</small>
                                </div>
                                <span class="shipping-cost">Rp 30,000</span>
                            </label>
                        </div>

                    <div class="checkout-card">
                        <h5 class="card-title"><i class="fas fa-credit-card me-2 text-primary"></i>Metode Pembayaran</h5>
                        <div class="payment-options">
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="Transfer Bank BCA" checked>
                                <div class="payment-info">
                                    <strong>Transfer Bank BCA</strong>
                                    <small>No. Rek: 1234567890 a.n. Dapur Mulia</small>
                                </div>
                            </label>
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="Transfer Bank Mandiri">
                                <div class="payment-info">
                                    <strong>Transfer Bank Mandiri</strong>
                                    <small>No. Rek: 9876543210 a.n. Dapur Mulia</small>
                                </div>
                            </label>
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="Transfer Bank BRI">
                                <div class="payment-info">
                                    <strong>Transfer Bank BRI</strong>
                                    <small>No. Rek: 555666777 a.n. Dapur Mulia</small>
                                </div>
                            </label>
                        </div>

                    <div class="checkout-card">
                        <h5 class="card-title"><i class="fas fa-sticky-note me-2 text-primary"></i>Catatan Pesanan</h5>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Catatan untuk pesanan (opsional)"></textarea>
                    </div>

                <div class="col-lg-4">
                    <div class="checkout-summary">
                        <h5>Ringkasan Pesanan</h5>
                        @foreach($cartItems as $item)
                        <div class="summary-item">
                            <span>{{ $item->product->name }} x{{ $item->quantity }}</span>
                            <span>{{ $item->subtotal_formatted }}</span>
                        </div>
                        @endforeach
                        <hr>
                        <div class="summary-line"><span>Subtotal</span><span class="fw-bold">Rp {{ number_format($subtotal, 0, ',', '.') }}</span></div>
                        <div class="summary-line"><span>Ongkos Kirim</span><span>{{ $shippingCost > 0 ? 'Rp '.number_format($shippingCost,0,',','.') : 'GRATIS' }}</span></div>
                        @if($subtotal >= $freeShippingMin)
                        <div class="summary-line text-success"><small><i class="fas fa-check-circle"></i> Gratis ongkir untuk belanja min. Rp {{ number_format($freeShippingMin,0,',','.') }}</small></div>
                        @endif
                        <hr>
                        <div class="summary-total"><span>Total</span><span class="total-price">Rp {{ number_format($total, 0, ',', '.') }}</span></div>
                        <button type="submit" class="btn btn-primary w-100 btn-lg mt-3"><i class="fas fa-check me-2"></i>Buat Pesanan</button>
                    </div>
            </div>
        </form>
    </div>
</section>

<style>
.page-banner { background: linear-gradient(135deg, #FF7A00 0%, #FF9A3E 100%); padding: 60px 0; color: white; }
.page-banner h1 { font-weight: 700; }
.page-banner .breadcrumb { background: none; padding: 0; margin: 10px 0 0; }
.page-banner .breadcrumb-item, .page-banner .breadcrumb-item a { color: rgba(255,255,255,0.8); text-decoration: none; }
.page-banner .breadcrumb-item.active { color: white; }
.section-padding { padding: 60px 0; background: var(--cream-color); }
.checkout-card { background: white; padding: 25px; border-radius: var(--radius-md); box-shadow: var(--shadow-sm); margin-bottom: 20px; }
.checkout-card .card-title { font-size: 16px; font-weight: 600; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 2px solid #f0f0f0; }
.checkout-card .form-label { font-weight: 500; font-size: 13px; }
.checkout-card .form-control { border: 2px solid #eee; border-radius: 8px; padding: 12px; }
.checkout-card .form-control:focus { border-color: var(--primary-color); box-shadow: none; }
.shipping-options, .payment-options { display: flex; flex-direction: column; gap: 10px; }
.shipping-option, .payment-option { display: flex; align-items: center; gap: 12px; padding: 15px; border: 2px solid #eee; border-radius: 8px; cursor: pointer; transition: var(--transition); }
.shipping-option:hover, .payment-option:hover { border-color: var(--primary-color); background: var(--cream-color); }
.shipping-option input:checked ~ *, .payment-option input:checked ~ * { }
.shipping-option:has(input:checked), .payment-option:has(input:checked) { border-color: var(--primary-color); background: var(--cream-color); }
.shipping-info, .payment-info { flex: 1; display: flex; flex-direction: column; }
.shipping-info small, .payment-info small { color: var(--text-light); font-size: 12px; }
.shipping-cost { font-weight: 600; color: var(--primary-color); }
.checkout-summary { background: white; padding: 25px; border-radius: var(--radius-md); box-shadow: var(--shadow-md); position: sticky; top: 100px; }
.checkout-summary h5 { font-weight: 600; margin-bottom: 20px; }
.summary-item { display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 8px; color: var(--text-gray); }
.summary-line { display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 8px; }
.summary-total { display: flex; justify-content: space-between; font-size: 18px; font-weight: 700; }
.total-price { color: var(--primary-color); }
</style>
@endsection
