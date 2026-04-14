<nav x-data="{ open: false }" style="
    height: 64px;
    background: #FFFFFF;
    border-bottom: 1px solid rgba(212,184,150,.25);
    padding: 0 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: sticky;
    top: 0;
    z-index: 40;
    box-shadow: 0 2px 12px rgba(74,48,32,.05);
    font-family: 'Outfit', sans-serif;
">
    {{-- LEFT: Logo / Brand --}}
    <div style="display:flex; align-items:center; gap:12px;">
        <a href="{{ route('dashboard') }}" style="display:flex; align-items:center; gap:10px; text-decoration:none;">
            <div style="width:34px; height:34px; border-radius:8px; background:#B08060; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="#fff"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 14.5v-9l6 4.5-6 4.5z"/></svg>
            </div>
            <div>
                <span style="font-family:'Cormorant Garamond',serif; font-size:1.1rem; font-weight:600; color:#4A3020; display:block; line-height:1.1;">SiAlum</span>
                <span style="font-size:.62rem; color:#907060; display:block;">Management System</span>
            </div>
        </a>
    </div>

    {{-- RIGHT: Notif + User --}}
    <div style="display:flex; align-items:center; gap:8px;">

        {{-- Notifikasi --}}
        <div x-data="{ notifOpen: false }" style="position:relative;">
            <button @click="notifOpen = !notifOpen; $event.stopPropagation()" style="
                position:relative; background:none; border:none;
                font-size:1rem; color:#907060; cursor:pointer;
                padding:8px; border-radius:10px; transition:all .2s;
            "
            onmouseenter="this.style.background='#EDE0D0'; this.style.color='#856040';"
            onmouseleave="this.style.background='none'; this.style.color='#907060';"
            >
                <i class="fas fa-bell"></i>
                @if(($unreadNotifCount ?? 0) > 0)
                    <span style="
                        position:absolute; top:4px; right:4px;
                        background:#EF4444; color:#fff;
                        font-size:.6rem; width:16px; height:16px;
                        border-radius:50%; display:flex; align-items:center;
                        justify-content:center; font-weight:600;
                    ">{{ ($unreadNotifCount ?? 0) > 9 ? '9+' : $unreadNotifCount }}</span>
                @endif
            </button>

            {{-- Notif Dropdown --}}
            <div x-show="notifOpen" @click.away="notifOpen = false"
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 style="
                    display:none; position:absolute; top:calc(100% + 8px); right:0;
                    width:300px; background:#fff; border-radius:14px;
                    box-shadow:0 8px 32px rgba(74,48,32,.15);
                    border:1px solid rgba(212,184,150,.25);
                    overflow:hidden; z-index:100;
                 "
                 x-bind:style="notifOpen ? 'display:block' : 'display:none'"
            >
                <div style="padding:14px 16px; background:#4A3020; display:flex; align-items:center; justify-content:space-between;">
                    <span style="font-size:.875rem; font-weight:600; color:#fff;">Notifikasi</span>
                </div>
                <div style="padding:20px 16px; text-align:center; color:#907060;">
                    <i class="fas fa-bell-slash" style="font-size:1.5rem; color:#D4B896; display:block; margin-bottom:8px;"></i>
                    <p style="font-size:.82rem;">Tidak ada notifikasi baru</p>
                </div>
            </div>
        </div>

        {{-- User Dropdown --}}
        <div x-data="{ userOpen: false }" style="position:relative;">
            <button @click="userOpen = !userOpen; $event.stopPropagation()"
                :class="{ 'open': userOpen }"
                style="
                    display:flex; align-items:center; gap:8px;
                    padding:6px 10px; border-radius:12px;
                    border:none; background:none; cursor:pointer;
                    font-family:'Outfit',sans-serif; transition:background .2s;
                "
                onmouseenter="this.style.background='#EDE0D0';"
                onmouseleave="this.style.background='none';"
            >
                {{-- Avatar inisial --}}
                @php
                    $name     = Auth::user()->nama_pengguna ?? Auth::user()->name ?? 'User';
                    $parts    = explode(' ', $name);
                    $initials = '';
                    foreach ($parts as $p) {
                        if (strlen($p) > 0) $initials .= strtoupper($p[0]);
                        if (strlen($initials) >= 2) break;
                    }
                    $roleMap = [
                        'superadmin'         => 'Super Admin',
                        'admin_smp'          => 'Admin SMP',
                        'guru_smp'           => 'Guru SMP',
                        'admin_sekolah_luar' => 'Admin Sekolah Luar',
                    ];
                    $r    = Auth::user()->jenis_pengguna ?? Auth::user()->role ?? '';
                    $role = $roleMap[$r] ?? ucfirst($r) ?: 'Pengguna';
                @endphp

                <div style="
                    width:36px; height:36px; border-radius:10px;
                    background:linear-gradient(135deg,#B08060,#4A3020);
                    color:#fff; display:flex; align-items:center; justify-content:center;
                    font-weight:600; font-size:.875rem;
                ">{{ $initials ?: 'U' }}</div>

                <div style="text-align:left;">
                    <span style="font-size:.82rem; font-weight:500; color:#4A3020; display:block;">{{ $name }}</span>
                    <span style="font-size:.68rem; color:#907060; display:block;">{{ $role }}</span>
                </div>

                <i class="fas fa-chevron-down" style="font-size:.65rem; color:#907060; transition:transform .2s;"
                   :style="userOpen ? 'transform:rotate(180deg)' : ''"></i>
            </button>

            {{-- User Dropdown Panel --}}
            <div x-show="userOpen" @click.away="userOpen = false"
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 style="
                    display:none; position:absolute; top:calc(100% + 8px); right:0;
                    min-width:220px; background:#fff; border-radius:14px;
                    box-shadow:0 8px 32px rgba(74,48,32,.15);
                    border:1px solid rgba(212,184,150,.2);
                    overflow:hidden; z-index:100;
                 "
                 x-bind:style="userOpen ? 'display:block' : 'display:none'"
            >
                {{-- Header --}}
                <div style="padding:14px 16px; background:#4A3020;">
                    <div style="font-size:.875rem; font-weight:600; color:#fff;">{{ $name }}</div>
                    <div style="font-size:.72rem; color:rgba(255,255,255,.5); margin-top:2px;">{{ Auth::user()->email ?? '' }}</div>
                </div>

                {{-- Menu items --}}
                <a href="{{ route('profile.edit') }}" style="
                    display:flex; align-items:center; gap:10px;
                    padding:11px 16px; color:#2D1A0A; text-decoration:none;
                    font-size:.82rem; font-family:'Outfit',sans-serif;
                    border-bottom:1px solid rgba(212,184,150,.12);
                    transition:background .2s;
                " onmouseenter="this.style.background='#EDE0D0';" onmouseleave="this.style.background='none';">
                    <i class="fas fa-cog" style="color:#907060; width:16px; text-align:center;"></i>
                    <span>Profil & Pengaturan</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" style="
                        display:flex; align-items:center; gap:10px;
                        padding:11px 16px; color:#DC2626;
                        font-size:.82rem; font-family:'Outfit',sans-serif;
                        background:none; border:none; width:100%;
                        cursor:pointer; text-align:left; transition:background .2s;
                    " onmouseenter="this.style.background='#FEF2F2';" onmouseleave="this.style.background='none';">
                        <i class="fas fa-sign-out-alt" style="color:#DC2626; width:16px; text-align:center;"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Mobile responsive (hidden on desktop) --}}
    <div style="display:none;" class="sm-hidden-nav">
        {{-- handled by sidebar toggle in main layout --}}
    </div>
</nav>

{{-- Font import jika belum ada di layout --}}
@once
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endonce