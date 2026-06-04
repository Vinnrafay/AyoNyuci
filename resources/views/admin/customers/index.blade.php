@extends('layouts.app')

@section('content')
@php
    $avatarColors = ['#2563eb','#059669','#7c3aed','#db2777','#d97706','#475569'];
@endphp

<style>
    .pg-root { font-family: 'Figtree', 'Inter', sans-serif; }
    @keyframes up {
        from { opacity:0; transform:translateY(12px); }
        to   { opacity:1; transform:translateY(0); }
    }
    .u1 { animation: up .4s cubic-bezier(.16,1,.3,1) both; }
    .u2 { animation: up .4s cubic-bezier(.16,1,.3,1) .08s both; }

    .card {
        background:#fff; border:1px solid #e2e8f0; border-radius:16px;
        box-shadow:0 1px 3px rgba(0,0,0,.04);
    }
    .pg-table { width:100%; border-collapse:collapse; }
    .pg-table thead th {
        padding:11px 18px;
        font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.06em;
        color:#94a3b8; background:#f8fafc; border-bottom:1px solid #f1f5f9;
        white-space:nowrap;
    }
    .pg-table thead th:first-child { padding-left:22px; }
    .pg-table thead th:last-child { padding-right:22px; text-align:right; }
    .pg-table tbody tr { border-bottom:1px solid #f1f5f9; transition:background .12s; }
    .pg-table tbody tr:last-child { border-bottom:none; }
    .pg-table tbody tr:hover { background:#f8fafc; }
    .pg-table tbody td { padding:14px 18px; vertical-align:middle; }
    .pg-table tbody td:first-child { padding-left:22px; }
    .pg-table tbody td:last-child  { padding-right:22px; }

    .act-btn {
        display:inline-flex; align-items:center; gap:5px;
        padding:6px 12px; border-radius:8px; font-size:11px; font-weight:600;
        border:1px solid; text-decoration:none; cursor:pointer;
        transition:background .15s, border-color .15s;
        white-space:nowrap; background:none;
    }

    .empty-state {
        display:flex; flex-direction:column; align-items:center; justify-content:center;
        padding:56px 20px; text-align:center;
    }
    .footer-bar {
        padding:12px 22px; border-top:1px solid #f1f5f9;
        display:flex; align-items:center; justify-content:between;
    }
</style>

<div class="pg-root min-h-screen px-4 py-6 md:px-7" style="background:#f4f7fb;">
<div class="mx-auto max-w-6xl space-y-5">

    {{-- HEADER --}}
    <div class="u1 card px-6 py-5 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Data Customer</h1>
            <p class="text-xs text-slate-400 mt-0.5">Kelola data pelanggan dan keanggotaan laundry.</p>
        </div>
        <div class="flex items-center gap-2.5 shrink-0">
            {{-- search --}}
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 pointer-events-none">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                </span>
                <input type="text" id="cust-search" oninput="filterCustomers()"
                       placeholder="Cari nama atau HP..."
                       style="height:38px;padding:0 12px 0 34px;border:1px solid #e2e8f0;border-radius:10px;font-size:13px;outline:none;width:200px;transition:border-color .15s;background:#fff;"
                       onfocus="this.style.borderColor='#3b82f6'" onblur="this.style.borderColor='#e2e8f0'">
            </div>
            <a href="{{ route('admin.customers.create') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-xs font-bold text-white shadow-sm shadow-blue-600/20 hover:bg-blue-700 transition active:scale-95">
                <i class="fa-solid fa-user-plus"></i> Tambah Customer
            </a>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="u2 card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="pg-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Alamat</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($customers as $customer)
                        @php
                            $name = $customer->user->name ?? 'Customer';
                            $words = explode(' ', $name);
                            $initials = count($words) >= 2
                                ? strtoupper(substr($words[0],0,1).substr($words[1],0,1))
                                : strtoupper(substr($name,0,2));
                            $ac = $avatarColors[ord($initials[0] ?? 'A') % count($avatarColors)];
                        @endphp
                        <tr class="customer-row">
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-white font-bold text-xs"
                                         style="background:{{ $ac }};">{{ $initials }}</div>
                                    <div>
                                        <p class="font-semibold text-slate-800 text-sm leading-tight cust-name">{{ $name }}</p>
                                        <p class="text-[10px] text-slate-400 mt-0.5">Pelanggan</p>
                                    </div>
                                </div>
                            </td>
                            <td class="text-sm text-slate-600">{{ $customer->user->email ?? '-' }}</td>
                            <td>
                                @if($customer->phone)
                                    <span class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-700 bg-slate-50 border border-slate-200 px-2.5 py-1 rounded-lg cust-phone">
                                        <i class="fa-solid fa-phone text-[9px] text-slate-400"></i>
                                        {{ $customer->phone }}
                                    </span>
                                @else
                                    <span class="text-slate-400 text-xs cust-phone">—</span>
                                @endif
                            </td>
                            <td class="text-sm text-slate-500 max-w-[200px] truncate" title="{{ $customer->address }}">
                                {{ $customer->address ?? '—' }}
                            </td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.customers.edit', $customer) }}"
                                       class="act-btn" style="background:#f8fafc;border-color:#e2e8f0;color:#2563eb;"
                                       onmouseover="this.style.background='#eff6ff';this.style.borderColor='#bfdbfe'"
                                       onmouseout="this.style.background='#f8fafc';this.style.borderColor='#e2e8f0'">
                                        <i class="fa-solid fa-pen-to-square text-[9px]"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.customers.destroy', $customer) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="act-btn" style="background:#f8fafc;border-color:#e2e8f0;color:#e11d48;"
                                                onmouseover="this.style.background='#fff1f2';this.style.borderColor='#fecdd3'"
                                                onmouseout="this.style.background='#f8fafc';this.style.borderColor='#e2e8f0'"
                                                onclick="return confirm('Hapus customer {{ addslashes($name) }}?\nSemua transaksi terkait juga akan dihapus.')">
                                            <i class="fa-solid fa-trash-can text-[9px]"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr id="empty-row">
                            <td colspan="5">
                                <div class="empty-state">
                                    <div class="h-12 w-12 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-300 mb-3">
                                        <i class="fa-solid fa-users text-xl"></i>
                                    </div>
                                    <p class="font-semibold text-slate-700 text-sm">Belum ada customer</p>
                                    <p class="text-xs text-slate-400 mt-1 max-w-[200px]">Registrasi customer baru menggunakan tombol di atas.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    <tr id="no-results-row" class="hidden">
                        <td colspan="5">
                            <div class="empty-state">
                                <div class="h-12 w-12 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-300 mb-3">
                                    <i class="fa-solid fa-magnifying-glass text-xl"></i>
                                </div>
                                <p class="font-semibold text-slate-700 text-sm">Tidak ditemukan</p>
                                <p class="text-xs text-slate-400 mt-1">Coba kata kunci lain.</p>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        @if($customers->count() > 0)
            <div class="footer-bar">
                <p class="text-xs text-slate-400"><span id="cust-count" class="font-semibold text-slate-700">{{ $customers->count() }}</span> pelanggan terdaftar</p>
            </div>
        @endif
    </div>

</div>
</div>

<script>
    function filterCustomers() {
        const q = document.getElementById('cust-search').value.toLowerCase().trim();
        const rows = document.querySelectorAll('.customer-row');
        const noRes = document.getElementById('no-results-row');
        const countEl = document.getElementById('cust-count');
        let visible = 0;

        rows.forEach(row => {
            const name = (row.querySelector('.cust-name')?.textContent || '').toLowerCase();
            const phone = (row.querySelector('.cust-phone')?.textContent || '').toLowerCase();
            const show = name.includes(q) || phone.includes(q);
            row.classList.toggle('hidden', !show);
            if (show) visible++;
        });

        if (noRes) noRes.classList.toggle('hidden', visible > 0 || rows.length === 0);
        if (countEl) countEl.textContent = visible;
    }
</script>
@endsection