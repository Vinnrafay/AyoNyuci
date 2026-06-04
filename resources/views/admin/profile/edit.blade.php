@extends('layouts.app')

@section('content')
<style>
    body { font-family: 'Figtree', 'Inter', sans-serif; }
    @keyframes fadeUp { from { opacity:0; transform:translateY(14px); } to { opacity:1; transform:translateY(0); } }
    .fade-up  { animation: fadeUp .45s cubic-bezier(.16,1,.3,1) both; }
    .fade-up-2{ animation: fadeUp .45s cubic-bezier(.16,1,.3,1) .07s both; }
    .fade-up-3{ animation: fadeUp .45s cubic-bezier(.16,1,.3,1) .14s both; }

    .p-card { background:#fff; border:1px solid #e2e8f0; border-radius:16px; padding:28px; box-shadow:0 1px 3px rgba(0,0,0,.05); }

    .f-group { margin-bottom:18px; }
    .f-label { display:block; font-size:12px; font-weight:700; color:#374151; margin-bottom:7px; letter-spacing:.02em; }
    .f-row {
        display:flex; align-items:center;
        border:1.5px solid #e2e8f0; border-radius:12px; background:#fff; overflow:hidden;
        transition:border-color .15s, box-shadow .15s;
    }
    .f-row:focus-within { border-color:#3b82f6; box-shadow:0 0 0 3px rgba(59,130,246,.12); }
    .f-ico {
        flex-shrink:0; width:42px; display:flex; align-items:center; justify-content:center;
        color:#94a3b8; font-size:14px; border-right:1px solid #f1f5f9; height:44px; background:#fafafa;
    }
    .f-input {
        flex:1; height:44px; padding:0 14px; border:none; outline:none;
        font-size:14px; color:#111827; background:transparent; font-family:inherit;
    }
    .f-input::placeholder { color:#cbd5e1; }

    .save-btn {
        height:44px; padding:0 24px; border:none; border-radius:12px; font-size:13px; font-weight:700;
        font-family:inherit; cursor:pointer; transition:all .18s;
        display:inline-flex; align-items:center; gap:8px;
        background:#2563eb; color:#fff; box-shadow:0 4px 14px -2px rgba(37,99,235,.3);
    }
    .save-btn:hover { background:#1d4ed8; transform:translateY(-1px); }
    .save-btn:active { transform:none; }
    .save-btn:disabled { background:#f1f5f9; color:#94a3b8; cursor:not-allowed; box-shadow:none; transform:none; }

    .danger-btn {
        height:44px; padding:0 24px; border:1.5px solid #fecaca; border-radius:12px; font-size:13px; font-weight:700;
        font-family:inherit; cursor:pointer; transition:all .18s;
        display:inline-flex; align-items:center; gap:8px;
        background:#fef2f2; color:#dc2626;
    }
    .danger-btn:hover { background:#fee2e2; border-color:#f87171; }

    .alert-success {
        display:flex; align-items:center; gap:10px; padding:12px 16px; border-radius:12px;
        background:#f0fdf4; border:1px solid #bbf7d0; color:#166534; font-size:13px; margin-bottom:20px;
    }
    .alert-error {
        display:flex; align-items:flex-start; gap:10px; padding:12px 16px; border-radius:12px;
        background:#fef2f2; border:1px solid #fecaca; color:#991b1b; font-size:12px; margin-bottom:20px;
    }

    .avatar-ring {
        width:80px; height:80px; border-radius:22px; background:linear-gradient(135deg,#3b82f6,#6366f1);
        display:flex; align-items:center; justify-content:center;
        font-size:30px; font-weight:900; color:#fff; letter-spacing:-1px;
        box-shadow:0 8px 24px -6px rgba(99,102,241,.4);
        flex-shrink:0;
    }
    .divider { border:none; border-top:1px solid #f1f5f9; margin:24px 0; }
    .section-title { font-size:14px; font-weight:800; color:#0f172a; margin-bottom:4px; }
    .section-sub   { font-size:11px; color:#94a3b8; margin-bottom:20px; }
</style>

<div class="min-h-screen px-4 py-6 md:px-7" style="background:#f4f7fb;">
<div class="mx-auto space-y-5" style="max-width:600px;">

    {{-- HEADER --}}
    <div class="fade-up flex items-center justify-between">
        <div>
            <h1 style="font-size:20px;font-weight:800;color:#0f172a;letter-spacing:-.3px;">Edit Profile</h1>
            <p style="font-size:12px;color:#94a3b8;margin-top:3px;">Kelola informasi akun dan keamanan Anda.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}"
           style="display:inline-flex;align-items:center;gap:7px;padding:8px 16px;border-radius:10px;border:1px solid #e2e8f0;background:#fff;font-size:12px;font-weight:600;color:#475569;text-decoration:none;"
           onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='#fff'">
            <i class="fa-solid fa-arrow-left" style="font-size:11px;"></i> Dashboard
        </a>
    </div>

    {{-- ─── PROFILE INFO CARD ─── --}}
    <div class="p-card fade-up-2">

        {{-- Avatar + Name row --}}
        <div style="display:flex;align-items:center;gap:16px;margin-bottom:24px;">
            @php
                $initials = strtoupper(substr($user->name, 0, 2));
                $colors = [
                    ['from'=>'#3b82f6','to'=>'#6366f1'],
                    ['from'=>'#06b6d4','to'=>'#3b82f6'],
                    ['from'=>'#8b5cf6','to'=>'#ec4899'],
                    ['from'=>'#f59e0b','to'=>'#ef4444'],
                    ['from'=>'#10b981','to'=>'#3b82f6'],
                ];
                $col = $colors[$user->id % count($colors)];
            @endphp
            <div class="avatar-ring"
                 style="background:linear-gradient(135deg,{{ $col['from'] }},{{ $col['to'] }});">
                {{ $initials }}
            </div>
            <div>
                <h2 style="font-size:16px;font-weight:800;color:#0f172a;">{{ $user->name }}</h2>
                <p style="font-size:12px;color:#64748b;margin-top:2px;">{{ $user->email }}</p>
                <span style="display:inline-flex;align-items:center;gap:5px;margin-top:6px;font-size:10px;font-weight:700;color:#059669;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:6px;padding:2px 8px;">
                    <i class="fa-solid fa-shield-check" style="font-size:8px;"></i> Admin
                </span>
            </div>
        </div>

        <hr class="divider">

        <p class="section-title">Informasi Akun</p>
        <p class="section-sub">Perbarui nama dan alamat email akun Anda.</p>

        @if(session('status') === 'profile-updated')
            <div class="alert-success">
                <i class="fa-solid fa-circle-check" style="font-size:15px;color:#22c55e;"></i>
                <span><strong>Berhasil!</strong> Profil Anda telah diperbarui.</span>
            </div>
        @endif

        @if($errors->updateProfile->any())
            <div class="alert-error">
                <i class="fa-solid fa-triangle-exclamation" style="margin-top:1px;flex-shrink:0;"></i>
                <div>@foreach($errors->updateProfile->all() as $e)<p>{{ $e }}</p>@endforeach</div>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.profile.update') }}">
            @csrf @method('PATCH')

            <div class="f-group">
                <label class="f-label">Nama Lengkap</label>
                <div class="f-row">
                    <div class="f-ico"><i class="fa-regular fa-user"></i></div>
                    <input type="text" name="name" class="f-input"
                           value="{{ old('name', $user->name) }}"
                           placeholder="Nama Anda" required autocomplete="name">
                </div>
            </div>

            <div class="f-group">
                <label class="f-label">Email</label>
                <div class="f-row">
                    <div class="f-ico"><i class="fa-regular fa-envelope"></i></div>
                    <input type="email" name="email" class="f-input"
                           value="{{ old('email', $user->email) }}"
                           placeholder="email@contoh.com" required autocomplete="email">
                </div>
                @if($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                    <p style="font-size:11px;color:#f59e0b;margin-top:6px;">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        Email belum diverifikasi. <a href="{{ route('verification.send') }}" style="text-decoration:underline;">Kirim ulang email verifikasi</a>
                    </p>
                @endif
            </div>

            <div style="display:flex;justify-content:flex-end;">
                <button type="submit" class="save-btn">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    {{-- ─── CHANGE PASSWORD CARD ─── --}}
    <div class="p-card fade-up-3">
        <p class="section-title">Ganti Password</p>
        <p class="section-sub">Pastikan menggunakan password yang kuat dan tidak mudah ditebak.</p>

        @if(session('status') === 'password-updated')
            <div class="alert-success">
                <i class="fa-solid fa-circle-check" style="font-size:15px;color:#22c55e;"></i>
                <span><strong>Berhasil!</strong> Password Anda telah diubah.</span>
            </div>
        @endif

        @if($errors->updatePassword->any())
            <div class="alert-error">
                <i class="fa-solid fa-triangle-exclamation" style="margin-top:1px;flex-shrink:0;"></i>
                <div>@foreach($errors->updatePassword->all() as $e)<p>{{ $e }}</p>@endforeach</div>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.profile.password') }}"
              x-data="{ showCur:false, showNew:false, showConf:false, newPass:'', confPass:'' }">
            @csrf @method('PATCH')

            <div class="f-group">
                <label class="f-label">Password Saat Ini</label>
                <div class="f-row">
                    <div class="f-ico"><i class="fa-solid fa-lock"></i></div>
                    <input :type="showCur ? 'text' : 'password'"
                           name="current_password" class="f-input"
                           placeholder="••••••••" autocomplete="current-password">
                    <button type="button" @click="showCur = !showCur"
                            style="padding:0 14px;color:#94a3b8;border:none;background:none;cursor:pointer;">
                        <i :class="showCur ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye'" style="font-size:13px;"></i>
                    </button>
                </div>
            </div>

            <div class="f-group">
                <label class="f-label">Password Baru</label>
                <div class="f-row">
                    <div class="f-ico"><i class="fa-solid fa-key"></i></div>
                    <input :type="showNew ? 'text' : 'password'"
                           name="password" class="f-input" x-model="newPass"
                           placeholder="Min. 8 karakter" autocomplete="new-password">
                    <button type="button" @click="showNew = !showNew"
                            style="padding:0 14px;color:#94a3b8;border:none;background:none;cursor:pointer;">
                        <i :class="showNew ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye'" style="font-size:13px;"></i>
                    </button>
                </div>
                {{-- Strength indicator --}}
                <div style="margin-top:6px;display:flex;gap:4px;" x-show="newPass.length > 0">
                    @for($i = 0; $i < 4; $i++)
                        <div style="height:3px;flex:1;border-radius:4px;transition:background .3s;"
                             :style="newPass.length >= {{ ($i+1)*2 }} ? 'background:' + (newPass.length >= 12 ? '#22c55e' : newPass.length >= 8 ? '#f59e0b' : '#ef4444') : 'background:#e2e8f0'">
                        </div>
                    @endfor
                    <span style="font-size:9px;font-weight:700;min-width:40px;text-align:right;"
                          :style="'color:' + (newPass.length >= 12 ? '#22c55e' : newPass.length >= 8 ? '#f59e0b' : '#ef4444')"
                          x-text="newPass.length >= 12 ? 'Kuat' : newPass.length >= 8 ? 'Sedang' : 'Lemah'">
                    </span>
                </div>
            </div>

            <div class="f-group">
                <label class="f-label">Konfirmasi Password Baru</label>
                <div class="f-row" :style="confPass && newPass !== confPass ? 'border-color:#f87171;box-shadow:0 0 0 3px rgba(239,68,68,.1)' : ''">
                    <div class="f-ico"><i class="fa-solid fa-shield-check"></i></div>
                    <input :type="showConf ? 'text' : 'password'"
                           name="password_confirmation" class="f-input" x-model="confPass"
                           placeholder="Ulangi password baru" autocomplete="new-password">
                    <button type="button" @click="showConf = !showConf"
                            style="padding:0 14px;color:#94a3b8;border:none;background:none;cursor:pointer;">
                        <i :class="showConf ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye'" style="font-size:13px;"></i>
                    </button>
                </div>
                <p style="font-size:11px;color:#ef4444;margin-top:5px;"
                   x-show="confPass && newPass !== confPass">
                    <i class="fa-solid fa-xmark"></i> Password tidak cocok
                </p>
                <p style="font-size:11px;color:#22c55e;margin-top:5px;"
                   x-show="confPass && newPass === confPass && newPass.length >= 8">
                    <i class="fa-solid fa-check"></i> Password cocok
                </p>
            </div>

            <div style="display:flex;justify-content:flex-end;">
                <button type="submit" class="save-btn"
                        :disabled="!newPass || newPass !== confPass || newPass.length < 8">
                    <i class="fa-solid fa-shield-halved"></i> Ganti Password
                </button>
            </div>
        </form>
    </div>

</div>
</div>
@endsection
