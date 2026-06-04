@extends('layouts.app')

@section('content')
@php
    $name = $transaction->customer->user->name ?? 'Customer';
    $words = explode(' ', $name);
    $initials = count($words) >= 2
        ? strtoupper(substr($words[0],0,1).substr($words[1],0,1))
        : strtoupper(substr($name,0,2));
    $avatarColors = ['#2563eb','#059669','#7c3aed','#db2777','#d97706','#475569'];
    $ac = $avatarColors[ord($initials[0] ?? 'A') % count($avatarColors)];

    $statusCfg = [
        'antrian'      => ['bg'=>'#fef9ec','text'=>'#78350f','border'=>'#fde68a','dot'=>'#f59e0b','pulse'=>true,  'label'=>'Antrian'],
        'dicuci'       => ['bg'=>'#eff6ff','text'=>'#1e3a8a','border'=>'#bfdbfe','dot'=>'#3b82f6','pulse'=>true,  'label'=>'Sedang Dicuci'],
        'disetrika'    => ['bg'=>'#f5f3ff','text'=>'#4c1d95','border'=>'#ddd6fe','dot'=>'#8b5cf6','pulse'=>true,  'label'=>'Disetrika'],
        'siap diambil' => ['bg'=>'#ecfdf5','text'=>'#064e3b','border'=>'#a7f3d0','dot'=>'#10b981','pulse'=>false, 'label'=>'Siap Diambil'],
        'diambil'      => ['bg'=>'#f8fafc','text'=>'#475569','border'=>'#e2e8f0','dot'=>'#94a3b8','pulse'=>false, 'label'=>'Sudah Diambil'],
    ];
    $sc = $statusCfg[$transaction->status] ?? $statusCfg['diambil'];

    $days = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    $months = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $createdAt = $transaction->created_at;
    $dateStr = $days[$createdAt->format('w')] . ', ' . $createdAt->format('j') . ' ' . $months[(int)$createdAt->format('n')] . ' ' . $createdAt->format('Y');
    $timeStr = $createdAt->format('H:i');
@endphp

<style>
    .show-root { font-family: 'Figtree', 'Inter', sans-serif; }
    @keyframes up {
        from { opacity:0; transform:translateY(12px); }
        to   { opacity:1; transform:translateY(0); }
    }
    .u1 { animation: up .4s cubic-bezier(.16,1,.3,1) both; }
    .u2 { animation: up .4s cubic-bezier(.16,1,.3,1) .08s both; }
    .u3 { animation: up .4s cubic-bezier(.16,1,.3,1) .16s both; }

    .card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 1px 3px rgba(0,0,0,.04);
    }
    .sec-label {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .1em;
        color: #94a3b8;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .info-row {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        font-size: 13px;
        color: #475569;
        margin-bottom: 8px;
    }
    .info-row i { color: #cbd5e1; width: 14px; flex-shrink:0; margin-top:1px; }
    .info-row span { color: #0f172a; }

    .badge {
        display:inline-flex; align-items:center; gap:4px;
        padding: 3px 10px; border-radius:999px;
        font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:.06em;
        border:1px solid;
    }
    .dot { width:6px; height:6px; border-radius:50%; flex-shrink:0; }

    /* ── status select ── */
    .status-select {
        width:100%;
        height: 42px;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 600;
        padding: 0 32px 0 14px;
        color: #374151;
        background: #f8fafc;
        outline: none;
        cursor: pointer;
        transition: border-color .15s;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' stroke='%2394a3b8' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
    }
    .status-select:focus { border-color:#3b82f6; }

    /* ── Timeline ── */
    .timeline { position:relative; padding-left: 20px; }
    .timeline::before {
        content:'';
        position:absolute; left:6px; top:6px; bottom:6px;
        width:1px; background:#f1f5f9;
    }
    .tl-item {
        position:relative;
        padding-bottom: 18px;
        padding-left: 16px;
    }
    .tl-item:last-child { padding-bottom:0; }
    .tl-dot {
        position:absolute; left:-20px; top:3px;
        width:13px; height:13px;
        border-radius:50%;
        border:2px solid #fff;
        box-shadow: 0 0 0 1px #e2e8f0;
    }
    .tl-dot.active {
        box-shadow: 0 0 0 3px rgba(59,130,246,.2);
    }

    /* ── Print struk ── */
    @media print {
        body * { visibility:hidden; }
        #receipt-print, #receipt-print * { visibility:visible; }
        #receipt-print {
            position:absolute; left:0; top:0;
            width:80mm;
            padding:4mm;
            font-family:'Courier New',Courier,monospace;
            font-size:11.5px;
            color:#000;
            background:#fff;
        }
        @page { size:auto; margin:5mm; }
        html,body { background:#fff; margin:0; padding:0; }
    }
    @media screen {
        #receipt-print { display:none; }
    }
</style>

<div class="show-root min-h-screen px-4 py-6 md:px-7" style="background:#f4f7fb;">
<div class="mx-auto max-w-5xl space-y-5">

    {{-- HEADER --}}
    <div class="u1 card flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-3.5">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600 border border-blue-100">
                <i class="fa-solid fa-receipt text-lg"></i>
            </div>
            <div>
                <div class="flex items-center gap-2.5 flex-wrap">
                    <h1 class="font-mono text-lg font-extrabold text-slate-900">{{ $transaction->invoice_code }}</h1>
                    <span class="badge" style="background:{{ $sc['bg'] }};color:{{ $sc['text'] }};border-color:{{ $sc['border'] }};">
                        <span class="dot {{ $sc['pulse'] ? 'animate-pulse' : '' }}" style="background:{{ $sc['dot'] }};"></span>
                        {{ $sc['label'] }}
                    </span>
                </div>
                <p class="text-xs text-slate-400 mt-0.5">{{ $dateStr }} · {{ $timeStr }} WIB</p>
            </div>
        </div>
        <div class="flex gap-2 shrink-0">
            <button onclick="window.print()"
                    class="inline-flex items-center gap-2 rounded-xl border border-blue-200 bg-blue-50 px-4 py-2.5 text-xs font-bold text-blue-700 hover:bg-blue-100 transition">
                <i class="fa-solid fa-print text-xs"></i> Cetak Struk
            </button>
            <a href="{{ route('admin.transactions.index') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">
                <i class="fa-solid fa-arrow-left text-xs"></i> Kembali
            </a>
        </div>
    </div>

    {{-- MAIN GRID --}}
    <div class="u2 grid grid-cols-1 gap-5 lg:grid-cols-3">

        {{-- LEFT: customer + laundry info --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- Customer --}}
            <div class="card">
                <p class="sec-label"><i class="fa-solid fa-user"></i> Pelanggan</p>
                <div class="flex items-center gap-4 mb-5">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl text-white font-extrabold text-xl"
                         style="background:{{ $ac }};">{{ $initials }}</div>
                    <div>
                        <h2 class="font-extrabold text-slate-900 text-base">{{ $name }}</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Pelanggan AyoNyuci</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-1 border-t border-slate-50 pt-4">
                    <div class="info-row">
                        <i class="fa-solid fa-envelope"></i>
                        <span>{{ $transaction->customer->user->email ?? '-' }}</span>
                    </div>
                    <div class="info-row">
                        <i class="fa-solid fa-phone"></i>
                        <span>{{ $transaction->customer->phone ?? '-' }}</span>
                    </div>
                    <div class="info-row sm:col-span-2">
                        <i class="fa-solid fa-location-dot"></i>
                        <span>{{ $transaction->customer->address ?? '-' }}</span>
                    </div>
                </div>
            </div>

            {{-- Laundry Detail --}}
            <div class="card">
                <p class="sec-label"><i class="fa-solid fa-soap"></i> Detail Cucian</p>
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                    <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                        <p class="text-[10px] font-semibold text-slate-400 mb-1">Layanan</p>
                        <p class="font-extrabold text-slate-900 text-sm leading-tight">{{ $transaction->service->service_name ?? '-' }}</p>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                        <p class="text-[10px] font-semibold text-slate-400 mb-1">Tarif / Unit</p>
                        <p class="font-bold text-slate-800 text-sm">Rp{{ number_format($transaction->service->price ?? 0, 0, ',', '.') }}</p>
                        <p class="text-[10px] text-slate-400">per {{ $transaction->service->unit ?? '' }}</p>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                        <p class="text-[10px] font-semibold text-slate-400 mb-1">Jumlah</p>
                        <p class="font-extrabold text-slate-900 text-sm">{{ number_format($transaction->service_unit, 2, ',', '.') }}</p>
                        <p class="text-[10px] text-slate-400">{{ $transaction->service->unit ?? '' }}</p>
                    </div>
                    <div class="bg-blue-50 rounded-xl p-4 border border-blue-100">
                        <p class="text-[10px] font-semibold text-blue-400 mb-1">Total Biaya</p>
                        <p class="font-extrabold text-blue-700 text-base">Rp{{ number_format($transaction->total_price, 0, ',', '.') }}</p>
                    </div>
                </div>

                {{-- Kasir info --}}
                <div class="mt-4 pt-4 border-t border-slate-50 flex items-center gap-2">
                    <i class="fa-solid fa-user-tie text-[11px] text-slate-400"></i>
                    <span class="text-xs text-slate-500">Dicatat oleh: <span class="font-semibold text-slate-700">{{ $transaction->admin->name ?? 'Admin' }}</span></span>
                </div>
            </div>

            {{-- Timeline/Progress --}}
            <div class="card">
                <p class="sec-label"><i class="fa-solid fa-timeline"></i> Alur Pengerjaan</p>
                @php
                    $steps = [
                        'antrian'      => ['label'=>'Antrian',      'icon'=>'fa-clock-rotate-left', 'clr'=>'#f59e0b'],
                        'dicuci'       => ['label'=>'Dicuci',       'icon'=>'fa-water',             'clr'=>'#3b82f6'],
                        'disetrika'    => ['label'=>'Disetrika',    'icon'=>'fa-shirt',             'clr'=>'#8b5cf6'],
                        'siap diambil' => ['label'=>'Siap Diambil', 'icon'=>'fa-circle-check',      'clr'=>'#10b981'],
                        'diambil'      => ['label'=>'Diambil',      'icon'=>'fa-hand-holding-hand', 'clr'=>'#64748b'],
                    ];
                    $stepKeys = array_keys($steps);
                    $currentIdx = array_search($transaction->status, $stepKeys);
                @endphp
                <div class="timeline">
                    @foreach ($steps as $key => $step)
                        @php
                            $idx = array_search($key, $stepKeys);
                            $done = $idx <= $currentIdx;
                            $active = $key === $transaction->status;
                        @endphp
                        <div class="tl-item">
                            <div class="tl-dot {{ $active ? 'active' : '' }}"
                                 style="background:{{ $done ? $step['clr'] : '#e2e8f0' }};"></div>
                            <div class="flex items-center gap-2.5">
                                <div class="flex h-7 w-7 items-center justify-center rounded-lg text-xs"
                                     style="background:{{ $done ? $step['clr'].'18' : '#f8fafc' }};color:{{ $done ? $step['clr'] : '#cbd5e1' }};">
                                    <i class="fa-solid {{ $step['icon'] }}"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-{{ $active ? 'extrabold' : ($done ? 'semibold' : 'medium') }} {{ $active ? 'text-slate-900' : ($done ? 'text-slate-700' : 'text-slate-400') }}">
                                        {{ $step['label'] }}
                                        @if ($active)
                                            <span class="ml-1.5 text-[9px] font-bold uppercase tracking-wider px-1.5 py-0.5 rounded" style="background:{{ $step['clr'] }}18;color:{{ $step['clr'] }}">Saat ini</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- RIGHT SIDEBAR --}}
        <div class="space-y-5">

            {{-- Payment --}}
            <div class="card">
                <p class="sec-label"><i class="fa-solid fa-credit-card"></i> Pembayaran</p>
                <div class="space-y-3">
                    <div class="flex items-center justify-between py-2.5 border-b border-slate-50">
                        <span class="text-xs text-slate-500">Metode</span>
                        <span class="text-xs font-bold text-slate-800 capitalize flex items-center gap-1.5">
                            <i class="fa-solid fa-{{ $transaction->payment_method === 'cash' ? 'money-bill' : 'building-columns' }} text-slate-400"></i>
                            {{ ucfirst($transaction->payment_method) }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between py-2.5 border-b border-slate-50">
                        <span class="text-xs text-slate-500">Status</span>
                        @if($transaction->payment_status === 'paid')
                            <span class="badge" style="background:#ecfdf5;color:#065f46;border-color:#a7f3d0;">
                                <span class="dot" style="background:#10b981;"></span> Lunas
                            </span>
                        @else
                            <span class="badge" style="background:#fef9ec;color:#78350f;border-color:#fde68a;">
                                <span class="dot animate-pulse" style="background:#f59e0b;"></span> Pending
                            </span>
                        @endif
                    </div>
                    @if($transaction->paid_at)
                        <div class="flex items-center justify-between py-2">
                            <span class="text-xs text-slate-500">Waktu Lunas</span>
                            <span class="text-xs font-semibold text-emerald-700">{{ \Carbon\Carbon::parse($transaction->paid_at)->format('d/m/Y H:i') }}</span>
                        </div>
                    @endif
                    <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                        <span class="text-xs font-semibold text-slate-700">Total Tagihan</span>
                        <span class="font-extrabold text-slate-900 text-base">Rp{{ number_format($transaction->total_price, 0, ',', '.') }}</span>
                    </div>
                </div>

                @if($transaction->payment_status !== 'paid')
                    <form action="{{ route('admin.transactions.confirmPayment', $transaction) }}" method="POST" class="mt-4">
                        @csrf @method('PATCH')
                        <button type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 py-2.5 text-xs font-bold text-white hover:bg-emerald-700 transition shadow-sm shadow-emerald-600/20">
                            <i class="fa-solid fa-circle-check"></i> Konfirmasi Pembayaran
                        </button>
                    </form>
                @endif

                @if($transaction->payment_proof)
                    <div class="mt-4 pt-4 border-t border-slate-100">
                        <p class="text-[11px] font-semibold text-slate-400 mb-2">Bukti Transfer</p>
                        <div class="group relative overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
                            <img src="{{ asset('storage/'.$transaction->payment_proof) }}"
                                 class="w-full max-h-44 object-cover"
                                 alt="Bukti Transfer">
                            <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <a href="{{ asset('storage/'.$transaction->payment_proof) }}" target="_blank"
                                   class="bg-white rounded-lg px-3 py-1.5 text-xs font-bold text-slate-800 shadow-lg hover:bg-slate-50 flex items-center gap-1">
                                    <i class="fa-solid fa-expand text-[10px]"></i> Buka
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

                @if($transaction->payment_method === 'transfer' && $transaction->payment_status !== 'paid')
                    <div class="mt-4 pt-4 border-t border-slate-100">
                        <p class="text-[11px] font-semibold text-slate-400 mb-2">
                            {{ $transaction->payment_proof ? 'Ganti Bukti Transfer' : 'Upload Bukti Transfer' }}
                        </p>
                        <form action="{{ route('admin.transactions.uploadProof', $transaction) }}" method="POST" enctype="multipart/form-data" class="space-y-2">
                            @csrf
                            <input type="file" name="payment_proof" required class="w-full rounded-xl border border-slate-200 text-xs bg-white p-2 file:mr-4 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition">
                            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 py-2 text-xs font-bold text-white hover:bg-blue-700 transition shadow-sm">
                                <i class="fa-solid fa-upload text-[10px]"></i> {{ $transaction->payment_proof ? 'Ganti Bukti' : 'Upload Bukti' }}
                            </button>
                        </form>
                    </div>
                @endif
            </div>

            {{-- Update Status --}}
            <div class="card">
                <p class="sec-label"><i class="fa-solid fa-arrows-spin"></i> Update Status Cucian</p>
                <form x-data="{ loading: false }"
                      @submit="loading = true"
                      action="{{ route('admin.transactions.updateStatus', $transaction) }}"
                      method="POST"
                      class="space-y-3">
                    @csrf @method('PATCH')
                    <select name="status" class="status-select">
                        @foreach (['antrian','dicuci','disetrika','siap diambil','diambil'] as $opt)
                            <option value="{{ $opt }}" @selected($transaction->status === $opt)>{{ ucwords($opt) }}</option>
                        @endforeach
                    </select>
                    <button type="submit"
                            :disabled="loading"
                            :class="loading ? 'bg-slate-200 text-slate-400 cursor-not-allowed' : 'bg-blue-600 text-white hover:bg-blue-700 shadow-sm shadow-blue-600/20'"
                            class="w-full inline-flex items-center justify-center gap-2 rounded-xl py-2.5 text-xs font-bold transition">
                        <span x-show="!loading" class="flex items-center gap-2">
                            <i class="fa-solid fa-arrows-rotate"></i> Simpan Status
                        </span>
                        <span x-show="loading" class="flex items-center gap-2" x-cloak>
                            <i class="fa-solid fa-spinner fa-spin"></i> Memproses...
                        </span>
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>
</div>

{{-- PRINT RECEIPT --}}
<div id="receipt-print">
    <div style="text-align:center;margin-bottom:8px;">
        <p style="font-size:17px;font-weight:bold;letter-spacing:2px;margin:0;">AYONYUCI</p>
        <p style="font-size:10px;margin:1px 0;">Jasa Laundry & Cuci Profesional</p>
        <p style="font-size:10px;margin:1px 0;">Telp: 0812-3456-7890</p>
    </div>
    <div style="border-top:1px dashed #000;margin:6px 0;"></div>
    <table style="width:100%;font-size:11px;border-collapse:collapse;">
        <tr><td style="padding:2px 0;width:42%;">No. Nota</td><td style="padding:2px 0;font-weight:bold;font-family:monospace;">: {{ $transaction->invoice_code }}</td></tr>
        <tr><td style="padding:2px 0;">Tanggal</td><td style="padding:2px 0;">: {{ $transaction->created_at->format('d/m/Y H:i') }}</td></tr>
        <tr><td style="padding:2px 0;">Kasir</td><td style="padding:2px 0;">: {{ $transaction->admin->name ?? 'Admin' }}</td></tr>
        <tr><td style="padding:2px 0;">Customer</td><td style="padding:2px 0;font-weight:bold;">: {{ $name }}</td></tr>
        <tr><td style="padding:2px 0;">No. Telp</td><td style="padding:2px 0;">: {{ $transaction->customer->phone ?? '-' }}</td></tr>
        <tr><td style="padding:2px 0;">Alamat</td><td style="padding:2px 0;">: {{ $transaction->customer->address ?? '-' }}</td></tr>
    </table>
    <div style="border-top:1px dashed #000;margin:6px 0;"></div>
    <table style="width:100%;font-size:11px;border-collapse:collapse;">
        <thead>
            <tr style="border-bottom:1px solid #000;">
                <th style="text-align:left;padding:2px 0;font-size:10px;">LAYANAN</th>
                <th style="text-align:right;padding:2px 0;font-size:10px;">QTY</th>
                <th style="text-align:right;padding:2px 0;font-size:10px;">HARGA</th>
                <th style="text-align:right;padding:2px 0;font-size:10px;">TOTAL</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding:4px 0;word-wrap:break-word;max-width:80px;">{{ $transaction->service->service_name ?? '-' }}</td>
                <td style="text-align:right;padding:4px 0;">{{ number_format($transaction->service_unit, 2, ',', '.') }} {{ $transaction->service->unit ?? '' }}</td>
                <td style="text-align:right;padding:4px 0;">{{ number_format($transaction->service->price ?? 0, 0, ',', '.') }}</td>
                <td style="text-align:right;padding:4px 0;font-weight:bold;">{{ number_format($transaction->total_price, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
    <div style="border-top:1px dashed #000;margin:6px 0;"></div>
    <table style="width:100%;font-size:11px;border-collapse:collapse;">
        <tr>
            <td style="padding:3px 0;font-weight:bold;font-size:13px;">TOTAL</td>
            <td style="text-align:right;padding:3px 0;font-weight:bold;font-size:13px;">Rp{{ number_format($transaction->total_price, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td style="padding:2px 0;">Metode Bayar</td>
            <td style="text-align:right;padding:2px 0;text-transform:uppercase;">{{ $transaction->payment_method }}</td>
        </tr>
        <tr>
            <td style="padding:2px 0;">Status Bayar</td>
            <td style="text-align:right;padding:2px 0;font-weight:bold;">{{ $transaction->payment_status === 'paid' ? 'LUNAS' : 'BELUM LUNAS' }}</td>
        </tr>
        @if($transaction->paid_at)
        <tr>
            <td style="padding:2px 0;">Waktu Lunas</td>
            <td style="text-align:right;padding:2px 0;">{{ \Carbon\Carbon::parse($transaction->paid_at)->format('d/m/Y H:i') }}</td>
        </tr>
        @endif
        <tr>
            <td style="padding:2px 0;">Status Cucian</td>
            <td style="text-align:right;padding:2px 0;">{{ ucwords($transaction->status) }}</td>
        </tr>
    </table>
    <div style="border-top:1px dashed #000;margin:6px 0;"></div>
    <div style="text-align:center;margin-top:8px;font-size:10px;line-height:1.7;">
        <p style="margin:0;font-weight:bold;">Terima Kasih atas Kepercayaan Anda!</p>
        <p style="margin:0;">Cucian Bersih, Rapi &amp; Harum</p>
        <p style="margin:2px 0;font-size:9px;color:#555;">Simpan struk ini sebagai bukti pengambilan</p>
    </div>
</div>
@endsection