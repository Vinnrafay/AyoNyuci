@extends('layouts.app')

@section('content')
@php
    // Prepare map of services to calculate prices on client-side
    $servicesJson = $services->pluck('price', 'id')->toJson();
@endphp

<div class="min-h-screen bg-slate-50/50 px-4 py-6 md:px-8">
    <div class="mx-auto w-full max-w-2xl space-y-6">

        <!-- Navigation and Title -->
        <div class="flex items-center justify-between bg-white rounded-2xl p-5 border border-slate-100 shadow-sm">
            <div>
                <h1 class="text-xl font-bold text-slate-900 tracking-tight">Buat Transaksi</h1>
                <p class="text-xs text-slate-500 mt-1">Input cucian customer baru.</p>
            </div>
            
            <a href="{{ route('admin.transactions.index') }}" 
               class="inline-flex items-center gap-1.5 rounded-xl border border-slate-250 bg-white px-3.5 py-2 text-xs font-bold text-slate-650 shadow-sm transition hover:bg-slate-50 hover:text-slate-900">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali
            </a>
        </div>

        <!-- Validation Errors Alert -->
        @if($errors->any())
            <div class="flex items-start gap-2.5 rounded-xl border border-rose-200 bg-rose-50 p-4 text-xs font-medium text-rose-700 shadow-sm">
                <i class="fa-solid fa-circle-exclamation text-sm text-rose-550 mt-0.5"></i>
                <div class="space-y-1">
                    <p class="font-bold">Gagal menyimpan transaksi:</p>
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <!-- Form Card -->
        <div class="rounded-2xl border border-slate-150 bg-white shadow-sm overflow-hidden">
            <div class="border-b border-slate-100 bg-slate-50/50 px-6 py-4">
                <h2 class="font-bold text-slate-800 text-sm md:text-base flex items-center gap-2">
                    <i class="fa-solid fa-receipt text-blue-500"></i>
                    Informasi Transaksi
                </h2>
            </div>

            <form
                x-data="{
                    loading: false,
                    customer_id: '{{ old('customer_id') }}',
                    service_id: '{{ old('service_id') }}',
                    service_unit: '{{ old('service_unit') }}',
                    servicesMap: {{ $servicesJson }},
                    get totalPrice() {
                        if (!this.service_id || !this.service_unit) return 0;
                        return (this.servicesMap[this.service_id] || 0) * this.service_unit;
                    }
                }"
                @update-customer.window="customer_id = $event.detail"
                @submit="loading = true"
                action="{{ route('admin.transactions.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="space-y-5 p-6"
            >
                @csrf

                <!-- Customer Searchable Input -->
                @php
                    $customersArr = $customers->map(fn($c) => [
                        'id'    => $c->id,
                        'name'  => $c->user->name,
                        'phone' => $c->phone,
                        'label' => $c->user->name . ' - ' . $c->phone,
                    ])->values()->toArray();
                    $oldCustomer = old('customer_id') ? $customers->firstWhere('id', old('customer_id')) : null;
                    $oldLabel    = $oldCustomer ? $oldCustomer->user->name . ' - ' . $oldCustomer->phone : '';
                @endphp
                <div class="space-y-1.5"
                     x-data="{
                        open: false,
                        search: '{{ $oldLabel }}',
                        selected_id: '{{ old('customer_id') }}',
                        customers: {{ Js::from($customersArr) }},
                        get filtered() {
                            if (!this.search.trim()) return this.customers;
                            const q = this.search.toLowerCase();
                            return this.customers.filter(c =>
                                c.name.toLowerCase().includes(q) ||
                                c.phone.toLowerCase().includes(q)
                            );
                        },
                        select(c) {
                            this.selected_id = c.id;
                            this.search = c.label;
                            this.open = false;
                        },
                        clear() {
                            this.selected_id = '';
                            this.search = '';
                            this.open = true;
                            this.$nextTick(() => this.$refs.searchInput.focus());
                        }
                     }"
                     @click.outside="open = false"
                     x-init="$watch('selected_id', v => $dispatch('update-customer', v))">

                    <label class="text-xs font-bold uppercase tracking-wider text-slate-500">Customer</label>

                    {{-- Hidden real input --}}
                    <input type="hidden" name="customer_id" :value="selected_id">

                    {{-- Relative wrapper for dropdown anchor --}}
                    <div class="relative">

                        {{-- Search / display input --}}
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 pointer-events-none z-10">
                            <i class="fa-regular fa-user text-sm"></i>
                        </span>

                        <input type="text"
                               x-ref="searchInput"
                               x-model="search"
                               @focus="open = true"
                               @click="open = true"
                               @input="open = true; selected_id = ''"
                               @keydown.escape="open = false; $el.blur()"
                               @keydown.tab="open = false"
                               placeholder="Klik untuk pilih, atau ketik nama / nomor HP..."
                               class="w-full rounded-xl border border-slate-200 pl-10 pr-9 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500/20 py-2.5 bg-white"
                               autocomplete="off">

                        {{-- Clear button (shown when text present) --}}
                        <button type="button"
                                x-show="search.length > 0"
                                x-cloak
                                @click.stop="clear()"
                                class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-rose-500 transition z-10">
                            <i class="fa-solid fa-xmark text-xs"></i>
                        </button>

                        {{-- Chevron (shown when no text) --}}
                        <span x-show="search.length === 0"
                              class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 pointer-events-none z-10">
                            <i class="fa-solid fa-chevron-down text-[10px] transition-transform duration-200"
                               :class="open ? 'rotate-180' : ''"></i>
                        </span>

                        {{-- ── DROPDOWN PANEL ── --}}
                        <div x-show="open"
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 -translate-y-1 scale-y-95"
                             x-transition:enter-end="opacity-100 translate-y-0 scale-y-100"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 translate-y-0 scale-y-100"
                             x-transition:leave-end="opacity-0 -translate-y-1 scale-y-95"
                             x-cloak
                             class="absolute left-0 right-0 top-full z-50 mt-1.5 rounded-xl border border-slate-200 bg-white overflow-hidden"
                             style="box-shadow:0 12px 40px -8px rgba(0,0,0,.2); max-height:250px; overflow-y:auto; origin-top;">

                            {{-- Header hint --}}
                            <div class="sticky top-0 flex items-center gap-2 px-3.5 py-2 border-b border-slate-100 bg-white/95 backdrop-blur-sm">
                                <i class="fa-solid fa-magnifying-glass text-[9px] text-slate-400"></i>
                                <span class="text-[10px] font-semibold text-slate-400">
                                    <template x-if="!search.trim()">
                                        <span>Semua customer (<span x-text="customers.length"></span>)</span>
                                    </template>
                                    <template x-if="search.trim()">
                                        <span><span x-text="filtered.length"></span> ditemukan untuk "<span x-text="search" class="text-slate-600"></span>"</span>
                                    </template>
                                </span>
                            </div>

                            {{-- List --}}
                            <template x-if="filtered.length > 0">
                                <div>
                                    <template x-for="c in filtered" :key="c.id">
                                        <div @mousedown.prevent="select(c)"
                                             class="flex items-center gap-3 px-4 py-2.5 cursor-pointer transition-all duration-100"
                                             :class="selected_id == c.id
                                                ? 'bg-blue-50 border-l-[3px] border-blue-500'
                                                : 'hover:bg-slate-50/80 border-l-[3px] border-transparent'">
                                            {{-- Avatar --}}
                                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg font-bold text-[11px] text-white"
                                                 :style="'background:' + ['#2563eb','#059669','#7c3aed','#db2777','#d97706','#0891b2'][c.id % 6]"
                                                 x-text="c.name.slice(0,2).toUpperCase()">
                                            </div>
                                            {{-- Info --}}
                                            <div class="min-w-0 flex-1">
                                                <p class="text-sm font-semibold text-slate-800 leading-tight truncate" x-text="c.name"></p>
                                                <p class="text-xs text-slate-400 font-mono leading-tight" x-text="c.phone"></p>
                                            </div>
                                            {{-- Check --}}
                                            <i x-show="selected_id == c.id"
                                               class="fa-solid fa-circle-check text-blue-500 text-sm shrink-0"></i>
                                        </div>
                                    </template>
                                </div>
                            </template>

                            {{-- Empty state --}}
                            <template x-if="filtered.length === 0">
                                <div class="flex flex-col items-center justify-center py-8 text-center">
                                    <div class="h-10 w-10 rounded-xl bg-slate-100 flex items-center justify-center mb-2">
                                        <i class="fa-solid fa-user-slash text-slate-300 text-sm"></i>
                                    </div>
                                    <p class="text-xs font-semibold text-slate-500">Customer tidak ditemukan</p>
                                    <p class="text-[10px] text-slate-400 mt-0.5">Coba kata kunci lain</p>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <!-- Service Select Input -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold uppercase tracking-wider text-slate-500">Pilih Layanan</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                <i class="fa-solid fa-soap text-xs"></i>
                            </span>
                            <select name="service_id"
                                    x-model="service_id"
                                    class="w-full rounded-xl border-slate-200 pl-10 text-sm focus:border-blue-500 focus:ring-blue-500/20 py-2.5">
                                <option value="">Pilih layanan</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}" @selected(old('service_id') == $service->id)>
                                        {{ ucfirst($service->service_name) }} - Rp{{ number_format($service->price, 0, ',', '.') }} /{{ $service->unit }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Service Unit Input (Weight / Pcs) -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold uppercase tracking-wider text-slate-500">Berat / Jumlah Unit</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                <i class="fa-solid fa-scale-balanced text-xs"></i>
                            </span>
                            <input type="number"
                                   step="0.01"
                                   name="service_unit"
                                   x-model="service_unit"
                                   value="{{ old('service_unit') }}"
                                   class="w-full rounded-xl border-slate-200 pl-10 text-sm focus:border-blue-500 focus:ring-blue-500/20 py-2.5"
                                   placeholder="Contoh: 3.5 atau 2">
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <!-- Payment Method Select -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold uppercase tracking-wider text-slate-500">Metode Pembayaran</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                <i class="fa-solid fa-credit-card text-xs"></i>
                            </span>
                            <select name="payment_method"
                                    id="payment_method"
                                    class="w-full rounded-xl border-slate-200 pl-10 text-sm focus:border-blue-500 focus:ring-blue-500/20 py-2.5">
                                <option value="cash" @selected(old('payment_method') == 'cash')>Tunai (Cash)</option>
                                <option value="transfer" @selected(old('payment_method') == 'transfer')>Transfer Bank</option>
                            </select>
                        </div>
                    </div>

                    <!-- Computed Total Price (Read Only) -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold uppercase tracking-wider text-slate-500">Estimasi Total Harga</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-sm font-extrabold text-slate-500">
                                Rp
                            </span>
                            <input type="text"
                                   readonly
                                   :value="new Intl.NumberFormat('id-ID').format(totalPrice)"
                                   class="w-full rounded-xl border border-dashed border-slate-250 bg-slate-50 pl-10 text-sm font-extrabold text-slate-800 py-2.5 cursor-not-allowed">
                        </div>
                    </div>
                </div>

                <!-- Payment Proof Upload Box -->
                <div id="proof_box" class="space-y-1.5 hidden">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-500">Bukti Transfer</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                            <i class="fa-solid fa-image text-xs"></i>
                        </span>
                        <input type="file"
                               name="payment_proof"
                               class="w-full rounded-xl border border-slate-200 pl-10 text-xs text-slate-505 bg-white p-2 file:mr-4 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition focus:border-blue-500 focus:ring-blue-500/20">
                    </div>
                </div>

                <!-- Action Button Group -->
                <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-5 mt-3">
                    <a href="{{ route('admin.transactions.index') }}"
                       class="rounded-xl border border-slate-250 px-5 py-2.5 text-xs font-bold text-slate-650 transition hover:bg-slate-50 hover:text-slate-900">
                        Batal
                    </a>

                    <button
                        type="submit"
                        :disabled="loading || !customer_id || !service_id || !service_unit"
                        :class="
                            (loading || !customer_id || !service_id || !service_unit)
                            ? 'bg-slate-300 text-slate-450 cursor-not-allowed'
                            : 'bg-blue-600 text-white hover:bg-blue-700 hover:shadow-lg hover:shadow-blue-500/25 hover:scale-[1.01]'
                        "
                        class="inline-flex items-center justify-center gap-2 rounded-xl px-5 py-2.5 text-xs font-bold shadow-md transition-all active:scale-98"
                    >
                        <span x-show="!loading" class="inline-flex items-center gap-1.5">
                            <i class="fa-solid fa-floppy-disk"></i>
                            Simpan Transaksi
                        </span>

                        <span x-show="loading" class="inline-flex items-center gap-1.5">
                            <i class="fa-solid fa-spinner fa-spin"></i>
                            Menyimpan...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const paymentMethod = document.getElementById('payment_method');
    const proofBox = document.getElementById('proof_box');

    function toggleProof() {
        if (paymentMethod.value === 'transfer') {
            proofBox.classList.remove('hidden');
        } else {
            proofBox.classList.add('hidden');
        }
    }

    paymentMethod.addEventListener('change', toggleProof);
    toggleProof();
</script>
@endsection