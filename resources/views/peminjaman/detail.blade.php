@extends('layouts.marketplace')

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('peminjaman.index') }}">Home</a></li>
            <li class="breadcrumb-item active">{{ $barang->nama }}</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body p-0">
                    @if($barang->gambar)
                        <img src="{{ asset('storage/' . $barang->gambar) }}" class="img-fluid w-100" alt="{{ $barang->nama }}" style="height: 400px; object-fit: cover;">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 400px;">
                            <i class="bi bi-image text-muted" style="font-size: 5rem;"></i>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div class="ps-lg-4">
                <h1 class="h2 mb-3">{{ $barang->nama }}</h1>
                
                <div class="mb-3">
                    <span class="badge bg-primary">{{ $barang->jenisBarang->nama }}</span>
                    @if($barang->stok < 5)
                    <span class="badge bg-warning">Stok Terbatas</span>
                    @endif
                </div>
                
                <div class="mb-4">
                    <div class="h3 text-primary mb-1">Rp {{ number_format($barang->harga_hari, 0, ',', '.') }}</div>
                    <small class="text-muted">per hari</small>
                </div>
                
                <div class="mb-4">
                    <h5>Deskripsi</h5>
                    <p class="text-muted">{{ $barang->deskripsi ?: 'Deskripsi belum tersedia.' }}</p>
                </div>
                
                <div class="row mb-4">
                    <div class="col-6">
                        <strong>Stok Tersedia:</strong>
                        <span class="badge bg-success ms-2">{{ $barang->stok }} unit</span>
                    </div>
                    <div class="col-6">
                        <strong>Kategori:</strong>
                        <span class="text-muted">{{ $barang->jenisBarang->nama }}</span>
                    </div>
                </div>
                
                <form class="mb-4" onsubmit="addToCartWithQuantity(event, {{ $barang->id }})">
                    <div class="row align-items-end">
                        <div class="col-4">
                            <label for="quantity" class="form-label">Jumlah</label>
                            <input type="number" class="form-control" id="quantity" value="1" min="1" max="{{ $barang->stok }}">
                        </div>
                        <div class="col-8">
                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                <i class="bi bi-cart-plus"></i> Tambah ke Keranjang
                            </button>
                        </div>
                    </div>
                </form>
                
                <div class="d-grid gap-2">
                    <a href="{{ route('peminjaman.cart') }}" class="btn btn-outline-primary">
                        <i class="bi bi-cart3"></i> Lihat Keranjang
                    </a>
                </div>
                
                <hr class="my-4">
                
                <div class="small text-muted">
                    <h6>Informasi Penting:</h6>
                    <ul class="mb-0">
                        <li>Barang harus dikembalikan sesuai tanggal yang disepakati</li>
                        <li>Kerusakan atau kehilangan menjadi tanggung jawab peminjam</li>
                        <li>Pembayaran dilakukan di muka sebelum barang diserahkan</li>
                        <li>Hubungi customer service untuk informasi lebih lanjut</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <hr class="my-5">
    
    <!-- Related Products -->
    <div class="row">
        <div class="col-12">
            <h3 class="mb-4">Produk Serupa</h3>
            <div class="row">
                @php
                    $relatedProducts = App\Models\Barang::where('jenis_barang_id', $barang->jenis_barang_id)
                        ->where('id', '!=', $barang->id)
                        ->where('stok', '>', 0)
                        ->limit(4)
                        ->get();
                @endphp
                
                @forelse($relatedProducts as $related)
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card product-card h-100">
                        <div class="position-relative">
                            @if($related->gambar)
                                <img src="{{ asset('storage/' . $related->gambar) }}" class="card-img-top product-image" alt="{{ $related->nama }}">
                            @else
                                <div class="product-image d-flex align-items-center justify-content-center bg-light">
                                    <i class="bi bi-image text-muted" style="font-size: 2rem;"></i>
                                </div>
                            @endif
                        </div>
                        
                        <div class="card-body">
                            <h6 class="card-title">{{ $related->nama }}</h6>
                            <p class="card-text text-muted small">{{ $related->jenisBarang->nama }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong class="text-primary">Rp {{ number_format($related->harga_hari, 0, ',', '.') }}</strong>
                                    <small class="text-muted d-block">per hari</small>
                                </div>
                                <a href="{{ route('peminjaman.show', $related->id) }}" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <p class="text-muted text-center">Tidak ada produk serupa.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function addToCartWithQuantity(event, barangId) {
    event.preventDefault();
    const quantity = parseInt(document.getElementById('quantity').value);
    let cart = JSON.parse(localStorage.getItem('cart') || '[]');
    let found = false;
    cart = cart.map(item => {
        if (item.id === barangId) {
            found = true;
            return { id: barangId, quantity: item.quantity + quantity };
        }
        return item;
    });
    if (!found) {
        cart.push({ id: barangId, quantity });
    }
    localStorage.setItem('cart', JSON.stringify(cart));
    showNotification('Produk berhasil ditambahkan ke keranjang!', 'success');
    if (typeof updateCartCount === 'function') {
        updateCartCount();
    }
}
</script>
@endpush
