@extends('layouts.app')

@section('title', 'Daftar Customer — CargoTrace')

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden grid grid-cols-1 md:grid-cols-12">
    <!-- Left Panel -->
    <div class="md:col-span-5 bg-gradient-to-br from-slate-950 via-slate-900 to-sky-950 text-white p-8 flex flex-col justify-between">
        <div>
            <span class="inline-block px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider rounded bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">
                Customer Onboarding
            </span>
            <h2 class="text-2xl font-extrabold mt-4 leading-snug">
                Mulai Kirim Kargo Laut Lebih Mudah
            </h2>
            <p class="text-xs text-slate-300 mt-2 leading-relaxed">
                Buat akun customer untuk mengajukan pengiriman barang general cargo secara online, menerima notifikasi real-time, dan memantau posisi kapal kapan saja.
            </p>
        </div>

        <ul class="mt-8 space-y-2.5 text-xs text-slate-300">
            <li class="flex items-center gap-2"><span class="text-emerald-400">&#10003;</span> Pengajuan pengiriman online 24/7</li>
            <li class="flex items-center gap-2"><span class="text-emerald-400">&#10003;</span> Pelacakan GPS kapal langsung di peta</li>
            <li class="flex items-center gap-2"><span class="text-emerald-400">&#10003;</span> Notifikasi status &amp; estimasi tiba (ETA)</li>
        </ul>
    </div>

    <!-- Right Form -->
    <div class="md:col-span-7 p-8 sm:p-10">
        <h1 class="text-2xl font-bold text-slate-900">Registrasi Akun Customer</h1>
        <p class="text-sm text-slate-500 mt-1 mb-6">Lengkapi data akun dan profil pengirim Anda.</p>

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap / PIC</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Perusahaan / Pengirim</label>
                    <input type="text" name="customer_name" value="{{ old('customer_name') }}" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">No. Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Lengkap</label>
                <textarea name="address" rows="2" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm">{{ old('address') }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Password</label>
                    <input type="password" name="password" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
                </div>
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-sky-600 to-blue-600 hover:from-sky-500 hover:to-blue-500 text-white font-bold py-3 rounded-xl text-sm shadow-md shadow-sky-500/20 transition">
                Buat Akun Customer
            </button>
        </form>

        <p class="mt-6 text-center text-xs text-slate-500">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-sky-600 font-bold hover:underline">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection
