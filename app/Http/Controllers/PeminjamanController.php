<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\JenisBarang;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use App\Models\Peminjam;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PeminjamanController extends Controller
{
    public function index()
    {
        $barang = Barang::with('jenisBarang')->get(); // Load relasi
        $jenisBarang = JenisBarang::withCount('barang')->get(); // Load count
        $totalBarang = Barang::count();
        $totalCustomers = Peminjam::count();
        $totalOrders = Peminjaman::count();
        
        return view('peminjaman.index', compact(
            'barang', 
            'jenisBarang', 
            'totalBarang', 
            'totalCustomers',
            'totalOrders'
        ));
    }

    public function show($id)
    {
        $barang = Barang::with('jenisBarang')->findOrFail($id);
        return view('peminjaman.detail', compact('barang'));
    }

    public function cart()
    {
        $cartItems = session()->get('cart', []);
        return view('peminjaman.cart', compact('cartItems'));
    }

    public function cartCount()
    {
        try {
            $cart = session()->get('cart', []);
            $totalItems = 0;
            
            foreach ($cart as $item) {
                $totalItems += $item['quantity'];
            }
            
            Log::info('Cart count requested:', [
                'session_id' => session()->getId(),
                'cart_items' => count($cart),
                'total_quantity' => $totalItems,
                'cart_data' => $cart
            ]);
            
            return response()->json([
                'count' => $totalItems,
                'items' => count($cart),
                'debug' => [
                    'session_id' => session()->getId(),
                    'cart' => $cart
                ]
            ]);
            
        } catch (\Exception $e) {
            Log::error('Cart count error:', [
                'message' => $e->getMessage()
            ]);
            
            return response()->json([
                'count' => 0,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function addToCart(Request $request)
    {
        try {
            // Debug logging
            Log::info('Add to cart request:', [
                'barang_id' => $request->barang_id,
                'quantity' => $request->quantity,
                'session_id' => session()->getId()
            ]);

            $request->validate([
                'barang_id' => 'required|integer|exists:barang,id',
                'quantity' => 'required|integer|min:1'
            ]);

            $barang = Barang::findOrFail($request->barang_id);
            $cart = session()->get('cart', []);
            
            $cartItemId = $request->barang_id;
            
            // Debug current cart
            Log::info('Current cart before add:', $cart);
            
            if (isset($cart[$cartItemId])) {
                $cart[$cartItemId]['quantity'] += $request->quantity;
            } else {
                $cart[$cartItemId] = [
                    'id' => $barang->id,
                    'nama' => $barang->nama,
                    'harga' => $barang->harga_hari,
                    'quantity' => (int)$request->quantity,
                    'image' => $barang->gambar ?? 'placeholder.jpg'
                ];
            }
            
            session()->put('cart', $cart);
            session()->save(); // Force session save
            
            // Debug cart after save
            Log::info('Cart after save:', session()->get('cart', []));
            
            return response()->json([
                'success' => true,
                'message' => 'Barang berhasil ditambahkan ke keranjang',
                'cart_count' => array_sum(array_column($cart, 'quantity')),
                'debug' => [
                    'session_id' => session()->getId(),
                    'cart_items' => count($cart)
                ]
            ]);
            
        } catch (\Exception $e) {
            Log::error('Add to cart error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function removeFromCart($id)
    {
        $cart = session()->get('cart', []);
        
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        
        return redirect()->route('peminjaman.cart')->with('success', 'Barang berhasil dihapus dari keranjang');
    }

    public function checkout()
    {
        $cartItems = session()->get('cart', []);
        
        if (empty($cartItems)) {
            return redirect()->route('peminjaman.cart')->with('error', 'Keranjang kosong');
        }
        
        return view('peminjaman.checkout', compact('cartItems'));
    }

    public function processCheckout(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email',
            'telepon' => 'required|string',
            'alamat' => 'required|string',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after:tanggal_pinjam',
            'pembayaran' => 'required|in:cash,transfer,ewallet'
        ]);

        $cartItems = session()->get('cart', []);
        
        if (empty($cartItems)) {
            return redirect()->route('peminjaman.cart')->with('error', 'Keranjang kosong');
        }

        DB::beginTransaction();
        
        try {
            // Create or find peminjam
            $peminjam = Peminjam::firstOrCreate(
                ['email' => $request->email],
                [
                    'nama' => $request->nama,
                    'telepon' => $request->telepon,
                    'alamat' => $request->alamat,
                ]
            );

            // Calculate duration
            $tanggalPinjam = \Carbon\Carbon::parse($request->tanggal_pinjam);
            $tanggalKembali = \Carbon\Carbon::parse($request->tanggal_kembali);
            $lamaDays = $tanggalPinjam->diffInDays($tanggalKembali) + 1;

            // Calculate total
            $totalHarga = 0;
            foreach ($cartItems as $item) {
                $totalHarga += $item['harga'] * $item['quantity'] * $lamaDays;
            }

            // Create peminjaman
            $peminjaman = Peminjaman::create([
                'peminjam_id' => $peminjam->id,
                'tanggal_pinjam' => $request->tanggal_pinjam,
                'tanggal_kembali' => $request->tanggal_kembali,
                'lama_hari' => $lamaDays,
                'total_harga' => $totalHarga,
                'pembayaran' => $request->pembayaran,
                'status' => 'belum dikembalikan'
            ]);

            // Create detail peminjaman
            foreach ($cartItems as $item) {
                DetailPeminjaman::create([
                    'peminjaman_id' => $peminjaman->id,
                    'barang_id' => $item['id'],
                    'jumlah' => $item['quantity'],
                    'harga' => $item['harga'],
                    'subtotal' => $item['harga'] * $item['quantity'] * $lamaDays
                ]);

                // Update stock
                $barang = Barang::find($item['id']);
                $barang->decrement('stok', $item['quantity']);
            }

            DB::commit();
            
            // Clear cart
            session()->forget('cart');
            
            return redirect()->route('peminjaman.success', $peminjaman->id);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function success($id)
    {
        $peminjaman = Peminjaman::with(['peminjam', 'detail.barang'])->findOrFail($id);
        return view('peminjaman.success', compact('peminjaman'));
    }

    public function myOrders(Request $request)
    {
        $orders = collect();
        $search = $request->get('search');
        
        if (Auth::check()) {
            $query = Peminjaman::whereHas('peminjam', function($q) {
                $q->where('email', Auth::user()->email);
            })->with(['peminjam', 'detail.barang']);
            
            // Add search functionality
            if ($search) {
                $query->whereHas('peminjam', function($q) use ($search) {
                    $q->where('nama', 'like', '%' . $search . '%');
                })->orWhereHas('detail.barang', function($q) use ($search) {
                    $q->where('nama', 'like', '%' . $search . '%');
                })->orWhere('id', 'like', '%' . $search . '%');
            }
            
            $orders = $query->orderBy('created_at', 'desc')->get();
        }
        
        return view('peminjaman.orders', compact('orders', 'search'));
    }
}
