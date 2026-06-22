@extends('layouts.admin')

@section('content')
    <div
        class="mb-8 rounded-2xl bg-gradient-to-r from-slate-900 to-slate-800 p-6 md:p-8 text-white shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center gap-4 animate-fade-in">
        <div>
            <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Selamat Datang Kembali, Admin!</h1>
            <p class="text-slate-400 text-sm mt-1">Pantau analitik, perbarui konten landing page, dan kelola portofolio
                bisnis dengan cepat.</p>
        </div>
        <div
            class="flex items-center gap-2 bg-white/10 backdrop-blur px-4 py-2 rounded-xl text-xs font-semibold tracking-wide uppercase text-slate-200 border border-white/5">
            <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
            System Operational
        </div>
    </div>

    <div class="grid gap-5 grid-cols-2 md:grid-cols-3 xl:grid-cols-5">
        @foreach ($stats as $stat)
            <div
                class="group rounded-2xl border border-slate-200/80 bg-white p-5 shadow-[0_4px_12px_-5px_rgba(148,163,184,0.05)] transition-all duration-200 hover:shadow-md hover:border-slate-300">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">{{ $stat['label'] }}</span>
                    <div class="h-2 w-2 rounded-full bg-slate-200 group-hover:bg-blue-500 transition-colors duration-200">
                    </div>
                </div>
                <div
                    class="mt-3 text-2xl md:text-3xl font-black text-slate-900 tracking-tight tracking-normal group-hover:text-blue-600 transition-colors duration-200">
                    {{ $stat['value'] }}
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-8 grid gap-6 xl:grid-cols-3 items-start">

        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm xl:col-span-2">
            <div class="flex items-center gap-2 mb-1">
                <div class="p-1.5 bg-blue-50 rounded-lg text-blue-600">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <h2 class="text-lg font-bold tracking-tight text-slate-900">Aksi Cepat Menu</h2>
            </div>
            <p class="text-xs text-slate-400 font-medium mb-5">Klik pintasan di bawah untuk melompat langsung ke halaman
                manajemen data terkait.</p>

            <div class="grid gap-3 sm:grid-cols-2">
                @foreach (config('cms.resources') as $key => $resource)
                    <a href="{{ route('admin.resources.index', $key) }}"
                        class="group flex items-center justify-between rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-700 hover:border-blue-500 hover:bg-blue-50/30 hover:text-blue-600 transition-all duration-150 shadow-sm">
                        <span class="truncate">{{ $resource['label'] }}</span>
                        <svg class="w-4 h-4 text-slate-300 group-hover:text-blue-500 transition-all transform group-hover:translate-x-0.5"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">
            <div class="flex items-center gap-2 mb-4">
                <div class="p-1.5 bg-slate-100 rounded-lg text-slate-600">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                    </svg>
                </div>
                <h2 class="text-lg font-bold tracking-tight text-slate-900">Informasi Pusat CMS</h2>
            </div>
            <div class="text-sm leading-relaxed text-slate-500 font-normal space-y-3">
                <p>
                    Seluruh aset digital dan konten landing page ditarik dinamis dari basis data terpusat perusahaan.
                </p>
                <p class="pt-2 border-t border-slate-100 text-xs text-slate-400">
                    Anda diizinkan memodifikasi teks deskripsi, aset gambar logo, katalog produk, data layanan, hingga
                    pengelolaan ulasan klien secara langsung tanpa mengubah baris kode program utama.
                </p>
            </div>
        </div>

    </div>
@endsection
