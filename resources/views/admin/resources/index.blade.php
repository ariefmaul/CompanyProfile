@php
    use Illuminate\Support\Str;
@endphp

@extends('layouts.admin')

@section('content')
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between animate-fade-in">
        <div>
            <h2 class="text-2xl font-extrabold tracking-tight text-slate-900">{{ $config['label'] }}</h2>
            <p class="text-sm text-slate-500 mt-1">Kelola data, aset media, dan urutan rekaman dengan mudah dari panel ini.
            </p>
        </div>
        <a href="{{ route('admin.resources.create', $resource) }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm shadow-blue-600/10 hover:bg-blue-700 transition-all duration-150 transform active:scale-98">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Rekaman Baru
        </a>
    </div>

    <form method="GET"
        class="mb-6 grid gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-4 items-center">
        <div class="relative sm:col-span-2">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </span>
            <input type="text" name="search" value="{{ $search }}"
                placeholder="Cari berdasarkan nama atau kata kunci..."
                class="w-full rounded-xl border border-slate-200 bg-slate-50/50 pl-10 pr-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 transition-all duration-150 outline-none">
        </div>

        @if (in_array('status', $config['fields'], true))
            <div>
                <select name="status"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3 py-2.5 text-sm text-slate-700 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 transition-all duration-150 outline-none cursor-pointer">
                    <option value="">Semua Status</option>
                    <option value="1" @selected(request('status') === '1')>Published</option>
                    <option value="0" @selected(request('status') === '0')>Draft</option>
                </select>
            </div>
        @else
            <div></div>
        @endif

        <button
            class="w-full inline-flex items-center justify-center gap-1.5 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800 transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
            </svg>
            Terapkan Filter
        </button>
    </form>

    <div
        class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-[0_4px_20px_-4px_rgba(148,163,184,0.06)]">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 inline-block sm:table">
                <thead
                    class="bg-slate-50/70 text-left text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4 w-20 text-center">#ID</th>
                        @foreach ($config['fields'] as $field)
                            @continue(in_array($field, ['sort_order', 'gallery_images', 'features'], true))
                            <th class="px-6 py-4">{{ Str::headline($field) }}</th>
                        @endforeach
                        <th class="px-6 py-4 text-right pr-8 w-44">Aksi Kontrol</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white text-sm">
                    @forelse ($items as $item)
                        <tr class="hover:bg-slate-50/50 transition-colors duration-150 group">
                            <td class="px-6 py-4 text-center">
                                <span
                                    class="inline-flex items-center justify-center font-mono text-xs font-bold bg-slate-100 text-slate-500 px-2 py-0.5 rounded-md min-w-[28px]">
                                    {{ $item->id }}
                                </span>
                            </td>

                            @foreach ($config['fields'] as $field)
                                @continue(in_array($field, ['sort_order', 'gallery_images', 'features'], true))
                                <td class="px-6 py-4 text-slate-700 max-w-sm">

                                    @php
                                        // Ambil nilai asli field
                                        $rawValue = $item->{$field};
                                        $isImageField = Str::contains($field, [
                                            'image',
                                            'logo',
                                            'photo',
                                            'thumbnail',
                                            'favicon',
                                            'og_image',
                                        ]);
                                        $imagePath = null;

                                        // Cek jika field ini berbau gambar dan berbentuk array/object (seperti di Company Information)
                                        if ($isImageField) {
                                            if (is_array($rawValue)) {
                                                // Ambil elemen pertama jika array biasa, atau pakai string-nya langsung jika array asosiatif
                                                $imagePath = reset($rawValue);
                                            } elseif (is_object($rawValue)) {
                                                // Jika object, coba konversi ke array dan ambil elemen pertama
                                                $arrayObj = (array) $rawValue;
                                                $imagePath = reset($arrayObj);
                                            } elseif (is_string($rawValue)) {
                                                $imagePath = $rawValue;
                                            }
                                        }
                                    @endphp

                                    {{-- 1. KONDISI UNTUK GAMBAR / LOGO (BAIK YANG BERUPA STRING MAUPUN DI DALAM ARRAY) --}}
                                    @if (
                                        $isImageField &&
                                            $imagePath &&
                                            is_string($imagePath) &&
                                            (Str::startsWith($imagePath, 'cms') || Str::contains($imagePath, ['.jpg', '.jpeg', '.png', '.webp', '.svg'])))
                                        <div
                                            class="h-12 w-12 overflow-hidden rounded-xl bg-slate-50 border border-slate-200/80 p-0.5 shadow-sm transition-transform group-hover:scale-105 duration-200">
                                            <img src="{{ app(\App\Services\CmsService::class)->url($imagePath) }}"
                                                class="h-full w-full rounded-lg object-cover" alt="{{ $field }}">
                                        </div>

                                        {{-- 2. KONDISI UNTUK FIELD STATUS --}}
                                    @elseif ($field === 'status')
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold {{ $item->{$field} ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/10' : 'bg-slate-100 text-slate-600 ring-1 ring-slate-500/10' }}">
                                            <span
                                                class="h-1.5 w-1.5 rounded-full {{ $item->{$field} ? 'bg-emerald-600' : 'bg-slate-400' }} animate-pulse"></span>
                                            {{ $item->{$field} ? 'Published' : 'Draft' }}
                                        </span>

                                        {{-- 3. KONDISI UNTUK DATA ARRAY / JSON YANG BUKAN GAMBAR --}}
                                    @elseif (is_array($rawValue) || is_object($rawValue))
                                        <code
                                            class="text-[11px] font-mono bg-slate-50 border border-slate-100 text-blue-600 px-2 py-0.5 rounded-lg max-w-xs block truncate"
                                            title="{{ json_encode($rawValue) }}">
                                            {{ json_encode($rawValue) }}
                                        </code>

                                        {{-- 4. TAMPILAN STANDAR UNTUK TEKS BIASA --}}
                                    @else
                                        <div class="font-medium text-slate-800 line-clamp-2 leading-relaxed"
                                            title="{{ (string) data_get($item, $field) }}">
                                            {{ data_get($item, $field) ?: '—' }}
                                        </div>
                                    @endif

                                </td>
                            @endforeach

                            <td class="px-6 py-4 text-right pr-6 whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.resources.edit', [$resource, $item->id]) }}"
                                        class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:border-blue-500 hover:text-blue-600 hover:bg-blue-50/20 transition-all shadow-sm">
                                        <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-blue-500 transition-colors"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        Edit
                                    </a>
                                    <form method="POST"
                                        action="{{ route('admin.resources.destroy', [$resource, $item->id]) }}"
                                        data-confirm-delete class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="inline-flex items-center gap-1.5 rounded-xl border border-rose-100 bg-white px-3 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50 hover:border-rose-300 transition-all shadow-sm">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="99" class="px-6 py-20 text-center text-slate-400 bg-slate-50/30">
                                <div class="flex flex-col items-center justify-center gap-3">
                                    <div
                                        class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 border border-slate-200/60 text-slate-400">
                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                            stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 01-2 2H6a2 2 0 01-2-2m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293H9a1 1 0 01-.707-.293L5.879 13.293A1 1 0 005.172 13H4" />
                                        </svg>
                                    </div>
                                    <span class="text-sm font-semibold text-slate-500">Tidak ada data rekaman
                                        ditemukan.</span>
                                    <p class="text-xs text-slate-400 max-w-xs">Data kosong atau kata kunci pencarian Anda
                                        tidak cocok dengan kolom data mana pun.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6 flex justify-end">
        {{ $items->links() }}
    </div>
@endsection
