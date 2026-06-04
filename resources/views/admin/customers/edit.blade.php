@extends('layouts.app')

@section('content')
<style>
    body { font-family: 'Figtree', 'Inter', sans-serif; }
    @keyframes fadeUp { from { opacity:0; transform:translateY(14px); } to { opacity:1; transform:translateY(0); } }
    .fade-up { animation: fadeUp .45s cubic-bezier(.16,1,.3,1) both; }
    .fade-up-2 { animation: fadeUp .45s cubic-bezier(.16,1,.3,1) .09s both; }

    .f-group { margin-bottom: 20px; }
    .f-label { display:block; font-size:12px; font-weight:700; color:#374151; margin-bottom:8px; letter-spacing:.02em; }
    .f-row {
        display:flex; align-items:center;
        border:1.5px solid #e2e8f0; border-radius:12px; background:#fff; overflow:hidden;
        transition:border-color .15s, box-shadow .15s;
    }
    .f-row:focus-within { border-color:#3b82f6; box-shadow:0 0 0 3px rgba(59,130,246,.12); }
    .f-icon {
        flex-shrink:0; width:42px; display:flex; align-items:center; justify-content:center;
        color:#94a3b8; font-size:15px; border-right:1px solid #f1f5f9; height:44px; background:#fafafa;
    }
    .f-input {
        flex:1; height:44px; padding:0 14px; border:none; outline:none;
        font-size:14px; color:#111827; background:transparent; font-family:inherit;
    }
    .f-input::placeholder { color:#cbd5e1; }
    .f-textarea-row {
        display:flex; align-items:flex-start;
        border:1.5px solid #e2e8f0; border-radius:12px; background:#fff; overflow:hidden;
        transition:border-color .15s, box-shadow .15s;
    }
    .f-textarea-row:focus-within { border-color:#3b82f6; box-shadow:0 0 0 3px rgba(59,130,246,.12); }
    .f-textarea-icon {
        flex-shrink:0; width:42px; padding-top:14px; display:flex; justify-content:center;
        color:#94a3b8; font-size:15px; border-right:1px solid #f1f5f9; background:#fafafa; align-self:stretch;
    }
    .f-textarea {
        flex:1; padding:12px 14px; border:none; outline:none;
        font-size:14px; color:#111827; background:transparent; font-family:inherit; resize:vertical; min-height:80px;
    }
    .f-textarea::placeholder { color:#cbd5e1; }
    .pw-eye {
        flex-shrink:0; width:40px; display:flex; align-items:center; justify-content:center;
        color:#94a3b8; cursor:pointer; background:none; border:none; height:44px; font-size:14px;
    }
    .pw-eye:hover { color:#475569; }
    .err-box {
        display:flex; align-items:flex-start; gap:10px; padding:12px 16px; border-radius:12px;
        background:#fef2f2; border:1px solid #fecaca; color:#991b1b; font-size:12px; margin-bottom:20px;
    }
    .hint-chip {
        font-size:10px; font-weight:600; color:#64748b; background:#f8fafc;
        border:1px solid #e2e8f0; border-radius:6px; padding:2px 8px;
    }
    .submit-btn {
        width:100%; height:46px; border:none; border-radius:12px; font-size:13px; font-weight:700;
        font-family:inherit; cursor:pointer; transition:all .18s;
        display:flex; align-items:center; justify-content:center; gap:8px;
    }
    .submit-btn.ready { background:#2563eb; color:#fff; box-shadow:0 4px 14px -2px rgba(37,99,235,.3); }
    .submit-btn.ready:hover { background:#1d4ed8; transform:translateY(-1px); box-shadow:0 6px 18px -2px rgba(37,99,235,.4); }
    .submit-btn.ready:active { transform:none; }
    .submit-btn.disabled { background:#f1f5f9; color:#94a3b8; cursor:not-allowed; }
</style>

<div class="min-h-screen px-4 py-6 md:px-7" style="background:#f4f7fb;">
<div class="mx-auto max-w-lg space-y-5">

    {{-- HEADER --}}
    <div class="fade-up flex items-center justify-between">
        <div>
            <h1 style="font-size:20px;font-weight:800;color:#0f172a;letter-spacing:-.3px;">Edit Customer</h1>
            <p style="font-size:12px;color:#94a3b8;margin-top:3px;">Ubah rincian profil pelanggan.</p>
        </div>
        <a href="{{ route('admin.customers.index') }}"
           style="display:inline-flex;align-items:center;gap:7px;padding:8px 16px;border-radius:10px;border:1px solid #e2e8f0;background:#fff;font-size:12px;font-weight:600;color:#475569;text-decoration:none;box-shadow:0 1px 2px rgba(0,0,0,.04);transition:background .15s;"
           onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='#fff'">
            <i class="fa-solid fa-arrow-left" style="font-size:11px;"></i> Kembali
        </a>
    </div>

    {{-- FORM CARD --}}
    <div class="fade-up-2" style="background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:28px 28px 24px;box-shadow:0 1px 3px rgba(0,0,0,.05);">

        @if($errors->any())
            <div class="err-box">
                <i class="fa-solid fa-triangle-exclamation" style="margin-top:1px;flex-shrink:0;font-size:14px;"></i>
                <div>
                    <p style="font-weight:700;margin-bottom:3px;">Gagal memperbarui data:</p>
                    @foreach($errors->all() as $err)<p>{{ $err }}</p>@endforeach
                </div>
            </div>
        @endif

        <form x-data="{
                    loading: false,
                    orig: {
                        name:    '{{ addslashes(old('name', $customer->user->name)) }}',
                        email:   '{{ addslashes(old('email', $customer->user->email)) }}',
                        phone:   '{{ addslashes(old('phone', $customer->phone)) }}',
                        address: '{{ addslashes(old('address', $customer->address)) }}'
                    },
                    name:    '{{ addslashes(old('name', $customer->user->name)) }}',
                    email:   '{{ addslashes(old('email', $customer->user->email)) }}',
                    phone:   '{{ addslashes(old('phone', $customer->phone)) }}',
                    address: '{{ addslashes(old('address', $customer->address)) }}',
                    password: '',
                    get isDirty() {
                        return this.name    !== this.orig.name    ||
                               this.email   !== this.orig.email   ||
                               this.phone   !== this.orig.phone   ||
                               this.address !== this.orig.address ||
                               this.password !== '';
                    }
                }"
              @submit="loading = true"
              action="{{ route('admin.customers.update', $customer) }}" method="POST">
            @csrf @method('PUT')

            {{-- Name --}}
            <div class="f-group">
                <label class="f-label">Nama Lengkap</label>
                <div class="f-row">
                    <div class="f-icon"><i class="fa-solid fa-user"></i></div>
                    <input name="name" type="text" class="f-input" placeholder="Nama lengkap"
                           x-model="name" required>
                </div>
            </div>

            {{-- Email --}}
            <div class="f-group">
                <label class="f-label">Email Login</label>
                <div class="f-row">
                    <div class="f-icon"><i class="fa-solid fa-envelope"></i></div>
                    <input name="email" type="email" class="f-input" placeholder="Email"
                           x-model="email" required>
                </div>
            </div>

            {{-- Phone --}}
            <div class="f-group">
                <label class="f-label">Nomor HP / WhatsApp</label>
                <div class="f-row">
                    <div class="f-icon"><i class="fa-solid fa-mobile-screen-button"></i></div>
                    <input name="phone" type="text" class="f-input" placeholder="Nomor HP/WhatsApp"
                           x-model="phone" required>
                </div>
            </div>

            {{-- Password optional --}}
            <div class="f-group" x-data="{ show: false }">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;">
                    <label class="f-label" style="margin-bottom:0;">Password Baru</label>
                    <span class="hint-chip">Kosongkan jika tidak diubah</span>
                </div>
                <div class="f-row">
                    <div class="f-icon"><i class="fa-solid fa-key"></i></div>
                    <input name="password" :type="show ? 'text' : 'password'" class="f-input"
                           placeholder="Password baru (opsional)"
                           x-model="password">
                    <button type="button" class="pw-eye" @click="show=!show" tabindex="-1">
                        <i :class="show ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye'"></i>
                    </button>
                </div>
            </div>

            {{-- Address --}}
            <div class="f-group">
                <label class="f-label">Alamat Lengkap</label>
                <div class="f-textarea-row">
                    <div class="f-textarea-icon"><i class="fa-solid fa-location-dot"></i></div>
                    <textarea name="address" class="f-textarea" placeholder="Alamat customer..."
                              x-model="address" required></textarea>
                </div>
            </div>

            <button type="submit" class="submit-btn"
                    :class="loading || !isDirty ? 'disabled' : 'ready'"
                    :disabled="loading || !isDirty">
                <span x-show="!loading" style="display:flex;align-items:center;gap:8px;">
                    <i class="fa-solid fa-square-check"></i> Update Customer
                </span>
                <span x-show="loading" style="display:flex;align-items:center;gap:8px;" x-cloak>
                    <i class="fa-solid fa-spinner fa-spin"></i> Memperbarui...
                </span>
            </button>
        </form>
    </div>

</div>
</div>
@endsection