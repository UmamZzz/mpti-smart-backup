<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function indexSeller() {
        $users = User::where('role', 'seller')->get();
        return view('admin.users.index', ['users' => $users, 'title' => 'Daftar Seller']);
    }

    public function indexCustomer() {
        $users = User::where('role', 'customer')->get();
        return view('admin.users.index', ['users' => $users, 'title' => 'Daftar Customer']);
    }
}
