<nav class="navbar">
    <div class="nav-container">
        <a href="{{ route('dashboard') }}" class="nav-brand">
            <img src="https://www.widyatama.ac.id/wp-content/uploads/2015/07/widyatama.jpg" alt="Logo Widyatama" style="height: 40px; width: auto; margin-right: 10px;">
            <div style="display: flex; flex-direction: column; line-height: 1.2;">
                <span style="font-size: 14px; font-weight: 600; color: #002060;">UNIVERSITAS</span>
                <span style="font-size: 14px; font-weight: 700; color: #F7941E;">WIDYATAMA</span>
            </div>
        </a>

        @auth
        <div class="nav-links">
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>

                <div class="nav-dropdown">
                    <a href="#" class="nav-link nav-dropdown-toggle {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                        Data Master <span class="dropdown-toggle"></span>
                    </a>
                    <div class="nav-dropdown-content">
                        <a href="{{ route('admin.users.create') }}">Tambah User</a>
                        <a href="{{ route('admin.users') }}">List User</a>
                        <a href="{{ route('admin.lecturers') }}">Dosen & Kuota</a>
                    </div>
                </div>

                <a href="{{ route('admin.submissions') }}" class="nav-link {{ request()->routeIs('admin.submissions*') ? 'active' : '' }}">Pengajuan</a>

            @elseif(auth()->user()->isDosen())
                <a href="{{ route('dosen.dashboard') }}" class="nav-link {{ request()->routeIs('dosen.dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('dosen.requests') }}" class="nav-link {{ request()->routeIs('dosen.requests*') ? 'active' : '' }}">Permintaan</a>
                <a href="{{ route('dosen.students') }}" class="nav-link {{ request()->routeIs('dosen.students*') ? 'active' : '' }}">Mahasiswa Saya</a>

            @elseif(auth()->user()->isMahasiswa())
                <a href="{{ route('mahasiswa.dashboard') }}" class="nav-link {{ request()->routeIs('mahasiswa.dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('mahasiswa.topik') }}" class="nav-link {{ request()->routeIs('mahasiswa.topik*') ? 'active' : '' }}">Topik Saya</a>
                <a href="{{ route('mahasiswa.browse') }}" class="nav-link {{ request()->routeIs('mahasiswa.browse*') ? 'active' : '' }}">Cari Dosen</a>
                <a href="{{ route('mahasiswa.submissions') }}" class="nav-link {{ request()->routeIs('mahasiswa.submissions*') ? 'active' : '' }}">Pengajuan Saya</a>
            @endif
        </div>

        {{-- ✅ NOTIF ICON --}}
        @php
            $notifRoute = null;
            if(auth()->user()->isDosen()){
                $notifRoute = route('dosen.notifications');
            } elseif(auth()->user()->isMahasiswa()){
                $notifRoute = route('mahasiswa.notifications');
            }

            $unreadCount = auth()->user()->notifications()->unread()->count();
        @endphp

        @if($notifRoute)
            <a href="{{ $notifRoute }}" class="nav-link" style="position:relative; margin-right:12px;">
                🔔
                @if($unreadCount > 0)
                    <span style="position:absolute; top:-6px; right:-10px; background:red; color:white; border-radius:50%; padding:2px 6px; font-size:12px;">
                        {{ $unreadCount }}
                    </span>
                @endif
            </a>
        @endif

        {{-- ✅ USER MENU --}}
        <div class="user-menu">
            <div class="user-menu-btn">
                <div class="user-avatar">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <div class="user-info">
                    <span class="user-name">{{ auth()->user()->name }}</span>
                    <span class="user-role">{{ auth()->user()->role }}</span>
                </div>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M6 9l6 6 6-6"/>
                </svg>
            </div>

            <div class="user-dropdown">
                @if(auth()->user()->isDosen())
                    <a href="{{ route('dosen.profile') }}" class="dropdown-item">Edit Profil</a>
                    <div class="dropdown-divider"></div>
                @elseif(auth()->user()->isMahasiswa())
                    <a href="{{ route('mahasiswa.profile') }}" class="dropdown-item">Edit Profil</a>
                    <div class="dropdown-divider"></div>
                @endif

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="dropdown-item" style="color: var(--error);">Logout</button>
                </form>
            </div>
        </div>

        @else
        <div class="nav-links">
            <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Login</a>
        </div>
        @endauth
    </div>
</nav>
