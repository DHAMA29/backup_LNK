@extends('layouts.marketplace')

@section('content')
<!-- Hero Section - Simplified -->
<section class="hero-modern">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 mx-auto text-center">
                <div class="animate-fade-in-up">
                    <h1 class="display-4 fw-bold text-white mb-4">
                        Sewa Produk Berkualitas dengan 
                        <span class="text-warning">Mudah & Terpercaya</span>
                    </h1>
                    <p class="lead text-light mb-4">
                        Platform penyewaan terlengkap dengan {{ $totalBarang }}+ produk berkualitas untuk segala kebutuhan Anda
                    </p>
                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <div class="input-group input-group-lg">
                                <input type="text" class="form-control search-bar-modern" 
                                       placeholder="Cari produk yang ingin disewa..." id="heroSearch">
                                <button class="btn btn-warning fw-bold" type="button">
                                    <i class="fas fa-search me-2"></i>Cari Sekarang
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quick Stats -->
<section class="py-4 bg-light">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-4">
                <div class="d-flex align-items-center justify-content-center">
                    <i class="fas fa-box text-primary me-2 fs-4"></i>
                    <div>
                        <h5 class="mb-0">{{ $totalBarang }}+</h5>
                        <small class="text-muted">Produk Tersedia</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="d-flex align-items-center justify-content-center">
                    <i class="fas fa-users text-success me-2 fs-4"></i>
                    <div>
                        <h5 class="mb-0">{{ $totalCustomers }}+</h5>
                        <small class="text-muted">Pelanggan Puas</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="d-flex align-items-center justify-content-center">
                    <i class="fas fa-check-circle text-warning me-2 fs-4"></i>
                    <div>
                        <h5 class="mb-0">{{ $totalOrders }}+</h5>
                        <small class="text-muted">Transaksi Sukses</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories - Simplified -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h3 class="fw-bold mb-3">Kategori Produk</h3>
                <p class="text-muted">Pilih kategori sesuai kebutuhan Anda</p>
            </div>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="row g-3">
                    @foreach($jenisBarang as $jenis)
                    <div class="col-md-6 col-lg-3">
                        <div class="card border-0 shadow-sm h-100 category-card-simple" data-category="{{ $jenis->id }}">
                            <div class="card-body text-center p-4">
                                <div class="mb-3">
                                    <i class="fas fa-layer-group text-primary" style="font-size: 2rem;"></i>
                                </div>
                                <h6 class="fw-bold mb-1">{{ $jenis->nama }}</h6>
                                <small class="text-muted">{{ $jenis->barang_count ?? 0 }} produk</small>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Products Section - Focus Area -->
<section class="py-5" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);">
    <div class="container">
        <div class="row align-items-center mb-4">
            <div class="col-lg-6">
                <h3 class="fw-bold mb-2">Produk Unggulan</h3>
                <p class="text-muted mb-0">Koleksi terbaik dan paling diminati</p>
            </div>
            <div class="col-lg-6">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                    <input type="radio" class="btn-check" name="categoryFilter" id="all" autocomplete="off" checked>
                    <label class="btn btn-outline-primary btn-sm" for="all">Semua</label>
                    
                    @foreach($jenisBarang->take(3) as $jenis)
                    <input type="radio" class="btn-check" name="categoryFilter" id="category-{{ $jenis->id }}" autocomplete="off">
                    <label class="btn btn-outline-primary btn-sm" for="category-{{ $jenis->id }}">{{ Str::limit($jenis->nama, 10) }}</label>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="row g-4" id="productGrid">
            @forelse($barang as $item)
            <div class="col-lg-3 col-md-6 product-item" data-category="category-{{ $item->jenis_barang_id }}">
                <div class="card border-0 shadow-sm h-100 product-card-simple">
                    <div class="position-relative overflow-hidden">
                        @if($item->gambar)
                            <img src="{{ asset('storage/' . $item->gambar) }}" class="card-img-top product-image-simple" alt="{{ $item->nama }}">
                        @else
                            <div class="card-img-top product-image-simple d-flex align-items-center justify-content-center bg-light">
                                <i class="fas fa-image text-muted" style="font-size: 2.5rem;"></i>
                            </div>
                        @endif
                        
                        <!-- Status Badges -->
                        <div class="position-absolute top-0 end-0 p-2">
                            @if($item->stok < 5 && $item->stok > 0)
                                <span class="badge bg-warning text-dark small">Terbatas</span>
                            @elseif($item->stok == 0)
                                <span class="badge bg-danger small">Habis</span>
                            @else
                                <span class="badge bg-success small">Tersedia</span>
                            @endif
                        </div>
                        
                        <!-- Wishlist Button -->
                        <div class="position-absolute top-0 start-0 p-2">
                            <button class="btn btn-sm btn-light rounded-circle wishlist-btn" onclick="toggleWishlist({{ $item->id }}, event)" title="Tambah ke favorit">
                                <i class="far fa-heart"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="card-body p-3">
                        <div class="mb-2">
                            <h6 class="fw-bold mb-1 text-truncate">{{ $item->nama }}</h6>
                            <small class="text-muted">{{ $item->jenisBarang->nama }}</small>
                        </div>
                        
                        @if($item->deskripsi)
                        <p class="text-muted small mb-3 description-text">{{ Str::limit($item->deskripsi, 60) }}</p>
                        @endif
                        
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <div class="fw-bold text-primary">Rp {{ number_format($item->harga_hari, 0, ',', '.') }}</div>
                                <small class="text-muted">per hari</small>
                            </div>
                            <div class="text-end">
                                <small class="text-muted">Stok: {{ $item->stok }}</small>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <div class="btn-group">
                                <a href="{{ route('peminjaman.show', $item->id) }}" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-eye me-1"></i>Detail
                                </a>
                                @if($item->stok > 0)
                                <button type="button" class="btn btn-primary btn-sm" onclick="addToCart({{ $item->id }})">
                                    <i class="fas fa-cart-plus me-1"></i>Sewa
                                </button>
                                @else
                                <button type="button" class="btn btn-secondary btn-sm" disabled>
                                    <i class="fas fa-times me-1"></i>Habis
                                </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-box-open text-muted" style="font-size: 4rem;"></i>
                    </div>
                    <h4 class="text-muted mb-2">Belum Ada Produk</h4>
                    <p class="text-muted">Produk akan segera hadir. Silakan kembali lagi nanti.</p>
                </div>
            </div>
            @endforelse
        </div>
        
        @if($barang->count() >= 8)
        <div class="text-center mt-5">
            <button type="button" class="btn btn-outline-primary btn-lg" onclick="loadMoreProducts()">
                <i class="fas fa-plus me-2"></i>Muat Lebih Banyak
            </button>
        </div>
        @endif
    </div>
</section>

<!-- Why Choose Us - Simplified -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <h3 class="fw-bold mb-4">Mengapa Memilih LonikaRent?</h3>
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="text-center">
                            <div class="bg-success bg-opacity-10 rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                <i class="fas fa-shield-alt text-success fs-4"></i>
                            </div>
                            <h6 class="fw-bold">100% Terpercaya</h6>
                            <small class="text-muted">Transaksi aman dan terjamin</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center">
                            <div class="bg-primary bg-opacity-10 rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                <i class="fas fa-bolt text-primary fs-4"></i>
                            </div>
                            <h6 class="fw-bold">Proses Cepat</h6>
                            <small class="text-muted">Booking hingga penyewaan</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center">
                            <div class="bg-warning bg-opacity-10 rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                <i class="fas fa-headset text-warning fs-4"></i>
                            </div>
                            <h6 class="fw-bold">Support 24/7</h6>
                            <small class="text-muted">Siap membantu kapan saja</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Product filtering by category
    $('input[name="categoryFilter"]').change(function() {
        const selectedCategory = $(this).attr('id');
        const $products = $('.product-item');
        
        $products.fadeOut(200, function() {
            if (selectedCategory === 'all') {
                $products.fadeIn(200);
            } else {
                $products.filter('[data-category="' + selectedCategory + '"]').fadeIn(200);
            }
        });
    });
    
    // Category card click to filter
    $('.category-card-simple[data-category]').click(function() {
        const categoryId = $(this).data('category');
        $('#category-' + categoryId).prop('checked', true).trigger('change');
        
        $('html, body').animate({
            scrollTop: $('#productGrid').offset().top - 100
        }, 800);
    });
    
    // Product search
    $('#heroSearch, #searchInput').on('input', function() {
        const searchTerm = $(this).val().toLowerCase();
        const $products = $('.product-item');
        
        $products.each(function() {
            const productName = $(this).find('h6').text().toLowerCase();
            const productDesc = $(this).find('.description-text').text().toLowerCase();
            
            if (productName.includes(searchTerm) || productDesc.includes(searchTerm)) {
                $(this).fadeIn(200);
            } else {
                $(this).fadeOut(200);
            }
        });
        
        // Sync search inputs
        const otherSearchInput = $(this).attr('id') === 'heroSearch' ? '#searchInput' : '#heroSearch';
        $(otherSearchInput).val($(this).val());
    });
    
    // Wishlist toggle with improved feedback
    window.toggleWishlist = function(itemId, event) {
        const button = event.target.closest('button');
        const icon = button.querySelector('i');
        let wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
        let wishlistCount = parseInt(localStorage.getItem('wishlist_count') || '0');
        
        if (wishlist.includes(itemId)) {
            // Remove from wishlist
            wishlist = wishlist.filter(id => id !== itemId);
            wishlistCount = Math.max(0, wishlistCount - 1);
            icon.classList.remove('fas');
            icon.classList.add('far');
            button.classList.remove('btn-danger');
            button.classList.add('btn-light');
            showNotification('Dihapus dari favorit', 'warning');
        } else {
            // Add to wishlist
            wishlist.push(itemId);
            wishlistCount += 1;
            icon.classList.remove('far');
            icon.classList.add('fas');
            button.classList.remove('btn-light');
            button.classList.add('btn-danger');
            showNotification('Ditambahkan ke favorit', 'success');
        }
        
        // Update localStorage
        localStorage.setItem('wishlist', JSON.stringify(wishlist));
        localStorage.setItem('wishlist_count', wishlistCount);
        
        // Update navbar wishlist count
        if (typeof updateWishlistCount === 'function') {
            updateWishlistCount();
        }
    };
    
    // Load more products function
    window.loadMoreProducts = function() {
        showNotification('Fitur muat lebih banyak akan segera hadir!', 'info');
    };
    
    // Initialize wishlist icons on page load
    function initializeWishlistIcons() {
        const wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
        wishlist.forEach(itemId => {
            const button = document.querySelector(`.wishlist-btn[onclick*="toggleWishlist(${itemId})"]`);
            if (button) {
                const icon = button.querySelector('i');
                icon.classList.remove('far');
                icon.classList.add('fas');
                button.classList.remove('btn-light');
                button.classList.add('btn-danger');
            }
        });
    }
    
    // Initialize on page load
    initializeWishlistIcons();
    
    // Smooth scrolling for anchor links
    $('a[href^="#"]').click(function(e) {
        e.preventDefault();
        const target = $($(this).attr('href'));
        if (target.length) {
            $('html, body').animate({
                scrollTop: target.offset().top - 80
            }, 800);
        }
    });
    
    // Add to cart function
    window.addToCart = function(itemId, quantity = 1) {
        let cart = JSON.parse(localStorage.getItem('cart') || '[]');
        let found = false;
        cart = cart.map(item => {
            if (item.id === itemId) {
                found = true;
                return { id: itemId, quantity: item.quantity + quantity };
            }
            return item;
        });
        if (!found) {
            cart.push({ id: itemId, quantity });
        }
        localStorage.setItem('cart', JSON.stringify(cart));
        showNotification('Produk berhasil ditambahkan ke keranjang!', 'success');
        if (typeof updateCartCount === 'function') {
            updateCartCount();
        }
    }
});
</script>
@endpush
