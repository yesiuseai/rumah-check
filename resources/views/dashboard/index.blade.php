@extends('layouts.app')

@section('title', 'Paspor Rumah Digital — ' . $activeProperty->name)

@section('content')
<div x-data="rumahCheckDashboard()" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

    <!-- 1. KARTU IDENTITAS PASPOR RUMAH DIGITAL -->
    <div class="bg-gradient-to-br from-slate-900 via-slate-900 to-slate-800 rounded-3xl p-6 sm:p-8 text-white shadow-xl relative overflow-hidden">
        <div class="absolute right-0 top-0 w-72 h-72 bg-teal-500/10 rounded-full blur-3xl -mr-16 -mt-16 pointer-events-none"></div>

        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 relative z-10">
            <div class="space-y-3">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="px-3 py-1 rounded-full bg-teal-500/20 border border-teal-400/30 text-teal-300 font-mono text-xs font-bold tracking-wider">
                        {{ $activeProperty->passport_code }}
                    </span>
                    <span class="px-3 py-1 rounded-full bg-white/10 text-slate-200 text-xs font-semibold">
                        {{ $activeProperty->property_type }}
                    </span>
                    @if($properties->count() > 1)
                        <form method="GET" action="{{ route('dashboard') }}" class="inline">
                            <select name="property_id" onchange="this.form.submit()" class="bg-slate-800 text-white text-xs rounded-lg px-2.5 py-1 border border-slate-600">
                                @foreach($properties as $prop)
                                    <option value="{{ $prop->id }}" {{ $prop->id == $activeProperty->id ? 'selected' : '' }}>
                                        Pindah: {{ $prop->name }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    @endif
                </div>

                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">{{ $activeProperty->name }}</h1>
                <p class="text-slate-300 text-sm flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-teal-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>{{ $activeProperty->address }}, {{ $activeProperty->city }} &bull; Luas {{ $activeProperty->building_area ?? '-' }} m&sup2; (Thn {{ $activeProperty->built_year ?? '-' }})</span>
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <button @click="openAddAssetModal = true" class="px-4 py-2.5 rounded-xl bg-teal-500 hover:bg-teal-400 text-slate-950 font-bold text-xs sm:text-sm transition flex items-center gap-2 shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                        Tambah Barang / Fasilitas
                    </button>

                    <a href="{{ route('passport.show', $activeProperty->passport_code) }}" target="_blank" class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/15 text-white border border-white/15 font-semibold text-xs sm:text-sm transition flex items-center gap-2">
                        <svg class="w-4 h-4 text-teal-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Lihat Sertifikat Paspor (Cetak)
                    </a>

                    <button @click="openAddPropertyModal = true" class="px-3.5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 border border-slate-700 font-medium text-xs transition">
                        + Tambah Properti
                    </button>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-4 shrink-0">
                <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-5 flex items-center gap-4">
                    <div class="relative w-16 h-16 flex items-center justify-center rounded-full border-4 {{ $activeProperty->health_score >= 80 ? 'border-emerald-400 text-emerald-300' : ($activeProperty->health_score >= 60 ? 'border-amber-400 text-amber-300' : 'border-rose-400 text-rose-300') }}">
                        <div class="text-center">
                            <span class="text-xl font-extrabold block leading-none">{{ $activeProperty->health_score }}</span>
                            <span class="text-[9px] uppercase tracking-wider text-slate-300">Skor</span>
                        </div>
                    </div>
                    <div>
                        <p class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Kesehatan Properti</p>
                        <p class="text-base font-bold text-white">
                            {{ $activeProperty->health_score >= 80 ? 'Sangat Terawat' : ($activeProperty->health_score >= 60 ? 'Perlu Perawatan' : 'Butuh Perhatian') }}
                        </p>
                        <p class="text-xs text-slate-300 mt-0.5">{{ $assets->count() }} Fasilitas Terdaftar</p>
                    </div>
                </div>

                <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-5 flex flex-col justify-center">
                    <p class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Akumulasi Biaya Servis</p>
                    <p class="text-xl font-extrabold text-teal-300 mt-1">Rp {{ number_format($totalPropertyCost, 0, ',', '.') }}</p>
                    <p class="text-[11px] text-slate-300 mt-0.5">Tercatat pada Paspor Rumah</p>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. PANEL PENGINGAT OTOMATIS & WHATSAPP REMINDER -->
    @if($urgentAssets->count() > 0)
    <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-start gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 mt-0.5">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <div>
                <h2 class="font-bold text-amber-950 text-sm sm:text-base">
                    Pengingat Perawatan: {{ $urgentAssets->count() }} Fasilitas Mendekati / Melewati Jadwal Servis
                </h2>
                <p class="text-xs sm:text-sm text-amber-800 mt-0.5">
                    @foreach($urgentAssets as $uAsset)
                        <span class="font-semibold">{{ $uAsset->asset_name }}</span> ({{ $uAsset->condition_status }} — {{ $uAsset->next_service_date ? $uAsset->next_service_date->format('d M Y') : '-' }}){{ !$loop->last ? ', ' : '.' }}
                    @endforeach
                </p>
            </div>
        </div>

        @php
            $waSummary = "Halo, ini pengingat jadwal perawatan dari Paspor RumahCheck ({$activeProperty->passport_code} - {$activeProperty->name}):\n";
            foreach($urgentAssets as $ua) {
                $waSummary .= "- {$ua->asset_name} ({$ua->room_location}): Status {$ua->condition_status}\n";
            }
            $waUrl = "https://wa.me/?text=" . urlencode($waSummary);
        @endphp

        <a href="{{ $waUrl }}" target="_blank" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition flex items-center justify-center gap-2 shrink-0 shadow-sm">
            Kirim Pengingat ke WhatsApp
        </a>
    </div>
    @endif

    <!-- 3. DAFTAR BARANG & FASILITAS RUMAH -->
    <div>
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-lg sm:text-xl font-extrabold text-slate-900">Daftar Fasilitas & Perangkat Rumah</h2>
                <p class="text-xs sm:text-sm text-slate-500">Pesan teknisi resmi untuk mendapatkan verifikasi SOP dan garansi 30 hari, atau catat arsip pribadi.</p>
            </div>
        </div>

        @if($assets->isEmpty())
            <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center">
                <p class="text-slate-600 font-semibold">Belum ada barang atau fasilitas yang didaftarkan pada properti ini.</p>
                <button @click="openAddAssetModal = true" class="mt-3 px-4 py-2 rounded-xl bg-slate-900 text-white text-xs font-bold">
                    + Tambah Barang Pertama
                </button>
            </div>
        @else
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($assets as $asset)
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm hover:shadow-md transition flex flex-col justify-between overflow-hidden">
                    <div class="p-5 space-y-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[11px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700">
                                {{ $asset->category }}
                            </span>

                            @if($asset->condition_status === 'Prima')
                                <span class="inline-flex items-center gap-1.5 text-xs font-bold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Prima
                                </span>
                            @elseif($asset->condition_status === 'Perlu Perhatian')
                                <span class="inline-flex items-center gap-1.5 text-xs font-bold px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span> Segera Servis
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 text-xs font-bold px-2.5 py-1 rounded-full bg-rose-50 text-rose-700 border border-rose-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-600 animate-ping"></span> Jatuh Tempo
                                </span>
                            @endif
                        </div>

                        <div>
                            <h3 class="font-extrabold text-base text-slate-900">{{ $asset->asset_name }}</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Lokasi: <strong class="text-slate-700">{{ $asset->room_location }}</strong></p>
                            @if($asset->brand_model || $asset->serial_code_input)
                                <div class="mt-2 flex flex-wrap items-center gap-1.5">
                                    @if($asset->brand_model)
                                        <span class="text-xs font-medium text-slate-700 bg-slate-50 px-2 py-0.5 rounded border border-slate-200">{{ $asset->brand_model }}</span>
                                    @endif
                                    @if($asset->serial_code_input)
                                        <span class="text-[11px] font-mono font-bold text-brand-700 bg-teal-50 px-2 py-0.5 rounded border border-teal-200">SN: {{ $asset->serial_code_input }}</span>
                                    @endif
                                </div>
                            @endif
                        </div>

                        @if(!empty($asset->technical_specs_json))
                        <div class="bg-slate-50 rounded-xl p-3 text-xs space-y-1 border border-slate-100">
                            <div class="flex justify-between">
                                <span class="text-slate-500">Kapasitas / Spek:</span>
                                <span class="font-semibold text-slate-800">{{ $asset->technical_specs_json['capacity_spec'] ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500">Daya / Tipe:</span>
                                <span class="font-semibold text-slate-800">{{ $asset->technical_specs_json['power_watt'] ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500">Total Biaya Aset Ini:</span>
                                <span class="font-bold text-slate-900">Rp {{ number_format($asset->maintenanceLogs->sum('cost'), 0, ',', '.') }}</span>
                            </div>
                        </div>
                        @endif

                        <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-100 text-xs">
                            <div>
                                <span class="text-slate-400 block">Servis Terakhir</span>
                                <span class="font-bold text-slate-700">{{ $asset->last_service_date ? $asset->last_service_date->format('d M Y') : 'Belum tercatat' }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block">Jadwal Berikutnya</span>
                                <span class="font-bold {{ $asset->condition_status === 'Jatuh Tempo' ? 'text-rose-600' : 'text-slate-900' }}">
                                    {{ $asset->next_service_date ? $asset->next_service_date->format('d M Y') : '-' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-slate-50 px-5 py-3 border-t border-slate-200/80 flex items-center justify-between gap-2">
                        <button @click="openServiceModal({{ $asset->id }}, '{{ addslashes($asset->asset_name) }}', '{{ $asset->category }}')"
                            class="flex-1 py-2 px-3 rounded-xl bg-slate-900 hover:bg-brand-600 text-white font-bold text-xs transition text-center">
                            Jadwalkan / Catat Servis
                        </button>

                        <form action="{{ route('assets.destroy', $asset->id) }}" method="POST" onsubmit="return confirm('Hapus fasilitas ini dari Paspor Rumah?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" title="Hapus Aset" class="p-2 rounded-xl text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- 4. RIWAYAT SERVIS & STATUS VERIFIKASI -->
    <div class="grid lg:grid-cols-12 gap-8 pt-4">
        <div class="lg:col-span-7 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-extrabold text-slate-900">Riwayat Perawatan & Status Verifikasi</h2>
                <span class="text-xs font-bold text-brand-700 bg-teal-50 px-3 py-1 rounded-full border border-teal-200">
                    Total: Rp {{ number_format($totalPropertyCost, 0, ',', '.') }}
                </span>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 divide-y divide-slate-100 overflow-hidden shadow-sm">
                @forelse($recentLogs as $log)
                    <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                        <div class="space-y-1.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-xs font-bold text-slate-600 bg-slate-100 px-2 py-0.5 rounded">{{ $log->ticket_number }}</span>
                                <span class="text-xs font-bold text-slate-900">{{ $log->asset->asset_name ?? 'Aset' }}</span>

                                @if($log->approval_status === 'pending_technician')
                                    <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200">
                                        Menunggu Teknisi
                                    </span>
                                @elseif($log->entry_source === 'owner_manual')
                                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 border border-slate-200">
                                        Catatan Mandiri (Non-Garansi)
                                    </span>
                                @elseif($log->is_warranty_active)
                                    <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-teal-50 text-brand-700 border border-teal-200">
                                        Terverifikasi &bull; Garansi s.d {{ $log->warranty_valid_until->format('d M Y') }}
                                    </span>
                                @else
                                    <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Terverifikasi Teknisi SOP
                                    </span>
                                @endif
                            </div>

                            <p class="text-xs text-slate-700">{{ $log->work_description }}</p>

                            @if(!empty($log->cost_breakdown))
                                <div class="text-[11px] text-slate-500 bg-slate-50 px-2.5 py-1.5 rounded-lg border border-slate-100 inline-block">
                                    Jasa Baku: <strong>Rp {{ number_format($log->cost_breakdown['service_fee'] ?? 0, 0, ',', '.') }}</strong>
                                    @if(($log->cost_breakdown['parts_subtotal'] ?? 0) > 0)
                                        &bull; Suku Cadang: <strong>Rp {{ number_format($log->cost_breakdown['parts_subtotal'], 0, ',', '.') }}</strong>
                                    @endif
                                </div>
                            @endif

                            <p class="text-[11px] text-slate-400">
                                Tanggal: {{ $log->service_date->format('d M Y') }}
                                @if($log->technician)
                                    &bull; Teknisi: <strong class="text-slate-600">{{ $log->technician->name }}</strong>
                                @endif
                            </p>
                        </div>
                        <div class="text-left sm:text-right shrink-0">
                            <span class="text-[10px] uppercase text-slate-400 block">
                                {{ $log->approval_status === 'pending_technician' ? 'Estimasi Tarif Baku' : 'Total Biaya' }}
                            </span>
                            <span class="text-sm font-extrabold text-slate-900">Rp {{ number_format($log->cost, 0, ',', '.') }}</span>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-sm text-slate-500">Belum ada riwayat perawatan tercatat.</div>
                @endforelse
            </div>
        </div>

        <div class="lg:col-span-5 space-y-4">
            <h2 class="text-lg font-extrabold text-slate-900">Teknisi Terverifikasi SOP (Batam)</h2>
            <div class="bg-white rounded-2xl border border-slate-200 divide-y divide-slate-100 overflow-hidden shadow-sm">
                @foreach($technicians as $tech)
                    <div class="p-4 flex items-center justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-1.5">
                                <h3 class="font-bold text-sm text-slate-900">{{ $tech->name }}</h3>
                                <svg class="w-4 h-4 text-brand-600 shrink-0" title="Terverifikasi" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            </div>
                            <p class="text-xs text-brand-700 font-semibold">{{ $tech->specialty }} &bull; &#9733; {{ $tech->rating }} ({{ $tech->completed_jobs }} proyek)</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">{{ $tech->certification_badge }} &bull; {{ $tech->area }}</p>
                        </div>
                        <a href="https://wa.me/{{ $tech->phone_whatsapp }}?text={{ urlencode('Halo ' . $tech->name . ', saya pengguna Paspor RumahCheck (' . $activeProperty->passport_code . ') ingin berkonsultasi layanan ' . $tech->specialty . '.') }}"
                           target="_blank"
                           class="px-3 py-2 rounded-xl bg-teal-50 hover:bg-teal-100 text-brand-800 font-bold text-xs border border-teal-200 transition shrink-0">
                            Chat WA
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- MODAL 1: TAMBAH BARANG / FASILITAS + SMART SERIAL LOOKUP              -->
    <!-- ===================================================================== -->
    <div x-show="openAddAssetModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="openAddAssetModal = false" class="bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl border border-slate-100 space-y-5 my-8">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <h3 class="text-xl font-extrabold text-slate-900">Tambah Barang ke Paspor Rumah</h3>
                    <p class="text-xs text-slate-500">Masukkan kode model/serial untuk pengisian spesifikasi & jadwal standar otomatis.</p>
                </div>
                <button @click="openAddAssetModal = false" class="text-slate-400 hover:text-slate-700 text-2xl font-bold leading-none">&times;</button>
            </div>

            <div class="bg-teal-50/70 border border-teal-200 rounded-2xl p-4 space-y-3">
                <label class="block text-xs font-extrabold uppercase tracking-wider text-brand-900">
                    Deteksi Otomatis Kode Serial / Model Pabrikan (Opsional)
                </label>
                <div class="flex gap-2">
                    <input type="text" x-model="serialQuery" @keydown.enter.prevent="lookupSerial()"
                        placeholder="Ketik contoh: CS-ZN5WKP atau FTKQ20UVM4 atau PS-128BIT"
                        class="flex-1 px-3.5 py-2.5 rounded-xl border border-teal-300 bg-white font-mono text-sm uppercase font-bold text-slate-900 focus:ring-2 focus:ring-brand-500">
                    <button type="button" @click="lookupSerial()" :disabled="isLoadingSerial"
                        class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-brand-600 text-white font-bold text-xs transition shrink-0">
                        <span x-show="!isLoadingSerial">Cek Kode</span>
                        <span x-show="isLoadingSerial">Mencari...</span>
                    </button>
                </div>

                <div class="flex flex-wrap items-center gap-1.5 text-[11px] text-slate-600">
                    <span>Coba kode:</span>
                    <button type="button" @click="serialQuery='CS-ZN5WKP'; lookupSerial()" class="font-mono font-bold text-brand-700 bg-white px-2 py-0.5 rounded border border-teal-200 hover:bg-teal-100">CS-ZN5WKP</button>
                    <button type="button" @click="serialQuery='CS-PU9XKP'; lookupSerial()" class="font-mono font-bold text-brand-700 bg-white px-2 py-0.5 rounded border border-teal-200 hover:bg-teal-100">CS-PU9XKP (Auto-Decode)</button>
                    <button type="button" @click="serialQuery='AN2-15RS'; lookupSerial()" class="font-mono font-bold text-brand-700 bg-white px-2 py-0.5 rounded border border-teal-200 hover:bg-teal-100">AN2-15RS</button>
                </div>

                <div x-show="serialMessage" x-text="serialMessage"
                     :class="serialFound ? 'text-emerald-700 bg-emerald-50 border-emerald-200' : 'text-amber-800 bg-amber-50 border-amber-200'"
                     class="text-xs font-medium px-3 py-2 rounded-xl border">
                </div>
            </div>

            <form action="{{ route('assets.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="property_id" value="{{ $activeProperty->id }}">
                <input type="hidden" name="serial_code_input" x-model="serialQuery">

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Barang / Fasilitas *</label>
                        <input type="text" name="asset_name" x-model="form.asset_name" required placeholder="Contoh: AC Kamar Anak"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kategori *</label>
                        <select name="category" x-model="form.category" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                            <option value="AC & Ventilasi">AC & Ventilasi</option>
                            <option value="Kelistrikan">Kelistrikan & Panel MCB</option>
                            <option value="Plumbing & Air">Plumbing, Pompa & Toren Air</option>
                            <option value="Struktur & Atap">Struktur, Atap & Kebocoran</option>
                            <option value="Elektronik Rumah">Elektronik Rumah Tangga</option>
                        </select>
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Merek & Tipe Model</label>
                        <input type="text" name="brand_model" x-model="form.brand_model" placeholder="Contoh: Panasonic CS-ZN5WKP"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Lokasi Ruangan *</label>
                        <input type="text" name="room_location" required placeholder="Contoh: Ruang Keluarga Lantai 1"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                    </div>
                </div>

                <div class="grid sm:grid-cols-3 gap-3 bg-slate-50 p-3.5 rounded-2xl border border-slate-200/80">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Kapasitas / Ukuran</label>
                        <input type="text" name="capacity_spec" x-model="form.capacity_spec" placeholder="0.5 PK / 16A"
                            class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Daya Listrik</label>
                        <input type="text" name="power_watt" x-model="form.power_watt" placeholder="350 Watt"
                            class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Tipe / Freon / Komponen</label>
                        <input type="text" name="refrigerant_or_type" x-model="form.refrigerant_or_type" placeholder="Freon R32"
                            class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs">
                    </div>
                </div>

                <div class="grid sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Pemasangan</label>
                        <input type="date" name="installation_date" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Servis Terakhir</label>
                        <input type="date" name="last_service_date" value="{{ date('Y-m-d') }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Interval Servis (Bulan) *</label>
                        <input type="number" name="service_interval_months" x-model="form.recommended_interval_months" min="1" max="60" required
                            class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-bold">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Standar Perawatan (SNI / Pabrikan)</label>
                    <textarea name="maintenance_standard_note" x-model="form.maintenance_standard_note" rows="2"
                        placeholder="Panduan standar perawatan berkala..."
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-xs"></textarea>
                </div>

                <div class="flex justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" @click="openAddAssetModal = false" class="px-4 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-brand-600 text-white text-xs font-bold shadow-sm transition">
                        Simpan ke Paspor Rumah
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- MODAL 2: BOOKING TEKNISI (TARIF TERKUNCI) VS CATATAN ARSIP MANDIRI     -->
    <!-- ===================================================================== -->
    <div x-show="openLogServiceModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="openLogServiceModal = false" class="bg-white rounded-3xl max-w-xl w-full p-6 sm:p-8 shadow-2xl border border-slate-100 space-y-5 my-8">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <h3 class="text-lg font-extrabold text-slate-900">Layanan Perawatan & Rekam Jejak</h3>
                    <p class="text-xs text-brand-700 font-semibold" x-text="'Unit: ' + selectedAssetName"></p>
                </div>
                <button @click="openLogServiceModal = false" class="text-slate-400 hover:text-slate-700 text-2xl font-bold leading-none">&times;</button>
            </div>

            <!-- Pilihan Mode Pencatatan (2 Tab Tegas) -->
            <div class="grid grid-cols-2 gap-2 bg-slate-100 p-1.5 rounded-2xl">
                <button type="button" @click="recordMode = 'booking_verified'"
                    :class="recordMode === 'booking_verified' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-700'"
                    class="py-2.5 px-3 rounded-xl text-xs font-extrabold transition">
                    1. Booking Teknisi Resmi
                </button>
                <button type="button" @click="recordMode = 'owner_manual'"
                    :class="recordMode === 'owner_manual' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-700'"
                    class="py-2.5 px-3 rounded-xl text-xs font-extrabold transition">
                    2. Catatan Arsip Mandiri
                </button>
            </div>

            <form action="{{ route('maintenance.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="home_asset_id" x-model="selectedAssetId">
                <input type="hidden" name="record_mode" x-model="recordMode">

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Jadwal / Pengerjaan *</label>
                    <input type="date" name="service_date" value="{{ date('Y-m-d') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>

                <!-- KONTEN MODE 1: BOOKING TEKNISI TERVERIFIKASI (TARIF BAKU TERKUNCI) -->
                <div x-show="recordMode === 'booking_verified'" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Pilih Paket Layanan Standar *</label>
                        <select name="package_code" x-model="selectedPackageCode" @change="updateLockedFee()"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold">
                            @foreach($standardPackages as $pkg)
                                <option value="{{ $pkg['code'] }}">{{ $pkg['name'] }} — Rp {{ number_format($pkg['base_fee'], 0, ',', '.') }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Pilih Mitra Teknisi Terverifikasi *</label>
                        <select name="technician_id" :required="recordMode === 'booking_verified'"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                            @foreach($technicians as $tech)
                                <option value="{{ $tech->id }}">{{ $tech->name }} — {{ $tech->specialty }} (&#9733; {{ $tech->rating }})</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Kotak Tarif Jasa Terkunci -->
                    <div class="bg-slate-900 text-white rounded-2xl p-4 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] uppercase tracking-wider text-teal-300 font-bold block">Tarif Jasa Baku (Terkunci Sistem)</span>
                            <span class="text-xs text-slate-300">Suku cadang (jika ada) diinput resmi oleh teknisi.</span>
                        </div>
                        <span class="text-lg font-extrabold text-white" x-text="formatRupiah(lockedFee)"></span>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Keluhan / Catatan untuk Teknisi (Opsional)</label>
                        <textarea name="owner_notes" rows="2" placeholder="Contoh: AC kurang dingin sejak 3 hari lalu, mohon dicek tekanannya."
                            class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm"></textarea>
                    </div>

                    <div class="bg-teal-50 border border-teal-200 rounded-xl p-3 text-xs text-brand-900">
                        <strong>Validasi Paspor:</strong> Pesanan ini akan masuk ke antrean <strong>Ruang Kerja Teknisi</strong>. Setelah disahkan teknisi, Sertifikat Paspor Anda otomatis mendapat cap <strong>Terverifikasi SOP & Garansi 30 Hari</strong>.
                    </div>
                </div>

                <!-- KONTEN MODE 2: CATATAN ARSIP MANDIRI (NON-GARANSI) -->
                <div x-show="recordMode === 'owner_manual'" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Perawatan Mandiri *</label>
                        <input type="text" name="manual_service_type" :required="recordMode === 'owner_manual'"
                            placeholder="Contoh: Pembersihan Filter Mandiri / Tukang Luar"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Rincian Tindakan *</label>
                        <textarea name="manual_work_description" :required="recordMode === 'owner_manual'" rows="2"
                            placeholder="Catatan pengerjaan untuk arsip pribadi Anda..."
                            class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Biaya yang Dikeluarkan (Rp) *</label>
                        <input type="number" name="manual_cost" value="0" min="0" :required="recordMode === 'owner_manual'"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm font-bold">
                    </div>

                    <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 text-xs text-amber-900">
                        <strong>Transparansi Audit:</strong> Catatan mandiri hanya berfungsi untuk memperbarui pengingat jadwal pribadi Anda dan akan diberi label <strong>"Catatan Mandiri (Non-Verifikasi / Non-Garansi)"</strong> pada Sertifikat Paspor Rumah.
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" @click="openLogServiceModal = false" class="px-4 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-brand-600 text-white text-xs font-bold shadow-sm transition">
                        <span x-text="recordMode === 'booking_verified' ? 'Kirim Pesanan ke Teknisi' : 'Simpan Catatan Mandiri'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- MODAL 3: TAMBAH PROPERTI BARU                                         -->
    <!-- ===================================================================== -->
    <div x-show="openAddPropertyModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="openAddPropertyModal = false" class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-slate-100 space-y-5">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <h3 class="text-lg font-extrabold text-slate-900">Terbitkan Paspor Rumah Baru</h3>
                <button @click="openAddPropertyModal = false" class="text-slate-400 hover:text-slate-700 text-2xl font-bold leading-none">&times;</button>
            </div>

            <form action="{{ route('properties.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Properti *</label>
                    <input type="text" name="name" required placeholder="Contoh: Rumah Sewa Tiban Indah Blok A-5" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Properti *</label>
                        <select name="property_type" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                            <option value="Rumah Tinggal">Rumah Tinggal</option>
                            <option value="Rumah Sewa / Kost">Rumah Sewa / Kost</option>
                            <option value="Ruko / Kantor">Ruko / Kantor</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kota *</label>
                        <input type="text" name="city" value="Batam" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Lengkap *</label>
                    <input type="text" name="address" required placeholder="Nama perumahan, blok, kelurahan..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Luas Bangunan (m&sup2;)</label>
                        <input type="number" name="building_area" placeholder="72" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tahun Dibangun</label>
                        <input type="number" name="built_year" value="2023" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" @click="openAddPropertyModal = false" class="px-4 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-brand-600 text-white text-xs font-bold transition">
                        Buat Paspor Properti
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
function rumahCheckDashboard() {
    const packagesData = @json($standardPackages);

    return {
        openAddAssetModal: false,
        openLogServiceModal: false,
        openAddPropertyModal: false,
        selectedAssetId: null,
        selectedAssetName: '',
        recordMode: 'booking_verified',
        selectedPackageCode: 'AC_CUCI_STD',
        lockedFee: 85000,
        serialQuery: '',
        isLoadingSerial: false,
        serialFound: false,
        serialMessage: '',
        form: {
            asset_name: '',
            category: 'AC & Ventilasi',
            brand_model: '',
            capacity_spec: '',
            power_watt: '',
            refrigerant_or_type: '',
            recommended_interval_months: 3,
            maintenance_standard_note: ''
        },

        openServiceModal(assetId, assetName, category) {
            this.selectedAssetId = assetId;
            this.selectedAssetName = assetName;
            this.recordMode = 'booking_verified';

            if (category === 'Kelistrikan') {
                this.selectedPackageCode = 'EL_INSPECTION';
            } else if (category === 'Plumbing & Air') {
                this.selectedPackageCode = 'PLUMB_PUMP';
            } else if (category === 'AC & Ventilasi') {
                this.selectedPackageCode = 'AC_CUCI_STD';
            } else {
                this.selectedPackageCode = 'GEN_INSPECTION';
            }

            this.updateLockedFee();
            this.openLogServiceModal = true;
        },

        updateLockedFee() {
            const pkg = packagesData[this.selectedPackageCode];
            this.lockedFee = pkg ? Number(pkg.base_fee) : 100000;
        },

        formatRupiah(amount) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(amount));
        },

        async lookupSerial() {
            if (!this.serialQuery.trim()) return;
            this.isLoadingSerial = true;
            this.serialMessage = '';

            try {
                const response = await fetch(`{{ route('api.serial.lookup') }}?code=${encodeURIComponent(this.serialQuery)}`);
                const res = await response.json();

                if (res.found && res.data) {
                    this.serialFound = true;
                    const d = res.data;
                    this.form.asset_name = d.product_name;
                    this.form.category = d.category;
                    this.form.brand_model = `${d.brand} ${d.serial_code}`;
                    this.form.capacity_spec = d.capacity_spec || '';
                    this.form.power_watt = d.power_watt || '';
                    this.form.refrigerant_or_type = d.refrigerant_or_type || '';
                    this.form.recommended_interval_months = d.recommended_interval_months || 3;
                    this.form.maintenance_standard_note = d.maintenance_standard_note || '';

                    const badge = res.source === 'decoder' ? 'Smart Auto-Decoder' : 'Katalog Terverifikasi';
                    this.serialMessage = `Berhasil (${badge}): Spesifikasi ${d.brand} (${d.capacity_spec}) & jadwal standar ${d.recommended_interval_months} bulan telah diisi otomatis.`;
                } else {
                    this.serialFound = false;
                    this.serialMessage = res.message || 'Kode serial baru terdeteksi. Silakan lengkapi detailnya di bawah.';
                }
            } catch (error) {
                this.serialFound = false;
                this.serialMessage = 'Gagal memeriksa kode serial. Silakan isi data secara manual.';
            } finally {
                this.isLoadingSerial = false;
            }
        }
    }
}
</script>
@endsection