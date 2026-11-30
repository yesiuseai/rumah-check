@extends('layouts.app')

@section('title', 'Masuk — RumahCheck')

@section('content')
<div class="max-w-md mx-auto px-4 py-14">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-extrabold text-slate-900">Masuk ke RumahCheck</h1>
            <p class="text-sm text-slate-500 mt-1">Pilih peran akses Anda untuk pengujian sistem</p>
        </div>

        <!-- 2 Tombol Login Demo Multi-Role -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-6">
            <form action="{{ route('login.demo') }}" method="POST">
                @csrf
                <button type="submit" class="w-full py-3 px-3 rounded-xl bg-teal-50 hover:bg-teal-100 text-brand-900 border border-teal-200 font-bold text-xs transition flex flex-col items-center justify-center gap-1 text-center">
                    <span class="text-brand-600 uppercase tracking-wider text-[10px]">Role 1</span>
                    <span>Demo Pemilik Rumah</span>
                </button>
            </form>

            <form action="{{ route('login.demo.technician') }}" method="POST">
                @csrf
                <button type="submit" class="w-full py-3 px-3 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-950 border border-indigo-200 font-bold text-xs transition flex flex-col items-center justify-center gap-1 text-center">
                    <span class="text-indigo-600 uppercase tracking-wider text-[10px]">Role 2</span>
                    <span>Demo Teknisi SOP</span>
                </button>
            </form>
        </div>

        <div class="relative flex py-2 items-center mb-6">
            <div class="flex-grow border-t border-slate-200"></div>
            <span class="flex-shrink mx-4 text-xs text-slate-400 uppercase font-semibold">atau masuk manual</span>
            <div class="flex-grow border-t border-slate-200"></div>
        </div>

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Alamat Email</label>
                <input type="email" name="email" value="{{ old('email', 'demo@rumahcheck.id') }}" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 text-sm">
                <p class="text-[11px] text-slate-400 mt-1">Pemilik: <code class="text-slate-600">demo@rumahcheck.id</code> | Teknisi: <code class="text-slate-600">teknisi@rumahcheck.id</code></p>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Kata Sandi</label>
                <input type="password" name="password" value="password123" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 text-sm">
            </div>

            <button type="submit" class="w-full py-3 px-4 rounded-xl bg-slate-900 hover:bg-brand-600 text-white font-bold text-sm transition">
                Masuk Sekarang
            </button>
        </form>
    </div>
</div>
@endsection