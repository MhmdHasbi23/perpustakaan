@extends('layouts.auth')

@section('title', 'Register')

@section('content')

<style>
/* ================= BACKGROUND (SAMA DENGAN LOGIN) ================= */
body {
    background: radial-gradient(circle at 20% 20%, rgba(59,130,246,0.15), transparent 40%),
                radial-gradient(circle at 80% 70%, rgba(16,185,129,0.10), transparent 40%),
                #111111;
    font-family: 'Segoe UI', sans-serif;
    color: #ffffff;
}

/* WRAPPER */
.auth-wrapper {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

/* CARD (TANPA BORDER) */
.auth-card {
    width: 100%;
    max-width: 950px;
    display: flex;
    border-radius: 20px;
    overflow: hidden;

    background: #111111;
    border: none;
}

/* LEFT PANEL */
.auth-left {
    width: 50%;
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    display: flex;
    align-items: center;
    justify-content: center;
}

.auth-overlay {
    padding: 40px;
    color: #ffffff;
}

.brand-title {
    font-size: 24px;
    font-weight: 700;
}

.brand-subtitle {
    font-size: 14px;
    opacity: 0.9;
}

/* RIGHT PANEL */
.auth-right {
    width: 50%;
    padding: 40px;
    background: #111111;
}

/* HEADER */
.auth-header h4 {
    font-size: 22px;
    font-weight: 600;
}

.text-muted {
    color: #9ca3af !important;
}

/* INPUT */
.form-label {
    font-size: 13px;
    color: #9ca3af;
}

.input-group-text {
    background: #1a1a1a;
    border: 1px solid rgba(255,255,255,0.1);
    color: #9ca3af;
}

.form-control {
    background: #111111 !important;
    border: 1px solid rgba(255,255,255,0.12);
    color: #ffffff;
}

.form-control:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 2px rgba(59,130,246,0.2);
}

/* BUTTON */
.btn-register {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    border: none;
    padding: 10px;
    font-weight: 500;
    transition: 0.2s;
}

.btn-register:hover {
    transform: translateY(-1px);
}

/* LINK */
a {
    color: #3b82f6;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

.link-muted {
    color: #9ca3af;
}

/* MOBILE */
@media (max-width: 768px) {
    .auth-card {
        flex-direction: column;
    }

    .auth-left {
        display: none !important;
    }

    .auth-right {
        width: 100%;
    }
}

</style>

<div class="auth-wrapper">
    <div class="auth-card">

        <div class="auth-left d-none d-md-flex">
            <div class="auth-overlay">
                <h5 class="brand-title">Sistem Peminjaman</h5>
                <p class="brand-subtitle">
                    Daftarkan akunmu dan mulai gunakan sistem perpustakaan digital dengan mudah.
                </p>
            </div>
        </div>

        <div class="auth-right">
            <div class="auth-header mb-4">
                <h4 class="fw-semibold mb-1">Daftar</h4>
                <p class="text-muted small">Buat akun baru untuk melanjutkan</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" name="nama" value="{{ old('nama') }}"
                            class="form-control @error('nama') is-invalid @enderror"
                            placeholder="Masukkan nama">
                    </div>
                    @error('nama')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                        <input type="text" name="username" value="{{ old('username') }}"
                            class="form-control @error('username') is-invalid @enderror"
                            placeholder="Masukkan username">
                    </div>
                    @error('username')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="Masukkan email">
                    </div>
                    @error('email')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" id="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Masukkan password">
                    </div>
                    @error('password')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                        <input type="password" name="password_confirmation"
                            class="form-control"
                            placeholder="Ulangi password">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 btn-register">
                    Daftar
                </button>

                <p class="text-center mt-4 small">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="fw-medium">Login</a>
                </p>

            </form>
        </div>

    </div>
</div>

@endsection