@extends('layouts.user')

@section('title', 'Pinjam Buku — ' . $book->judul)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    {{-- Breadcrumb Navigasi Kembali --}}
    <div class="flex items-center gap-2 text-xs text-slate-500">
        <a href="{{ route('borrowings.catalog') }}" class="hover:text-indigo-600 transition-colors flex items-center gap-1 font-medium">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Katalog Buku
        </a>
        <span>/</span>
        <span class="text-slate-800 font-semibold truncate">{{ $book->judul }}</span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-6">

        {{-- Detail Buku (Kolom Kiri) --}}
        <div class="md:col-span-5 bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between shadow-xs">
            <div>
                <div class="aspect-[3/4] max-w-[200px] mx-auto rounded-xl overflow-hidden border border-slate-200 mb-5 bg-slate-100 relative">
                    <img src="{{ $book->cover_image }}"
                         alt="{{ $book->judul }}"
                         class="w-full h-full object-cover"
                         onerror="this.onerror=null; this.parentElement.style.background='#f1f5f9'; this.parentElement.innerHTML='<div style=\'height:100%;display:flex;align-items:center;justify-content:center;color:#64748b;font-weight:700;font-size:2rem;\'>{{ strtoupper(substr($book->judul,0,1)) }}</div>';">

                    <span class="absolute top-2 right-2 text-[10px] font-bold px-2 py-0.5 rounded-full shadow-xs {{ $book->stokTersedia > 0 ? 'bg-emerald-600 text-white' : 'bg-slate-700 text-white' }}">
                        {{ $book->stokTersedia > 0 ? $book->stokTersedia . ' tersedia' : 'Habis' }}
                    </span>
                </div>

                <h3 class="font-bold text-slate-800 text-base leading-tight mb-1 text-center">{{ $book->judul }}</h3>
                <p class="text-xs text-slate-400 text-center mb-5">{{ $book->pengarang }}</p>

                <div class="space-y-2 text-xs text-slate-600 bg-slate-50 rounded-xl p-4 border border-slate-100">
                    <div class="flex justify-between items-center py-1 border-b border-slate-200">
                        <span class="text-slate-400">Kategori</span>
                        <span class="font-semibold text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded">{{ $book->category->nama_kategori ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between items-center py-1 border-b border-slate-200">
                        <span class="text-slate-400">Penerbit</span>
                        <span class="font-semibold text-slate-700">{{ $book->penerbit }}</span>
                    </div>
                    <div class="flex justify-between items-center py-1 border-b border-slate-200">
                        <span class="text-slate-400">Tahun Terbit</span>
                        <span class="font-semibold text-slate-700">{{ $book->tahun_terbit }}</span>
                    </div>
                    <div class="flex justify-between items-center py-1">
                        <span class="text-slate-400">ISBN</span>
                        <span class="font-mono text-slate-700">{{ $book->isbn }}</span>
                    </div>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-slate-100 text-center">
                <span class="text-xs text-slate-400">Total Stok Buku: {{ $book->stok }} eksemplar</span>
            </div>
        </div>

        {{-- Form & Aturan Peminjaman (Kolom Kanan) --}}
        <div class="md:col-span-7 space-y-5">

            {{-- Kartu Info Kebijakan --}}
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                <h4 class="font-bold text-slate-800 text-sm mb-3 flex items-center gap-2">
                    <svg class="w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Aturan & Kebijakan Peminjaman
                </h4>
                <div class="grid grid-cols-2 gap-2.5 text-xs">
                    <div class="bg-slate-50 rounded-xl p-3 border border-slate-100">
                        <span class="text-slate-400 block mb-0.5">Durasi Peminjaman</span>
                        <span class="font-bold text-indigo-700 text-sm">{{ $maxHariPinjam }} Hari</span>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-3 border border-slate-100">
                        <span class="text-slate-400 block mb-0.5">Denda Keterlambatan</span>
                        <span class="font-bold text-rose-600 text-sm">Rp {{ number_format($dendaPerHari, 0, ',', '.') }}/hari</span>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-3 border border-slate-100">
                        <span class="text-slate-400 block mb-0.5">Batas Kuota Pinjam</span>
                        <span class="font-bold text-slate-800 text-sm">Maks. {{ $maxBorrowings }} buku</span>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-3 border border-slate-100">
                        <span class="text-slate-400 block mb-0.5">Pinjaman Aktif Anda</span>
                        <span class="font-bold {{ $activeBorrowings >= $maxBorrowings ? 'text-rose-600' : 'text-slate-800' }} text-sm">
                            {{ $activeBorrowings }} dari {{ $maxBorrowings }} buku
                        </span>
                    </div>
                </div>
            </div>

            {{-- Kartu Form Pengajuan Pinjam --}}
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
                <h3 class="text-sm font-bold text-slate-800 mb-4">Pengajuan Peminjaman</h3>

                @if($activeBorrowings >= $maxBorrowings)
                    <div class="bg-rose-50 border border-rose-200 rounded-xl p-4 flex items-start gap-3">
                        <svg class="w-5 h-5 text-rose-600 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <div>
                            <p class="font-bold text-rose-900 text-sm">Batas Peminjaman Tercapai</p>
                            <p class="text-xs text-rose-700 mt-1">
                                Anda sudah memiliki {{ $activeBorrowings }} buku yang sedang aktif dipinjam. Silakan kembalikan buku terlebih dahulu untuk meminjam buku lainnya.
                            </p>
                        </div>
                    </div>
                @elseif($book->stokTersedia <= 0)
                    <div class="bg-rose-50 border border-rose-200 rounded-xl p-4 flex items-start gap-3">
                        <svg class="w-5 h-5 text-rose-600 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <div>
                            <p class="font-bold text-rose-900 text-sm">Stok Buku Habis</p>
                            <p class="text-xs text-rose-700 mt-1">
                                Seluruh eksemplar buku ini sedang dipinjam oleh anggota lain. Silakan periksa kembali beberapa hari ke depan.
                            </p>
                        </div>
                    </div>
                @else
                    <form action="{{ route('borrowings.store', $book) }}" method="POST" class="space-y-4">
                        @csrf

                        <div>
                            <label for="jumlah" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Jumlah Buku yang Ingin Dipinjam <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="number" id="jumlah" name="jumlah"
                                    value="{{ old('jumlah', 1) }}"
                                    min="1" max="{{ min($book->stokTersedia, $maxBorrowings - $activeBorrowings) }}"
                                    class="w-full border rounded-xl px-4 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('jumlah') ? 'border-rose-400 bg-rose-50' : 'border-slate-300' }}">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-slate-400">
                                    Maks. {{ min($book->stokTersedia, $maxBorrowings - $activeBorrowings) }} buku
                                </span>
                            </div>
                            @error('jumlah')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="bg-slate-50 rounded-xl p-3.5 border border-slate-100 space-y-1.5 text-xs text-slate-600">
                            <div class="flex justify-between">
                                <span>Tanggal Pengajuan:</span>
                                <span class="font-semibold text-slate-800">{{ now()->translatedFormat('d M Y') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Perkiraan Jatuh Tempo:</span>
                                <span class="font-semibold text-indigo-700">{{ now()->addDays($maxHariPinjam)->translatedFormat('d M Y') }}</span>
                            </div>
                        </div>

                        <div class="pt-2">
                            <button type="submit"
                                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 rounded-xl text-sm transition-colors shadow-xs cursor-pointer">
                                Ajukan Peminjaman Sekarang
                            </button>
                        </div>
                    </form>
                @endif
            </div>

        </div>

    </div>

</div>
@endsection
