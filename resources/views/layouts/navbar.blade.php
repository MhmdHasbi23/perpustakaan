<!-- ================= NAVBAR CLASSIC BLACK ================= -->
<style>
:root {
    --primary: #3b82f6;
    --text-main: #e5e7eb;
    --text-muted: #94a3b8;
}

/* NAVBAR */
.navbar-modern {
    position: fixed;
    top: 10px;
    left: 290px;
    right: 10px;
    height: 60px;

    background: #000000;

    border: 1px solid rgba(255,255,255,0.08);

    border-radius: 14px;
    padding: 0 20px;

    display: flex;
    align-items: center;

    box-shadow: 0 10px 25px rgba(0,0,0,0.6);

    z-index: 999;

    transition: all 0.3s ease;
}

/* SEARCH */
.search-box {
    background: #111111 !important;
    border-radius: 10px;
    padding: 6px 12px;
    width: 250px;

    border: 1px solid rgba(255,255,255,0.08);
    outline: none;

    font-size: 14px;
    color: var(--text-main);
}

.search-box::placeholder {
    color: var(--text-muted);
}

/* RIGHT */
.nav-right {
    margin-left: auto;
    display: flex;
    align-items: center;
    gap: 18px;
}

/* NOTIF */
.notif {
    position: relative;
    font-size: 18px;
    color: var(--text-muted);
    cursor: pointer;
    transition: 0.2s;
}

.notif:hover {
    color: var(--primary);
    transform: scale(1.05);
}

/* BADGE */
.notif-badge {
    position: absolute;
    top: -6px;
    right: -6px;

    background: #3b82f6;
    color: #fff;

    font-size: 10px;
    padding: 2px 6px;
    border-radius: 50%;

    box-shadow: 0 0 10px rgba(59,130,246,0.4);
}

/* PROFILE */
.profile {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
}

/* AVATAR IMAGE */
.profile img {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    object-fit: cover;

    border: 1px solid rgba(255,255,255,0.15);
    box-shadow: 0 0 8px rgba(255,255,255,0.05);
}

/* INISIAL AVATAR */
.avatar-inisial {
    width: 36px;
    height: 36px;
    border-radius: 50%;

    background: #3b82f6;
    color: #fff;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 14px;
    font-weight: 600;

    border: 1px solid rgba(255,255,255,0.15);
    box-shadow: 0 0 8px rgba(59,130,246,0.3);
}

/* NAME */
.profile span {
    font-size: 14px;
    font-weight: 500;
    color: var(--text-main);
}

/* DROPDOWN */
.dropdown-menu {
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,0.08);

    background: #0b0f19;
    box-shadow: 0 10px 25px rgba(0,0,0,0.7);

    padding: 10px;
}

/* ITEM */
.dropdown-item {
    border-radius: 8px;
    padding: 8px 12px;
    font-size: 14px;

    color: var(--text-main);
}

/* HOVER ITEM */
.dropdown-item:hover {
    background: rgba(59,130,246,0.15);
    color: #ffffff;
}

/* LOGOUT */
.dropdown-item.text-danger {
    color: #f87171;
}

.dropdown-item.text-danger:hover {
    background: rgba(248,113,113,0.15);
    color: #ffffff;
}

/* CHEVRON */
.bi-chevron-down {
    color: var(--text-muted);
    font-size: 12px;
}

/* ================= RESPONSIVE ================= */

/* Tablet */
@media (max-width: 992px) {
    .navbar-modern {
        left: 250px;
        padding: 0 16px;
    }

    .search-box {
        width: 180px;
    }
}

/* Mobile */
@media (max-width: 768px) {

    .navbar-modern {
        left: 10px;
        right: 10px;
        padding: 0 12px;
        gap: 10px;
    }

    .search-box {
        width: 100%;
        max-width: 150px;
        font-size: 13px;
        padding: 5px 10px;
    }

    .nav-right {
        gap: 12px;
    }

    /* sembunyikan nama biar hemat space */
    .profile span {
        display: none;
    }

    /* kecilkan avatar */
    .profile img,
    .avatar-inisial {
        width: 32px;
        height: 32px;
        font-size: 12px;
    }
}

/* Extra small */
@media (max-width: 480px) {

    .search-box {
        max-width: 120px;
    }

    .notif {
        font-size: 16px;
    }
}
</style>

<nav class="navbar-modern">

    <!-- SEARCH -->
    <input type="text" class="search-box" placeholder="Search...">

    <!-- RIGHT -->
    <div class="nav-right">

        <!-- NOTIF -->
        @if(auth()->user()->role === 'peminjam')
        <a href="{{ route('peminjam.notifikasi.index') }}" class="notif">
            <i class="bi bi-bell"></i>

            @if(($unreadNotifCount ?? 0) > 0)
            <span class="notif-badge">
                {{ $unreadNotifCount > 9 ? '9+' : $unreadNotifCount }}
            </span>
            @endif
        </a>
        @endif

        <!-- PROFILE -->
        <div class="dropdown">
            <div class="profile" data-bs-toggle="dropdown">

                @php
                    $user = auth()->user();
                    $nama = $user->name ?? $user->nama ?? $user->username;
                    $initial = strtoupper(mb_substr($nama ?? 'U', 0, 1));
                    $foto = optional($user->profilSiswa)->foto ?? null;
                @endphp

                @if($foto)
                    <img src="{{ asset('storage/' . $foto) }}" class="foto-profile mb-2">
                @else
                    <div class="avatar-inisial mb-2">
                        {{ $initial }}
                    </div>
                @endif

                <span>{{ $nama }}</span>

                <i class="bi bi-chevron-down"></i>
            </div>

            <!-- DROPDOWN -->
            <ul class="dropdown-menu dropdown-menu-end">

                <li>
                    <a href="{{ route('profile.show') }}" class="dropdown-item">
                        <i class="bi bi-person me-2"></i> Profile
                    </a>
                </li>

                <li>
                    <button class="dropdown-item text-danger"
                        onclick="document.getElementById('logout-form').submit()">
                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                    </button>
                </li>

            </ul>
        </div>

    </div>

</nav>

<!-- LOGOUT FORM -->
<form id="logout-form" method="POST" action="{{ route('logout') }}">
    @csrf
</form>