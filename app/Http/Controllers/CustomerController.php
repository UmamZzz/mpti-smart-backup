<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\Review;

class CustomerController extends Controller
{
    public function keranjang()
    {
        return view('customer.keranjang.index');
    }

    public function checkout()
    {
        return view('customer.checkout.index');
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