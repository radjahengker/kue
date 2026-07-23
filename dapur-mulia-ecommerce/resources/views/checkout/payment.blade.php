@extends('layouts.app')
@section('title', 'Konfirmasi Pembayaran - Dapur Mulia')
@section('content')
<div class="page-banner">
    <div class="container">
        <h1>Konfirmasi Pembayaran</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('customer.orders') }}">Pesanan</a></li>
                <li class="breadcrumb-item active">Pembayaran</li>
            </ol>
        </nav>
    </div>

<section class="section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="payment-card">
                    <div class="payment-header text-center">
                        <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                        <h3>Pesanan Berhasil Dibuat!</h3>
                        <p class="text-muted">Silakan lakukan pembayaran dan upload bukti transfer</p>
                    </div>

                    <div class="order-info">
                        <div class="info-row">
                            <span>No. Invoice</span>
                            <span class="fw-bold">{{ $order->invoice_number }}</span>
                        </div>
                        <div class="info-row">
                            <span>Total Pembayaran</span>
                            <span class="fw-bold text-primary fs-5">{{ $order->grand_total_formatted }}</span>
                        </div>
                        <div class="info-row">
                            <span>Batas Pembayaran</span>
                            <span class="fw-bold text-danger">{{ $order->created_at->addDays(1)->format('d M Y H:i') }}</span>
                        </div>

                    <div class="bank-info">
                        <h5>Transfer ke Rekening:</h5>
                        <div class="bank-item">
                            <div>
                                <strong>Bank BCA</strong>
                                <p class="mb-0">1234567890 - Dapur Mulia</p>
                            </div>
                        <div class="bank-item">
                            <div>
                                <strong>Bank Mandiri</strong>
                                <p class="mb-0">9876543210 - Dapur Mulia</p>
                            </div>
                        <div class="bank-item">
                            <div>
                                <strong>Bank BRI</strong>
                                <p class="mb-0">555666777 - Dapur Mulia</p>
                            </div>
                    </div>

                    <div class="upload-proof">
                        <h5>Upload Bukti Transfer</h5>
                        <form action="{{ route('checkout.payment.confirm', $order->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Nama Bank</label>
                                    <input type="text" name="bank_name" class="form-control" placeholder="BCA/Mandiri/BRI" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Nama Pengirim</label>
                                    <input type="text" name="account_name" class="form-control" placeholder="Nama di rekening" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">No. Rekening</label>
                                    <input type="text" name="account_number" class="form-control" placeholder="No. rekening" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Upload Foto Bukti Transfer</label>
                                    <input type="file" name="transfer_proof" class="form-control" accept="image/*" required>
                                    <small class="text-muted">Format: JPG/PNG, Max: 2MB</small>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary w-100 btn-lg">
                                        <i class="fas fa-upload me-2"></i>Konfirmasi Pembayaran
                                    </button>
                                </div>
                        </form>
                    </div>

                    <div class="text-center mt-4">
                        <a href="{{ route('customer.dashboard') }}" class="btn btn-outline-primary">Ke Dashboard</a>
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary ms-2">Kembali ke Beranda</a>
                    </div>
            </div>
    </div>
</section>

<style>
.page-banner { background: linear-gradient(135deg, #FF7A00 0%, #FF9A3E 100%); padding: 60px 0; color: white; }
.section-padding { padding: 60px 0; background: var(--cream-color); }
.payment-card { background: white; border-radius: var(--radius-lg); box-shadow: var(--shadow-md); padding: 40px; }
.payment-header { margin-bottom: 30px; }
.order-info { background: var(--cream-color); padding: 20px; border-radius: var(--radius-sm); margin-bottom: 20px; }
.info-row { display: flex; justify-content: space-between; padding: 8px 0; }
.info-row + .info-row { border-top: 1px solid #eee; }
.bank-info { margin-bottom: 25px; }
.bank-info h5 { margin-bottom: 15px; }
.bank-item { display: flex; align-items: center; gap: 12px; padding: 12px; border: 2px solid #eee; border-radius: 8px; margin-bottom: 10px; }
.bank-item strong { font-size: 15px; }
.bank-item p { font-size: 13px; color: var(--text-gray); }
.upload-proof { background: var(--cream-color); padding: 25px; border-radius: var(--radius-sm); }
.upload-proof h5 { margin-bottom: 20px; }
.upload-proof .form-control { border: 2px solid #eee; border-radius: 8px; padding: 12px; }
.upload-proof .form-control:focus { border-color: var(--primary-color); box-shadow: none; }
</style>
@endsection
