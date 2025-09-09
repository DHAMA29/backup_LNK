@extends('layouts.marketplace')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">
        <i class="bi bi-list-ul"></i> Pesanan Saya
    </h2>
    
    @if($orders->isEmpty())
    <div class="text-center py-5">
        <i class="bi bi-receipt display-1 text-muted"></i>
        <h3 class="mt-3">Belum Ada Pesanan</h3>
        <p class="text-muted mb-4">Anda belum pernah melakukan peminjaman</p>
        <a href="{{ route('peminjaman.index') }}" class="btn btn-primary">
            <i class="bi bi-cart-plus"></i> Mulai Belanja
        </a>
    </div>
    @else
    <div class="row">
        @foreach($orders as $order)
        <div class="col-12 mb-4">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h6 class="mb-0">Pesanan #{{ $order->id }}</h6>
                            <small class="text-muted">{{ $order->created_at->format('d M Y, H:i') }}</small>
                        </div>
                        <div class="col-auto">
                            <span class="badge {{ $order->status == 'selesai' ? 'bg-success' : 'bg-warning' }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h6>Barang yang Dipinjam:</h6>
                            <div class="row">
                                @foreach($order->detail as $detail)
                                <div class="col-sm-6 mb-2">
                                    <div class="d-flex align-items-center">
                                        <div class="me-2">
                                            @if($detail->barang->gambar)
                                                <img src="{{ asset('storage/' . $detail->barang->gambar) }}" alt="{{ $detail->barang->nama }}" class="rounded" style="width: 40px; height: 40px; object-fit: cover;">
                                            @else
                                                <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                    <i class="bi bi-image text-muted small"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="fw-medium">{{ $detail->barang->nama }}</div>
                                            <small class="text-muted">{{ $detail->jumlah }}x</small>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-md-end">
                                <div class="mb-2">
                                    <strong>Periode:</strong><br>
                                    <small class="text-muted">
                                        {{ \Carbon\Carbon::parse($order->tanggal_pinjam)->format('d M') }} - 
                                        {{ \Carbon\Carbon::parse($order->tanggal_kembali)->format('d M Y') }}
                                        ({{ $order->lama_hari }} hari)
                                    </small>
                                </div>
                                <div class="mb-2">
                                    <strong>Total:</strong><br>
                                    <span class="h6 text-primary">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                                </div>
                                <div class="mb-2">
                                    <small class="text-muted">{{ ucfirst($order->pembayaran) }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    @if($order->status == 'belum dikembalikan')
                    <div class="alert alert-warning mt-3 mb-0">
                        <i class="bi bi-clock"></i>
                        <strong>Pengingat:</strong> Barang harus dikembalikan pada {{ \Carbon\Carbon::parse($order->tanggal_kembali)->format('d M Y') }}
                    </div>
                    @else
                    <div class="alert alert-success mt-3 mb-0">
                        <i class="bi bi-check-circle"></i>
                        <strong>Selesai:</strong> Peminjaman telah selesai
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
    
    <div class="text-center mt-4">
        <a href="{{ route('peminjaman.index') }}" class="btn btn-primary">
            <i class="bi bi-arrow-left"></i> Kembali ke Beranda
        </a>
    </div>
    @endif
</div>
@endsection
