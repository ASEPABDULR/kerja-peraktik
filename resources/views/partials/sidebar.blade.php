<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand d-flex align-items-center px-3 py-3" style="gap:10px;">
        <img src="{{ asset('img/logo.png.jpeg') }}" alt="logo sekolah" width="36" class="shadow-light rounded-circle">
        <span class="fw-semibold">Jurnal Mengajar</span>
    </div>
    
    <nav class="sidebar-menu">
        @php
            $currentRoute = request()->route()->getName();
            $roleId = session('guru_role_id');
        @endphp

        @if($roleId == 1)
            {{-- Admin Menu --}}
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ $currentRoute == 'admin.dashboard' ? 'active' : '' }}">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('guru.index') }}" class="nav-link {{ str_starts_with($currentRoute, 'guru.') ? 'active' : '' }}">
                <i class="fas fa-chalkboard-teacher"></i>
                <span>Data Guru</span>
            </a>
            <a href="{{ route('mapel.index') }}" class="nav-link {{ str_starts_with($currentRoute, 'mapel.') ? 'active' : '' }}">
                <i class="fas fa-book"></i>
                <span>Data Mapel</span>
            </a>
            <a href="{{ route('kelas.index') }}" class="nav-link {{ str_starts_with($currentRoute, 'kelas.') ? 'active' : '' }}">
                <i class="fas fa-door-open"></i>
                <span>Data Kelas</span>
            </a>
            <a href="{{ route('schedule.index') }}" class="nav-link {{ str_starts_with($currentRoute, 'schedule.') ? 'active' : '' }}">
                <i class="fas fa-calendar-week"></i>
                <span>Kelola Jadwal</span>
            </a>
            <a href="{{ route('admin.agenda.index') }}" class="nav-link {{ str_starts_with($currentRoute, 'admin.agenda') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt"></i>
                <span>Data Agenda</span>
            </a>
            <a href="{{ route('tahun-ajaran.index') }}" class="nav-link {{ str_starts_with($currentRoute, 'tahun-ajaran') ? 'active' : '' }}">
                <i class="fas fa-calendar"></i>
                <span>Tahun Ajaran</span>
            </a>
        @else
            {{-- Guru Menu --}}
            <a href="{{ route('guru.dashboard') }}" class="nav-link {{ $currentRoute == 'guru.dashboard' ? 'active' : '' }}">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            {{-- Dropdown Jurnal Mengajar --}}
            <a class="nav-link d-flex justify-content-between align-items-center {{ request()->routeIs('guru.agenda.index','guru.agenda.create','guru.agenda.*') ? 'active' : '' }}"
               data-bs-toggle="collapse"
               href="#submenuJurnal"
               role="button"
               aria-expanded="{{ request()->routeIs('guru.agenda.index','guru.agenda.create','guru.agenda.*') ? 'true' : 'false' }}"
               aria-controls="submenuJurnal">
                <div class="d-flex align-items-center">
                    <i class="fas fa-book"></i>
                    <span class="ms-2">Jurnal Mengajar</span>
                </div>
                <i class="fas fa-chevron-down small"></i>
            </a>
            <div class="collapse {{ request()->routeIs('guru.agenda.index','guru.agenda.create','guru.agenda.*') ? 'show' : '' }}" id="submenuJurnal">
                <a href="{{ route('guru.agenda.index') }}" class="nav-link ms-4 {{ request()->routeIs('guru.agenda.index') ? 'active' : '' }}">
                    <i class="fas fa-list"></i>
                    <span class="ms-2">Riwayat Jurnal</span>
                </a>
                <a href="{{ route('guru.agenda.create') }}" class="nav-link ms-4 {{ request()->routeIs('guru.agenda.create') ? 'active' : '' }}">
                    <i class="fas fa-plus-circle"></i>
                    <span class="ms-2">Tambah Jurnal</span>
                </a>
            </div>
            <a href="{{ route('guru.profile') }}" class="nav-link {{ $currentRoute == 'guru.profile' ? 'active' : '' }}">
                <i class="fas fa-user-circle"></i>
                <span>Profile</span>
            </a>
        @endif
    </nav>
</aside>

