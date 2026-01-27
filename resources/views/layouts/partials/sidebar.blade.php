<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('admin.dashboard') }}">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-laugh-wink"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Toko Buah <sup>VERO</sup></div>
    </a>

    <hr class="sidebar-divider my-0">

    @if(auth()->user()->role === 'admin')
    <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>
    @endif

    <hr class="sidebar-divider">

    <div class="sidebar-heading">
        Manajemen Data
    </div>

    @if(auth()->user()->role === 'admin')
    <li class="nav-item {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.products.index') }}">
            <i class="fas fa-fw fa-box-open"></i> <span>Data Buah</span></a>
    </li>
    @endif

    @if(auth()->user()->role === 'admin')
    <li class="nav-item {{ request()->routeIs('admin.suppliers.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.suppliers.index') }}">
            <i class="fas fa-fw fa-truck"></i> <span>Data Supplier</span></a>
    </li>
    @endif

    @if(auth()->user()->role === 'admin')
    <li class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.users.index') }}">
            <i class="fas fa-fw fa-user-cog"></i> <span>Data Pengguna</span></a>
    </li>
    @endif



    <li class="nav-item {{ request()->routeIs('admin.transactions.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.transactions.index') }}">
            <i class="fas fa-fw fa-cash-register"></i> <span>Transaksi</span></a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">

    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>