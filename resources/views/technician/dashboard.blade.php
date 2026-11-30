@extends('layouts.app')

@section('title', 'Ruang Kerja Teknisi — ' . $technician->name)

@section('content')
<div x-data="technicianWorkspace()" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

    <!-- Header Profil Teknisi Terverifikasi -->
    <div class="bg-gradient-to-r from-indigo-950 via-slate-900 to-slate-800 rounded-3xl p-6 sm:p-8 text-white shadow-xl flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-500/20 border border-indigo-400/30 text-indigo-300 text-xs font-bold">
                <span>MITRA TEKNISI TERVERIFIKASI SOP</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold">{{ $technician->name }}</h1>
            <p class="text-sm text-slate-300">
                Spesialisasi: <strong class="text-white">{{ $technician->specialty }}</strong> &bull; {{ $technician->certification_badge }} &bull; Area: {{ $technician->area }}
            </p>
        </div>

        <div class="grid grid-cols-3 gap-3 sm:gap-4 shrink-0">
            <div class="bg-white/10 border border-white/15 rounded-2xl p-4 text-center">
                <span class="text-2xl font-extrabold text-amber-300 block">{{ $pendingJobs->count() }}</span>
                <span class="text-[11px] text-slate-300">Antrean Tugas</span>
            </div>
            <div class="bg-white/10 border border-white/15 rounded-2xl p-4 text-center">
                <span class="text-2xl font-extrabold text-emerald-300 block">{{ $technician->completed_jobs }}</span>
                <span class="text-[11px] text-slate-300">Selesai Verifikasi</span>
            </div>
            <div class="bg-white/10 border border-white/15 rounded-2xl p-4 text-center">
                <span class="text-lg sm:text-xl font-extrabold text-teal-300 block">Rp {{ number_format($totalEarnings, 0, ',', '.') }}</span>
                <span class="text-[11px] text-slate-300">Total Nilai Jasa</span>
            </div>
        </div>
    </div>

    <!-- 1. ANTREAN PANGGILAN SERVIS DARI PEMILIK RUMAH -->
    <div class="space-y-4">
        <div>
            <h2 class="text-lg sm:text-xl font-extrabold text-slate-900">Tiket Panggilan Servis Masuk (Menunggu Pengerjaan)</h2>
            <p class="text-xs sm:text-sm text-slate-500">Tarif jasa baku dikunci sesuai standar paket. Inputkan suku cadang riil yang diganti untuk menerbitkan Garansi 30 Hari.</p>
        </div>

        @if($pendingJobs->isEmpty())
            <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-10 text-center space-y-2">
                <p class="font-bold text-slate-700">Belum ada panggilan servis baru saat ini.</p>
                <p class="text-xs text-slate-500">Untuk menguji alur ini, masuk sebagai <strong>Demo Pemilik Rumah</strong>, lalu klik <strong>"+ Catat Servis / Booking"</strong> pada salah satu aset dan pilih teknisi <strong>{{ $technician->name }}</strong>.</p>
            </div>
        @else
            <div class="grid md:grid-cols-2 gap-6">
                @foreach($pendingJobs as $job)
                @php
                    $lockedFee = (float) ($job->cost_breakdown['service_fee'] ?? $job->cost);
                @endphp
                <div class="bg-white rounded-2xl border-2 border-amber-300/80 shadow-sm p-6 space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono text-xs font-extrabold px-2.5 py-1 rounded-lg bg-amber-100 text-amber-900">
                            {{ $job->ticket_number }}
                        </span>
                        <span class="text-xs font-bold text-slate-500">Jadwal: {{ $job->service_date->format('d M Y') }}</span>
                    </div>

                    <div>
                        <h3 class="font-extrabold text-base text-slate-900">{{ $job->service_type }}</h3>
                        <p class="text-xs text-brand-700 font-semibold mt-0.5">
                            Unit: {{ $job->asset->asset_name }} ({{ $job->asset->brand_model ?? 'Umum' }}) — {{ $job->asset->room_location }}
                        </p>
                    </div>

                    <div class="bg-slate-50 rounded-xl p-3.5 text-xs space-y-1 border border-slate-200/80">
                        <p><span class="text-slate-500">Properti:</span> <strong>{{ $job->asset->property->name }}</strong> ({{ $job->asset->property->passport_code }})</p>
                        <p><span class="text-slate-500">Alamat:</span> {{ $job->asset->property->address }}</p>
                        <p><span class="text-slate-500">Pemilik:</span> {{ $job->asset->property->user->name }}</p>
                        <p><span class="text-slate-500">Catatan Keluhan:</span> <em>{{ $job->work_description }}</em></p>
                        <p class="pt-1 text-indigo-700 font-bold">Tarif Jasa Baku Terkunci: Rp {{ number_format($lockedFee, 0, ',', '.') }}</p>
                    </div>

                    <button @click="openCompleteModal({{ $job->id }}, '{{ $job->ticket_number }}', '{{ addslashes($job->asset->asset_name) }}', {{ $lockedFee }}, '{{ addslashes($job->work_description) }}')"
                        class="w-full py-3 px-4 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs sm:text-sm shadow-sm transition">
                        Selesaikan Pengerjaan & Terbitkan Garansi 30 Hari
                    </button>
                </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- 2. RIWAYAT PEKERJAAN YANG TELAH DIVERIFIKASI -->
    <div class="space-y-4">
        <h2 class="text-lg font-extrabold text-slate-900">Riwayat Sertifikasi Pekerjaan Anda</h2>
        <div class="bg-white rounded-2xl border border-slate-200 divide-y divide-slate-100 overflow-hidden shadow-sm">
            @forelse($completedJobs as $cJob)
                <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono text-xs font-bold bg-slate-100 text-slate-700 px-2 py-0.5 rounded">{{ $cJob->ticket_number }}</span>
                            <span class="text-xs font-bold text-slate-900">{{ $cJob->asset->asset_name ?? '-' }}</span>
                            <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Terverifikasi SOP
                            </span>
                        </div>
                        <p class="text-xs text-slate-600">{{ $cJob->work_description }}</p>
                        <p class="text-[11px] text-slate-400">
                            Paspor: <strong>{{ $cJob->asset->property->passport_code ?? '-' }}</strong> &bull; Selesai: {{ $cJob->service_date->format('d M Y') }}
                        </p>
                    </div>
                    <div class="text-left sm:text-right shrink-0">
                        <span class="text-sm font-extrabold text-slate-900">Rp {{ number_format($cJob->cost, 0, ',', '.') }}</span>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-slate-500">Belum ada riwayat pekerjaan selesai.</div>
            @endforelse
        </div>
    </div>

    <!-- MODAL PENYELESAIAN KERJA TEKNISI (TARIF JASA BAKU TERKUNCI) -->
    <div x-show="openModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="openModal = false" class="bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl border border-slate-100 space-y-5 my-8">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <h3 class="text-lg font-extrabold text-slate-900">Laporan Hasil Kerja Teknisi (<span x-text="ticketNumber"></span>)</h3>
                    <p class="text-xs text-indigo-700 font-semibold" x-text="'Unit: ' + assetName"></p>
                </div>
                <button @click="openModal = false" class="text-slate-400 hover:text-slate-700 text-2xl font-bold leading-none">&times;</button>
            </div>

            <form :action="`/technician/jobs/${jobId}/complete`" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Selesai Pengerjaan *</label>
                    <input type="date" name="actual_service_date" value="{{ date('Y-m-d') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Laporan Teknis Tindakan yang Dilakukan *</label>
                    <textarea name="work_description" x-model="workDescription" rows="3" required
                        placeholder="Jelaskan hasil pemeriksaan, pengukuran tekanan/arus, dan tindakan perbaikan..."
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm"></textarea>
                </div>

                <!-- BLOK RINCIAN BIAYA (JASA TERKUNCI SISTEM, SUKU CADANG DINAMIS) -->
                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-slate-800">Rincian Tagihan Resmi</span>
                        <button type="button" @click="addPartRow()"
                            class="px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs transition">
                            + Tambah Suku Cadang
                        </button>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Biaya Jasa Baku (Terkunci Sistem)</label>
                            <input type="text" :value="formatRupiah(lockedServiceFee)" readonly
                                class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-slate-200/70 text-sm font-extrabold text-slate-700 cursor-not-allowed">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Diskon Mitra (Rp)</label>
                            <input type="number" name="discount" x-model.number="discount" min="0" step="1000"
                                class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-emerald-700">
                        </div>
                    </div>

                    <div x-show="parts.length > 0" class="space-y-2 pt-2 border-t border-slate-200">
                        <template x-for="(part, index) in parts" :key="index">
                            <div class="grid grid-cols-12 gap-2 items-center">
                                <div class="col-span-5">
                                    <input type="text" :name="`parts[${index}][name]`" x-model="part.name" placeholder="Nama Suku Cadang"
                                        class="w-full px-2.5 py-2 rounded-lg border border-slate-300 bg-white text-xs">
                                </div>
                                <div class="col-span-2">
                                    <input type="number" :name="`parts[${index}][qty]`" x-model.number="part.qty" min="1"
                                        class="w-full px-2 py-2 rounded-lg border border-slate-300 bg-white text-xs text-center font-bold">
                                </div>
                                <div class="col-span-4">
                                    <input type="number" :name="`parts[${index}][price]`" x-model.number="part.price" min="0" step="1000" placeholder="Harga Satuan"
                                        class="w-full px-2.5 py-2 rounded-lg border border-slate-300 bg-white text-xs font-semibold">
                                </div>
                                <div class="col-span-1 text-center">
                                    <button type="button" @click="removePartRow(index)" class="text-rose-500 font-bold text-base">&times;</button>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="bg-slate-900 text-white rounded-xl p-3.5 space-y-1 text-xs">
                        <div class="flex justify-between text-slate-300">
                            <span>Tarif Jasa Standar:</span>
                            <span x-text="formatRupiah(lockedServiceFee)"></span>
                        </div>
                        <div class="flex justify-between text-slate-300">
                            <span>Subtotal Suku Cadang:</span>
                            <span x-text="formatRupiah(partsSubtotal())"></span>
                        </div>
                        <div class="flex justify-between items-center pt-2 border-t border-slate-700 text-sm font-extrabold">
                            <span class="text-teal-300">TOTAL TAGIHAN SAH:</span>
                            <span class="text-lg text-white" x-text="formatRupiah(grandTotal())"></span>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" @click="openModal = false" class="px-4 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shadow-sm transition">
                        Sahkan Laporan & Aktifkan Garansi 30 Hari
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
function technicianWorkspace() {
    return {
        openModal: false,
        jobId: null,
        ticketNumber: '',
        assetName: '',
        lockedServiceFee: 0,
        workDescription: '',
        discount: 0,
        parts: [],

        openCompleteModal(id, ticket, asset, fee, defaultDesc) {
            this.jobId = id;
            this.ticketNumber = ticket;
            this.assetName = asset;
            this.lockedServiceFee = Number(fee) || 0;
            this.workDescription = defaultDesc;
            this.discount = 0;
            this.parts = [];
            this.openModal = true;
        },

        addPartRow() {
            this.parts.push({ name: '', qty: 1, price: 0 });
        },

        removePartRow(index) {
            this.parts.splice(index, 1);
        },

        partsSubtotal() {
            return this.parts.reduce((sum, item) => {
                if ((item.name || '').trim() === '') return sum;
                return sum + (Math.max(1, Number(item.qty) || 1) * Math.max(0, Number(item.price) || 0));
            }, 0);
        },

        grandTotal() {
            return Math.max(0, (this.lockedServiceFee + this.partsSubtotal()) - (Number(this.discount) || 0));
        },

        formatRupiah(amount) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(amount));
        }
    }
}
</script>
@endsection