@extends('layouts.user')

@section('title', 'Katalog Buku')

@section('content')
<div class="space-y-6">

    {{-- Alert Status Keanggotaan --}}
    @if(!auth()->user()->isMember())
    <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 flex items-start gap-3">
        <div class="w-8 h-8 rounded-lg bg-amber-100 flex items-center justify-center flex-shrink-0 text-amber-700">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
        </div>
        <div>
            <h3 class="font-bold text-amber-900 text-sm">Akun Belum Terdaftar Sebagai Anggota</h3>
            <p class="text-xs text-amber-700 mt-0.5 leading-relaxed">
                Untuk dapat mengajukan peminjaman buku, akun Anda harus didaftarkan sebagai anggota perpustakaan oleh petugas. Silakan hubungi admin perpustakaan.
            </p>
        </div>
    </div>
    @elseif(!auth()->user()->member->isActive())
    <div class="bg-rose-50 border border-rose-200 rounded-2xl p-4 flex items-start gap-3">
        <div class="w-8 h-8 rounded-lg bg-rose-100 flex items-center justify-center flex-shrink-0 text-rose-700">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
            </svg>
        </div>
        <div>
            <h3 class="font-bold text-rose-900 text-sm">Status Keanggotaan Nonaktif</h3>
            <p class="text-xs text-rose-700 mt-0.5">Keanggotaan Anda saat ini sedang dinonaktifkan. Hubungi admin perpustakaan untuk mengaktifkan kembali.</p>
        </div>
    </div>
    @endif

    {{-- Header Banner Katalog Bersih --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="max-w-xl">
                <span class="inline-block bg-indigo-50 text-indigo-700 border border-indigo-200 text-xs font-bold px-3 py-1 rounded-full mb-2">
                    Koleksi Perpustakaan
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mb-1.5">Katalog Buku</h1>
                <p class="text-slate-600 text-sm leading-relaxed mb-4">
                    Temukan dan pinjam buku favorit Anda. Tersedia {{ $books->count() }} judul buku siap dipelajari.
                </p>
                <div class="flex flex-wrap gap-2 text-xs">
                    <span class="bg-slate-50 text-slate-700 px-3 py-1 rounded-lg border border-slate-200 font-medium">
                        Durasi Pinjam: maks. {{ $fineSetting['max_hari_pinjam'] }} hari
                    </span>
                    <span class="bg-slate-50 text-slate-700 px-3 py-1 rounded-lg border border-slate-200 font-medium">
                        Denda: Rp {{ number_format($fineSetting['denda_per_hari'], 0, ',', '.') }}/hari
                    </span>
                    <span class="bg-slate-50 text-slate-700 px-3 py-1 rounded-lg border border-slate-200 font-medium">
                        Batas Kuota: maks. {{ $fineSetting['max_buku_dipinjam'] }} buku
                    </span>
                </div>
            </div>

            <a href="{{ route('borrowings.index') }}"
               class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs sm:text-sm px-4 py-2.5 rounded-xl transition-all shadow-xs whitespace-nowrap self-start md:self-center">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                <span>Lihat Pinjaman Saya</span>
            </a>
        </div>
    </div>

    {{-- Toolbar Pencarian & Filter --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
        <div class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input type="text" id="search-input" placeholder="Cari judul buku atau pengarang..."
                    class="w-full pl-10 pr-4 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-slate-50 text-slate-800">
            </div>
            <select id="filter-category" class="border border-slate-200 rounded-xl px-3.5 py-2 text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 text-slate-700">
                <option value="">Semua Kategori</option>
                @foreach($books->pluck('category')->filter()->unique('id')->sortBy('nama_kategori') as $cat)
                    <option value="{{ $cat->nama_kategori }}" {{ request('category') == $cat->nama_kategori ? 'selected' : '' }}>
                        {{ $cat->nama_kategori }}
                    </option>
                @endforeach
            </select>
            <select id="filter-status" class="border border-slate-200 rounded-xl px-3.5 py-2 text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 text-slate-700">
                <option value="">Semua Status</option>
                <option value="available">Tersedia</option>
                <option value="empty">Stok Habis</option>
            </select>
        </div>
        <div class="mt-2 text-right">
            <span id="results-count" class="text-xs text-slate-400">Menampilkan {{ $books->count() }} buku</span>
        </div>
    </div>

    {{-- Grid Daftar Buku --}}
    <div id="books-grid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4">
        @forelse($books as $book)
        <div class="book-card-item"
             data-judul="{{ strtolower($book->judul) }}"
             data-pengarang="{{ strtolower($book->pengarang) }}"
             data-kategori="{{ $book->category->nama_kategori ?? '' }}"
             data-status="{{ $book->stokTersedia > 0 ? 'available' : 'empty' }}">

            {{-- Cover Buku --}}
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

            {{-- Detail Informasi Buku --}}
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
                                <span>Pinjam</span>
                            </a>
                        @else
                            <button disabled class="w-full py-2 rounded-xl bg-slate-100 text-slate-400 text-xs font-semibold cursor-not-allowed">
                                Stok Habis
                            </button>
                        @endif
                    @else
                        <button disabled title="Hanya untuk anggota aktif" class="w-full py-2 rounded-xl bg-slate-100 text-slate-400 text-xs font-semibold cursor-not-allowed">
                            Khusus Anggota
                        </button>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white rounded-2xl p-12 text-center border border-slate-200">
            <p class="text-sm font-semibold text-slate-600">Belum ada buku dalam katalog perpustakaan.</p>
        </div>
        @endforelse
    </div>

    {{-- Pesan Hasil Kosong --}}
    <div id="no-results" class="hidden bg-white rounded-2xl p-12 text-center border border-slate-200">
        <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center mx-auto mb-3 text-slate-400">
            <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>
        <h3 class="text-sm font-bold text-slate-700">Buku Tidak Ditemukan</h3>
        <p class="text-xs text-slate-400 mt-1">Coba ubah kata kunci pencarian atau reset filter kategori.</p>
        <button onclick="resetFilters()" class="mt-4 px-4 py-2 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold rounded-xl transition-colors cursor-pointer">
            Reset Pencarian
        </button>
    </div>

</div>

@push('scripts')
<script>
    const searchInput = document.getElementById('search-input');
    const filterCat   = document.getElementById('filter-category');
    const filterStat  = document.getElementById('filter-status');
    const grid        = document.getElementById('books-grid');
    const noResults   = document.getElementById('no-results');
    const resultsCount = document.getElementById('results-count');

    function filterBooks() {
        const query    = searchInput.value.toLowerCase().trim();
        const category = filterCat.value;
        const status   = filterStat.value;
        const cards    = grid.querySelectorAll('.book-card-item');
        let visible    = 0;

        cards.forEach(card => {
            const judul     = card.getAttribute('data-judul') || '';
            const pengarang = card.getAttribute('data-pengarang') || '';
            const kat       = card.getAttribute('data-kategori') || '';
            const stat      = card.getAttribute('data-status') || '';

            const matchQuery = !query || judul.includes(query) || pengarang.includes(query);
            const matchCat   = !category || kat === category;
            const matchStat  = !status || stat === status;

            if (matchQuery && matchCat && matchStat) {
                card.style.display = '';
                visible++;
            } else {
                card.style.display = 'none';
            }
        });

        if (visible === 0) {
            grid.classList.add('hidden');
            noResults.classList.remove('hidden');
        } else {
            grid.classList.remove('hidden');
            noResults.classList.add('hidden');
        }

        if (resultsCount) {
            resultsCount.textContent = `Menampilkan ${visible} dari ${cards.length} buku`;
        }
    }

    function resetFilters() {
        searchInput.value = '';
        filterCat.value = '';
        filterStat.value = '';
        filterBooks();
    }

    searchInput.addEventListener('input', filterBooks);
    filterCat.addEventListener('change', filterBooks);
    filterStat.addEventListener('change', filterBooks);

    if (filterCat.value) {
        filterBooks();
    }
</script>
@endpush
@endsection
