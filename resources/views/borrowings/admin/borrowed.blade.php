@extends('layouts.app')

@section('title', 'Buku yang Dipinjam')
@section('page-title', 'Buku yang Dipinjam')
@section('page-subtitle', 'Daftar buku yang sedang dipinjam')

@section('content')
<div class="space-y-5">

    {{-- Header Card --}}
    <div class="bg-white rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4"
         style="border:1px solid #eef0f6; box-shadow:0 1px 4px rgba(0,0,0,0.04);">
        <div class="flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0"
                 style="background:rgba(147,51,234,0.1);">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" style="color:#9333ea;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
            <div>
                <h2 class="text-base font-bold text-slate-800">Buku yang Dipinjam</h2>
                <p class="text-xs text-slate-500 mt-0.5">Total
                    <span class="font-semibold" style="color:#9333ea;">{{ $borrowings->count() }}</span>
                    buku sedang dipinjam
                </p>
            </div>
        </div>
    </div>

    {{-- Table Card --}}
    <div class="bg-white rounded-2xl overflow-hidden" style="border:1px solid #eef0f6; box-shadow:0 1px 4px rgba(0,0,0,0.04);">
        <div class="p-5 overflow-x-auto">
            <table id="borrowedTable" class="w-full text-sm">
                <thead>
                    <tr style="border-bottom:2px solid #f1f3f9;">
                        <th class="text-left pb-3 px-3 font-semibold text-xs uppercase tracking-wider" style="color:#94a3b8;">Kode</th>
                        <th class="text-left pb-3 px-3 font-semibold text-xs uppercase tracking-wider" style="color:#94a3b8;">Peminjam</th>
                        <th class="text-left pb-3 px-3 font-semibold text-xs uppercase tracking-wider" style="color:#94a3b8;">Buku</th>
                        <th class="text-center pb-3 px-3 font-semibold text-xs uppercase tracking-wider" style="color:#94a3b8;">Jumlah</th>
                        <th class="text-left pb-3 px-3 font-semibold text-xs uppercase tracking-wider" style="color:#94a3b8;">Tanggal Pinjam</th>
                        <th class="text-left pb-3 px-3 font-semibold text-xs uppercase tracking-wider" style="color:#94a3b8;">Jatuh Tempo</th>
                        <th class="text-center pb-3 px-3 font-semibold text-xs uppercase tracking-wider" style="color:#94a3b8;">Status</th>
                        <th class="text-center pb-3 px-3 font-semibold text-xs uppercase tracking-wider" style="color:#94a3b8;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($borrowings as $borrowing)
                    <tr class="group transition-colors" style="border-bottom:1px solid #f8f9fc;"
                        onmouseover="this.style.background='#fafbff'" onmouseout="this.style.background=''">
                        <td class="py-3.5 px-3 font-mono text-xs" style="color:#64748b;">{{ $borrowing->kode_peminjaman }}</td>
                        <td class="py-3.5 px-3">
                            <p class="font-semibold text-slate-800 text-sm">{{ $borrowing->user->name }}</p>
                            @if($borrowing->user->member)
                                <p class="text-xs text-slate-500">{{ $borrowing->user->member->no_anggota }}</p>
                            @else
                                <p class="text-xs text-red-500">Belum terdaftar</p>
                            @endif
                        </td>
                        <td class="py-3.5 px-3">
                            <p class="font-semibold text-slate-800 text-sm">{{ $borrowing->book->judul }}</p>
                            <p class="text-xs text-slate-500">{{ $borrowing->book->pengarang }}</p>
                        </td>
                        <td class="py-3.5 px-3 text-center font-bold" style="color:#9333ea;">{{ $borrowing->jumlah }}</td>
                        <td class="py-3.5 px-3 text-sm text-slate-700">{{ $borrowing->tanggal_peminjaman->format('d M Y') }}</td>
                        <td class="py-3.5 px-3">
                            <p class="text-sm {{ $borrowing->isTerlambat() ? 'text-red-600 font-semibold' : 'text-slate-700' }}">
                                {{ $borrowing->tanggal_jatuh_tempo->format('d M Y') }}
                            </p>
                            @if($borrowing->isTerlambat())
                                <p class="text-xs text-red-600 font-semibold mt-0.5">
                                    Terlambat {{ now()->diffInDays($borrowing->tanggal_jatuh_tempo) }} hari
                                </p>
                            @endif
                        </td>
                        <td class="py-3.5 px-3 text-center">
                            <span class="inline-flex items-center text-xs font-semibold px-2.5 py-1 rounded-full {{ $borrowing->getStatusBadgeClass() }}">
                                {{ $borrowing->getStatusLabel() }}
                            </span>
                        </td>
                        <td class="py-3.5 px-3">
                            <div class="flex items-center justify-center gap-1.5">
                                @if($borrowing->isApproved())
                                    <form action="{{ route('admin.borrowings.markAsBorrowed', $borrowing) }}" method="POST" class="inline-block">
                                        @csrf
                                        <button type="submit"
                                            class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1.5 rounded-lg transition-colors bg-purple-100 text-purple-700 hover:bg-purple-200"
                                            onclick="return confirm('Tandai sebagai sudah diambil?')">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            Dipinjam
                                        </button>
                                    </form>
                                @endif
                                
                                <a href="{{ route('admin.borrowings.return.form', $borrowing) }}"
                                   class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1.5 rounded-lg transition-colors bg-green-100 text-green-700 hover:bg-green-200">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                                    </svg>
                                    Kembalikan
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    $('#borrowedTable').DataTable({
        language: {
            emptyTable: "Tidak ada buku yang sedang dipinjam",
            zeroRecords: "Peminjaman tidak ditemukan",
            info: "Menampilkan _START_ - _END_ dari _TOTAL_ peminjaman",
            infoEmpty: "Menampilkan 0 peminjaman",
            infoFiltered: "(difilter dari _MAX_ total)",
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            paginate: { first: "Pertama", last: "Terakhir", next: "›", previous: "‹" }
        },
        order: [[4, 'desc']], // Sort by tanggal pinjam descending
        columnDefs: [{ orderable: false, targets: [7] }],
    });
</script>
@endpush
