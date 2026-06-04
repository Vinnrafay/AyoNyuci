@extends('layouts.app')

@section('content')
@php
    $days   = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    $months = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $today  = $days[date('w')] . ', ' . date('j') . ' ' . $months[date('n')] . ' ' . date('Y');
    $hour   = (int) date('H');
    $greeting = $hour < 11 ? 'Pagi' : ($hour < 15 ? 'Siang' : ($hour < 18 ? 'Sore' : 'Malam'));

    $statusDetails = [
        'antrian'      => ['label' => 'Antrian',      'value' => $statusStats['antrian'] ?? 0,      'icon' => 'fa-clock-rotate-left', 'clr' => '#f59e0b', 'bg' => '#fef9ec', 'text' => '#78350f', 'border' => '#fde68a', 'desc' => 'Menunggu proses'],
        'dicuci'       => ['label' => 'Dicuci',       'value' => $statusStats['dicuci'] ?? 0,       'icon' => 'fa-water',             'clr' => '#3b82f6', 'bg' => '#eff6ff', 'text' => '#1e3a8a', 'border' => '#bfdbfe', 'desc' => 'Dalam mesin cuci'],
        'disetrika'    => ['label' => 'Disetrika',    'value' => $statusStats['disetrika'] ?? 0,    'icon' => 'fa-shirt',             'clr' => '#8b5cf6', 'bg' => '#f5f3ff', 'text' => '#4c1d95', 'border' => '#ddd6fe', 'desc' => 'Proses setrika'],
        'siap diambil' => ['label' => 'Siap Diambil', 'value' => $statusStats['siap diambil'] ?? 0, 'icon' => 'fa-circle-check',      'clr' => '#10b981', 'bg' => '#ecfdf5', 'text' => '#064e3b', 'border' => '#a7f3d0', 'desc' => 'Bisa diambil'],
        'diambil'      => ['label' => 'Diambil',      'value' => $statusStats['diambil'] ?? 0,      'icon' => 'fa-hand-holding-hand', 'clr' => '#94a3b8', 'bg' => '#f8fafc', 'text' => '#475569', 'border' => '#e2e8f0', 'desc' => 'Sudah selesai'],
    ];
@endphp

<style>
    .dash-root { font-family: 'Figtree', 'Inter', sans-serif; }

    @keyframes up {
        from { opacity:0; transform:translateY(14px); }
        to   { opacity:1; transform:translateY(0); }
    }
    .u1 { animation: up .45s cubic-bezier(.16,1,.3,1) both; }
    .u2 { animation: up .45s cubic-bezier(.16,1,.3,1) .07s both; }
    .u3 { animation: up .45s cubic-bezier(.16,1,.3,1) .14s both; }
    .u4 { animation: up .45s cubic-bezier(.16,1,.3,1) .21s both; }
    .u5 { animation: up .45s cubic-bezier(.16,1,.3,1) .28s both; }

    /* ── Header ─────────────────────────────── */
    .dash-header {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px 28px;
    }

    /* ── KPI row ─────────────────────────────── */
    .kpi-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 14px; }
    @media (max-width:900px) { .kpi-grid { grid-template-columns: repeat(2,1fr); } }
    @media (max-width:560px) { .kpi-grid { grid-template-columns: 1fr; } }

    .kpi-box {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px 20px;
        transition: box-shadow .2s, transform .2s, border-color .2s;
        position: relative;
        overflow: hidden;
    }
    .kpi-box:hover { transform: translateY(-2px); box-shadow: 0 8px 24px -6px rgba(0,0,0,.09); border-color: #cbd5e1; }
    .kpi-box .top-bar { position:absolute; top:0; left:0; right:0; height:3px; border-radius:14px 14px 0 0; }

    /* ── Status cards ────────────────────────── */
    .sc-grid { display:grid; grid-template-columns:repeat(5,1fr); gap:12px; }
    @media (max-width:800px) { .sc-grid { grid-template-columns:repeat(3,1fr); } }
    @media (max-width:480px) { .sc-grid { grid-template-columns:repeat(2,1fr); } }

    .sc-card {
        border-radius: 13px;
        padding: 16px;
        border: 1.5px solid;
        transition: transform .18s, box-shadow .18s;
    }
    .sc-card:hover { transform: translateY(-2px); box-shadow: 0 6px 18px -4px rgba(0,0,0,.1); }

    /* ── Transactions ────────────────────────── */
    .tx-wrap {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 22px;
    }
    .tx-row {
        display:flex; align-items:center; justify-content:space-between; gap:12px;
        padding: 11px 13px;
        border-radius: 11px;
        border: 1px solid #f1f5f9;
        transition: background .15s, border-color .15s;
    }
    .tx-row:hover { background: #f8fafc; border-color: #e2e8f0; }

    /* ── Badge ───────────────────────────────── */
    .badge {
        display:inline-flex; align-items:center; gap:4px;
        padding: 2px 9px; border-radius:999px;
        font-size:9px; font-weight:700; text-transform:uppercase; letter-spacing:.06em;
        border: 1px solid;
    }

    /* ── Panel ───────────────────────────────── */
    .panel {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 22px;
    }

    /* ── Chart ───────────────────────────────── */
    .chart-panel {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 22px 24px;
    }
    .chart-tab-btn {
        padding: 5px 14px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        border: 1px solid transparent;
        transition: all .15s;
        background: none;
        color: #94a3b8;
    }
    .chart-tab-btn.active {
        background: #eff6ff;
        color: #2563eb;
        border-color: #bfdbfe;
    }

    /* ── Quick action btn ───────────────────── */
    .qa {
        display:flex; align-items:center; justify-content:space-between; gap:10px;
        padding: 12px 14px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background: #fafafa;
        text-decoration: none;
        transition: background .18s, border-color .18s, transform .18s;
    }
    .qa:hover { background: #eff6ff; border-color: #bfdbfe; transform: translateX(3px); }

    /* ── Alert banner ───────────────────────── */
    .alert-banner {
        display:flex; align-items:center; gap:12px;
        background: #fffbeb;
        border: 1px solid #fde68a;
        border-radius: 12px;
        padding: 13px 16px;
    }

    /* ── Section heading ─────────────────────── */
    .sec-title {
        font-size: 13px;
        font-weight: 800;
        color: #0f172a;
        display:flex; align-items:center; gap:8px;
        margin-bottom: 4px;
    }
    .sec-title .ic {
        display:inline-flex; align-items:center; justify-content:center;
        width:24px; height:24px; border-radius:8px;
        font-size:10px;
    }
    .sec-sub { font-size:11px; color:#94a3b8; margin-bottom:16px; }
</style>

<div class="dash-root min-h-screen px-4 py-6 md:px-7" style="background:#f4f7fb;">
<div class="mx-auto max-w-7xl space-y-5">

{{-- ═══════════════════════════════════════════════════
     HEADER — clean white card, no gradient gimmick
════════════════════════════════════════════════════ --}}
<div class="dash-header u1 flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <p class="text-sm text-slate-500 mb-0.5">
            Selamat {{ $greeting }}, <span class="font-semibold text-slate-800">{{ Auth::user()->name ?? 'Admin' }}</span>
        </p>
        <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Dashboard AyoNyuci</h1>
        <p class="text-xs text-slate-400 mt-1 flex items-center gap-1.5">
            <i class="fa-regular fa-calendar-days"></i>
            {{ $today }}
        </p>
    </div>
    <div class="flex flex-wrap gap-2.5 shrink-0">
        <a href="{{ route('admin.transactions.create') }}"
           class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-xs font-bold text-white shadow-sm shadow-blue-600/20 hover:bg-blue-700 transition-all active:scale-95">
            <i class="fa-solid fa-plus"></i> Transaksi Baru
        </a>
        <a href="{{ route('admin.customers.index') }}"
           class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-600 hover:border-slate-300 hover:bg-slate-50 transition-all active:scale-95">
            <i class="fa-solid fa-users text-slate-400"></i> Pelanggan
        </a>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════
     TODAY STATS — 4 metric boxes
════════════════════════════════════════════════════ --}}
<div class="kpi-grid u2">
    {{-- Transaksi Hari Ini --}}
    <div class="kpi-box">
        <div class="top-bar" style="background:#3b82f6;"></div>
        <div class="flex items-start justify-between">
            <div>
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide">Transaksi Hari Ini</p>
                <h3 class="text-2xl font-extrabold text-slate-900 mt-1 tracking-tight">{{ $todayTransactions ?? 0 }}</h3>
                <p class="text-[11px] text-slate-400 mt-0.5">dari {{ $totalLaundryMasuk ?? 0 }} total</p>
            </div>
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-500 shrink-0">
                <i class="fa-solid fa-basket-shopping text-sm"></i>
            </div>
        </div>
    </div>

    {{-- Pendapatan Hari Ini --}}
    <div class="kpi-box">
        <div class="top-bar" style="background:#10b981;"></div>
        <div class="flex items-start justify-between">
            <div>
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide">Pendapatan Hari Ini</p>
                <h3 class="text-xl font-extrabold text-slate-900 mt-1 tracking-tight">Rp {{ number_format($todayRevenue ?? 0, 0, ',', '.') }}</h3>
                <p class="text-[11px] text-slate-400 mt-0.5">lunas · total Rp {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}</p>
            </div>
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-500 shrink-0">
                <i class="fa-solid fa-money-bill-wave text-sm"></i>
            </div>
        </div>
    </div>

    {{-- Belum Dibayar --}}
    <div class="kpi-box" style="border-color: {{ ($pendingPayment ?? 0) > 0 ? '#fde68a' : '#e2e8f0' }}; background: {{ ($pendingPayment ?? 0) > 0 ? '#fffdf5' : '#fff' }}">
        <div class="top-bar" style="background:{{ ($pendingPayment ?? 0) > 0 ? '#f59e0b' : '#e2e8f0' }};"></div>
        <div class="flex items-start justify-between">
            <div>
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide">Belum Dibayar</p>
                <h3 class="text-2xl font-extrabold mt-1 tracking-tight {{ ($pendingPayment ?? 0) > 0 ? 'text-amber-600' : 'text-slate-900' }}">{{ $pendingPayment ?? 0 }}</h3>
                <p class="text-[11px] text-slate-400 mt-0.5">Rp {{ number_format($pendingRevenue ?? 0, 0, ',', '.') }} tertunda</p>
            </div>
            <div class="flex h-10 w-10 items-center justify-center rounded-xl shrink-0 {{ ($pendingPayment ?? 0) > 0 ? 'bg-amber-50 text-amber-500' : 'bg-slate-50 text-slate-400' }}">
                <i class="fa-solid fa-clock text-sm"></i>
            </div>
        </div>
    </div>

    {{-- Sedang Diproses --}}
    <div class="kpi-box">
        <div class="top-bar" style="background:#8b5cf6;"></div>
        <div class="flex items-start justify-between">
            <div>
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide">Sedang Diproses</p>
                <h3 class="text-2xl font-extrabold text-slate-900 mt-1 tracking-tight">{{ $activeCount ?? 0 }}</h3>
                <p class="text-[11px] text-slate-400 mt-0.5">antrian + cuci + setrika + siap</p>
            </div>
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-violet-500 shrink-0">
                <i class="fa-solid fa-arrows-spin text-sm"></i>
            </div>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════
     CHART — 7-day trend
════════════════════════════════════════════════════ --}}
@php
    $chartLabels  = $chartDays->pluck('label');
    $chartCounts  = $chartDays->pluck('count');
    $chartRevenue = $chartDays->pluck('revenue');
@endphp
<div class="chart-panel u2">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-5">
        <div>
            <h2 class="sec-title" style="margin-bottom:2px;">
                <span class="ic bg-blue-50 text-blue-600"><i class="fa-solid fa-chart-line"></i></span>
                Tren 7 Hari Terakhir
            </h2>
            <p class="sec-sub" style="margin-bottom:0;">Grafik transaksi &amp; pendapatan harian.</p>
        </div>
        <div class="flex gap-2 shrink-0">
            <button class="chart-tab-btn active" id="btn-revenue" onclick="switchChart('revenue')">Pendapatan</button>
            <button class="chart-tab-btn" id="btn-count" onclick="switchChart('count')">Transaksi</button>
        </div>
    </div>
    <div style="position:relative;height:220px;">
        <canvas id="dashChart"></canvas>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════
     PENDING PAYMENT ALERT (hanya muncul kalau ada)
════════════════════════════════════════════════════ --}}
@if (($pendingPayment ?? 0) > 0)
<div class="alert-banner u2">
    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-600">
        <i class="fa-solid fa-triangle-exclamation text-sm"></i>
    </div>
    <div class="flex-1 min-w-0">
        <p class="text-sm font-bold text-amber-800">{{ $pendingPayment }} transaksi belum dibayar</p>
        <p class="text-xs text-amber-600/80">Total tagihan tertunda: <span class="font-bold">Rp {{ number_format($pendingRevenue ?? 0, 0, ',', '.') }}</span></p>
    </div>
    <a href="{{ route('admin.transactions.index') }}"
       class="shrink-0 inline-flex items-center gap-1.5 rounded-lg bg-amber-500 px-3.5 py-2 text-[11px] font-bold text-white hover:bg-amber-600 transition whitespace-nowrap">
        Cek Sekarang <i class="fa-solid fa-arrow-right text-[9px]"></i>
    </a>
</div>
@endif

{{-- ═══════════════════════════════════════════════════
     MAIN GRID
════════════════════════════════════════════════════ --}}
<div class="u3 grid grid-cols-1 gap-5 lg:grid-cols-3">

    {{-- LEFT: Status + Transactions ──────────── --}}
    <div class="lg:col-span-2 space-y-5">

        {{-- STATUS CUCIAN ─────────────────── --}}
        <div class="panel">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="sec-title">
                        <span class="ic bg-blue-50 text-blue-600"><i class="fa-solid fa-layer-group"></i></span>
                        Status Cucian
                    </h2>
                    <p class="sec-sub" style="margin-bottom:0">Distribusi laundry berdasarkan tahap pengerjaan.</p>
                </div>
                <span class="text-[11px] font-semibold text-slate-400 bg-slate-50 border border-slate-200 px-3 py-1 rounded-full">
                    {{ array_sum(array_column($statusDetails, 'value')) }} total
                </span>
            </div>

            <div class="sc-grid">
                @foreach ($statusDetails as $status)
                    <div class="sc-card" style="background:{{ $status['bg'] }}; border-color:{{ $status['border'] }};">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl mb-3" style="background:{{ $status['clr'] }}18;">
                            <i class="fa-solid {{ $status['icon'] }} text-sm" style="color:{{ $status['clr'] }};"></i>
                        </div>
                        <div class="text-[11px] font-semibold mb-1" style="color:{{ $status['text'] }}99;">{{ $status['label'] }}</div>
                        <div class="text-3xl font-extrabold tracking-tight leading-none" style="color:{{ $status['text'] }};">{{ $status['value'] }}</div>
                        <div class="text-[10px] mt-1.5" style="color:{{ $status['text'] }}70;">{{ $status['desc'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- RECENT TRANSACTIONS ───────────── --}}
        <div class="tx-wrap">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="sec-title">
                        <span class="ic bg-emerald-50 text-emerald-600"><i class="fa-solid fa-receipt"></i></span>
                        Transaksi Terbaru
                    </h2>
                    <p class="sec-sub" style="margin-bottom:0">5 transaksi terakhir yang masuk.</p>
                </div>
                <a href="{{ route('admin.transactions.index') }}"
                   class="group inline-flex items-center gap-1.5 text-xs font-semibold text-blue-600 hover:text-blue-700 transition">
                    Lihat semua <i class="fa-solid fa-arrow-right text-[10px] transition-transform group-hover:translate-x-0.5"></i>
                </a>
            </div>

            <div class="space-y-2">
                @forelse (($transactions ?? []) as $trx)
                    @php
                        $name = $trx->customer->user->name ?? 'Customer';
                        $words = explode(' ', $name);
                        $initials = count($words) >= 2
                            ? strtoupper(substr($words[0],0,1).substr($words[1],0,1))
                            : strtoupper(substr($name,0,2));
                        $av = ['#2563eb','#059669','#7c3aed','#db2777','#d97706','#475569'];
                        $ac = $av[ord($initials[0] ?? 'A') % count($av)];

                        $sc = [
                            'antrian'      => ['bg'=>'#fef9ec','text'=>'#78350f','border'=>'#fde68a','dot'=>'#f59e0b','pulse'=>true],
                            'dicuci'       => ['bg'=>'#eff6ff','text'=>'#1e3a8a','border'=>'#bfdbfe','dot'=>'#3b82f6','pulse'=>true],
                            'disetrika'    => ['bg'=>'#f5f3ff','text'=>'#4c1d95','border'=>'#ddd6fe','dot'=>'#8b5cf6','pulse'=>true],
                            'siap diambil' => ['bg'=>'#ecfdf5','text'=>'#064e3b','border'=>'#a7f3d0','dot'=>'#10b981','pulse'=>false],
                            'diambil'      => ['bg'=>'#f8fafc','text'=>'#475569','border'=>'#e2e8f0','dot'=>'#94a3b8','pulse'=>false],
                        ][$trx->status] ?? ['bg'=>'#f8fafc','text'=>'#475569','border'=>'#e2e8f0','dot'=>'#94a3b8','pulse'=>false];

                        $payBg = $trx->payment_status === 'paid' ? '#ecfdf5' : '#fef9ec';
                        $payText = $trx->payment_status === 'paid' ? '#065f46' : '#92400e';
                        $payLabel = $trx->payment_status === 'paid' ? 'Lunas' : 'Belum';
                    @endphp
                    <div class="tx-row">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-white font-bold text-xs"
                                 style="background:{{ $ac }};">{{ $initials }}</div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="font-semibold text-slate-800 text-sm leading-tight truncate">{{ $name }}</span>
                                    <span class="font-mono text-[9px] text-slate-400 bg-slate-100 px-1.5 py-0.5 rounded border border-slate-200 shrink-0">{{ $trx->invoice_code }}</span>
                                </div>
                                <p class="text-[11px] text-slate-400 mt-0.5 truncate">{{ $trx->service->service_name ?? '—' }}</p>
                            </div>
                        </div>
                        <div class="text-right shrink-0 space-y-1">
                            <p class="font-bold text-slate-900 text-sm">Rp{{ number_format($trx->total_price ?? 0, 0, ',', '.') }}</p>
                            <div class="flex items-center justify-end gap-1.5">
                                <span class="badge" style="background:{{ $sc['bg'] }};color:{{ $sc['text'] }};border-color:{{ $sc['border'] }};">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $sc['pulse'] ? 'animate-pulse' : '' }}" style="background:{{ $sc['dot'] }};flex-shrink:0;"></span>
                                    {{ $trx->status }}
                                </span>
                                <span class="badge" style="background:{{ $payBg }};color:{{ $payText }};border-color:{{ $payBg }};">{{ $payLabel }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center py-12 text-center border border-dashed border-slate-200 rounded-xl bg-slate-50/50">
                        <div class="h-12 w-12 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-slate-300 mb-3">
                            <i class="fa-solid fa-receipt text-xl"></i>
                        </div>
                        <p class="font-semibold text-slate-600 text-sm">Belum ada transaksi</p>
                        <p class="text-xs text-slate-400 mt-1 max-w-[180px]">Transaksi laundry baru akan muncul di sini.</p>
                        <a href="{{ route('admin.transactions.create') }}"
                           class="mt-4 inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2 text-xs font-bold text-white hover:bg-blue-700 transition">
                            <i class="fa-solid fa-plus"></i> Buat Transaksi
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- RIGHT SIDEBAR ───────────────────────── --}}
    <div class="space-y-4">

        {{-- RINGKASAN KEUANGAN --}}
        <div class="panel u3">
            <h3 class="sec-title">
                <span class="ic bg-emerald-50 text-emerald-600"><i class="fa-solid fa-wallet"></i></span>
                Keuangan
            </h3>
            <p class="sec-sub">Rekap pendapatan keseluruhan.</p>

            <div class="space-y-3">
                <div class="flex items-center justify-between p-3 rounded-xl bg-emerald-50 border border-emerald-100">
                    <div class="flex items-center gap-2.5">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        <span class="text-xs font-semibold text-emerald-800">Lunas</span>
                    </div>
                    <span class="text-sm font-extrabold text-emerald-700">Rp {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}</span>
                </div>
                <div class="flex items-center justify-between p-3 rounded-xl bg-amber-50 border border-amber-100">
                    <div class="flex items-center gap-2.5">
                        <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                        <span class="text-xs font-semibold text-amber-800">Belum Bayar</span>
                    </div>
                    <span class="text-sm font-extrabold text-amber-700">Rp {{ number_format($pendingRevenue ?? 0, 0, ',', '.') }}</span>
                </div>
                <div class="flex items-center justify-between px-3 pt-3 border-t border-slate-100">
                    <span class="text-xs text-slate-500 font-medium">Total Seluruh</span>
                    <span class="text-sm font-extrabold text-slate-800">
                        Rp {{ number_format(($totalPendapatan ?? 0) + ($pendingRevenue ?? 0), 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        {{-- AKSI CEPAT --}}
        <div class="panel u4">
            <h3 class="sec-title">
                <span class="ic bg-amber-50 text-amber-500"><i class="fa-solid fa-bolt"></i></span>
                Aksi Cepat
            </h3>
            <p class="sec-sub">Pintasan ke halaman utama.</p>

            <div class="space-y-2">
                @php
                    $qas = [
                        ['route'=>'admin.transactions.create','icon'=>'fa-cart-plus', 'clr'=>'#2563eb','bg'=>'#eff6ff','label'=>'Buat Transaksi',  'sub'=>'Catat cucian masuk'],
                        ['route'=>'admin.customers.create',   'icon'=>'fa-user-plus', 'clr'=>'#8b5cf6','bg'=>'#f5f3ff','label'=>'Tambah Customer', 'sub'=>'Registrasi pelanggan'],
                        ['route'=>'admin.services.create',    'icon'=>'fa-soap',      'clr'=>'#ec4899','bg'=>'#fdf4ff','label'=>'Tambah Layanan',  'sub'=>'Kelola tarif & unit'],
                        ['route'=>'admin.transactions.index', 'icon'=>'fa-receipt',   'clr'=>'#10b981','bg'=>'#ecfdf5','label'=>'Semua Transaksi', 'sub'=>'Lihat riwayat lengkap'],
                    ];
                @endphp
                @foreach ($qas as $q)
                    <a href="{{ route($q['route']) }}" class="qa group">
                        <div class="flex items-center gap-3">
                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg transition-transform group-hover:scale-105"
                                 style="background:{{ $q['bg'] }};">
                                <i class="fa-solid {{ $q['icon'] }} text-xs" style="color:{{ $q['clr'] }};"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-700 leading-tight">{{ $q['label'] }}</p>
                                <p class="text-[10px] text-slate-400 leading-none mt-0.5">{{ $q['sub'] }}</p>
                            </div>
                        </div>
                        <i class="fa-solid fa-chevron-right text-[9px] text-slate-300 group-hover:text-blue-400 transition-all group-hover:translate-x-1 shrink-0"></i>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- RINGKASAN SISTEM --}}
        <div class="panel u5">
            <h3 class="sec-title">
                <span class="ic bg-slate-100 text-slate-500"><i class="fa-solid fa-server"></i></span>
                Status Sistem
            </h3>
            <p class="sec-sub">Kondisi operasional platform.</p>

            <div class="space-y-0">
                @php
                    $sys = [
                        ['icon'=>'fa-shield-halved','label'=>'Web Admin',   'note'=>'Sesi aktif & aman'],
                        ['icon'=>'fa-mobile-screen','label'=>'API Mobile',  'note'=>'Endpoint terhubung'],
                        ['icon'=>'fa-database',     'label'=>'Database',    'note'=>'Data tersinkron'],
                    ];
                @endphp
                @foreach ($sys as $s)
                    <div class="flex items-center justify-between py-2.5 {{ !$loop->last ? 'border-b border-slate-50' : '' }}">
                        <div class="flex items-center gap-2.5">
                            <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-slate-50 border border-slate-100 text-slate-400 text-[10px]">
                                <i class="fa-solid {{ $s['icon'] }}"></i>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-slate-700 leading-tight">{{ $s['label'] }}</p>
                                <p class="text-[10px] text-slate-400">{{ $s['note'] }}</p>
                            </div>
                        </div>
                        <span class="flex items-center gap-1 text-[9px] font-bold text-emerald-600 bg-emerald-50 border border-emerald-100 px-2 py-0.5 rounded-full whitespace-nowrap">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 animate-pulse shrink-0"></span>
                            Online
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between">
                <span class="text-[11px] text-slate-400">Total pelanggan terdaftar</span>
                <span class="text-sm font-extrabold text-slate-800">{{ $totalCustomer ?? 0 }}</span>
            </div>
            <div class="flex items-center justify-between mt-1">
                <span class="text-[11px] text-slate-400">Jenis layanan tersedia</span>
                <span class="text-sm font-extrabold text-slate-800">{{ $totalService ?? 0 }}</span>
            </div>
        </div>

    </div>{{-- /sidebar --}}
</div>{{-- /grid --}}

</div>
</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const labels  = @json($chartLabels);
    const counts  = @json($chartCounts);
    const revenue = @json($chartRevenue);

    let activeMode = 'revenue';

    const ctx = document.getElementById('dashChart').getContext('2d');

    const gradient = ctx.createLinearGradient(0, 0, 0, 220);
    gradient.addColorStop(0,   'rgba(37,99,235,.18)');
    gradient.addColorStop(1,   'rgba(37,99,235,0)');

    const gradientGreen = ctx.createLinearGradient(0, 0, 0, 220);
    gradientGreen.addColorStop(0, 'rgba(16,185,129,.18)');
    gradientGreen.addColorStop(1, 'rgba(16,185,129,0)');

    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: revenue,
                borderColor: '#2563eb',
                backgroundColor: gradient,
                borderWidth: 2.5,
                pointRadius: 4,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#2563eb',
                pointBorderWidth: 2,
                tension: 0.42,
                fill: true,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1e293b',
                    titleColor: '#94a3b8',
                    bodyColor: '#f1f5f9',
                    padding: 10,
                    cornerRadius: 10,
                    callbacks: {
                        label: function(ctx) {
                            if (activeMode === 'revenue') {
                                return ' Rp ' + ctx.parsed.y.toLocaleString('id-ID');
                            }
                            return ' ' + ctx.parsed.y + ' transaksi';
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { font: { size: 11 }, color: '#94a3b8' },
                    border: { display: false }
                },
                y: {
                    grid: { color: '#f1f5f9', drawBorder: false },
                    ticks: {
                        font: { size: 11 }, color: '#94a3b8',
                        callback: function(v) {
                            if (activeMode === 'revenue') {
                                return v >= 1000 ? 'Rp' + (v/1000).toFixed(0)+'k' : 'Rp'+v;
                            }
                            return v;
                        }
                    },
                    border: { display: false },
                    beginAtZero: true,
                }
            }
        }
    });

    function switchChart(mode) {
        activeMode = mode;
        if (mode === 'revenue') {
            chart.data.datasets[0].data = revenue;
            chart.data.datasets[0].label = 'Pendapatan (Rp)';
            chart.data.datasets[0].borderColor = '#2563eb';
            chart.data.datasets[0].backgroundColor = gradient;
            chart.data.datasets[0].pointBorderColor = '#2563eb';
            document.getElementById('btn-revenue').classList.add('active');
            document.getElementById('btn-count').classList.remove('active');
        } else {
            chart.data.datasets[0].data = counts;
            chart.data.datasets[0].label = 'Jumlah Transaksi';
            chart.data.datasets[0].borderColor = '#10b981';
            chart.data.datasets[0].backgroundColor = gradientGreen;
            chart.data.datasets[0].pointBorderColor = '#10b981';
            document.getElementById('btn-count').classList.add('active');
            document.getElementById('btn-revenue').classList.remove('active');
        }
        chart.options.scales.y.ticks.callback = function(v) {
            if (activeMode === 'revenue') {
                return v >= 1000 ? 'Rp'+(v/1000).toFixed(0)+'k' : 'Rp'+v;
            }
            return v;
        };
        chart.update();
    }
</script>
@endsection