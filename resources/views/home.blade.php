@extends('layouts.user')

@section('title', 'Beranda')

@section('content')
<div class="space-y-8">

    {{-- ========== HEADER SAMBUTAN PENGGUNA ========== --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">

            {{-- Info Sambutan --}}
            <div class="space-y-3 max-w-2xl">
                <div class="flex items-center gap-2 flex-wrap">
                    @if(auth()->user()->isActiveMember())
                        <span class="inline-flex items-center gap-1.5 text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 px-3 py-1 rounded-full">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                            Anggota Aktif: {{ auth()->user()->member->no_anggota }}
                        </span>
                    @elseif(auth()->user()->isMember())
                        <span class="inline-flex items-center gap-1.5 text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200 px-3 py-1 rounded-full">
                            <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>
                            Keanggotaan Nonaktif: {{ auth()->user()->member->no_anggota }}
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200 px-3 py-1 rounded-full">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
                            Belum Terdaftar Anggota
                        </span>
                    @endif
                    <span class="text-xs text-slate-400">•</span>
                    <span class="text-xs text-slate-500 font-medium">{{ now()->translatedFormat('l, d F Y') }}</span>
                </div>

                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight">
                        Selamat Datang, {{ auth()->user()->name }} 👋
                    </h1>
                    <p class="text-slate-600 text-sm mt-1 leading-relaxed">
                        Akses koleksi buku digital, lakukan peminjaman buku, dan pantau masa pengembalian Anda secara mudah melalui SiManPus.
                    </p>
                </div>

                {{-- Tombol Aksi --}}
                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <a href="{{ route('borrowings.catalog') }}"
                       class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs sm:text-sm px-5 py-2.5 rounded-xl transition-all shadow-xs">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        <span>Jelajahi Katalog Buku</span>
                    </a>

                    <a href="{{ route('borrowings.index') }}"
                       class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs sm:text-sm px-5 py-2.5 rounded-xl transition-all">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <span>Peminjaman Saya</span>
                    </a>
                </div>
            </div>

            {{-- Kartu Profil & Tombol Logout di Beranda --}}
            <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 sm:p-5 flex flex-col gap-3 min-w-[220px]">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-indigo-600 text-white font-extrabold text-sm flex items-center justify-center flex-shrink-0">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="font-bold text-slate-800 text-sm truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-500 truncate">{{ auth()->user()->email }}</p>
                    </div>
                </div>

                {{-- Tombol Logout Langsung di Halaman Beranda --}}
                <div class="border-t border-slate-200 pt-3">
                    <form method="POST" action="{{ route('logout') }}" class="w-full m-0">
                        @csrf
                        <button type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 bg-white hover:bg-rose-50 text-rose-600 border border-rose-200 text-xs font-semibold py-2 px-3 rounded-xl transition-colors cursor-pointer">
                            <svg class="w-4 h-4 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span>Keluar dari Akun</span>
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>

    {{-- ========== 4 KARTU STATISTIK ========== --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Total Koleksi Buku --}}
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Buku</span>
                <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
            </div>
            <p class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ number_format($totalBooks) }}</p>
            <p class="text-xs text-slate-400 mt-1">Judul buku dalam perpustakaan</p>
        </div>

        {{-- Kategori Tersedia --}}
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Kategori</span>
                <div class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                </div>
            </div>
            <p class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $categories->count() }}</p>
            <p class="text-xs text-slate-400 mt-1">Klasifikasi topik ilmu</p>
        </div>

        {{-- Buku Sedang Dipinjam --}}
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Sedang Dipinjam</span>
                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <p class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $activeCount }}</p>
            <p class="text-xs text-slate-400 mt-1">Buku aktif yang Anda bawa</p>
        </div>

        {{-- Menunggu Review --}}
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Menunggu Review</span>
                <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <p class="text-2xl sm:text-3xl font-extrabold {{ $pendingCount > 0 ? 'text-amber-600' : 'text-slate-900' }}">{{ $pendingCount }}</p>
            <p class="text-xs text-slate-400 mt-1">Pengajuan menunggu persetujuan</p>
        </div>
    </div>

    {{-- ========== KATEGORI BUKU ========== --}}
    @if($categories->count())
    <section class="space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Kategori Buku</h2>
                <p class="text-xs text-slate-500">Pilih topik yang ingin Anda eksplorasi</p>
            </div>
            <a href="{{ route('borrowings.catalog') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 flex items-center gap-1 transition-colors">
                <span>Lihat Semua Katalog</span>
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
            @foreach($categories->take(6) as $cat)
            <a href="{{ route('borrowings.catalog', ['category' => $cat->nama_kategori]) }}"
               class="bg-white rounded-xl p-3.5 border border-slate-200 hover:border-indigo-300 hover:shadow-xs transition-all flex flex-col justify-between group">
                <div>
                    <div class="w-8 h-8 rounded-lg bg-slate-50 group-hover:bg-indigo-50 text-slate-600 group-hover:text-indigo-600 flex items-center justify-center transition-colors mb-2.5">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <h3 class="font-bold text-slate-800 text-xs sm:text-sm group-hover:text-indigo-600 transition-colors line-clamp-1">
                        {{ $cat->nama_kategori }}
                    </h3>
                </div>
                <p class="text-[11px] text-slate-400 font-medium mt-2">{{ $cat->books_count }} buku</p>
            </a>
            @endforeach
        </div>
    </section>
    @endif

    {{-- ========== BUKU TERBARU ========== --}}
    <section class="space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Buku Terbaru</h2>
                <p class="text-xs text-slate-500">Koleksi terbitan terkini yang siap dipinjam</p>
            </div>
            <a href="{{ route('borrowings.catalog') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 flex items-center gap-1 transition-colors">
                <span>Buka Katalog Lengkap</span>
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        </div>

        @if($books->count())
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
            @foreach($books as $book)
            <div class="book-card-item">
                {{-- Cover Image --}}
                <div class="book-cover-wrap">
                    <img src="{{ $book->cover_image }}"
                         alt="{{ $book->judul }}"
                         class="book-cover-img"
                         loading="lazy"
                         onerror="this.onerror=null; this.parentElement.style.background='#f1f5f9'; this.parentElement.innerHTML='<div style=\'height:100%;display:flex;align-items:center;justify-content:center;color:#64748b;font-weight:800;font-size:1.75rem;\'>{{ strtoupper(substr($book->judul, 0, 1)) }}</div>';">

                    {{-- Badge Stok Tersedia --}}
                    @if($book->stokTersedia > 0)
                        <span class="absolute top-2 right-2 text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-600 text-white shadow-xs">
                            Tersedia: {{ $book->stokTersedia }}
                        </span>
                    @else
                        <span class="absolute top-2 right-2 text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-700 text-white shadow-xs">
                            Habis
                        </span>
                    @endif
                </div>

                {{-- Detail Buku --}}
                <div class="p-3.5 flex flex-col flex-1 justify-between gap-3">
                    <div>
                        @if($book->category)
                        <span class="text-[10px] font-bold text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded inline-block mb-1.5">
                            {{ $book->category->nama_kategori }}
                        </span>
                        @endif
                        <h3 class="font-bold text-slate-800 text-xs sm:text-sm book-title-clamp" title="{{ $book->judul }}">
                            {{ $book->judul }}
                        </h3>
                        <p class="text-[11px] text-slate-400 mt-1 truncate">{{ $book->pengarang }}</p>
                    </div>

                    {{-- Tombol Aksi --}}
                    <div>
                        @if(auth()->user()->isMember() && auth()->user()->member->isActive())
                            @if($book->stokTersedia > 0)
                                <a href="{{ route('borrowings.create', $book) }}"
                                   class="w-full inline-flex items-center justify-center gap-1 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold py-2 rounded-xl transition-colors shadow-xs">
                                    <span>Pinjam Buku</span>
                                </a>
                            @else
                                <button disabled class="w-full py-2 rounded-xl bg-slate-100 text-slate-400 text-xs font-semibold cursor-not-allowed">
                                    Stok Habis
                                </button>
                            @endif
                        @else
                            <a href="{{ route('borrowings.catalog') }}"
                               class="w-full inline-flex items-center justify-center py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors">
                                Lihat Detail
                            </a>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="bg-white rounded-2xl p-12 text-center border border-slate-200">
            <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center mx-auto mb-3 text-slate-400">
                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
            <h3 class="text-sm font-bold text-slate-700">Belum Ada Koleksi Buku</h3>
            <p class="text-xs text-slate-400 mt-1">Buku perpustakaan akan segera ditambahkan oleh administrator.</p>
        </div>
        @endif
    </section>

</div>
@endsection
