@extends('layouts.app')

@section('content')
@php
    $currentStatus = request()->query('status', '');
    $currentSearch = $search ?? '';

    $filters = [
        ''             => ['label' => 'Semua',       'icon' => 'fa-list'],
        'antrian'      => ['label' => 'Antrian',      'icon' => 'fa-clock-rotate-left'],
        'dicuci'       => ['label' => 'Dicuci',       'icon' => 'fa-water'],
        'disetrika'    => ['label' => 'Disetrika',    'icon' => 'fa-shirt'],
        'siap diambil' => ['label' => 'Siap Diambil', 'icon' => 'fa-circle-check'],
        'diambil'      => ['label' => 'Diambil',      'icon' => 'fa-hand-holding-hand'],
    ];

    $statusCfg = [
        'antrian'      => ['bg'=>'#fef9ec','text'=>'#78350f','border'=>'#fde68a','dot'=>'#f59e0b','pulse'=>true],
        'dicuci'       => ['bg'=>'#eff6ff','text'=>'#1e3a8a','border'=>'#bfdbfe','dot'=>'#3b82f6','pulse'=>true],
        'disetrika'    => ['bg'=>'#f5f3ff','text'=>'#4c1d95','border'=>'#ddd6fe','dot'=>'#8b5cf6','pulse'=>true],
        'siap diambil' => ['bg'=>'#ecfdf5','text'=>'#064e3b','border'=>'#a7f3d0','dot'=>'#10b981','pulse'=>false],
        'diambil'      => ['bg'=>'#f8fafc','text'=>'#475569','border'=>'#e2e8f0','dot'=>'#94a3b8','pulse'=>false],
    ];

    $avatarColors = ['#2563eb','#059669','#7c3aed','#db2777','#d97706','#475569'];
@endphp

<style>
    .trx-root { font-family: 'Figtree', 'Inter', sans-serif; }

    @keyframes up {
        from { opacity:0; transform:translateY(12px); }
        to   { opacity:1; transform:translateY(0); }
    }
    .u1 { animation: up .4s cubic-bezier(.16,1,.3,1) both; }
    .u2 { animation: up .4s cubic-bezier(.16,1,.3,1) .07s both; }
    .u3 { animation: up .4s cubic-bezier(.16,1,.3,1) .14s both; }

    /* ── search / filter bar ── */
    .search-input {
        width: 100%;
        height: 38px;
        padding: 0 12px 0 36px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        font-size: 13px;
        background: #fff;
        color: #0f172a;
        outline: none;
        transition: border-color .15s, box-shadow .15s;
    }
    .search-input:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,.12); }
    .search-input::placeholder { color: #94a3b8; }

    /* ── filter pill ── */
    .filter-pill {
        display:inline-flex; align-items:center; gap:6px;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #64748b;
        text-decoration: none;
        transition: all .15s;
        white-space: nowrap;
    }
    .filter-pill:hover { background:#f8fafc; border-color:#cbd5e1; color:#1e293b; }
    .filter-pill.active { background:#2563eb; border-color:#2563eb; color:#fff; }

    /* ── table ── */
    .trx-table { width:100%; border-collapse:collapse; }
    .trx-table thead th {
        padding: 11px 16px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .06em;
        color: #94a3b8;
        background: #f8fafc;
        border-bottom: 1px solid #f1f5f9;
        white-space: nowrap;
    }
    .trx-table thead th:first-child { border-radius: 0; padding-left:20px; }
    .trx-table thead th:last-child  { padding-right:20px; text-align:right; }
    .trx-table tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: background .13s;
    }
    .trx-table tbody tr:last-child { border-bottom:none; }
    .trx-table tbody tr:hover { background:#f8fafc; }
    .trx-table tbody td { padding: 13px 16px; vertical-align: middle; }
    .trx-table tbody td:first-child { padding-left:20px; }
    .trx-table tbody td:last-child  { padding-right:20px; }

    /* ── status badge ── */
    .sbadge {
        display:inline-flex; align-items:center; gap:4px;
        padding: 3px 9px; border-radius:999px;
        font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:.05em;
        border:1px solid;
    }
    .dot { width:6px; height:6px; border-radius:50%; flex-shrink:0; }

    /* ── status select ── */
    .status-select {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 600;
        padding: 5px 24px 5px 10px;
        color: #374151;
        background: #f8fafc;
        outline: none;
        cursor: pointer;
        transition: border-color .15s;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' stroke='%2394a3b8' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 8px center;
    }
    .status-select:focus { border-color:#3b82f6; }

    /* ── action btn ── */
    .act-btn {
        display:inline-flex; align-items:center; gap:5px;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 600;
        border: 1px solid;
        cursor: pointer;
        text-decoration: none;
        transition: all .15s;
        white-space: nowrap;
    }

    /* ── empty state ── */
    .empty-state {
        display:flex; flex-direction:column; align-items:center; justify-content:center;
        padding: 60px 20px; text-align:center;
    }

    /* ── highlight search match ── */
    mark { background:#fef9c3; border-radius:2px; padding:0 1px; color:inherit; }
</style>

<div class="trx-root min-h-screen px-4 py-6 md:px-7" style="background:#f4f7fb;">
<div class="mx-auto max-w-7xl space-y-5">

    {{-- ── HEADER ─────────────────────────────────────────── --}}
    <div class="u1 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between bg-white rounded-2xl px-6 py-5 border border-slate-200 shadow-sm">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Transaksi Laundry</h1>
            <p class="text-xs text-slate-400 mt-0.5">Kelola transaksi, ubah status, dan konfirmasi pembayaran pelanggan.</p>
        </div>
        <a href="{{ route('admin.transactions.create') }}"
           class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-xs font-bold text-white shadow-sm shadow-blue-600/20 hover:bg-blue-700 transition active:scale-95 shrink-0">
            <i class="fa-solid fa-plus"></i> Transaksi Baru
        </a>
    </div>

    {{-- ── SEARCH + FILTER BAR ─────────────────────────────── --}}
    <div class="u2 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between bg-white rounded-2xl px-5 py-4 border border-slate-200 shadow-sm">

        {{-- Search --}}
        <form method="GET" action="{{ route('admin.transactions.index') }}" class="flex-1 max-w-sm">
            @if ($currentStatus)
                <input type="hidden" name="status" value="{{ $currentStatus }}">
            @endif
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 pointer-events-none">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                </span>
                <input
                    type="text"
                    name="search"
                    value="{{ $currentSearch }}"
                    placeholder="Cari invoice, nama, atau nomor HP..."
                    class="search-input"
                    autocomplete="off"
                >
                @if ($currentSearch)
                    <a href="{{ route('admin.transactions.index', array_filter(['status' => $currentStatus])) }}"
                       class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600">
                        <i class="fa-solid fa-xmark text-xs"></i>
                    </a>
                @endif
            </div>
        </form>

        {{-- Status filter pills --}}
        <div class="flex flex-wrap gap-1.5">
            @foreach ($filters as $value => $data)
                @php
                    $isActive = ($currentStatus === $value) || ($currentStatus === '' && $value === '');
                    $params   = array_filter(['status' => $value, 'search' => $currentSearch]);
                @endphp
                <a href="{{ route('admin.transactions.index', $params) }}"
                   class="filter-pill {{ $isActive ? 'active' : '' }}">
                    <i class="fa-solid {{ $data['icon'] }} text-[10px] opacity-80"></i>
                    {{ $data['label'] }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- ── SEARCH RESULT INFO ───────────────────────────────── --}}
    @if ($currentSearch)
        <div class="flex items-center gap-2 text-sm text-slate-500 px-1">
            <i class="fa-solid fa-magnifying-glass text-xs text-slate-400"></i>
            Menampilkan <span class="font-bold text-slate-800">{{ $transactions->count() }}</span> hasil untuk
            "<span class="font-semibold text-blue-600">{{ $currentSearch }}</span>"
        </div>
    @endif

    {{-- ── TABLE CARD ───────────────────────────────────────── --}}
    <div class="u3 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="trx-table">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Customer</th>
                        <th>Layanan</th>
                        <th>Total</th>
                        <th>Status Cucian</th>
                        <th>Pembayaran</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $trx)
                        @php
                            $name     = $trx->customer->user->name ?? 'Customer';
                            $words    = explode(' ', $name);
                            $initials = count($words) >= 2
                                ? strtoupper(substr($words[0],0,1).substr($words[1],0,1))
                                : strtoupper(substr($name,0,2));
                            $ac = $avatarColors[ord($initials[0] ?? 'A') % count($avatarColors)];
                            $sc = $statusCfg[$trx->status] ?? $statusCfg['diambil'];

                            // highlight helper
                            $hl = fn($str) => $currentSearch
                                ? preg_replace('/('.preg_quote($currentSearch,'/').')/i', '<mark>$1</mark>', e($str))
                                : e($str);
                        @endphp
                        <tr>
                            {{-- Invoice --}}
                            <td>
                                <span class="inline-flex items-center gap-1.5 font-mono text-[11px] font-semibold bg-slate-50 border border-slate-200 px-2.5 py-1 rounded-lg text-slate-600">
                                    <i class="fa-solid fa-receipt text-[9px] text-slate-400"></i>
                                    {!! $hl($trx->invoice_code) !!}
                                </span>
                            </td>

                            {{-- Customer --}}
                            <td>
                                <div class="flex items-center gap-2.5">
                                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl text-white font-bold text-[11px]"
                                         style="background:{{ $ac }};">{{ $initials }}</div>
                                    <div>
                                        <p class="font-semibold text-slate-800 text-sm leading-tight">{!! $hl($name) !!}</p>
                                        <p class="text-[10px] text-slate-400 mt-0.5">{!! $hl($trx->customer->phone ?? '') !!}</p>
                                    </div>
                                </div>
                            </td>

                            {{-- Service --}}
                            <td>
                                <div class="flex items-center gap-1.5 text-slate-700 text-sm">
                                    <i class="fa-solid fa-soap text-[10px] text-slate-400"></i>
                                    <span>{{ $trx->service->service_name ?? '—' }}</span>
                                </div>
                                @if ($trx->service_unit)
                                    <p class="text-[10px] text-slate-400 mt-0.5">{{ $trx->service_unit }} {{ $trx->service->unit ?? '' }}</p>
                                @endif
                            </td>

                            {{-- Price --}}
                            <td>
                                <span class="font-extrabold text-slate-900 text-sm">
                                    Rp{{ number_format($trx->total_price ?? 0, 0, ',', '.') }}
                                </span>
                            </td>

                            {{-- Status cucian (select) --}}
                            <td>
                                <form action="{{ route('admin.transactions.updateStatus', $trx) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" class="status-select">
                                        @foreach (['antrian','dicuci','disetrika','siap diambil','diambil'] as $opt)
                                            <option value="{{ $opt }}" @selected($trx->status === $opt)>{{ ucwords($opt) }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>

                            {{-- Payment badge --}}
                            <td>
                                @if ($trx->payment_status === 'paid')
                                    <span class="sbadge" style="background:#ecfdf5;color:#065f46;border-color:#a7f3d0;">
                                        <span class="dot" style="background:#10b981;"></span> Lunas
                                    </span>
                                @else
                                    <span class="sbadge" style="background:#fef9ec;color:#78350f;border-color:#fde68a;">
                                        <span class="dot animate-pulse" style="background:#f59e0b;"></span> Pending
                                    </span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.transactions.show', $trx) }}"
                                       class="act-btn" style="background:#f8fafc;border-color:#e2e8f0;color:#475569;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='#f8fafc'">
                                        <i class="fa-solid fa-eye text-[9px]"></i> Detail
                                    </a>
                                    @if ($trx->payment_method === 'transfer' && $trx->payment_status !== 'paid')
                                        @if (!$trx->payment_proof)
                                            <button type="button" onclick="openUploadModal('{{ $trx->id }}', '{{ $trx->invoice_code }}')"
                                                    class="act-btn" style="background:#fff7ed;border-color:#ffedd5;color:#c2410c;"
                                                    onmouseover="this.style.background='#ffedd5'" onmouseout="this.style.background='#fff7ed'">
                                                <i class="fa-solid fa-upload text-[9px]"></i> Bukti
                                            </button>
                                        @else
                                            <div class="flex items-center gap-1">
                                                <a href="{{ asset('storage/'.$trx->payment_proof) }}" target="_blank"
                                                   class="act-btn" style="background:#f0fdf4;border-color:#dcfce7;color:#15803d;"
                                                   onmouseover="this.style.background='#dcfce7'" onmouseout="this.style.background='#f0fdf4'">
                                                    <i class="fa-solid fa-image text-[9px]"></i> Lihat
                                                </a>
                                                <button type="button" onclick="openUploadModal('{{ $trx->id }}', '{{ $trx->invoice_code }}')"
                                                        class="act-btn px-2" style="background:#f8fafc;border-color:#e2e8f0;color:#64748b;"
                                                        onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='#f8fafc'">
                                                    <i class="fa-solid fa-pen text-[9px]"></i>
                                                </button>
                                            </div>
                                        @endif
                                    @endif
                                    @if ($trx->payment_status !== 'paid')
                                        <form action="{{ route('admin.transactions.confirmPayment', $trx) }}" method="POST" class="inline">
                                            @csrf @method('PATCH')
                                            <button type="submit"
                                                    class="act-btn"
                                                    style="background:#eff6ff;border-color:#bfdbfe;color:#1d4ed8;"
                                                    onmouseover="this.style.background='#dbeafe'" onmouseout="this.style.background='#eff6ff'">
                                                <i class="fa-solid fa-circle-check text-[9px]"></i> Konfirmasi
                                            </button>
                                        </form>
                                    @else
                                        <span class="act-btn" style="background:#ecfdf5;border-color:#a7f3d0;color:#059669;cursor:default;">
                                            <i class="fa-solid fa-check-double text-[9px]"></i> Lunas
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <div class="h-12 w-12 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-300 mb-3">
                                        @if ($currentSearch)
                                            <i class="fa-solid fa-magnifying-glass text-xl"></i>
                                        @else
                                            <i class="fa-solid fa-receipt text-xl"></i>
                                        @endif
                                    </div>
                                    @if ($currentSearch)
                                        <p class="font-semibold text-slate-700 text-sm">Tidak ada hasil</p>
                                        <p class="text-xs text-slate-400 mt-1">Tidak ditemukan transaksi untuk "<span class="font-medium">{{ $currentSearch }}</span>"</p>
                                        <a href="{{ route('admin.transactions.index', array_filter(['status' => $currentStatus])) }}"
                                           class="mt-3 text-xs font-semibold text-blue-600 hover:underline">Hapus pencarian</a>
                                    @else
                                        <p class="font-semibold text-slate-700 text-sm">Belum ada transaksi</p>
                                        <p class="text-xs text-slate-400 mt-1 max-w-[200px]">Transaksi pelanggan akan tampil di sini.</p>
                                        <a href="{{ route('admin.transactions.create') }}"
                                           class="mt-3 inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2 text-xs font-bold text-white hover:bg-blue-700 transition">
                                            <i class="fa-solid fa-plus"></i> Buat Transaksi
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Footer row count --}}
        @if ($transactions->count() > 0)
            <div class="px-5 py-3 border-t border-slate-100 flex items-center justify-between">
                <p class="text-xs text-slate-400">
                    Menampilkan <span class="font-semibold text-slate-700">{{ $transactions->count() }}</span> transaksi
                    @if ($currentStatus) — filter: <span class="font-medium text-blue-600">{{ ucwords($currentStatus) }}</span> @endif
                    @if ($currentSearch) — pencarian: "<span class="font-medium text-blue-600">{{ $currentSearch }}</span>" @endif
                </p>
                <a href="{{ route('admin.transactions.index') }}" class="text-xs text-slate-400 hover:text-slate-600 transition {{ (!$currentStatus && !$currentSearch) ? 'invisible' : '' }}">
                    <i class="fa-solid fa-xmark mr-1"></i> Reset filter
                </a>
            </div>
        @endif
    </div>

</div>
</div>

<!-- Upload Proof Modal -->
<div id="uploadProofModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/40 backdrop-blur-sm flex items-center justify-center">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-md w-full mx-4 overflow-hidden u1">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-slate-900 text-sm md:text-base flex items-center gap-2">
                <i class="fa-solid fa-image-portrait text-blue-500"></i>
                Upload Bukti Transfer
            </h3>
            <button onclick="closeUploadModal()" class="text-slate-400 hover:text-slate-600 transition">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>
        <form id="uploadProofForm" action="" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf
            <div class="bg-slate-50 rounded-xl p-3 border border-slate-100">
                <p class="text-xs text-slate-500 font-medium">Invoice: <span id="modalInvoiceCode" class="font-mono font-bold text-slate-800"></span></p>
            </div>
            <div class="space-y-1.5">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-500">Pilih Bukti Pembayaran</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <i class="fa-solid fa-image text-xs"></i>
                    </span>
                    <input type="file" name="payment_proof" required class="w-full rounded-xl border border-slate-200 pl-10 text-xs text-slate-505 bg-white p-2 file:mr-4 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition focus:border-blue-500 focus:ring-blue-500/20">
                </div>
            </div>
            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" onclick="closeUploadModal()" class="rounded-xl border border-slate-250 px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">Batal</button>
                <button type="submit" class="rounded-xl bg-blue-600 px-4 py-2 text-xs font-bold text-white hover:bg-blue-700 transition">Upload Bukti</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openUploadModal(trxId, invoiceCode) {
        const modal = document.getElementById('uploadProofModal');
        const form = document.getElementById('uploadProofForm');
        const codeSpan = document.getElementById('modalInvoiceCode');
        
        form.action = `/admin/transactions/${trxId}/upload-proof`;
        codeSpan.textContent = invoiceCode;
        modal.classList.remove('hidden');
    }
    function closeUploadModal() {
        document.getElementById('uploadProofModal').classList.add('hidden');
    }
</script>
@endsection