<nav class="topnav">
    <div class="topnav-left">
        <button class="mobile-toggle-btn" id="mobileToggle">
            <i class="fas fa-bars"></i>
        </button>
        <div class="page-meta">
            <span class="page-meta-title">@yield('page-title', 'Dashboard')</span>
            <div class="breadcrumb-wrap">
                <a href="{{ url('/') }}">Home</a>
                <i class="fas fa-chevron-right"></i>
                <span class="bc-active">@yield('breadcrumb', 'Dashboard')</span>
            </div>
        </div>
    </div>

    <div class="topnav-right">
        @auth
            {{-- Notifikasi --}}
            <div class="notif-wrap">
                <button class="notif-btn" id="notifToggle" aria-label="Notifikasi">
                    <i class="fas fa-bell"></i>
                    @php $unread = Auth::user()->unreadNotifications()->count(); @endphp
                    @if($unread > 0)
                        <span class="notif-badge">{{ $unread > 9 ? '9+' : $unread }}</span>
                    @endif
                </button>

                <div class="notif-dropdown" id="notifDropdown">
                    <div class="notif-dd-head">
                        <span class="notif-dd-title">Notifikasi</span>
                        @if($unread > 0)
                            <button class="notif-mark-all" id="markAllRead">Tandai semua dibaca</button>
                        @endif
                    </div>

                    <div class="notif-dd-list">
                        @forelse(Auth::user()->unreadNotifications->take(5) as $notif)
                            <a class="notif-dd-item unread"
                               href="{{ route('notif.baca', $notif->id) }}">
                                <div class="notif-dd-icon">
                                    @php $type = $notif->data['type'] ?? 'info'; @endphp
                                    @if($type === 'order')
                                        <i class="fas fa-shopping-cart"></i>
                                    @elseif($type === 'message')
                                        <i class="fas fa-envelope"></i>
                                    @elseif($type === 'system')
                                        <i class="fas fa-cog"></i>
                                    @else
                                        <i class="fas fa-info-circle"></i>
                                    @endif
                                </div>
                                <div class="notif-dd-content">
                                    <p class="notif-dd-item-title">{{ $notif->data['judul'] ?? 'Notifikasi' }}</p>
                                    <p class="notif-dd-item-text">{{ Str::limit($notif->data['pesan'] ?? '', 55) }}</p>
                                    <span class="notif-dd-time">{{ $notif->created_at->diffForHumans() }}</span>
                                </div>
                            </a>
                        @empty
                            <div class="notif-empty">
                                <i class="fas fa-bell-slash"></i>
                                <p>Tidak ada notifikasi</p>
                            </div>
                        @endforelse
                    </div>

                    @if(Auth::user()->unreadNotifications->count() > 5)
                        <div class="notif-dd-footer">
                            <a href="{{ route('notifications.index') }}">Lihat semua notifikasi</a>
                        </div>
                    @endif
                </div>
            </div>

            {{-- User Menu --}}
            <div class="user-menu-wrap">
                <button class="user-btn" id="userBtn">
                    <div class="user-avatar">
                        @php
                            $name     = Auth::user()->nama_pengguna ?? Auth::user()->name ?? 'User';
                            $parts    = explode(' ', $name);
                            $initials = '';
                            foreach ($parts as $p) {
                                if (strlen($p) > 0) { $initials .= strtoupper($p[0]); }
                                if (strlen($initials) >= 2) break;
                            }
                        @endphp
                        {{ $initials ?: 'U' }}
                    </div>
                    <div class="user-meta">
                        <span class="user-meta-name">{{ $name }}</span>
                        <span class="user-meta-role">
                            @php
                                $roleMap = [
                                    'superadmin'        => 'Super Admin',
                                    'admin_smp'         => 'Admin SMP',
                                    'guru_smp'          => 'Guru SMP',
                                    'admin_sekolah_luar'=> 'Admin Sekolah Luar',
                                ];
                                $r = Auth::user()->jenis_pengguna ?? Auth::user()->role ?? '';
                            @endphp
                            {{ $roleMap[$r] ?? ucfirst($r) ?: 'Pengguna' }}
                        </span>
                    </div>
                    <i class="fas fa-chevron-down user-chevron"></i>
                </button>

                <div class="user-dropdown" id="userDropdown">
                    <div class="dd-head">
                        <div class="dd-head-name">{{ $name }}</div>
                        <div class="dd-head-email">{{ Auth::user()->email ?? '' }}</div>
                    </div>

                    <a href="{{ route('profile.show') }}" class="dd-item">
                        <i class="fas fa-user"></i>
                        <span>Profil Saya</span>
                    </a>

                    <a href="{{ route('profile.edit') }}" class="dd-item">
                        <i class="fas fa-cog"></i>
                        <span>Pengaturan</span>
                    </a>

                    @if(Auth::user()->is_admin ?? false)
                        <a href="{{ route('admin.dashboard') }}" class="dd-item">
                            <i class="fas fa-shield-alt"></i>
                            <span>Admin Panel</span>
                        </a>
                    @endif

                    <div class="dd-divider"></div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dd-item logout">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        @endauth

        @guest
            <a href="{{ route('login') }}" class="nav-guest-btn outline">
                <i class="fas fa-sign-in-alt"></i>
                <span>Masuk</span>
            </a>
            <a href="{{ route('register') }}" class="nav-guest-btn primary">
                <i class="fas fa-user-plus"></i>
                <span>Daftar</span>
            </a>
        @endguest
    </div>
</nav>

<style>
    /* ══════════════════════════════════════════
       NAVBAR — mengikuti design system app.blade.php
       CSS variables diambil dari :root yang sudah
       dideklarasikan di layout utama.
    ══════════════════════════════════════════ */

    /* ── Topnav shell (sudah ada di layout, ini override/pastikan konsisten) ── */
    .topnav {
        height: var(--nav-h, 64px);
        background: var(--white, #fff);
        border-bottom: 1px solid rgba(212,184,150,.25);
        padding: 0 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: sticky;
        top: 0;
        z-index: 40;
        box-shadow: 0 2px 12px rgba(74,48,32,.05);
    }

    .topnav-left  { display:flex; align-items:center; gap:12px; }
    .topnav-right { display:flex; align-items:center; gap:8px; }

    /* Mobile toggle */
    .mobile-toggle-btn {
        display: none;
        background: none;
        border: none;
        font-size: 1.2rem;
        color: var(--muted, #907060);
        cursor: pointer;
        padding: 6px;
        border-radius: 8px;
        transition: background .2s;
    }
    .mobile-toggle-btn:hover { background: var(--c1, #EDE0D0); }

    /* Page meta */
    .page-meta { display:flex; flex-direction:column; }
    .page-meta-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--c5, #4A3020);
        line-height: 1.1;
    }
    .breadcrumb-wrap {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: .72rem;
        color: var(--muted, #907060);
        margin-top: 1px;
    }
    .breadcrumb-wrap a { color:var(--muted,#907060); text-decoration:none; }
    .breadcrumb-wrap a:hover { color:var(--c3,#B08060); }
    .breadcrumb-wrap i { font-size:.55rem; color:var(--c2,#D4B896); }
    .breadcrumb-wrap .bc-active { color:var(--c3,#B08060); font-weight:500; }

    /* ══ NOTIFIKASI ══ */
    .notif-wrap { position:relative; }

    .notif-btn {
        position: relative;
        background: none;
        border: none;
        font-size: 1rem;
        color: var(--muted, #907060);
        cursor: pointer;
        padding: 8px;
        border-radius: 10px;
        transition: all .2s;
    }
    .notif-btn:hover { background:var(--c1,#EDE0D0); color:var(--c4,#856040); }

    .notif-badge {
        position: absolute;
        top: 4px; right: 4px;
        background: #EF4444;
        color: #fff;
        font-size: .6rem;
        width: 16px; height: 16px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
    }

    /* Dropdown notifikasi */
    .notif-dropdown {
        display: none;
        position: absolute;
        top: calc(100% + 8px);
        right: 0;
        width: 320px;
        background: var(--white, #fff);
        border-radius: 14px;
        box-shadow: 0 8px 32px rgba(74,48,32,.15);
        border: 1px solid rgba(212,184,150,.25);
        overflow: hidden;
        z-index: 100;
    }
    .notif-dropdown.open { display:block; }

    .notif-dd-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 16px;
        background: var(--c5, #4A3020);
    }
    .notif-dd-title {
        font-size: .875rem;
        font-weight: 600;
        color: #fff;
    }
    .notif-mark-all {
        background: none;
        border: none;
        color: var(--c2, #D4B896);
        font-size: .72rem;
        cursor: pointer;
        font-weight: 500;
        font-family: 'Outfit', sans-serif;
        transition: color .2s;
    }
    .notif-mark-all:hover { color: #fff; }

    .notif-dd-list { max-height: 380px; overflow-y: auto; }
    .notif-dd-list::-webkit-scrollbar { width: 4px; }
    .notif-dd-list::-webkit-scrollbar-thumb { background: rgba(212,184,150,.3); border-radius: 2px; }

    .notif-dd-item {
        display: flex;
        gap: 12px;
        padding: 12px 16px;
        text-decoration: none;
        color: var(--text, #2D1A0A);
        border-bottom: 1px solid rgba(212,184,150,.15);
        transition: background .2s;
        cursor: pointer;
    }
    .notif-dd-item:hover { background: var(--c0, #FAF6F0); }
    .notif-dd-item.unread { background: rgba(212,184,150,.1); }
    .notif-dd-item.unread:hover { background: rgba(212,184,150,.2); }
    .notif-dd-item:last-child { border-bottom: none; }

    .notif-dd-icon {
        width: 34px; height: 34px;
        border-radius: 8px;
        background: var(--c1, #EDE0D0);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--c4, #856040);
        font-size: .875rem;
        flex-shrink: 0;
    }
    .notif-dd-content { flex: 1; min-width: 0; }
    .notif-dd-item-title {
        font-size: .82rem;
        font-weight: 600;
        color: var(--c5, #4A3020);
        margin-bottom: 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .notif-dd-item-text {
        font-size: .75rem;
        color: var(--muted, #907060);
        margin-bottom: 4px;
        line-height: 1.4;
    }
    .notif-dd-time {
        font-size: .68rem;
        color: var(--c2, #D4B896);
    }

    .notif-empty {
        padding: 2rem 1rem;
        text-align: center;
        color: var(--muted, #907060);
    }
    .notif-empty i {
        font-size: 1.75rem;
        color: var(--c2, #D4B896);
        display: block;
        margin-bottom: .5rem;
    }
    .notif-empty p { font-size: .82rem; }

    .notif-dd-footer {
        padding: 12px 16px;
        text-align: center;
        border-top: 1px solid rgba(212,184,150,.2);
    }
    .notif-dd-footer a {
        font-size: .78rem;
        font-weight: 500;
        color: var(--c3, #B08060);
        text-decoration: none;
        transition: color .2s;
    }
    .notif-dd-footer a:hover { color: var(--c4, #856040); }

    /* ══ USER MENU ══ */
    .user-menu-wrap { position:relative; }

    .user-btn {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 6px 10px;
        border-radius: 12px;
        border: none;
        background: none;
        cursor: pointer;
        font-family: 'Outfit', sans-serif;
        transition: background .2s;
    }
    .user-btn:hover { background: var(--c1, #EDE0D0); }

    .user-avatar {
        width: 36px; height: 36px;
        border-radius: 10px;
        background: linear-gradient(135deg, var(--c3,#B08060), var(--c5,#4A3020));
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: .875rem;
        flex-shrink: 0;
    }

    .user-meta { text-align:left; }
    .user-meta-name {
        font-size: .82rem;
        font-weight: 500;
        color: var(--c5, #4A3020);
        display: block;
    }
    .user-meta-role {
        font-size: .68rem;
        color: var(--muted, #907060);
        display: block;
    }

    .user-chevron {
        font-size: .65rem;
        color: var(--muted, #907060);
        transition: transform .2s;
    }
    .user-btn.open .user-chevron { transform: rotate(180deg); }

    /* Dropdown user */
    .user-dropdown {
        display: none;
        position: absolute;
        top: calc(100% + 8px);
        right: 0;
        min-width: 220px;
        background: var(--white, #fff);
        border-radius: 14px;
        box-shadow: 0 8px 32px rgba(74,48,32,.15);
        border: 1px solid rgba(212,184,150,.2);
        overflow: hidden;
        z-index: 100;
    }
    .user-dropdown.open { display:block; }

    .dd-head {
        padding: 14px 16px;
        background: var(--c5, #4A3020);
    }
    .dd-head-name {
        font-size: .875rem;
        font-weight: 600;
        color: #fff;
    }
    .dd-head-email {
        font-size: .72rem;
        color: rgba(255,255,255,.5);
        margin-top: 2px;
    }

    .dd-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 11px 16px;
        color: var(--text, #2D1A0A);
        text-decoration: none;
        font-size: .82rem;
        font-family: 'Outfit', sans-serif;
        transition: background .2s;
        border: none;
        border-bottom: 1px solid rgba(212,184,150,.12);
        background: none;
        width: 100%;
        cursor: pointer;
        text-align: left;
    }
    .dd-item:last-child { border-bottom: none; }
    .dd-item:hover { background: var(--c1, #EDE0D0); }
    .dd-item i { color: var(--muted, #907060); width: 16px; text-align:center; }
    .dd-item.logout { color: #DC2626; }
    .dd-item.logout i { color: #DC2626; }
    .dd-item.logout:hover { background: #FEF2F2; }

    .dd-divider {
        height: 1px;
        background: rgba(212,184,150,.2);
        margin: 2px 0;
    }

    /* ══ GUEST BUTTONS ══ */
    .nav-guest-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: .82rem;
        font-weight: 500;
        font-family: 'Outfit', sans-serif;
        text-decoration: none;
        cursor: pointer;
        transition: all .2s;
        border: 1px solid transparent;
    }
    .nav-guest-btn.outline {
        color: var(--c4, #856040);
        border-color: var(--c3, #B08060);
        background: none;
    }
    .nav-guest-btn.outline:hover {
        background: var(--c3, #B08060);
        color: #fff;
    }
    .nav-guest-btn.primary {
        background: var(--c4, #856040);
        color: #fff;
        border-color: var(--c4, #856040);
    }
    .nav-guest-btn.primary:hover {
        background: var(--c5, #4A3020);
        border-color: var(--c5, #4A3020);
    }

    /* ══ RESPONSIVE ══ */
    @media (max-width: 1024px) {
        .mobile-toggle-btn { display: block; }
        .user-meta { display: none; }
        .user-chevron { display: none; }
    }
    @media (max-width: 768px) {
        .notif-dropdown { width: 290px; right: -40px; }
        .user-dropdown  { min-width: 200px; }
    }
    @media (max-width: 640px) {
        .topnav { padding: 0 16px; }
        .notif-dropdown { width: 270px; right: -60px; }
        .page-meta-title { font-size: 1.1rem; }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ── Mobile sidebar toggle ── */
    const mobileBtn = document.getElementById('mobileToggle');
    const sidebar   = document.getElementById('sidebar');
    if (mobileBtn && sidebar) {
        mobileBtn.addEventListener('click', () => sidebar.classList.toggle('mobile-open'));
    }

    /* ── Notifikasi dropdown ── */
    const notifToggle = document.getElementById('notifToggle');
    const notifDd     = document.getElementById('notifDropdown');
    const userBtn     = document.getElementById('userBtn');
    const userDd      = document.getElementById('userDropdown');

    if (notifToggle && notifDd) {
        notifToggle.addEventListener('click', function (e) {
            e.stopPropagation();
            notifDd.classList.toggle('open');
            if (userDd) userDd.classList.remove('open');
            if (userBtn) userBtn.classList.remove('open');
        });
    }

    /* ── User dropdown ── */
    if (userBtn && userDd) {
        userBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            userBtn.classList.toggle('open');
            userDd.classList.toggle('open');
            if (notifDd) notifDd.classList.remove('open');
        });
    }

    /* ── Close semua dropdown saat klik luar ── */
    document.addEventListener('click', function () {
        if (notifDd) notifDd.classList.remove('open');
        if (userDd)  { userDd.classList.remove('open'); }
        if (userBtn) userBtn.classList.remove('open');
    });

    /* Cegah close saat klik di dalam dropdown */
    [notifDd, userDd].forEach(el => {
        if (el) el.addEventListener('click', e => e.stopPropagation());
    });

    /* ── Mark all read ── */
    const markAllBtn = document.getElementById('markAllRead');
    if (markAllBtn) {
        markAllBtn.addEventListener('click', function () {
            fetch('{{ route("notifications.markAllRead") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                }
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    const badge = document.querySelector('.notif-badge');
                    if (badge) badge.remove();
                    document.querySelectorAll('.notif-dd-item.unread')
                        .forEach(el => el.classList.remove('unread'));
                    markAllBtn.remove();
                }
            })
            .catch(console.error);
        });
    }
});
</script>