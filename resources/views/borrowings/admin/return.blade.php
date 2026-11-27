@extends('layouts.app')

@section('title', 'Pengembalian Buku')
@section('page-title', 'Form Pengembalian Buku')
@section('page-subtitle', 'Proses pengembalian dan hitung denda otomatis')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        {{-- Info Peminjaman --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <h3 class="text-sm font-bold text-slate-800">Detail Peminjaman</h3>

            {{-- Kode & Peminjam --}}
            <div class="bg-slate-50 rounded-xl p-3.5 space-y-2 border border-slate-100">
                <div class="flex justify-between items-center text-xs">
                    <span class="text-slate-400">Kode Peminjaman</span>
                    <span class="font-mono font-bold text-indigo-600">{{ $borrowing->kode_peminjaman }}</span>
                </div>
                <div class="flex justify-between items-center text-xs">
                    <span class="text-slate-400">Nama Peminjam</span>
                    <span class="font-semibold text-slate-800">{{ $borrowing->user->name }}</span>
                </div>
                <div class="flex justify-between items-center text-xs">
                    <span class="text-slate-400">Email</span>
                    <span class="text-slate-600">{{ $borrowing->user->email }}</span>
                </div>
                @if($borrowing->user->member)
                <div class="flex justify-between items-center text-xs">
                    <span class="text-slate-400">Nomor Anggota</span>
                    <span class="font-semibold text-slate-700">{{ $borrowing->user->member->no_anggota }}</span>
                </div>
                @endif
            </div>

            {{-- Buku --}}
            <div class="flex gap-3 items-center p-3 rounded-xl bg-slate-50 border border-slate-100">
                <div class="w-14 h-20 rounded-lg overflow-hidden flex-shrink-0 border border-slate-200 bg-white">
                    <img src="{{ $borrowing->book->cover_image }}"
                         alt="{{ $borrowing->book->judul }}"
                         class="w-full h-full object-cover"
                         onerror="this.onerror=null; this.parentElement.style.background='linear-gradient(135deg,#7c3aed,#4f46e5)'; this.parentElement.innerHTML='<div style=\'height:100%;display:flex;align-items:center;justify-content:center;color:white;font-weight:900;\'>B</div>';">
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-bold text-slate-800 text-sm truncate">{{ $borrowing->book->judul }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $borrowing->book->pengarang }}</p>
                    <p class="text-xs font-semibold text-indigo-600 mt-1">Jumlah: {{ $borrowing->jumlah }} buku</p>
                </div>
            </div>

            {{-- Tanggal --}}
            <div class="grid grid-cols-2 gap-3 text-xs">
                <div class="bg-slate-50 rounded-xl p-3 border border-slate-100">
                    <p class="text-slate-400 mb-1">Tanggal Pinjam</p>
                    <p class="font-bold text-slate-700 text-sm">{{ $borrowing->tanggal_peminjaman->format('d M Y') }}</p>
                </div>
                <div class="bg-slate-50 rounded-xl p-3 border border-slate-100">
                    <p class="text-slate-400 mb-1">Jatuh Tempo</p>
                    <p class="font-bold {{ $hariTerlambat > 0 ? 'text-red-600' : 'text-slate-700' }} text-sm">
                        {{ $borrowing->tanggal_jatuh_tempo->format('d M Y') }}
                    </p>
                </div>
            </div>

            {{-- Alert Keterlambatan --}}
            @if($hariTerlambat > 0)
            <div class="bg-red-50 border border-red-200 rounded-xl p-4 flex items-start gap-3">
                <svg class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <div class="flex-1">
                    <p class="font-bold text-red-800 text-sm">Terlambat {{ $hariTerlambat }} Hari</p>
                    <p class="text-xs text-red-700 mt-1 leading-relaxed">
                        Total Denda: <strong class="text-red-800 text-sm">Rp {{ number_format($dendaPrediksi, 0, ',', '.') }}</strong>
                        <br><span class="text-red-600/80">(Rp {{ number_format($dendaPerHari, 0, ',', '.') }} × {{ $hariTerlambat }} hari keterlambatan)</span>
                        @if($gracePeriod > 0)
                            <br><span class="text-amber-700">Toleransi (grace period): {{ $gracePeriod }} hari sudah diperhitungkan.</span>
                        @endif
                    </p>
                </div>
            </div>
            @else
            <div class="bg-green-50 border border-green-200 rounded-xl p-4 flex items-center gap-3">
                <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <p class="font-bold text-green-800 text-sm">Tepat Waktu</p>
                    <p class="text-xs text-green-700">Tidak ada denda keterlambatan.</p>
                </div>
            </div>
            @endif
        </div>

        {{-- Form Pengembalian --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <h3 class="text-sm font-bold text-slate-800">Form Pengembalian</h3>

            <form action="{{ route('admin.borrowings.return.process', $borrowing) }}" method="POST" class="space-y-4">
                @csrf

                {{-- Tanggal Pengembalian --}}
                <div>
                    <label for="tanggal_pengembalian" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Tanggal Pengembalian <span class="text-red-500">*</span>
                    </label>
                    <input type="date" id="tanggal_pengembalian" name="tanggal_pengembalian"
                        value="{{ old('tanggal_pengembalian', now()->toDateString()) }}"
                        max="{{ now()->toDateString() }}"
                        class="w-full border rounded-xl px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-400 {{ $errors->has('tanggal_pengembalian') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}">
                    @error('tanggal_pengembalian')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Catatan Admin --}}
                <div>
                    <label for="catatan_admin" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Catatan Petugas <span class="text-slate-400 font-normal">(opsional)</span>
                    </label>
                    <textarea id="catatan_admin" name="catatan_admin" rows="4"
                        class="w-full border rounded-xl px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-400 {{ $errors->has('catatan_admin') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}"
                        placeholder="Contoh: Buku dikembalikan dalam kondisi baik dan lengkap">{{ old('catatan_admin') }}</textarea>
                    @error('catatan_admin')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Denda Summary Box --}}
                @if($dendaPrediksi > 0)
                <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
                    <p class="text-xs font-semibold text-amber-800 uppercase tracking-wider mb-1">Denda yang Harus Dibayar</p>
                    <p class="text-2xl font-black text-amber-900">Rp {{ number_format($dendaPrediksi, 0, ',', '.') }}</p>
                    <p class="text-xs text-amber-700 mt-1">Pastikan anggota telah membayar denda sebelum memproses.</p>
                </div>
                @endif

                {{-- Actions --}}
                <div class="flex gap-3 pt-2">
                    <button type="submit"
                        class="flex-1 inline-flex items-center justify-center gap-2 bg-green-600 hover:bg-green-700 text-white text-sm font-bold px-5 py-2.5 rounded-xl transition-colors shadow">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        Konfirmasi Pengembalian
                    </button>
                    <a href="{{ route('admin.borrowings.index') }}"
                       class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold px-5 py-2.5 rounded-xl transition-colors">
                        Batal
                    </a>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection
