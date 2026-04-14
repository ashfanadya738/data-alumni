<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — SiAlum</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --c0:   #FAF6F0;
            --c1:   #EDE0D0;
            --c2:   #D4B896;
            --c3:   #B08060;
            --c4:   #856040;
            --c5:   #4A3020;
            --text: #2D1A0A;
            --muted:#907060;
            --white:#FFFFFF;
            --sidebar-w: 256px;
            --sidebar-collapsed: 68px;
            --nav-h: 64px;
        }

        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--c0);
            color: var(--text);
            overflow-x: hidden;
        }

        /* ══════════════ SIDEBAR ══════════════ */
        .sidebar {
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--c5);
            position: fixed; left:0; top:0; z-index:50;
            display: flex; flex-direction: column;
            transition: width .3s ease;
            overflow: hidden;
        }
        .sidebar.collapsed { width: var(--sidebar-collapsed); }

        .sidebar-head {
            height: var(--nav-h);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 18px;
            border-bottom: 1px solid rgba(212,184,150,.12);
            flex-shrink: 0;
        }
        .s-brand { display:flex; align-items:center; gap:10px; text-decoration:none; overflow:hidden; }
        .s-brand-dot {
            width:34px; height:34px; border-radius:8px; background:var(--c3);
            display:flex; align-items:center; justify-content:center; flex-shrink:0;
        }
        .s-brand-dot svg { width:18px; height:18px; fill:#fff; }
        .s-brand-text { overflow:hidden; white-space:nowrap; transition: opacity .25s, width .25s; }
        .s-brand-name { font-family:'Cormorant Garamond',serif; font-size:1.1rem; font-weight:600; color:#fff; display:block; }
        .s-brand-sub  { font-size:.65rem; color:rgba(255,255,255,.4); display:block; margin-top:-1px; }
        .sidebar.collapsed .s-brand-text { opacity:0; width:0; }

        .s-toggle {
            background:none; border:none; color:rgba(255,255,255,.4);
            cursor:pointer; font-size:1rem; padding:6px; border-radius:6px;
            flex-shrink:0; transition: color .2s;
        }
        .s-toggle:hover { color:var(--c2); background:rgba(255,255,255,.06); }

        .sidebar-menu { flex:1; overflow-y:auto; overflow-x:hidden; padding:12px 0; }
        .sidebar-menu::-webkit-scrollbar { width:4px; }
        .sidebar-menu::-webkit-scrollbar-thumb { background:rgba(212,184,150,.2); border-radius:2px; }

        .menu-section { margin-bottom:4px; }
        .menu-section-title {
            padding:8px 18px 4px;
            font-size:.62rem; font-weight:600; color:rgba(255,255,255,.25);
            text-transform:uppercase; letter-spacing:.08em;
            white-space:nowrap; overflow:hidden;
            transition: opacity .25s;
        }
        .sidebar.collapsed .menu-section-title { opacity:0; height:0; padding:0; }

        .menu-item {
            display:flex; align-items:center; gap:12px;
            padding:10px 18px;
            color:rgba(255,255,255,.55); text-decoration:none;
            font-size:.875rem; font-weight:400;
            white-space:nowrap; transition: all .2s;
            border-left:3px solid transparent;
            cursor:pointer; background:none; border-top:none; border-right:none; border-bottom:none;
            width:100%; font-family:'Outfit',sans-serif;
        }
        .menu-item i { font-size:.95rem; min-width:20px; text-align:center; flex-shrink:0; }
        .menu-item .menu-text { transition: opacity .25s; white-space:nowrap; }
        .sidebar.collapsed .menu-item .menu-text { opacity:0; width:0; overflow:hidden; }
        .sidebar.collapsed .menu-item { padding:10px; justify-content:center; }
        .menu-item:hover { color:#fff; background:rgba(255,255,255,.06); border-left-color:var(--c2); }
        .menu-item.active { color:#fff; background:rgba(176,128,96,.18); border-left-color:var(--c3); }

        /* ══════════════ MAIN ══════════════ */
        .main-wrap {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            transition: margin-left .3s ease;
            display: flex; flex-direction: column;
        }
        .main-wrap.expanded { margin-left: var(--sidebar-collapsed); }

        /* ══════════════ NAVBAR ══════════════ */
        .topnav {
            height: var(--nav-h);
            background: var(--white);
            border-bottom: 1px solid rgba(212,184,150,.25);
            padding: 0 24px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top:0; z-index:40;
            box-shadow: 0 2px 12px rgba(74,48,32,.05);
        }
        .topnav-left { display:flex; align-items:center; gap:12px; }
        .topnav-right { display:flex; align-items:center; gap:8px; }

        .mobile-toggle-btn {
            display:none; background:none; border:none;
            font-size:1.2rem; color:var(--muted); cursor:pointer; padding:6px;
        }

        .page-meta { display:flex; flex-direction:column; }
        .page-meta-title {
            font-family:'Cormorant Garamond',serif;
            font-size:1.25rem; font-weight:600; color:var(--c5); line-height:1.1;
        }
        .breadcrumb-wrap {
            display:flex; align-items:center; gap:6px;
            font-size:.72rem; color:var(--muted); margin-top:1px;
        }
        .breadcrumb-wrap a { color:var(--muted); text-decoration:none; }
        .breadcrumb-wrap a:hover { color:var(--c3); }
        .breadcrumb-wrap i { font-size:.55rem; color:var(--c2); }
        .breadcrumb-wrap .bc-active { color:var(--c3); font-weight:500; }

        /* Notif btn */
        .notif-btn {
            position:relative; background:none; border:none;
            font-size:1rem; color:var(--muted); cursor:pointer;
            padding:8px; border-radius:10px; transition:all .2s;
        }
        .notif-btn:hover { background:var(--c1); color:var(--c4); }
        .notif-badge {
            position:absolute; top:4px; right:4px;
            background:#EF4444; color:#fff;
            font-size:.6rem; width:16px; height:16px; border-radius:50%;
            display:flex; align-items:center; justify-content:center; font-weight:600;
        }

        /* User menu */
        .user-menu-wrap { position:relative; }
        .user-btn {
            display:flex; align-items:center; gap:8px;
            padding:6px 10px; border-radius:12px;
            border:none; background:none; cursor:pointer;
            font-family:'Outfit',sans-serif; transition:background .2s;
        }
        .user-btn:hover { background:var(--c1); }
        .user-avatar {
            width:36px; height:36px; border-radius:10px;
            background: linear-gradient(135deg, var(--c3), var(--c5));
            color:#fff; display:flex; align-items:center; justify-content:center;
            font-weight:600; font-size:.875rem; flex-shrink:0;
        }
        .user-meta { text-align:left; }
        .user-meta-name { font-size:.82rem; font-weight:500; color:var(--c5); display:block; }
        .user-meta-role { font-size:.68rem; color:var(--muted); display:block; }
        .user-chevron { font-size:.65rem; color:var(--muted); transition:transform .2s; }
        .user-btn.open .user-chevron { transform:rotate(180deg); }

        /* Dropdown */
        .user-dropdown {
            display:none; position:absolute; top:calc(100% + 8px); right:0;
            background:var(--white); border-radius:14px;
            box-shadow:0 8px 32px rgba(74,48,32,.15);
            border:1px solid rgba(212,184,150,.2);
            min-width:220px; overflow:hidden; z-index:100;
        }
        .user-dropdown.open { display:block; }
        .dd-head { padding:14px 16px; background:var(--c5); }
        .dd-head-name { font-size:.875rem; font-weight:600; color:#fff; }
        .dd-head-email { font-size:.72rem; color:rgba(255,255,255,.5); margin-top:2px; }
        .dd-item {
            display:flex; align-items:center; gap:10px;
            padding:11px 16px; color:var(--text); text-decoration:none;
            font-size:.82rem; transition:background .2s;
            border-bottom:1px solid rgba(212,184,150,.15);
            background:none; border-top:none; border-right:none; border-left:none;
            width:100%; font-family:'Outfit',sans-serif; cursor:pointer; text-align:left;
        }
        .dd-item:last-child { border-bottom:none; }
        .dd-item:hover { background:var(--c1); }
        .dd-item.logout { color:#DC2626; }
        .dd-item.logout:hover { background:#FEF2F2; }

        /* ══════════════ CONTENT ══════════════ */
        .page-content {
            flex:1; padding:24px;
            animation: contentIn .3s ease;
        }
        @keyframes contentIn { from { opacity:0; transform:translateY(8px); } to { opacity:1; transform:translateY(0); } }

        /* ══════════════ RESPONSIVE ══════════════ */
        @media (max-width:1024px) {
            .sidebar { transform:translateX(-100%); width:var(--sidebar-w) !important; }
            .sidebar.mobile-open { transform:translateX(0); }
            .main-wrap { margin-left:0 !important; }
            .mobile-toggle-btn { display:block; }
            .user-meta { display:none; }
        }
        @media (max-width:640px) {
            .page-content { padding:16px; }
            .topnav { padding:0 16px; }
        }
    </style>
</head>
<body>

{{-- SIDEBAR --}}
<aside class="sidebar" id="sidebar">
    <div class="sidebar-head">
        <a href="{{ route('dashboard') }}" class="s-brand">
           <div class="s-brand-dot">
    <svg viewBox="0 0 24 24" fill="currentColor">
        <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3z"/>
        <path d="M5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/>
    </svg>
</div>
            <div class="s-brand-text">
                <span class="s-brand-name">SiAlum</span>
                <span class="s-brand-sub">Management System</span>
            </div>
        </a>
        <button class="s-toggle" id="sidebarToggle">
            <i class="fas fa-angle-left" id="toggleIcon"></i>
        </button>
    </div>

    <div class="sidebar-menu">
        @php $role = Auth::user()->jenis_pengguna ?? 'guest'; @endphp

        <div class="menu-section">
            <div class="menu-section-title">Menu Utama</div>
            <a href="{{ route('dashboard') }}" class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i>
                <span class="menu-text">Dashboard</span>
            </a>
        </div>

        @if($role === 'superadmin')
        <div class="menu-section">
            <div class="menu-section-title">Manajemen Data</div>
            <a href="{{ route('sekolah.index') }}" class="menu-item {{ request()->routeIs('sekolah.*') ? 'active' : '' }}">
                <i class="fas fa-school"></i>
                <span class="menu-text">Data Sekolah</span>
            </a>
            <a href="{{ route('pengguna.index') }}" class="menu-item {{ request()->routeIs('pengguna.*') ? 'active' : '' }}">
                <i class="fas fa-user-cog"></i>
                <span class="menu-text">Data Pengguna</span>
            </a>
            <a href="{{ route('alumni.index') }}" class="menu-item {{ request()->routeIs('alumni.*') ? 'active' : '' }}">
                <i class="fas fa-user-graduate"></i>
                <span class="menu-text">Data Alumni</span>
            </a>
          <a href="{{ route('superadmin.lisensi.index') }}" class="menu-item {{ request()->routeIs('superadmin.lisensi.*') ? 'active' : '' }}">
    <i class="fas fa-id-card"></i>
    <span class="menu-text">Management Lisensi</span>
</a>


            <a href="{{ route('permohonan-sekolah.index') }}" class="menu-item {{ request()->routeIs('permohonan-sekolah.*') ? 'active' : '' }}">
                <i class="fas fa-file-signature"></i>
                <span class="menu-text">Permohonan Sekolah</span>
            </a>
        </div>
        @endif

        @if($role !== 'superadmin')
        <div class="menu-section">
            <div class="menu-section-title">Data Tersedia</div>
            <a href="{{ route('sekolah.index') }}" class="menu-item {{ request()->routeIs('sekolah.*') ? 'active' : '' }}">
                <i class="fas fa-school"></i>
                <span class="menu-text">Data Sekolah</span>
            </a>
            <a href="{{ route('alumni.index') }}" class="menu-item {{ request()->routeIs('alumni.*') ? 'active' : '' }}">
                <i class="fas fa-user-graduate"></i>
                <span class="menu-text">Data Alumni</span>
            </a>
        </div>
        @endif

        <div class="menu-section">
            <div class="menu-section-title">Akun</div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="menu-item">
                    <i class="fas fa-sign-out-alt"></i>
                    <span class="menu-text">Logout</span>
                </button>
            </form>
        </div>
    </div>
</aside>

{{-- MAIN --}}
<div class="main-wrap" id="mainWrap">

    {{-- NAVBAR --}}
    <nav class="topnav">
        <div class="topnav-left">
            <button class="mobile-toggle-btn" id="mobileToggle">
                <i class="fas fa-bars"></i>
            </button>
            <div class="page-meta">
                <span class="page-meta-title">@yield('page-title', 'Dashboard')</span>
                <div class="breadcrumb-wrap">
                    <a href="{{ route('dashboard') }}">Home</a>
                    <i class="fas fa-chevron-right"></i>
                    <span class="bc-active">@yield('breadcrumb', 'Dashboard')</span>
                </div>
            </div>
        </div>

        <div class="topnav-right">
            {{-- Notif --}}
            <button class="notif-btn">
                <i class="fas fa-bell"></i>
                @php $unread = Auth::user()->unreadNotifications()->count(); @endphp
                @if($unread > 0)
                    <span class="notif-badge">{{ $unread > 9 ? '9+' : $unread }}</span>
                @endif
            </button>

            {{-- User --}}
            <div class="user-menu-wrap">
                <button class="user-btn" id="userBtn">
                    <div class="user-avatar">
                        {{ strtoupper(substr(Auth::user()->nama_pengguna ?? 'A', 0, 1)) }}
                    </div>
                    <div class="user-meta">
                        <span class="user-meta-name">{{ Auth::user()->nama_pengguna ?? 'Admin' }}</span>
                        <span class="user-meta-role">
                            @php
                                $roleMap = ['superadmin'=>'Super Admin','admin_smp'=>'Admin SMP','guru_smp'=>'Guru SMP','admin_sekolah_luar'=>'Admin Sekolah Luar'];
                                $r = Auth::user()->jenis_pengguna ?? '';
                            @endphp
                            {{ $roleMap[$r] ?? ucfirst($r) }}
                        </span>
                    </div>
                    <i class="fas fa-chevron-down user-chevron"></i>
                </button>

                <div class="user-dropdown" id="userDropdown">
                    <div class="dd-head">
                        <div class="dd-head-name">{{ Auth::user()->nama_pengguna ?? 'User' }}</div>
                        <div class="dd-head-email">{{ Auth::user()->email ?? '' }}</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dd-item logout">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

   {{-- CONTENT --}}
    <main class="page-content">
        @yield('content')
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const sidebar    = document.getElementById('sidebar');
    const mainWrap   = document.getElementById('mainWrap');
    const toggleBtn  = document.getElementById('sidebarToggle');
    const toggleIcon = document.getElementById('toggleIcon');
    const mobileBtn  = document.getElementById('mobileToggle');
    const userBtn    = document.getElementById('userBtn');
    const userDd     = document.getElementById('userDropdown');

    // Desktop collapse
    toggleBtn.addEventListener('click', () => {
        sidebar.classList.toggle('collapsed');
        mainWrap.classList.toggle('expanded');
        if (sidebar.classList.contains('collapsed')) {
            toggleIcon.classList.replace('fa-angle-left', 'fa-angle-right');
        } else {
            toggleIcon.classList.replace('fa-angle-right', 'fa-angle-left');
        }
    });

    // Mobile toggle
    mobileBtn.addEventListener('click', () => sidebar.classList.toggle('mobile-open'));

    // Close sidebar on outside click (mobile)
    document.addEventListener('click', e => {
        if (window.innerWidth <= 1024 && !sidebar.contains(e.target) && !mobileBtn.contains(e.target)) {
            sidebar.classList.remove('mobile-open');
        }
    });

    // User dropdown
    userBtn.addEventListener('click', e => {
        e.stopPropagation();
        userBtn.classList.toggle('open');
        userDd.classList.toggle('open');
    });
    document.addEventListener('click', e => {
        if (!userBtn.contains(e.target)) {
            userBtn.classList.remove('open');
            userDd.classList.remove('open');
        }
    });
});
</script>

@stack('scripts')
</body>
</html>