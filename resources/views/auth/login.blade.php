@extends('layouts.guest')

@section('content')
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Figtree', 'Inter', ui-sans-serif, system-ui, sans-serif; }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(16px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes floatIcon {
        0%, 100% { transform: translateY(0); }
        50%       { transform: translateY(-4px); }
    }

    .login-page {
        min-height: 100vh;
        display: grid;
        grid-template-columns: 1fr 1fr;
        background: #f4f7fb;
    }
    @media (max-width: 768px) {
        .login-page { grid-template-columns: 1fr; }
        .login-left  { display: none; }
    }

    /* ── LEFT PANEL ── */
    .login-left {
        background: linear-gradient(160deg, #1e40af 0%, #2563eb 50%, #0ea5e9 100%);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 48px;
        position: relative;
        overflow: hidden;
    }
    .login-left::before {
        content: '';
        position: absolute;
        width: 320px; height: 320px;
        border-radius: 50%;
        background: rgba(255,255,255,.05);
        top: -80px; right: -80px;
    }
    .login-left::after {
        content: '';
        position: absolute;
        width: 200px; height: 200px;
        border-radius: 50%;
        background: rgba(255,255,255,.04);
        bottom: 60px; left: -60px;
    }
    .brand-mark {
        display: flex;
        align-items: center;
        gap: 12px;
        position: relative; z-index:1;
    }
    .brand-icon {
        width: 44px; height: 44px;
        border-radius: 14px;
        background: rgba(255,255,255,.15);
        border: 1px solid rgba(255,255,255,.25);
        display: flex; align-items:center; justify-content:center;
        color: #fff;
        font-size: 18px;
        animation: floatIcon 3s ease-in-out infinite;
    }
    .brand-name {
        font-size: 22px;
        font-weight: 800;
        color: #fff;
        letter-spacing: -0.3px;
    }

    .left-content {
        position: relative; z-index:1;
    }
    .left-tagline {
        font-size: 32px;
        font-weight: 800;
        color: #fff;
        line-height: 1.2;
        letter-spacing: -0.5px;
        margin-bottom: 16px;
    }
    .left-tagline span { color: #bfdbfe; }
    .left-desc {
        font-size: 14px;
        color: rgba(255,255,255,.65);
        line-height: 1.6;
        max-width: 320px;
    }
    .left-stats {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        margin-top: 36px;
        position: relative; z-index:1;
    }
    .stat-box {
        background: rgba(255,255,255,.08);
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 14px;
        padding: 16px;
    }
    .stat-box p:first-child {
        font-size: 10px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .08em;
        color: rgba(255,255,255,.5);
        margin-bottom: 4px;
    }
    .stat-box p:last-child {
        font-size: 20px;
        font-weight: 800;
        color: #fff;
    }

    /* ── RIGHT PANEL ── */
    .login-right {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 24px;
    }
    .login-box {
        width: 100%;
        max-width: 400px;
        animation: fadeUp .5s cubic-bezier(.16,1,.3,1) both;
    }

    /* Mobile-only brand */
    .mobile-brand {
        display: none;
        text-align: center;
        margin-bottom: 28px;
    }
    @media (max-width: 768px) { .mobile-brand { display: block; } }
    .mobile-brand-icon {
        width: 52px; height: 52px;
        border-radius: 16px;
        background: #2563eb;
        display: inline-flex; align-items:center; justify-content:center;
        color: #fff;
        font-size: 22px;
        margin-bottom: 10px;
    }

    .form-heading {
        margin-bottom: 28px;
    }
    .form-heading h1 {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.3px;
    }
    .form-heading p {
        font-size: 13px;
        color: #94a3b8;
        margin-top: 4px;
    }

    /* ── Form fields ── */
    .field { margin-bottom: 18px; }
    .field label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #374151;
        margin-bottom: 6px;
    }
    .field-wrap { position: relative; }
    .field-icon {
        position: absolute;
        top: 0; bottom: 0; left: 0;
        display: flex; align-items:center;
        padding-left: 13px;
        color: #94a3b8;
        pointer-events: none;
        font-size: 13px;
    }
    .field-input {
        width: 100%;
        height: 44px;
        padding: 0 14px 0 40px;
        border: 1.5px solid #e2e8f0;
        border-radius: 11px;
        font-size: 14px;
        color: #0f172a;
        background: #fff;
        outline: none;
        transition: border-color .15s, box-shadow .15s;
    }
    .field-input:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59,130,246,.12);
    }
    .field-input::placeholder { color: #cbd5e1; }

    /* show/hide toggle */
    .pw-toggle {
        position: absolute;
        top: 0; bottom: 0; right: 0;
        display: flex; align-items:center;
        padding-right: 13px;
        color: #94a3b8;
        cursor: pointer;
        font-size: 13px;
        background: none; border: none;
    }
    .pw-toggle:hover { color: #475569; }

    /* remember row */
    .remember-row {
        display: flex; align-items:center; gap:8px;
        margin-bottom: 22px;
    }
    .remember-row input[type=checkbox] {
        width: 15px; height: 15px;
        border: 1.5px solid #cbd5e1;
        border-radius: 4px;
        accent-color: #2563eb;
        cursor: pointer;
    }
    .remember-row label {
        font-size: 12px;
        color: #64748b;
        cursor: pointer;
    }

    /* submit btn */
    .submit-btn {
        width: 100%;
        height: 46px;
        border-radius: 12px;
        border: none;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: all .18s;
        display: flex; align-items:center; justify-content:center; gap:8px;
    }
    .submit-btn:not(:disabled) {
        background: #2563eb;
        color: #fff;
        box-shadow: 0 4px 14px -2px rgba(37,99,235,.35);
    }
    .submit-btn:not(:disabled):hover {
        background: #1d4ed8;
        box-shadow: 0 6px 18px -2px rgba(37,99,235,.45);
        transform: translateY(-1px);
    }
    .submit-btn:not(:disabled):active { transform: translateY(0); }
    .submit-btn:disabled {
        background: #f1f5f9;
        color: #94a3b8;
        cursor: not-allowed;
    }

    /* alert */
    .alert {
        display: flex; align-items:center; gap:10px;
        padding: 12px 14px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 18px;
        border: 1px solid;
    }
    .alert-success { background:#ecfdf5; border-color:#a7f3d0; color:#065f46; }
    .alert-error   { background:#fef2f2; border-color:#fecaca; color:#991b1b; }
</style>

<div class="login-page">

    {{-- ── LEFT SIDE ─────────────────────────────────────── --}}
    <div class="login-left">
        {{-- Brand --}}
        <div class="brand-mark">
            <div class="brand-icon"><i class="fa-solid fa-shirt"></i></div>
            <span class="brand-name">AyoNyuci</span>
        </div>

        {{-- Tagline --}}
        <div class="left-content">
            <h2 class="left-tagline">
                Kelola laundry<br>lebih <span>teratur.</span>
            </h2>
            <p class="left-desc">
                Platform manajemen laundry untuk admin — pantau transaksi, status cucian, dan keuangan dalam satu tampilan.
            </p>

            <div class="left-stats">
                <div class="stat-box">
                    <p>Status Cucian</p>
                    <p>5 Tahap</p>
                </div>
                <div class="stat-box">
                    <p>Platform</p>
                    <p>Web + Mobile</p>
                </div>
                <div class="stat-box">
                    <p>Manajemen</p>
                    <p>Real-time</p>
                </div>
                <div class="stat-box">
                    <p>Laporan</p>
                    <p>Otomatis</p>
                </div>
            </div>
        </div>

        {{-- Version tag --}}
        <p style="font-size:11px;color:rgba(255,255,255,.35);position:relative;z-index:1;">AyoNyuci Admin · v1.0</p>
    </div>

    {{-- ── RIGHT SIDE ─────────────────────────────────────── --}}
    <div class="login-right">
        <div class="login-box">

            {{-- Mobile brand --}}
            <div class="mobile-brand">
                <div class="mobile-brand-icon"><i class="fa-solid fa-shirt"></i></div>
                <p style="font-size:20px;font-weight:800;color:#0f172a;">AyoNyuci</p>
            </div>

            {{-- Heading --}}
            <div class="form-heading">
                <h1>Masuk ke Dashboard</h1>
                <p>Gunakan akun admin untuk mengakses panel.</p>
            </div>

            {{-- Alerts --}}
            @if (session('status'))
                <div class="alert alert-success">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            {{-- Form --}}
            <form
                method="POST"
                action="{{ route('login') }}"
                x-data="{ loading: false, email: '{{ old('email') }}', password: '' }"
                @submit="loading = true"
            >
                @csrf

                {{-- Email --}}
                <div class="field">
                    <label for="email">Email</label>
                    <div class="field-wrap">
                        <span class="field-icon"><i class="fa-regular fa-envelope"></i></span>
                        <input
                            id="email" name="email" type="email"
                            x-model="email"
                            required autofocus
                            placeholder="admin@ayonyuci.id"
                            class="field-input"
                        >
                    </div>
                </div>

                {{-- Password --}}
                <div class="field" x-data="{ show: false }">
                    <label for="password">Password</label>
                    <div class="field-wrap">
                        <span class="field-icon"><i class="fa-solid fa-lock"></i></span>
                        <input
                            id="password" name="password"
                            :type="show ? 'text' : 'password'"
                            x-model="password"
                            required
                            placeholder="••••••••"
                            class="field-input"
                            style="padding-right:42px;"
                        >
                        <button type="button" class="pw-toggle" @click="show = !show" tabindex="-1">
                            <i :class="show ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye'"></i>
                        </button>
                    </div>
                </div>

                {{-- Remember --}}
                <div class="remember-row">
                    <input id="remember_me" name="remember" type="checkbox">
                    <label for="remember_me">Ingat saya di perangkat ini</label>
                </div>

                {{-- Submit --}}
                <button
                    type="submit"
                    class="submit-btn"
                    :disabled="loading || !email || !password"
                >
                    <span x-show="!loading" class="flex items-center gap-2">
                        Masuk <i class="fa-solid fa-arrow-right text-xs"></i>
                    </span>
                    <span x-show="loading" class="flex items-center gap-2" x-cloak>
                        <i class="fa-solid fa-spinner fa-spin text-xs"></i>
                        Menghubungkan...
                    </span>
                </button>
            </form>

        </div>
    </div>

</div>
@endsection