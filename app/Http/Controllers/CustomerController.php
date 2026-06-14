<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\Review;
use App\Models\Produk; 

class CustomerController extends Controller
{
    // 1. Menghandle tombol Tambah ke Keranjang
    public function tambahKeranjang(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);
        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "name" => $produk->nama_produk, 
                "quantity" => 1,
                "price" => $produk->harga,
                "image" => null 
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    // 2. Menampilkan halaman keranjang dengan data session
    public function keranjang()
    {
        $cart = session()->get('cart', []);
        return view('customer.keranjang.index', compact('cart'));
    }

    // 3. Menampilkan halaman checkout (Method GET)
    public function checkout()
    {
        $cart = session()->get('cart', []);
        return view('customer.checkout.index', compact('cart'));
    }

    // 4. Memproses pembelian & potong stok (Method POST)
    public function prosesCheckout(Request $request)
    {
        $cart = session()->get('cart', []);

        if (!$cart) {
            return redirect()->back()->with('error', 'Keranjang belanja kosong!');
        }

        $total = 0;
        foreach ($cart as $id => $item) {
            $total += $item['price'] * $item['quantity'];

            // POTONG STOK OTOMATIS
            $produkReal = Produk::find($id);
            if ($produkReal) {
                if ($produkReal->stok < $item['quantity']) {
                    return redirect()->back()->with('error', 'Stok produk ' . $produkReal->nama_produk . ' tidak mencukupi!');
                }
                $produkReal->stok = $produkReal->stok - $item['quantity'];
                $produkReal->save();
            }
        }

        // AMAN: Langsung tembak DB via Query Builder biar lolos MassAssignmentException
        DB::table('orders')->insert([
            'user_id' => Auth::id(),
            'seller_id' => 2, // Menggunakan ID Seller hasil buat di database tadi
            'total_price' => $total, 
            'status' => 'pending', 
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        session()->forget('cart');

        return redirect()->route('customer.pesanan.index')->with('success', 'Pesanan berhasil dibuat!');
    }

    // 5. Tracking Pesanan Saya (EPIC 5)
    public function pesanan()
    {
        $orders = Order::where('user_id', Auth::id())->latest()->get();
        return view('customer.pesanan saya.index', compact('orders'));
    }

    // 6. Riwayat Pembelian
    public function riwayatPembelian()
    {
        $riwayat = Order::where('user_id', Auth::id())->latest()->get();
        return view('customer.riwayat.index', compact('riwayat'));
    }

  // 7. Menampilkan halaman Ulasan Customer
    public function ulasanCustomer()
    {
        $ulasan = Review::where('user_id', Auth::id())->latest()->get();
        
        // POTONG JALURNYA LANGSUNG KE FILE: ulasan.blade.php
        return view('customer.ulasan.index', compact('ulasan'));
    }

    // PASTIKAN KODE INI ADA DI BAWAHNYA:
    public function simpanUlasan(Request $request)
    {
        $request->validate([
            'rating' => 'required|numeric|min:1|max:5',
            'komentar' => 'required|string',
        ]);

        // Kirim data ulasan langsung ke database
        DB::table('reviews')->insert([
            'user_id' => Auth::id(),
            'seller_id' => 2, // Sesuai ID seller terdaftar di database tadi
            'rating' => $request->rating,
            'komentar' => $request->komentar,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Ulasan berhasil dikirim!');
    }

    // 8. Profil Customer
    public function profilCustomer()
    {
        $user = Auth::user();
        return view('customer.profil.index', compact('user'));
    }

    // 9. Pengaturan Customer
    public function pengaturanCustomer()
    {
        $user = Auth::user();
        return view('customer.pengaturan.index', compact('user'));
    }
}