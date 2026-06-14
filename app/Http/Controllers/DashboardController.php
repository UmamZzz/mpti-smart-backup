<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Produk;
use App\Models\User;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\Review;

class DashboardController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Dashboard Admin
    |--------------------------------------------------------------------------
    */
    public function admin()
    {
        $data = [
            'totalProduk'    => Produk::count(),
            'totalUser'      => User::count(),
            'totalSeller'    => User::where('role', 'seller')->count(),
            'totalCustomer'  => User::where('role', 'customer')->count(),
            'totalOrder'     => Order::count(),
            'totalRevenue'   => Order::sum('total_price'),
            'recentOrders'   => Order::latest()->take(5)->get(),
            'allProducts'    => Produk::all(),
        ];

        return view('admin.dashboard', $data);
    }

    /*
    |--------------------------------------------------------------------------
    | Dashboard Seller
    |--------------------------------------------------------------------------
    */
    public function seller()
    {
        $user = Auth::user();

        $recentOrders = Order::where('seller_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $allProducts = Produk::where('user_id', $user->id)->get();

        $totalPendapatan = Order::where('seller_id', $user->id)
            ->sum('total_price');

        $produkHampirHabis = Produk::where('user_id', $user->id)
            ->where('stok', '<=', 5)
            ->count();

        // Rating sementara
        $ratingToko = 5.0;

        $data = [
            'totalProduk'       => $allProducts->count(),
            'recentOrders'      => $recentOrders,
            'allProducts'       => $allProducts,
            'totalPendapatan'   => $totalPendapatan,
            'produkHampirHabis' => $produkHampirHabis,
            'ratingToko'        => $ratingToko,
        ];

        return view('seller.dashboard', $data);
    }

    /*
    |--------------------------------------------------------------------------
    | Riwayat Penjualan
    |--------------------------------------------------------------------------
    */
   public function penjualan(Request $request)
{
    $user = Auth::user();

    $dari = $request->dari;
    $sampai = $request->sampai;

    $query = Order::where(
        'seller_id',
        $user->id
    );

    if ($dari && $sampai) {

        $query->whereBetween(
            'created_at',
            [
                $dari . ' 00:00:00',
                $sampai . ' 23:59:59'
            ]
        );
    }

    $penjualan = $query
        ->latest()
        ->get();

    return view(
        'seller.penjualan.index',
        compact(
            'penjualan',
            'dari',
            'sampai'
        )
    );
}

    /*
    |--------------------------------------------------------------------------
    | Pendapatan
    |--------------------------------------------------------------------------
    */
    public function pendapatan()
    {
        $user = Auth::user();

        // Hari Ini
        $hariIni = Order::where('seller_id', $user->id)
            ->whereDate('created_at', Carbon::today())
            ->sum('total_price');

        // Minggu Ini
        $mingguIni = Order::where('seller_id', $user->id)
            ->whereBetween('created_at', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek()
            ])
            ->sum('total_price');

        // Bulan Ini
        $bulanIni = Order::where('seller_id', $user->id)
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->sum('total_price');

        // Total Pendapatan
        $totalPendapatan = Order::where('seller_id', $user->id)
            ->sum('total_price');

        // Total Pesanan
        $totalPesanan = Order::where('seller_id', $user->id)
            ->count();

        // Pesanan Selesai
        $pesananSelesai = Order::where('seller_id', $user->id)
            ->where('status', 'selesai')
            ->count();

        // Rata-rata
        $rataRataPesanan = $totalPesanan > 0
            ? $totalPendapatan / $totalPesanan
            : 0;

        return view(
            'seller.pendapatan.index',
            compact(
                'hariIni',
                'mingguIni',
                'bulanIni',
                'totalPendapatan',
                'totalPesanan',
                'pesananSelesai',
                'rataRataPesanan'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Pesanan Masuk
    |--------------------------------------------------------------------------
    */
 public function pesanan(Request $request)
{
    $user = Auth::user();

    $status = $request->status;

    $query = Order::where('seller_id', $user->id);

    if ($status) {
        $query->where('status', $status);
    }

    $pesanan = $query->latest()->get();

    return view(
        'seller.pesanan.index',
        compact('pesanan', 'status')
    );
}
    /*
    |--------------------------------------------------------------------------
    | Ulasan Toko
    |--------------------------------------------------------------------------
    */
    public function ulasan()
{
    $user = Auth::user();

    $ulasan = Review::where(
        'seller_id',
        $user->id
    )
    ->with([
        'user',
        'produk'
    ])
    ->latest()
    ->get();

    return view(
        'seller.ulasan.index',
        compact('ulasan')
    );
}

    /*
    |--------------------------------------------------------------------------
    | Profil Toko
    |--------------------------------------------------------------------------
    */
    public function profilToko()
    {
        return view('seller.profil.index');
    }

    /*
    |--------------------------------------------------------------------------
    | Laporan Penjualan
    |--------------------------------------------------------------------------
    */
    public function laporan()
    {
        $user = Auth::user();

        $laporan = Order::where('seller_id', $user->id)
            ->latest()
            ->get();

        return view('seller.laporan.index', compact('laporan'));
    }
       /*
|--------------------------------------------------------------------------
| Update Password
|--------------------------------------------------------------------------
*/
public function updatePassword(Request $request)
{
    $request->validate([
        'password_lama' => 'required',
        'password_baru' => 'required|min:8|confirmed',
    ]);

    $user = User::find(Auth::id());

    if (!Hash::check(
        $request->password_lama,
        $user->password
    )) {

        return back()->with(
            'error',
            'Password lama salah'
        );
    }

    $user->password = Hash::make(
        $request->password_baru
    );

    $user->save();

    return back()->with(
        'success',
        'Password berhasil diubah'
    );
}

/*
|--------------------------------------------------------------------------
| Update Email
|--------------------------------------------------------------------------
*/
public function updateEmail(Request $request)
{
    $request->validate([
        'email' => 'required|email|unique:users,email'
    ]);

    $user = User::find(Auth::id());

    $user->email = $request->email;

    $user->save();

    return back()->with(
        'success',
        'Email berhasil diperbarui'
    );
}

/*
|--------------------------------------------------------------------------
| Simpan Rekening / E-Wallet
|--------------------------------------------------------------------------
*/
public function updateRekening(Request $request)
{
    $request->validate([
        'nama_bank' => 'required',
        'nomor_rekening' => 'required',
        'atas_nama' => 'required'
    ]);

    $user = User::find(Auth::id());

    $user->update([
        'nama_bank' => $request->nama_bank,
        'nomor_rekening' => $request->nomor_rekening,
        'atas_nama' => $request->atas_nama
    ]);

    return redirect()
        ->back()
        ->with(
            'success',
            'Data rekening berhasil disimpan'
        );
}

/*
|--------------------------------------------------------------------------
| Logout Semua Perangkat
|--------------------------------------------------------------------------
*/
public function logoutSemuaPerangkat(Request $request)
{
    $request->validate([
        'password' => 'required'
    ]);

    Auth::logoutOtherDevices(
        $request->password
    );

    return back()->with(
        'success',
        'Berhasil keluar dari semua perangkat'
    );
}
    public function pengaturan()
        
{
    $user = Auth::user();

    return view(
        'seller.pengaturan.index',
        compact('user')

        
    );
}

    /*
    |--------------------------------------------------------------------------
    | Dashboard Customer
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        return view('customer.dashboard');
    }
}