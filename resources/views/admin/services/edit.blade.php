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
    .f-select {
        flex:1; height:44px; padding:0 36px 0 14px; border:none; outline:none;
        font-size:14px; color:#111827; background:transparent; font-family:inherit;
        appearance:none; cursor:pointer;
        background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' stroke='%2394a3b8' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
        background-repeat:no-repeat; background-position:right 12px center;
    }
    .rp-tag {
        flex-shrink:0; padding:0 12px; font-size:13px; font-weight:700; color:#94a3b8;
        border-right:1px solid #f1f5f9; height:44px; display:flex; align-items:center; background:#fafafa;
    }
    .err-box {
        display:flex; align-items:flex-start; gap:10px; padding:12px 16px; border-radius:12px;
        background:#fef2f2; border:1px solid #fecaca; color:#991b1b; font-size:12px; margin-bottom:20px;
    }
    .price-preview {
        display:flex; align-items:center; justify-content:space-between;
        background:#f0fdf4; border:1px solid #bbf7d0; border-radius:10px; padding:12px 16px; margin-top:8px;
    }
    .cur-tag {
        font-size:10px; font-weight:600; color:#64748b; background:#f8fafc;
        border:1px solid #e2e8f0; border-radius:6px; padding:2px 8px;
    }
    .submit-btn {
        width:100%; height:46px; border:none; border-radius:12px; font-size:13px; font-weight:700;
        font-family:inherit; cursor:pointer; transition:all .18s;
        display:flex; align-items:center; justify-content:center; gap:8px;
    }
    .submit-btn.ready { background:#2563eb; color:#fff; box-shadow:0 4px 14px -2px rgba(37,99,235,.3); }
    .submit-btn.ready:hover { background:#1d4ed8; transform:translateY(-1px); }
    .submit-btn.ready:active { transform:none; }
    .submit-btn.disabled { background:#f1f5f9; color:#94a3b8; cursor:not-allowed; }

    /* Icon picker */
    .icon-tab-btn {
        flex:1; padding:8px 12px; border:1.5px solid #e2e8f0; background:#fafafa;
        font-size:12px; font-weight:700; color:#64748b; cursor:pointer; transition:all .15s;
    }
    .icon-tab-btn:first-child { border-radius:10px 0 0 10px; border-right-width:.75px; }
    .icon-tab-btn:last-child  { border-radius:0 10px 10px 0; border-left-width:.75px; }
    .icon-tab-btn.active { background:#eff6ff; color:#2563eb; border-color:#bfdbfe; }

    .icon-preview-box {
        display:flex; align-items:center; justify-content:center;
        width:56px; height:56px; border-radius:16px; border:2px solid #e2e8f0;
        background:#f8fafc; font-size:22px; overflow:hidden; color:#3b82f6;
    }
    .icon-preview-box img { width:100%; height:100%; object-fit:cover; }

    .fa-grid {
        display:grid; grid-template-columns:repeat(6,1fr); gap:8px; margin-top:12px;
    }
    .fa-btn {
        aspect-ratio:1; display:flex; flex-direction:column; align-items:center;
        justify-content:center; gap:4px;
        font-size:18px; border-radius:10px; border:2px solid transparent;
        background:#f8fafc; cursor:pointer; transition:all .12s; padding:6px 2px;
    }
    .fa-btn span { font-size:9px; color:#64748b; font-weight:600; }
    .fa-btn:hover { background:#eff6ff; border-color:#bfdbfe; transform:scale(1.06); }
    .fa-btn:hover span { color:#2563eb; }
    .fa-btn.selected { border-color:#2563eb; background:#eff6ff; color:#2563eb; }
    .fa-btn.selected span { color:#2563eb; }

    .upload-zone {
        border:2px dashed #e2e8f0; border-radius:12px; padding:20px;
        text-align:center; cursor:pointer; transition:all .15s; margin-top:10px; background:#fafafa;
    }
    .upload-zone:hover { border-color:#93c5fd; background:#eff6ff; }
    .upload-zone.has-file { border-color:#bbf7d0; background:#f0fdf4; }
</style>

<div class="min-h-screen px-4 py-6 md:px-7" style="background:#f4f7fb;">
<div class="mx-auto max-w-lg space-y-5">

    {{-- HEADER --}}
    <div class="fade-up flex items-center justify-between">
        <div>
            <h1 style="font-size:20px;font-weight:800;color:#0f172a;letter-spacing:-.3px;">Edit Layanan</h1>
            <p style="font-size:12px;color:#94a3b8;margin-top:3px;">Ubah tarif, nama, unit, atau icon layanan.</p>
        </div>
        <a href="{{ route('admin.services.index') }}"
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

        @php
            $origServiceName  = old('service_name', $service->service_name);
            $origUnit         = old('unit', $service->unit);
            $origPrice        = (string) old('price', (int) $service->price);
            // Normalize icon_type: treat 'emoji' and null as 'fa'
            $curType          = old('icon_type', in_array($service->icon_type, ['fa','image']) ? $service->icon_type : 'fa');
            $curIconFa        = old('icon_fa', ($service->icon_type === 'fa' || $service->icon_type === 'emoji') ? ($service->icon_value ?? 'fa-soap') : 'fa-soap');
            // If old icon_value was an emoji char, reset to default FA icon
            if (!str_starts_with($curIconFa, 'fa-')) { $curIconFa = 'fa-soap'; }
            $curImageUrl      = $service->icon_type === 'image' && $service->icon_value
                                    ? asset('storage/' . $service->icon_value)
                                    : null;
        @endphp

        <form x-data="{
                    loading: false,
                    orig: {
                        service_name: @js($origServiceName),
                        unit:         @js($origUnit),
                        price:        @js($origPrice)
                    },
                    service_name: @js($origServiceName),
                    unit:         @js($origUnit),
                    price:        @js($origPrice),
                    iconType:     @js($curType),
                    iconFa:       @js($curIconFa),
                    iconPreviewUrl: @js($curImageUrl),
                    newImageSelected: false,
                    get isDirty() {
                        return this.service_name !== this.orig.service_name ||
                               this.unit         !== this.orig.unit         ||
                               String(this.price) !== String(this.orig.price) ||
                               this.newImageSelected ||
                               this.iconType !== @js($curType) ||
                               (this.iconType === 'fa' && this.iconFa !== @js($curIconFa));
                    }
                }"
              @submit="loading = true"
              action="{{ route('admin.services.update', $service) }}" method="POST"
              enctype="multipart/form-data">
            @csrf @method('PUT')

            {{-- Service Name --}}
            <div class="f-group">
                <label class="f-label">Nama Layanan</label>
                <div class="f-row">
                    <div class="f-icon"><i class="fa-solid fa-soap"></i></div>
                    <select name="service_name" x-model="service_name" class="f-select">
                        <option value="kiloan">Kiloan</option>
                        <option value="satuan">Satuan</option>
                    </select>
                </div>
            </div>

            {{-- Unit --}}
            <div class="f-group">
                <label class="f-label">Unit Hitung</label>
                <div class="f-row">
                    <div class="f-icon"><i class="fa-solid fa-scale-balanced"></i></div>
                    <select name="unit" x-model="unit" class="f-select">
                        <option value="kg">Kg — per Kilogram</option>
                        <option value="pcs">Pcs — per Helai / Satuan</option>
                    </select>
                </div>
            </div>

            {{-- Price --}}
            <div class="f-group">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;">
                    <label class="f-label" style="margin-bottom:0;">Harga Tarif</label>
                    <span class="cur-tag">Saat ini: Rp{{ number_format($service->price, 0, ',', '.') }}</span>
                </div>
                <div class="f-row">
                    <span class="rp-tag">Rp</span>
                    <input name="price" type="number" class="f-input" x-model="price"
                           placeholder="Masukkan harga baru" min="0" step="500" required>
                </div>
                <div class="price-preview" x-show="price > 0" style="display:none;">
                    <span style="font-size:12px;font-weight:600;color:#166534;">Tarif setelah disimpan:</span>
                    <span style="font-size:13px;font-weight:800;color:#14532d;">
                        Rp <span x-text="Number(price).toLocaleString('id-ID')"></span> / <span x-text="unit"></span>
                    </span>
                </div>
            </div>

            {{-- ICON PICKER --}}
            <div class="f-group">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
                    <label class="f-label" style="margin-bottom:0;">Icon Layanan</label>
                    {{-- Live preview --}}
                    <div class="icon-preview-box">
                        <template x-if="iconType === 'fa'">
                            <i class="fa-solid" :class="iconFa"></i>
                        </template>
                        <template x-if="iconType === 'image' && iconPreviewUrl">
                            <img :src="iconPreviewUrl" alt="preview">
                        </template>
                        <template x-if="iconType === 'image' && !iconPreviewUrl">
                            <i class="fa-solid fa-image" style="color:#cbd5e1;font-size:20px;"></i>
                        </template>
                    </div>
                </div>

                {{-- Tabs --}}
                <div style="display:flex;">
                    <button type="button" class="icon-tab-btn"
                            :class="iconType === 'fa' ? 'active' : ''"
                            @click="iconType = 'fa'">
                        <i class="fa-solid fa-icons" style="margin-right:5px;"></i>Pilih Icon
                    </button>
                    <button type="button" class="icon-tab-btn"
                            :class="iconType === 'image' ? 'active' : ''"
                            @click="iconType = 'image'">
                        <i class="fa-solid fa-image" style="margin-right:5px;"></i>Upload Gambar
                    </button>
                </div>

                <input type="hidden" name="icon_type" :value="iconType">
                <input type="hidden" name="icon_fa"   :value="iconFa">

                {{-- FA Icon Grid --}}
                <div x-show="iconType === 'fa'" style="display:none;">
                    @php
                        $faIcons = [
                            ['class'=>'fa-soap',         'label'=>'Sabun'],
                            ['class'=>'fa-shirt',        'label'=>'Baju'],
                            ['class'=>'fa-water',        'label'=>'Air'],
                            ['class'=>'fa-wind',         'label'=>'Angin'],
                            ['class'=>'fa-star',         'label'=>'Bintang'],
                            ['class'=>'fa-tag',          'label'=>'Tag'],
                            ['class'=>'fa-box',          'label'=>'Kotak'],
                            ['class'=>'fa-bag-shopping', 'label'=>'Tas'],
                            ['class'=>'fa-snowflake',    'label'=>'Dingin'],
                            ['class'=>'fa-sun',          'label'=>'Matahari'],
                            ['class'=>'fa-bolt',         'label'=>'Kilat'],
                            ['class'=>'fa-leaf',         'label'=>'Daun'],
                            ['class'=>'fa-gem',          'label'=>'Permata'],
                            ['class'=>'fa-crown',        'label'=>'Mahkota'],
                            ['class'=>'fa-fire',         'label'=>'Api'],
                            ['class'=>'fa-droplet',      'label'=>'Tetes'],
                            ['class'=>'fa-bucket',       'label'=>'Ember'],
                            ['class'=>'fa-broom',        'label'=>'Sapu'],
                        ];
                    @endphp
                    <div class="fa-grid">
                        @foreach($faIcons as $ico)
                            <button type="button"
                                    class="fa-btn"
                                    :class="iconFa === @js($ico['class']) ? 'selected' : ''"
                                    @click="iconFa = @js($ico['class'])">
                                <i class="fa-solid {{ $ico['class'] }}"></i>
                                <span>{{ $ico['label'] }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Image upload --}}
                <div x-show="iconType === 'image'" style="display:none;">
                    @if($service->icon_type === 'image' && $service->icon_value)
                        <div style="margin-top:10px;padding:10px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;display:flex;align-items:center;gap:10px;">
                            <img src="{{ asset('storage/' . $service->icon_value) }}"
                                 style="width:40px;height:40px;object-fit:cover;border-radius:8px;">
                            <div>
                                <p style="font-size:11px;font-weight:700;color:#166534;">Icon saat ini</p>
                                <p style="font-size:10px;color:#4ade80;">Upload baru untuk mengganti</p>
                            </div>
                        </div>
                    @endif
                    <div class="upload-zone" :class="newImageSelected ? 'has-file' : ''"
                         @click="$refs.iconFileInput.click()">
                        <template x-if="!newImageSelected">
                            <div>
                                <i class="fa-solid fa-cloud-arrow-up text-2xl text-slate-300 mb-2"></i>
                                <p style="font-size:12px;font-weight:600;color:#64748b;">Klik untuk upload gambar baru</p>
                                <p style="font-size:10px;color:#94a3b8;margin-top:3px;">PNG, JPG, WEBP — maks 2MB</p>
                            </div>
                        </template>
                        <template x-if="newImageSelected">
                            <div style="display:flex;align-items:center;gap:12px;">
                                <img :src="iconPreviewUrl" style="width:48px;height:48px;object-fit:cover;border-radius:10px;border:1px solid #bbf7d0;">
                                <div style="text-align:left;">
                                    <p style="font-size:12px;font-weight:700;color:#166534;">Gambar baru siap diupload</p>
                                    <p style="font-size:10px;color:#4ade80;">Klik untuk ganti</p>
                                </div>
                            </div>
                        </template>
                    </div>
                    <input type="file" name="icon_image" accept="image/*" x-ref="iconFileInput"
                           style="display:none;"
                           @change="
                               const f = $event.target.files[0];
                               if (f) {
                                   newImageSelected = true;
                                   const r = new FileReader();
                                   r.onload = e => { iconPreviewUrl = e.target.result; };
                                   r.readAsDataURL(f);
                               }
                           ">
                </div>
            </div>

            <button type="submit" class="submit-btn"
                    :class="loading || !isDirty ? 'disabled' : 'ready'"
                    :disabled="loading || !isDirty">
                <span x-show="!loading" style="display:flex;align-items:center;gap:8px;">
                    <i class="fa-solid fa-square-check"></i> Update Layanan
                </span>
                <span x-show="loading" style="display:flex;align-items:center;gap:8px;display:none;">
                    <i class="fa-solid fa-spinner fa-spin"></i> Memperbarui...
                </span>
            </button>
        </form>
    </div>

</div>
</div>
@endsection