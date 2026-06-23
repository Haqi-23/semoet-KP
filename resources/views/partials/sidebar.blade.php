<div class="sidebar">
    <div class="brand">
        <img src="/images/logo_.png" alt="Logo" class="logo">
        <div class="brand-title">
            <h5>Semoet</h5>
            <p>POS</p>
        </div>
    </div>

    @php $__sidebarEmail = auth()->user()?->email ?? ''; @endphp

    {{-- Dashboard: always show for all users --}}
    <div class="sidebar-section">
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
    </div>

    @if($__sidebarEmail === 'purchase@1.com' || !in_array($__sidebarEmail, ['kasir@1.com','purchase@1.com']))
    <div class="sidebar-section">
        <button class="section-toggle collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-data-master" aria-expanded="false">
            DATA MASTER
            <span class="toggle-icon">▾</span>
        </button>
                <div class="collapse show" id="sidebar-data-master">
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('menus.*') ? 'active' : '' }}" href="{{ route('menus.index') }}">Menu</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('kategoris.*') ? 'active' : '' }}" href="{{ route('kategoris.index') }}">Kategori</a></li>
            </ul>
        </div>
    </div>
    @endif

    {{-- TRANSAKSI: kasir should see only this; others see normally --}}
    @if($__sidebarEmail === 'kasir@1.com' || !in_array($__sidebarEmail, ['kasir@1.com','purchase@1.com']))
    <div class="sidebar-section">
        <button class="section-toggle collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-transactions" aria-expanded="false">
            TRANSAKSI
            <span class="toggle-icon">▾</span>
        </button>
        <div class="collapse show" id="sidebar-transactions">
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('penjualan.*') ? 'active' : '' }}" href="{{ route('penjualan.index') }}">Penjualan</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('riwayat') ? 'active' : '' }}" href="{{ route('riwayat') }}">Riwayat Transaksi</a></li>
            </ul>
        </div>
    </div>
    @endif

    @if($__sidebarEmail === 'purchase@1.com' || !in_array($__sidebarEmail, ['kasir@1.com','purchase@1.com']))
    <div class="sidebar-section">
        <button class="section-toggle collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-report" aria-expanded="false">
            LAPORAN
            <span class="toggle-icon">▾</span>
        </button>
                <div class="collapse show" id="sidebar-report">
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('laporan') ? 'active' : '' }}" href="{{ route('laporan') }}">Laporan Penjualan</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('bahans.*') ? 'active' : '' }}" href="{{ route('bahans.index') }}">Bahan Baku</a></li>
            </ul>
        </div>
    </div>
    @endif

    {{-- PENGATURAN TOKO: hide for kasir and purchase unless other users --}}
    @if(!in_array($__sidebarEmail, ['kasir@1.com','purchase@1.com']))
    <div class="sidebar-section">
        <button class="section-toggle collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-settings" aria-expanded="false">
            PENGATURAN TOKO
            <span class="toggle-icon">▾</span>
        </button>
        <div class="collapse show" id="sidebar-settings">
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('profil') ? 'active' : '' }}" href="{{ route('profil') }}">Profil Toko</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('pengguna') ? 'active' : '' }}" href="{{ route('pengguna') }}">Pengguna</a></li>
                
            </ul>
        </div>
    </div>
    @endif

    
</div>
