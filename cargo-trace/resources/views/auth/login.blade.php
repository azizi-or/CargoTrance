@extends('layouts.app')

@section('title', 'Login Portal — CargoTrace')

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden grid grid-cols-1 md:grid-cols-12">
    <!-- Left Branding Panel -->
    <div class="md:col-span-5 bg-gradient-to-br from-slate-950 via-slate-900 to-sky-950 text-white p-8 flex flex-col justify-between">
        <div>
            <span class="inline-block px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider rounded bg-sky-500/20 text-sky-300 border border-sky-400/30">
                Enterprise Maritime Portal
            </span>
            <h2 class="text-2xl font-extrabold mt-4 leading-snug">
                Selamat Datang di CargoTrace
            </h2>
            <p class="text-xs text-slate-300 mt-2 leading-relaxed">
                Kelola permintaan pengiriman laut, penjadwalan armada kapal, pemantauan GPS real-time, dan penanganan kendala operasional dalam satu sistem terpadu.
            </p>
        </div>

        <div class="mt-8 pt-6 border-t border-slate-800 space-y-3">
            <ul class="space-y-2.5 text-xs text-slate-300">
                <li class="flex items-center gap-2.5">
                    <span class="w-5 h-5 rounded-full bg-sky-500/20 text-sky-400 flex items-center justify-center shrink-0">&#10003;</span>
                    <span>Akses berbasis peran terproteksi</span>
                </li>
                <li class="flex items-center gap-2.5">
                    <span class="w-5 h-5 rounded-full bg-sky-500/20 text-sky-400 flex items-center justify-center shrink-0">&#10003;</span>
                    <span>Pemantauan posisi kapal langsung di peta</span>
                </li>
                <li class="flex items-center gap-2.5">
                    <span class="w-5 h-5 rounded-full bg-sky-500/20 text-sky-400 flex items-center justify-center shrink-0">&#10003;</span>
                    <span>Evaluasi ETA &amp; log aktivitas teraudit</span>
                </li>
            </ul>
        </div>
    </div>

    <!-- Right Form Panel -->
    <div class="md:col-span-7 p-8 sm:p-10">
        <h1 class="text-2xl font-bold text-slate-900">Masuk ke Akun Anda</h1>
        <p class="text-sm text-slate-500 mt-1 mb-6">Masukkan kredensial Anda untuk mengakses dashboard.</p>

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Alamat Email</label>
                <input type="email" id="login_email" name="email" value="{{ old('email') }}" required autofocus
                       placeholder="nama@perusahaan.com"
                       class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-sky-500">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Password</label>
                <input type="password" id="login_password" name="password" required
                       placeholder="••••••••"
                       class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-sky-500">
            </div>

            <div class="flex items-center justify-between text-xs text-slate-600">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-sky-600 focus:ring-sky-500">
                    <span>Ingat sesi login saya</span>
                </label>
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-sky-600 to-blue-600 hover:from-sky-500 hover:to-blue-500 text-white font-bold py-3 rounded-xl text-sm shadow-md shadow-sky-500/20 transition">
                Masuk Sekarang
            </button>
        </form>

        <p class="mt-6 text-center text-xs text-slate-500">
            Belum memiliki akun pengirim?
            <a href="{{ route('register') }}" class="text-sky-600 font-bold hover:underline">Daftar sebagai Customer</a>
        </p>
    </div>
</div>
@endsection
