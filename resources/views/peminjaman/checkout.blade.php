@extends('layouts.marketplace')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">
        <i class="bi bi-credit-card"></i> Checkout
    </h2>
    
    @if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    
    <form method="POST" action="{{ route('peminjaman.checkout.process') }}">
        @csrf
        <div class="row">
            <div class="col-lg-8">
                <!-- Data Peminjam -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Data Peminjam</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nama" class="form-label">Nama Lengkap *</label>
                                <input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama', Auth::user()->name) }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email', Auth::user()->email) }}" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="telepon" class="form-label">No. Telepon *</label>
                                <input type="tel" class="form-control" id="telepon" name="telepon" value="{{ old('telepon') }}" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat Lengkap *</label>
                            <textarea class="form-control" id="alamat" name="alamat" rows="3" required>{{ old('alamat') }}</textarea>
                        </div>
                    </div>
                </div>
                
                <!-- Periode Peminjaman -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Periode Peminjaman</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tanggal_pinjam" class="form-label">Tanggal Mulai *</label>
                                <input type="date" class="form-control" id="tanggal_pinjam" name="tanggal_pinjam" 
                                       value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" 
                                       min="{{ date('Y-m-d') }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="tanggal_kembali" class="form-label">Tanggal Kembali *</label>
                                <input type="date" class="form-control" id="tanggal_kembali" name="tanggal_kembali" 
                                       value="{{ old('tanggal_kembali') }}" required>
                            </div>
                        </div>
                        <div class="alert alert-info">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-calendar-check me-2"></i>
                                <div>
                                    <strong>Durasi: <span id="durasi">-</span> hari</strong>
                                    <div class="small">Pastikan tanggal pengembalian sesuai dengan kebutuhan Anda</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Metode Pembayaran -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Metode Pembayaran</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="pembayaran" id="cash" value="cash" {{ old('pembayaran') == 'cash' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="cash">
                                        <i class="bi bi-cash-coin text-success"></i> Cash
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-4 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="pembayaran" id="transfer" value="transfer" {{ old('pembayaran') == 'transfer' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="transfer">
                                        <i class="bi bi-bank text-primary"></i> Transfer Bank
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-4 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="pembayaran" id="ewallet" value="ewallet" {{ old('pembayaran') == 'ewallet' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="ewallet">
                                        <i class="bi bi-phone text-info"></i> E-Wallet
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <!-- Ringkasan Pesanan -->
                <div class="card sticky-top" style="top: 100px;">
                    <div class="card-header">
                        <h5 class="mb-0">Ringkasan Pesanan</h5>
                    </div>
                    <div class="card-body">
                        @php
                            $subtotal = 0;
                        @endphp
                        
                        @foreach($cartItems as $item)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <div class="fw-medium">{{ $item['nama'] }}</div>
                                <small class="text-muted">{{ $item['quantity'] }}x Rp {{ number_format($item['harga'], 0, ',', '.') }}</small>
                            </div>
                            <div class="text-end">
                                <span class="fw-medium">Rp {{ number_format($item['harga'] * $item['quantity'], 0, ',', '.') }}</span>
                                <small class="text-muted d-block">/hari</small>
                            </div>
                        </div>
                        @php
                            $subtotal += $item['harga'] * $item['quantity'];
                        @endphp
                        @endforeach
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal per hari:</span>
                            <strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Durasi:</span>
                            <strong><span id="durasi-display">-</span> hari</strong>
                        </div>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between mb-3">
                            <span class="h5">Total:</span>
                            <span class="h5 text-primary" id="total-harga">Rp 0</span>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-check-circle"></i> Proses Pesanan
                            </button>
                            <a href="{{ route('peminjaman.cart') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali ke Keranjang
                            </a>
                        </div>
                        
                        <div class="mt-3 small text-muted">
                            <i class="bi bi-shield-check"></i> Transaksi Anda aman dan terenkripsi
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    const subtotal = {{ $subtotal }};
    
    function calculateTotal() {
        const tanggalPinjam = $('#tanggal_pinjam').val();
        const tanggalKembali = $('#tanggal_kembali').val();
        
        if (tanggalPinjam && tanggalKembali) {
            const startDate = new Date(tanggalPinjam);
            const endDate = new Date(tanggalKembali);
            const timeDiff = endDate.getTime() - startDate.getTime();
            const dayDiff = Math.ceil(timeDiff / (1000 * 3600 * 24)) + 1; // Include both start and end date
            
            if (dayDiff > 0) {
                const total = subtotal * dayDiff;
                $('#durasi').text(dayDiff);
                $('#durasi-display').text(dayDiff);
                $('#total-harga').text('Rp ' + total.toLocaleString('id-ID'));
            } else {
                $('#durasi').text('-');
                $('#durasi-display').text('-');
                $('#total-harga').text('Rp 0');
            }
        }
    }
    
    $('#tanggal_pinjam, #tanggal_kembali').on('change', calculateTotal);
    
    // Set minimum date for tanggal_kembali when tanggal_pinjam changes
    $('#tanggal_pinjam').on('change', function() {
        const selectedDate = $(this).val();
        $('#tanggal_kembali').attr('min', selectedDate);
        
        // If tanggal_kembali is before tanggal_pinjam, reset it
        if ($('#tanggal_kembali').val() && $('#tanggal_kembali').val() < selectedDate) {
            $('#tanggal_kembali').val('');
        }
        
        calculateTotal();
    });
    
    // Initial calculation
    calculateTotal();
});
</script>
@endpush
