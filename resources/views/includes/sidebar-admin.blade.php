<nav class="sidenav shadow-right sidenav-light">
    <div class="sidenav-menu">
        <div class="nav accordion" id="accordionSidenav">
            <!-- Sidenav Menu Heading (Core)-->
            <div class="sidenav-menu-heading">Menu</div>
            <!-- Sidenav Link (Dashboard)-->
            <a class="nav-link {{ (request()->is('admin/dashboard')) ? 'active' : '' }}" href="{{ route('admin-dashboard') }}">
                <div class="nav-link-icon"><i data-feather="activity"></i></div>
                Dashboard
            </a>
            <a class="nav-link {{ (request()->is('admin/setprofile*')) ? 'active' : '' }}" href="{{ route('setprofile.index') }}">
                <div class="nav-link-icon"><i data-feather="home"></i></div>
                Setting Web Profile
            </a>
            <a class="nav-link {{ (request()->is('admin/prodi*')) ? 'active' : '' }}" href="{{ route('prodi.index') }}">
                <div class="nav-link-icon"><i data-feather="home"></i></div>
                Data Prodi
            </a>
            <a class="nav-link {{ (request()->is('admin/dosen*')) ? 'active' : '' }}" href="{{ route('dosen.index') }}">
                <div class="nav-link-icon"><i data-feather="users"></i></div>
                Data Dosen
            </a>
            <a class="nav-link {{ (request()->is('admin/mahasiswa*')) ? 'active' : '' }}" href="{{ route('mahasiswa.index') }}">
                <div class="nav-link-icon"><i data-feather="users"></i></div>
                Data Mahasiswa
            </a>
            <a class="nav-link {{ (request()->is('admin/jadwal*')) ? 'active' : '' }}" href="{{ route('jadwal.index') }}">
                <div class="nav-link-icon"><i data-feather="calendar"></i></div>
                Data Jadwal
            </a>
            <!-- <a class="nav-link {{ (request()->is('admin/berita*')) ? 'active' : '' }}" href="{{ route('berita.index') }}">
                <div class="nav-link-icon"><i data-feather="archive"></i></div>
                Berita & Agenda
            </a> -->
            <a class="nav-link {{ (request()->is('admin/ajuan-cuti*')) ? 'active' : '' }}" href="{{ route('cuti.index') }}">
                <div class="nav-link-icon"><i data-feather="book"></i></div>
                Pengajuan Cuti
            </a>
            <a class="nav-link {{ (request()->is('admin/ajuan-aktif*')) ? 'active' : '' }}" href="{{ route('aktif.index') }}">
                <div class="nav-link-icon"><i data-feather="log-in"></i></div>
                Pengajuan Aktif
            </a>
            <a class="nav-link {{ (request()->is('admin/ajuan-pkl*')) ? 'active' : '' }}" href="{{ route('pkl.index') }}">
                <div class="nav-link-icon"><i data-feather="navigation"></i></div>
                Pengajuan Lokasi PKL
            </a>
            <a class="nav-link {{ (request()->is('admin/feedbacks*')) ? 'active' : '' }}" href="{{ route('feedbacks.index') }}">
                <div class="nav-link-icon"><i data-feather="repeat"></i></div>
                Feedbacks
            </a>
            <a class="nav-link {{ (request()->is('admin/user*')) ? 'active' : '' }}" href="{{ route('user.index') }}">
                <div class="nav-link-icon"><i data-feather="user"></i></div>
                Data User
            </a>
        </div>
    </div>
    <!-- Sidenav Footer-->
    <div class="sidenav-footer">
        <div class="sidenav-footer-content">
            <div class="sidenav-footer-subtitle">Logged in as:</div>
            <div class="sidenav-footer-title">{{ Auth::user()->name }}</div>
        </div>
    </div>
</nav>