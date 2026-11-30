@extends('layouts.app')

@section('title', 'Sertifikat Paspor Rumah — ' . $property->passport_code)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 py-8">

    <div class="flex flex-wrap items-center justify-between gap-4 mb-6 no-print">
        <a href="{{ url()->previous() }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900 flex items-center gap-1.5">
            &larr; Kembali
        </a>
        <button onclick="window.print()" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-brand-600 text-white font-bold text-xs sm:text-sm shadow-sm transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            Cetak / Simpan PDF Sertifikat
        </button>
    </div>

    <div class="bg-white rounded-3xl border-2 border-slate-200 shadow-lg overflow-hidden">
        
        <div class="bg-slate-900 text-white p-8 border-b-4 border-teal-500">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-teal-400">Sertifikat Transparansi & Rekam Jejak Properti</p>
                    <h1 class="text-2xl sm:text-3xl font-extrabold mt-1">PASPOR RUMAH DIGITAL</h1>
                    <p class="text-xs text-slate-400 mt-1">Diterbitkan secara elektronik oleh Sistem Registri RumahCheck Indonesia</p>
                </div>
                <div class="bg-white/10 border border-white/20 rounded-2xl px-4 py-3 text-left sm:text-right">
                    <span class="text-[10px] uppercase tracking-wider text-slate-300 block">Nomor Registrasi Paspor</span>
                    <span class="font-mono text-lg font-extrabold text-teal-300">{{ $property->passport_code }}</span>
                </div>
            </div>
        </div>

        <div class="p-8 space-y-8">

            <div class="grid sm:grid-cols-12 gap-6 items-center bg-slate-50 p-6 rounded-2xl border border-slate-200/80">
                <div class="sm:col-span-8 space-y-1.5">
                    <span class="text-xs font-bold uppercase text-brand-700">{{ $property->property_type }}</span>
                    <h2 class="text-xl font-extrabold text-slate-900">{{ $property->name }}</h2>
                    <p class="text-sm text-slate-600">{{ $property->address }}, {{ $property->city }}</p>
                    <div class="pt-2 flex flex-wrap gap-4 text-xs text-slate-500">
                        <span>Pemilik Terdaftar: <strong class="text-slate-800">{{ $property->user->name }}</strong></span>
                        <span>Luas Bangunan: <strong class="text-slate-800">{{ $property->building_area ?? '-' }} m&sup2;</strong></span>
                        <span>Tahun Bangun: <strong class="text-slate-800">{{ $property->built_year ?? '-' }}</strong></span>
                    </div>
                </div>

                <div class="sm:col-span-4 text-center sm:border-l border-slate-200 sm:pl-6">
                    <span class="text-xs font-bold uppercase text-slate-500 block">Indeks Kesehatan Rumah</span>
                    <span class="text-4xl font-extrabold {{ $property->health_score >= 80 ? 'text-emerald-600' : 'text-amber-600' }} block my-1">
                        {{ $property->health_score }}/100
                    </span>
                    <span class="inline-block text-xs font-bold px-3 py-1 rounded-full {{ $property->health_score >= 80 ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                        {{ $property->health_score >= 80 ? 'TERAWAT & LAYAK HUNI' : 'PERLU PERAWATAN BERKALA' }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-4 text-center">
                <div class="p-4 rounded-2xl border border-slate-200">
                    <span class="text-2xl font-extrabold text-slate-900 block">{{ $property->assets->count() }}</span>
                    <span class="text-xs text-slate-500">Fasilitas Terdaftar</span>
                </div>
                <div class="p-4 rounded-2xl border border-slate-200">
                    <span class="text-2xl font-extrabold text-brand-700 block">{{ $totalVerifiedServices }}x</span>
                    <span class="text-xs text-slate-500">Riwayat Servis Tercatat</span>
                </div>
                <div class="p-4 rounded-2xl border border-slate-200">
                    <span class="text-lg sm:text-xl font-extrabold text-slate-900 block">Rp {{ number_format($totalMaintenanceCost, 0, ',', '.') }}</span>
                    <span class="text-xs text-slate-500">Total Investasi Perawatan</span>
                </div>
            </div>

            <div>
                <h3 class="font-extrabold text-base text-slate-900 mb-3">1. Audit Kondisi & Spesifikasi Fasilitas Rumah</h3>
                <div class="overflow-x-auto border border-slate-200 rounded-2xl">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-100 text-slate-700 uppercase font-bold">
                            <tr>
                                <th class="px-4 py-3">Fasilitas & Lokasi</th>
                                <th class="px-4 py-3">Model / Kode Serial</th>
                                <th class="px-4 py-3">Servis Terakhir</th>
                                <th class="px-4 py-3">Status Kondisi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach($property->assets as $asset)
                            <tr>
                                <td class="px-4 py-3">
                                    <strong class="text-slate-900 block">{{ $asset->asset_name }}</strong>
                                    <span class="text-slate-500">{{ $asset->room_location }} ({{ $asset->category }})</span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="block font-medium text-slate-800">{{ $asset->brand_model ?? '-' }}</span>
                                    @if($asset->serial_code_input)
                                        <span class="font-mono text-[11px] text-brand-700">SN: {{ $asset->serial_code_input }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-medium text-slate-700">
                                    {{ $asset->last_service_date ? $asset->last_service_date->format('d M Y') : 'Belum ada' }}
                                </td>
                                <td class="px-4 py-3">
                                    <span class="font-bold px-2.5 py-1 rounded-full {{ $asset->condition_status === 'Prima' ? 'bg-emerald-50 text-emerald-700' : ($asset->condition_status === 'Perlu Perhatian' ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-700') }}">
                                        {{ $asset->condition_status }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div>
                <h3 class="font-extrabold text-base text-slate-900 mb-3">2. Kronologi Log Pekerjaan & Status Audit</h3>
                <div class="space-y-3">
                    @foreach($property->assets->pluck('maintenanceLogs')->flatten()->where('approval_status', '!=', 'pending_technician')->sortByDesc('service_date') as $log)
                        <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/50 text-xs flex flex-col sm:flex-row justify-between gap-2">
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2 font-bold text-slate-900">
                                    <span class="font-mono text-brand-700">[{{ $log->ticket_number }}]</span>
                                    <span>{{ $log->asset->asset_name ?? '-' }} — {{ $log->service_type }}</span>
                                    @if($log->entry_source === 'owner_manual')
                                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded bg-slate-200 text-slate-700">Catatan Mandiri (Non-Verifikasi)</span>
                                    @else
                                        <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-100 text-emerald-800">Terverifikasi Teknisi SOP</span>
                                    @endif
                                </div>
                                <p class="text-slate-600">{{ $log->work_description }}</p>
                                @if($log->technician)
                                    <p class="text-slate-500">
                                        Oleh: <strong>{{ $log->technician->name }}</strong> ({{ $log->technician->certification_badge }})
                                    </p>
                                @endif
                            </div>
                            <div class="sm:text-right shrink-0">
                                <span class="font-bold text-slate-800 block">{{ $log->service_date->format('d M Y') }}</span>
                                <span class="text-slate-500">Biaya: Rp {{ number_format($log->cost, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="pt-6 border-t border-slate-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 text-xs text-slate-500">
                <div>
                    <p class="font-bold text-slate-800">Dokumen Sah & Terverifikasi Sistem</p>
                    <p>Dicetak pada: {{ now()->format('d M Y, H:i') }} WIB &bull; Berlaku sebagai lampiran kondisi fisik properti.</p>
                </div>
                <div class="font-mono text-[11px] bg-slate-100 px-3 py-2 rounded-lg text-slate-700">
                    HASH-ID: {{ strtoupper(substr(md5($property->passport_code . $property->health_score), 0, 16)) }}
                </div>
            </div>

        </div>
    </div>
</div>
@endsection