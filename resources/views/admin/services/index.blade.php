@extends('layouts.app')

@section('content')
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
        padding:11px 18px; font-size:11px; font-weight:700; text-transform:uppercase;
        letter-spacing:.06em; color:#94a3b8; background:#f8fafc; border-bottom:1px solid #f1f5f9; white-space:nowrap;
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
        transition:background .15s, border-color .15s; white-space:nowrap; background:none;
    }
    .empty-state {
        display:flex; flex-direction:column; align-items:center; justify-content:center;
        padding:56px 20px; text-align:center;
    }
</style>

<div class="pg-root min-h-screen px-4 py-6 md:px-7" style="background:#f4f7fb;">
<div class="mx-auto max-w-6xl space-y-5">

    {{-- HEADER --}}
    <div class="u1 card px-6 py-5 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Layanan Laundry</h1>
            <p class="text-xs text-slate-400 mt-0.5">Kelola jenis layanan, tarif harga, dan unit hitung.</p>
        </div>
        <a href="{{ route('admin.services.create') }}"
           class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-xs font-bold text-white shadow-sm shadow-blue-600/20 hover:bg-blue-700 transition active:scale-95 shrink-0">
            <i class="fa-solid fa-plus"></i> Tambah Layanan
        </a>
    </div>

    {{-- TABLE --}}
    <div class="u2 card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="pg-table">
                <thead>
                    <tr>
                        <th>Nama Layanan</th>
                        <th>Harga Tarif</th>
                        <th>Unit</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($services as $service)
                        @php
                            $unitCfg = [
                                'kg'  => ['bg'=>'#eff6ff','text'=>'#1d4ed8','border'=>'#bfdbfe','icon'=>'fa-weight-scale','label'=>'Kilogram (kg)'],
                                'pcs' => ['bg'=>'#f5f3ff','text'=>'#6d28d9','border'=>'#ddd6fe','icon'=>'fa-shirt',       'label'=>'Per Helai (pcs)'],
                            ][strtolower($service->unit)] ?? ['bg'=>'#f8fafc','text'=>'#475569','border'=>'#e2e8f0','icon'=>'fa-box','label'=>strtoupper($service->unit)];
                        @endphp
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-blue-50 border border-blue-100 overflow-hidden text-blue-500">
                                        @if($service->icon_type === 'image' && $service->icon_value)
                                            <img src="{{ asset('storage/' . $service->icon_value) }}"
                                                 alt="{{ $service->service_name }}"
                                                 class="w-full h-full object-cover">
                                        @elseif($service->icon_type === 'fa' && $service->icon_value)
                                            <i class="fa-solid {{ $service->icon_value }} text-sm"></i>
                                        @else
                                            <i class="fa-solid fa-soap text-sm"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-semibold text-slate-800 text-sm capitalize">{{ $service->service_name }}</p>
                                        <p class="text-[10px] text-slate-400 mt-0.5">ID #{{ $service->id }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <span class="font-extrabold text-slate-900 text-base">Rp{{ number_format($service->price, 0, ',', '.') }}</span>
                                    <span class="text-xs text-slate-400 ml-1">/ {{ $service->unit }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="inline-flex items-center gap-1.5 text-[10px] font-bold px-2.5 py-1 rounded-lg border"
                                      style="background:{{ $unitCfg['bg'] }};color:{{ $unitCfg['text'] }};border-color:{{ $unitCfg['border'] }}">
                                    <i class="fa-solid {{ $unitCfg['icon'] }} text-[9px]"></i>
                                    {{ $unitCfg['label'] }}
                                </span>
                            </td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.services.edit', $service) }}"
                                       class="act-btn" style="background:#f8fafc;border-color:#e2e8f0;color:#2563eb;"
                                       onmouseover="this.style.background='#eff6ff';this.style.borderColor='#bfdbfe'"
                                       onmouseout="this.style.background='#f8fafc';this.style.borderColor='#e2e8f0'">
                                        <i class="fa-solid fa-pen-to-square text-[9px]"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="act-btn" style="background:#f8fafc;border-color:#e2e8f0;color:#e11d48;"
                                                onmouseover="this.style.background='#fff1f2';this.style.borderColor='#fecdd3'"
                                                onmouseout="this.style.background='#f8fafc';this.style.borderColor='#e2e8f0'"
                                                onclick="return confirm('Hapus layanan {{ addslashes($service->service_name) }}?')">
                                            <i class="fa-solid fa-trash-can text-[9px]"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="empty-state">
                                    <div class="h-12 w-12 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-300 mb-3">
                                        <i class="fa-solid fa-soap text-xl"></i>
                                    </div>
                                    <p class="font-semibold text-slate-700 text-sm">Belum ada layanan</p>
                                    <p class="text-xs text-slate-400 mt-1 max-w-[200px]">Buat tarif layanan laundry menggunakan tombol di atas.</p>
                                    <a href="{{ route('admin.services.create') }}"
                                       class="mt-3 inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2 text-xs font-bold text-white hover:bg-blue-700 transition">
                                        <i class="fa-solid fa-plus"></i> Tambah Sekarang
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($services->count() > 0)
            <div style="padding:12px 22px;border-top:1px solid #f1f5f9;">
                <p class="text-xs text-slate-400"><span class="font-semibold text-slate-700">{{ $services->count() }}</span> jenis layanan tersedia</p>
            </div>
        @endif
    </div>

</div>
</div>
@endsection