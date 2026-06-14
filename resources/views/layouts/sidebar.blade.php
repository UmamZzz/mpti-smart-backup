<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('dashboard') }}">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-shopping-cart"></i>
        </div>
        <div class="sidebar-brand-text mx-3">S-MART</div>
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">Menu</div>

    @auth
        @if(auth()->user()->role === 'admin')
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUser" aria-expanded="true" aria-controls="collapseUser">
                    <i class="fas fa-fw fa-users"></i>
                    <span>Manajemen User</span>
                </a>
                <div id="collapseUser" class="collapse" aria-labelledby="headingUser" data-parent="#accordionSidebar">
                    <div class="collapse-inner" style="background-color: transparent;">
                        <a class="collapse-item" 
                           style="color: #fff; border-bottom: 1px solid rgba(255,255,255,0.15); border-top: 1px solid rgba(255,255,255,0.15); transition: none !important;" 
                           onmouseover="this.style.backgroundColor='rgba(255,255,255,0.1)'" 
                           onmouseout="this.style.backgroundColor='transparent'"
                           href="{{ route('admin.users.seller') }}">Data Seller</a>
                        <a class="collapse-item" 
                           style="color: #fff; border-bottom: 1px solid rgba(255,255,255,0.15); transition: none !important;" 
                           onmouseover="this.style.backgroundColor='rgba(255,255,255,0.1)'" 
                           onmouseout="this.style.backgroundColor='transparent'"
                           href="{{ route('admin.users.customer') }}">Data Customer</a>
                    </div>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.produk.index') }}">
                    <i class="fas fa-fw fa-box-open"></i>
                    <span>Kelola Semua Produk</span>
                </a>
            </li>
        @endif

       @if(auth()->user()->role === 'seller')

    <!-- Produk -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('seller.produk.index') }}">
            <i class="fas fa-fw fa-store"></i>
            <span>Produk Saya</span>
        </a>
    </li>

    <!-- Pesanan Masuk -->
<li class="nav-item">
    <a class="nav-link" href="{{ route('seller.pesanan') }}">
        <i class="fas fa-fw fa-shopping-cart"></i>
        <span>Pesanan Masuk</span>
    </a>
</li>

    <!-- Riwayat Penjualan -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('seller.penjualan') }}">
            <i class="fas fa-fw fa-shopping-bag"></i>
            <span>Riwayat Penjualan</span>
        </a>
    </li>

    <!-- Pendapatan -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('seller.pendapatan') }}">
            <i class="fas fa-fw fa-wallet"></i>
            <span>Pendapatan</span>
        </a>
    </li>

    <!-- Ulasan -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('seller.ulasan') }}">
            <i class="fas fa-fw fa-star"></i>
            <span>Ulasan</span>
        </a>
    </li>

    <!-- Profil Toko -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('seller.profil') }}">
            <i class="fas fa-fw fa-store-alt"></i>
            <span>Profil Toko</span>
        </a>
    </li>

    <!-- Laporan Penjualan -->
     <li class="nav-item">
    <a class="nav-link" href="{{ route('seller.pengaturan') }}">
        <i class="fas fa-cog"></i>
        <span>Pengaturan</span>
    </a>
</li>

    <li class="nav-item">
        <a class="nav-link" href="{{ route('seller.laporan') }}">
            <i class="fas fa-fw fa-chart-bar"></i>
            <span>Laporan Penjualan</span>
        </a>
    </li>

@endif

@auth

    @if(auth()->user()->role === 'admin')

        {{-- MENU ADMIN --}}

        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.produk.index') }}">
                <i class="fas fa-fw fa-box-open"></i>
                <span>Kelola Semua Produk</span>
            </a>
        </li>

    @elseif(auth()->user()->role === 'seller')

        {{-- MENU SELLER --}}

        <li class="nav-item">
            <a class="nav-link" href="{{ route('seller.produk.index') }}">
                <i class="fas fa-fw fa-store"></i>
                <span>Produk Saya</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('seller.pesanan') }}">
                <i class="fas fa-fw fa-shopping-cart"></i>
                <span>Pesanan Masuk</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('seller.penjualan') }}">
                <i class="fas fa-fw fa-shopping-bag"></i>
                <span>Riwayat Penjualan</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('seller.pendapatan') }}">
                <i class="fas fa-fw fa-wallet"></i>
                <span>Pendapatan</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('seller.ulasan') }}">
                <i class="fas fa-fw fa-star"></i>
                <span>Ulasan</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('seller.profil') }}">
                <i class="fas fa-fw fa-store-alt"></i>
                <span>Profil Toko</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('seller.pengaturan') }}">
                <i class="fas fa-fw fa-cog"></i>
                <span>Pengaturan</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('seller.laporan') }}">
                <i class="fas fa-fw fa-chart-bar"></i>
                <span>Laporan Penjualan</span>
            </a>
        </li>

   @endif

@if(auth()->user()->role === 'customer')

   <li class="nav-item">
    <a class="nav-link" href="{{ route('customer.produk.index') }}">
        <i class="fas fa-store"></i>
        <span>Katalog Produk</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link" href="{{ route('customer.keranjang') }}">
        <i class="fas fa-shopping-cart"></i>
        <span>Keranjang</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link" href="{{ route('customer.checkout') }}">
        <i class="fas fa-credit-card"></i>
        <span>Checkout</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link" href="{{ route('customer.pesanan') }}">
        <i class="fas fa-box"></i>
        <span>Pesanan Saya</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link" href="{{ route('customer.riwayat') }}">
        <i class="fas fa-history"></i>
        <span>Riwayat Pembelian</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link" href="{{ route('customer.ulasan') }}">
        <i class="fas fa-star"></i>
        <span>Ulasan Saya</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link" href="{{ route('customer.profil') }}">
        <i class="fas fa-user"></i>
        <span>Profil Saya</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link" href="{{ route('customer.pengaturan') }}">
        <i class="fas fa-cog"></i>
        <span>Pengaturan</span>
    </a>
</li>

@endif

    @endif

@else

    <li class="nav-item">
        <a class="nav-link" href="{{ route('login') }}">
            <i class="fas fa-fw fa-sign-in-alt"></i>
            <span>Login</span>
        </a>
    </li>

@endauth

<hr class="sidebar-divider d-none d-md-block">

</ul>