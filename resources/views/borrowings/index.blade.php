@extends('layouts.user')

@section('title', 'Peminjaman Saya')

@section('content')
<div class="space-y-6">

    {{-- Kartu Metrik Ringkasan Pinjaman --}}
    @php
        $aktif   = $borrowings->whereIn('status', ['approved','borrowed'])->count();
        $pending = $borrowings->where('status','pending')->count();
        $selesai = $borrowings->where('status','returned')->count();
        $denda   = $borrowings->where('denda','>',0)->sum('denda');
    @endphp

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3.5">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 text-center shadow-xs">
            <p class="text-2xl font-extrabold text-indigo-600 leading-tight">{{ $aktif }}</p>
            <p class="text-xs text-slate-500 font-medium mt-1">Aktif Dipinjam</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 text-center shadow-xs">
            <p class="text-2xl font-extrabold {{ $pending > 0 ? 'text-amber-600' : 'text-slate-800' }} leading-tight">{{ $pending }}</p>
            <p class="text-xs text-slate-500 font-medium mt-1">Menunggu Review</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 text-center shadow-xs">
            <p class="text-2xl font-extrabold text-emerald-600 leading-tight">{{ $selesai }}</p>
            <p class="text-xs text-slate-500 font-medium mt-1">Selesai Dikembalikan</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 text-center shadow-xs">
            <p class="text-xl font-extrabold {{ $denda > 0 ? 'text-rose-600' : 'text-slate-400' }} leading-tight">
                {{ $denda > 0 ? 'Rp ' . number_format($denda, 0, ',', '.') : 'Rp 0' }}
            </p>
            <p class="text-xs text-slate-500 font-medium mt-1">Total Denda</p>
        </div>
    </div>

    {{-- Judul Halaman & Tombol Pinjam Baru --}}
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Riwayat Peminjaman Buku</h2>
            <p class="text-xs text-slate-500">Kelola dan pantau seluruh transaksi peminjaman buku Anda</p>
        </div>
        <a href="{{ route('borrowings.catalog') }}"
           class="inline-flex items-center gap-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs sm:text-sm font-bold px-4 py-2 rounded-xl shadow-xs transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>Pinjam Buku Baru</span>
        </a>
    </div>

    {{-- Daftar Kartu Peminjaman --}}
    <div class="space-y-4">
        @forelse($borrowings as $borrowing)
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs hover:border-slate-300 transition-all">
            {{-- Indikator Warna Status --}}
            <div class="h-1 w-full
                @if($borrowing->status === 'pending') bg-amber-400
                @elseif($borrowing->status === 'approved') bg-blue-500
                @elseif($borrowing->status === 'borrowed') bg-indigo-600
                @elseif($borrowing->status === 'returned' && $borrowing->denda > 0) bg-rose-500
                @elseif($borrowing->status === 'returned') bg-emerald-500
                @elseif($borrowing->status === 'rejected') bg-slate-300
                @endif">
            </div>

            <div class="p-4 sm:p-5">
                <div class="flex gap-4">
                    {{-- Cover Buku --}}
                    <div class="w-16 h-24 sm:w-20 sm:h-28 rounded-xl overflow-hidden flex-shrink-0 border border-slate-200 bg-slate-100">
                        <img src="{{ $borrowing->book->cover_image }}"
                             alt="{{ $borrowing->book->judul }}"
                             class="w-full h-full object-cover"
                             onerror="this.onerror=null; this.parentElement.style.background='#f1f5f9'; this.parentElement.innerHTML='<div style=\'height:100%;display:flex;align-items:center;justify-content:center;color:#64748b;font-weight:700;font-size:1.5rem;\'>{{ strtoupper(substr($borrowing->book->judul,0,1)) }}</div>';">
                    </div>

                    {{-- Detail Utama --}}
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-2 mb-2">
                            <div class="min-w-0">
                                <h3 class="font-bold text-slate-900 text-sm sm:text-base leading-snug truncate">
                                    {{ $borrowing->book->judul }}
                                </h3>
                                <p class="text-xs text-slate-400 mt-0.5 truncate">{{ $borrowing->book->pengarang }}</p>
                            </div>

                            {{-- Badge Status --}}
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold whitespace-nowrap flex-shrink-0
                                @if($borrowing->status === 'pending') bg-amber-50 text-amber-700 border border-amber-200
                                @elseif($borrowing->status === 'approved') bg-blue-50 text-blue-700 border border-blue-200
                                @elseif($borrowing->status === 'borrowed') bg-indigo-50 text-indigo-700 border border-indigo-200
                                @elseif($borrowing->status === 'returned') bg-emerald-50 text-emerald-700 border border-emerald-200
                                @elseif($borrowing->status === 'rejected') bg-slate-100 text-slate-600 border border-slate-200
                                @endif">
                                {{ $borrowing->getStatusLabel() }}
                            </span>
                        </div>

                        {{-- Kode & Jumlah Buku --}}
                        <div class="flex items-center gap-3 text-xs text-slate-500 mb-3 flex-wrap">
                            <span class="font-mono bg-slate-100 px-2 py-0.5 rounded text-slate-700 font-semibold">{{ $borrowing->kode_peminjaman }}</span>
                            <span>•</span>
                            <span>Jumlah: <strong class="text-slate-800">{{ $borrowing->jumlah }} buku</strong></span>
                            @if($borrowing->book->category)
                                <span>•</span>
                                <span class="text-indigo-600 font-semibold">{{ $borrowing->book->category->nama_kategori }}</span>
                            @endif
                        </div>

                        {{-- Baris Tanggal --}}
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 bg-slate-50 rounded-xl p-2.5 border border-slate-100 text-xs">
                            <div>
                                <span class="text-slate-400 block text-[10px]">Tgl Pengajuan:</span>
                                <span class="font-semibold text-slate-700">{{ \Carbon\Carbon::parse($borrowing->tanggal_peminjaman)->translatedFormat('d M Y') }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">Jatuh Tempo:</span>
                                <span class="font-semibold {{ $borrowing->isTerlambat() ? 'text-rose-600 font-bold' : 'text-slate-700' }}">
                                    {{ \Carbon\Carbon::parse($borrowing->tanggal_jatuh_tempo)->translatedFormat('d M Y') }}
                                </span>
                            </div>
                            @if($borrowing->tanggal_pengembalian)
                            <div>
                                <span class="text-slate-400 block text-[10px]">Tgl Dikembalikan:</span>
                                <span class="font-semibold text-emerald-700">{{ \Carbon\Carbon::parse($borrowing->tanggal_pengembalian)->translatedFormat('d M Y') }}</span>
                            </div>
                            @endif
                        </div>

                        {{-- Peringatan Keterlambatan --}}
                        @if($borrowing->isTerlambat())
                            @php
                                $dendaBerjalan = method_exists($borrowing, 'estimasiDenda') ? $borrowing->estimasiDenda() : 0;
                            @endphp
                            <div class="mt-2.5 bg-rose-50 border border-rose-200 rounded-xl p-2.5 flex items-center justify-between text-xs text-rose-800">
                                <span class="flex items-center gap-1.5 font-semibold">
                                    <svg class="w-4 h-4 text-rose-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Terlambat {{ now()->diffInDays(\Carbon\Carbon::parse($borrowing->tanggal_jatuh_tempo)) }} hari
                                </span>
                                @if($dendaBerjalan > 0)
                                    <span class="font-bold text-rose-700">Estimasi denda: Rp {{ number_format($dendaBerjalan, 0, ',', '.') }}</span>
                                @endif
                            </div>
                        @endif

                        {{-- Denda Pengembalian --}}
                        @if($borrowing->status === 'returned' && $borrowing->denda > 0)
                            <div class="mt-2.5 bg-amber-50 border border-amber-200 rounded-xl p-2.5 flex items-center justify-between text-xs text-amber-800">
                                <span>Denda keterlambatan dibayarkan:</span>
                                <span class="font-bold text-rose-600">Rp {{ number_format($borrowing->denda, 0, ',', '.') }}</span>
                            </div>
                        @endif

                        {{-- Catatan Petugas --}}
                        @if($borrowing->catatan)
                            <div class="mt-2.5 text-xs text-slate-500 italic bg-slate-50 p-2 rounded-lg border border-slate-100">
                                Catatan admin: {{ $borrowing->catatan }}
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-2xl p-12 text-center border border-slate-200 shadow-xs">
            <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center mx-auto mb-3 text-slate-400">
                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
            <h3 class="text-sm font-bold text-slate-700">Belum Ada Riwayat Peminjaman</h3>
            <p class="text-xs text-slate-400 mt-1 mb-4">Anda belum meminjam buku apapun dari koleksi perpustakaan.</p>
            <a href="{{ route('borrowings.catalog') }}"
               class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-4 py-2 rounded-xl transition-colors">
                Mulai Pinjam Buku
            </a>
        </div>
        @endforelse
    </div>

</div>
@endsection
