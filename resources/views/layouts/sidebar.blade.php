<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ url('/') }}"> {{-- Menggunakan url('/') untuk link home --}}
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-laugh-wink"></i>
        </div>
        <div class="sidebar-brand-text mx-3">SIPINTER</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item active">
        <a class="nav-link" href="{{ route('dashboard') }}"> {{-- Menggunakan route('dashboard') --}}
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    {{-- Hanya tampilkan bagian Manajemen User & Role jika pengguna adalah Admin --}}
    @if(Auth::check() && Auth::user()->role && Auth::user()->role->name == 'Admin')
        <!-- Heading -->
        <div class="sidebar-heading">
            Manajemen User & Role
        </div>

        <!-- Nav Item - Data User -->
        <li class="nav-item">
            <a class="nav-link" href="{{ route('datauser.index') }}"> {{-- Menggunakan route('datauser.index') --}}
                <i class="fas fa-fw fa-users"></i> {{-- Mengganti ikon ke users agar lebih relevan --}}
                <span>Data User</span></a>
        </li>

        <!-- Nav Item - Role -->
        <li class="nav-item">
            <a class="nav-link" href="{{ route('role.index') }}"> {{-- Menggunakan route('role.index') --}}
                <i class="fas fa-fw fa-user-tag"></i> {{-- Mengganti ikon ke user-tag agar lebih relevan --}}
                <span>Manajemen Role</span></a>
        </li>

        <!-- Divider -->
        <hr class="sidebar-divider">
    @endif

    <!-- Heading -->
    <div class="sidebar-heading">
        Manajemen Lokasi
    </div>

    <!-- Nav Item - Lokasi Unit Kantor -->
    {{-- Tampilkan Lokasi Unit Kantor jika pengguna adalah Admin, Supervisor, atau Operator --}}
    @if(Auth::check() && Auth::user()->role && in_array(Auth::user()->role->name, ['Admin', 'Supervisor', 'Operator']))
        <li class="nav-item">
            <a class="nav-link" href="{{ route('lokasi-kantor.index') }}"> {{-- Menggunakan route('lokasi-kantor.index') --}}
                <i class="fas fa-fw fa-building"></i> {{-- Mengganti ikon ke building agar lebih relevan --}}
                <span>Lokasi Unit Kantor</span></a>
        </li>
    @endif

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
