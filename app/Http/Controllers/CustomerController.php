<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\Review;
use App\Models\Produk; // Tambahan: Agar controller bisa membaca tabel produk

class CustomerController extends Controller
{
    // 1. FUNGSI BARU: Menghandle tombol Tambah ke Keranjang
    public function tambahKeranjang(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);
        $cart = session()->get('cart', []);

        // Jika produk sudah ada di keranjang, tambah jumlahnya
        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            // Jika belum ada, masukkan data baru (sesuaikan kolom database kelompokmu)
          $cart[$id] = [
    "name" => $produk->nama_produk, 
    "quantity" => 1,
    "price" => $produk->harga,
    "image" => null // sementara null dulu jika di tabel belum ada kolom foto produk
];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    // 2. MODIFIKASI: Menampilkan halaman keranjang dengan data session
    public function keranjang()
    {
        $cart = session()->get('cart', []);
        return view('customer.keranjang.index', compact('cart'));
    }

   public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);

        // JIKA TOMBOL "BUAT PESANAN" DIKLIK (Method POST)
        if ($request->isMethod('post')) {
            if (!$cart) {
                return redirect()->back()->with('error', 'Keranjang belanja kosong!');
            }

            $total = 0;
            foreach ($cart as $item) {
                $total += $item['price'] * $item['quantity'];
            }

            // Simpan ke database
            Order::create([
                'user_id' => Auth::id(),
                'total_harga' => $total,
                'status' => 'pending',
            ]);

            // Kosongkan keranjang
            session()->forget('cart');

            return redirect()->route('customer.dashboard')->with('success', 'Pesanan berhasil dibuat!');
        }

        // JIKA HANYA MEMBUKA HALAMAN CHECKOUT (Method GET)
        return view('customer.checkout.index', compact('cart'));
    }

    public function pesanan()
    {
        return view('customer.pesanan.index');
    }

    public function riwayatPembelian()
    {
        $riwayat = Order::where(
            'user_id',
            Auth::id()
        )
        ->latest()
        ->get();

        return view(
            'customer.riwayat.index',
            compact('riwayat')
        );
    }

    public function ulasanCustomer()
    {
        $ulasan = Review::where(
            'user_id',
            Auth::id()
        )
        ->latest()
        ->get();

        return view(
            'customer.ulasan.index',
            compact('ulasan')
        );
    }

    public function profilCustomer()
    {
        $user = Auth::user();

        return view(
            'customer.profil.index',
            compact('user')
        );
    }

    public function pengaturanCustomer()
    {
        $user = Auth::user();

        return view(
            'customer.pengaturan.index',
            compact('user')
        );
    }
}