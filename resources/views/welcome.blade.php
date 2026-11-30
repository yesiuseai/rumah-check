@extends('layouts.app')

@section('title', 'RumahCheck — Paspor Digital & Perawatan Rumah Terverifikasi')

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden bg-gradient-to-b from-slate-900 via-slate-900 to-slate-800 text-white pt-14 pb-20 lg:pt-20 lg:pb-28">
    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#14b8a6_1px,transparent_1px)] [background-size:20px_20px]"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-12 gap-12 items-center">
            
            <!-- Kolom Kiri: Value Proposition -->
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-teal-500/10 border border-teal-400/30 text-teal-300 text-xs font-semibold">
                    <span class="w-2 h-2 rounded-full bg-teal-400 animate-pulse"></span>
                    Standar Baru Perawatan & Transparansi Properti di Batam
                </div>

                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                    Rawat Rumah Tanpa Lupa, <span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-300 to-emerald-400">Jaga Nilai Aset Tetap Tinggi.</span>
                </h1>

                <p class="text-slate-300 text-base sm:text-lg leading-relaxed max-w-2xl">
                    Seperti buku servis resmi untuk kendaraan, <strong>RumahCheck</strong> mencatat seluruh riwayat perawatan AC, kelistrikan, hingga pompa air dalam satu <strong>Paspor Rumah Digital</strong>—lengkap dengan pengingat otomatis dan garansi teknisi 30 hari.
                </p>

                <!-- Tombol Aksi Utama -->
                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <form action="{{ route('login.demo') }}" method="POST">
                        @csrf
                        <button type="submit" class="px-6 py-3.5 rounded-xl bg-teal-500 hover:bg-teal-400 text-slate-950 font-bold text-sm shadow-lg shadow-teal-500/20 transition flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            Buka Demo Paspor Rumah
                        </button>
                    </form>
                    <a href="#cara-kerja" class="px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/15 text-white font-semibold text-sm border border-white/15 transition">
                        Pelajari Cara Kerja
                    </a>
                </div>

                <!-- Trust Badges -->
                <div class="grid grid-cols-3 gap-4 pt-6 border-t border-slate-700/80 max-w-lg text-xs">
                    <div>
                        <p class="font-bold text-white text-base">100% Tercatat</p>
                        <p class="text-slate-400">Kuitansi & riwayat anti-hilang</p>
                    </div>
                    <div>
                        <p class="font-bold text-teal-400 text-base">Garansi 30 Hari</p>
                        <p class="text-slate-400">Jaminan kerja teknisi terverifikasi</p>
                    </div>
                    <div>
                        <p class="font-bold text-white text-base">Standar SNI</p>
                        <p class="text-slate-400">Jadwal servis sesuai kode unit</p>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Kartu Verifikasi Publik (Ala Ridecheck) -->
            <div class="lg:col-span-5">
                <div class="bg-white text-slate-800 rounded-2xl p-6 sm:p-8 shadow-2xl border border-slate-100">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-bold uppercase tracking-wider text-brand-700 bg-teal-50 px-3 py-1 rounded-full border border-teal-200">
                            Verifikasi Publik
                        </span>
                        <svg class="w-6 h-6 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>

                    <h2 class="text-xl font-extrabold text-slate-900 mb-1">Cek Sertifikat Paspor Rumah</h2>
                    <p class="text-sm text-slate-500 mb-5">
                        Ingin membeli atau menyewa rumah? Masukkan kode paspor untuk melihat riwayat perawatan dan kesehatan fasilitasnya.
                    </p>

                    <form action="{{ route('passport.verify') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="passport_code" class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Nomor Paspor Properti</label>
                            <input type="text" name="passport_code" id="passport_code" value="{{ old('passport_code', 'RC-BTM-2026-0842') }}"
                                placeholder="Contoh: RC-BTM-2026-0842"
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 font-mono text-sm uppercase font-bold text-slate-900">
                        </div>

                        <button type="submit" class="w-full py-3.5 px-4 rounded-xl bg-slate-900 hover:bg-brand-600 text-white font-bold text-sm transition shadow-sm">
                            Periksa Riwayat & Sertifikat Rumah
                        </button>
                    </form>

                    <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                        <span>Kode contoh tersedia:</span>
                        <span class="font-mono font-bold text-brand-700 bg-slate-100 px-2 py-0.5 rounded">RC-BTM-2026-0842</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Fitur & Cara Kerja (Ramah Orang Awam) -->
<section id="cara-kerja" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center max-w-2xl mx-auto mb-12">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Mengapa Pemilik Rumah Menggunakan RumahCheck?</h2>
        <p class="text-slate-600 text-sm sm:text-base mt-2">Dirancang sederhana agar siapa pun bisa merawat rumah secara teratur tanpa perlu paham istilah teknik.</p>
    </div>

    <div class="grid md:grid-cols-3 gap-8">
        <!-- Fitur 1 -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition">
            <div class="w-12 h-12 rounded-xl bg-teal-50 text-brand-600 flex items-center justify-center mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
            </div>
            <h3 class="font-bold text-lg text-slate-900 mb-2">1. Deteksi Otomatis Kode Unit</h3>
            <p class="text-sm text-slate-600 leading-relaxed">
                Cukup ketik kode model barang seperti <span class="font-mono font-semibold text-slate-800">CS-ZN5WKP</span>, sistem otomatis mengenali merek, daya listrik, dan jadwal servis ideal sesuai standar nasional.
            </p>
        </div>

        <!-- Fitur 2 -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition">
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
            </div>
            <h3 class="font-bold text-lg text-slate-900 mb-2">2. Pengingat & Teknisi Terverifikasi</h3>
            <p class="text-sm text-slate-600 leading-relaxed">
                Tidak ada lagi AC bocor karena lupa dicuci. Sistem memberi tanda peringatan warna yang jelas dan menghubungkan Anda ke teknisi tersertifikasi bergaransi 30 hari.
            </p>
        </div>

        <!-- Fitur 3 -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition">
            <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <h3 class="font-bold text-lg text-slate-900 mb-2">3. Sertifikat Laporan Inspeksi</h3>
            <p class="text-sm text-slate-600 leading-relaxed">
                Cetak bukti resmi riwayat perawatan rumah Anda kapan saja. Meningkatkan kepercayaan calon pembeli atau penyewa properti tanpa ditawar murah.
            </p>
        </div>
    </div>
</section>
@endsection