@extends('layouts.marketplace')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">
        <i class="bi bi-cart3"></i> Keranjang Belanja
    </h2>
    
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    
    @if(empty($cartItems))
    <div class="text-center py-5">
        <i class="bi bi-cart-x display-1 text-muted"></i>
        <h3 class="mt-3">Keranjang Kosong</h3>
        <p class="text-muted mb-4">Belum ada barang yang ditambahkan ke keranjang</p>
        <a href="{{ route('peminjaman.index') }}" class="btn btn-primary">
            <i class="bi bi-arrow-left"></i> Lanjut Belanja
        </a>
    </div>
    @else
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Item dalam Keranjang ({{ count($cartItems) }})</h5>
                </div>
                <div class="card-body p-0">
                    @foreach($cartItems as $id => $item)
                    <div class="d-flex align-items-center p-3 border-bottom">
                        <div class="flex-shrink-0 me-3">
                            @if($item['image'] && $item['image'] !== 'placeholder.jpg')
                                <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['nama'] }}" class="rounded" style="width: 80px; height: 80px; object-fit: cover;">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                    <i class="bi bi-image text-muted"></i>
                                </div>
                            @endif
                        </div>
                        
                        <div class="flex-grow-1">
                            <h6 class="mb-1">{{ $item['nama'] }}</h6>
                            <p class="text-muted small mb-2">Harga: Rp {{ number_format($item['harga'], 0, ',', '.') }} / hari</p>
                            <div class="d-flex align-items-center">
                                <span class="me-2">Jumlah:</span>
                                <span class="badge bg-primary">{{ $item['quantity'] }} unit</span>
                            </div>
                        </div>
                        
                        <div class="text-end">
                            <div class="h6 text-primary mb-2">
                                Rp {{ number_format($item['harga'] * $item['quantity'], 0, ',', '.') }}
                            </div>
                            <small class="text-muted d-block mb-2">per hari</small>
                            <form method="POST" action="{{ route('peminjaman.cart.remove', $id) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Hapus item dari keranjang?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            
            <div class="mt-3">
                <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-primary">
                    <i class="bi bi-arrow-left"></i> Lanjut Belanja
                </a>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card sticky-top" style="top: 100px;">
                <div class="card-header">
                    <h5 class="mb-0">Ringkasan Belanja</h5>
                </div>
                <div class="card-body">
                    @php
                        $subtotal = 0;
                        foreach($cartItems as $item) {
                            $subtotal += $item['harga'] * $item['quantity'];
                        }
                    @endphp
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal (per hari):</span>
                        <strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
                    </div>
                    
                    <hr>
                    
                    <div class="alert alert-info small">
                        <i class="bi bi-info-circle"></i>
                        <strong>Catatan:</strong> Total final akan dihitung berdasarkan durasi peminjaman yang Anda pilih saat checkout.
                    </div>
                    
                    <div class="d-grid">
                        <a href="{{ route('peminjaman.checkout') }}" class="btn btn-primary btn-lg">
                            <i class="bi bi-credit-card"></i> Checkout
                        </a>
                    </div>
                    
                    <div class="mt-3 small text-muted">
                        <h6>Ketentuan:</h6>
                        <ul class="mb-0 ps-3">
                            <li>Pembayaran dilakukan di muka</li>
                            <li>Barang harus dikembalikan tepat waktu</li>
                            <li>Denda keterlambatan Rp 10.000/hari</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
