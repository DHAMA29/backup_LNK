@extends('layouts.marketplace')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="text-center mb-5">
                <div class="mb-4">
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 5rem;"></i>
                </div>
                <h1 class="h2 text-success">Pesanan Berhasil!</h1>
                <p class="lead text-muted">Terima kasih! Pesanan Anda telah berhasil diproses.</p>
            </div>
            
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-receipt"></i> Detail Pesanan #{{ $peminjaman->id }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6>Data Peminjam:</h6>
                            <p class="mb-1"><strong>{{ $peminjaman->peminjam->nama }}</strong></p>
                            <p class="mb-1">{{ $peminjaman->peminjam->email }}</p>
                            <p class="mb-1">{{ $peminjaman->peminjam->telepon }}</p>
                            <p class="mb-0">{{ $peminjaman->peminjam->alamat }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6>Periode Peminjaman:</h6>
                            <p class="mb-1"><strong>Mulai:</strong> {{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d M Y') }}</p>
                            <p class="mb-1"><strong>Kembali:</strong> {{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d M Y') }}</p>
                            <p class="mb-1"><strong>Durasi:</strong> {{ $peminjaman->lama_hari }} hari</p>
                            <p class="mb-0"><strong>Pembayaran:</strong> 
                                <span class="badge bg-info">{{ ucfirst($peminjaman->pembayaran) }}</span>
                            </p>
                        </div>
                    </div>
                    
                    <h6>Barang yang Dipinjam:</h6>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Barang</th>
                                    <th>Harga/Hari</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($peminjaman->detail as $detail)
                                <tr>
                                    <td>{{ $detail->barang->nama }}</td>
                                    <td>Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                                    <td>{{ $detail->jumlah }}</td>
                                    <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="3">Total</th>
                                    <th>Rp {{ number_format($peminjaman->total_harga, 0, ',', '.') }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    <div class="alert alert-info mt-4">
                        <h6><i class="bi bi-info-circle"></i> Informasi Penting:</h6>
                        <ul class="mb-0">
                            <li>Silakan hubungi kami untuk mengatur pengambilan barang</li>
                            <li>Barang harus dikembalikan tepat waktu sesuai tanggal yang disepakati</li>
                            <li>Simpan nomor pesanan ini untuk referensi</li>
                            <li>Pembayaran harus dilunasi sebelum barang diserahkan</li>
                        </ul>
                    </div>
                    
                    <div class="d-flex gap-2 justify-content-center mt-4">
                        <a href="{{ route('peminjaman.index') }}" class="btn btn-primary">
                            <i class="bi bi-house"></i> Kembali ke Beranda
                        </a>
                        <a href="{{ route('peminjaman.orders') }}" class="btn btn-outline-primary">
                            <i class="bi bi-list-ul"></i> Lihat Semua Pesanan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
