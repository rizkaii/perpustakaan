@extends('layouts.app')

@section('title', 'Manajemen Peminjaman')
@section('page-title', 'Manajemen Peminjaman')
@section('page-subtitle', 'Kelola peminjaman dan pengembalian buku')

@section('content')
<div class="space-y-5">

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-gradient-to-br from-yellow-400 to-yellow-500 rounded-xl p-5 text-white">
            <div class="flex items-center justify-between mb-2">
                <span class="text-yellow-100 text-sm font-medium">Menunggu Persetujuan</span>
                <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <p class="text-3xl font-bold">{{ $pending }}</p>
        </div>

        <div class="bg-gradient-to-br from-blue-400 to-blue-500 rounded-xl p-5 text-white">
            <div class="flex items-center justify-between mb-2">
                <span class="text-blue-100 text-sm font-medium">Disetujui</span>
                <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <p class="text-3xl font-bold">{{ $approved }}</p>
        </div>

        <div class="bg-gradient-to-br from-purple-400 to-purple-500 rounded-xl p-5 text-white">
            <div class="flex items-center justify-between mb-2">
                <span class="text-purple-100 text-sm font-medium">Sedang Dipinjam</span>
                <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253" />
                    </svg>
                </div>
            </div>
            <p class="text-3xl font-bold">{{ $borrowed }}</p>
        </div>

        <div class="bg-gradient-to-br from-green-400 to-green-500 rounded-xl p-5 text-white">
            <div class="flex items-center justify-between mb-2">
                <span class="text-green-100 text-sm font-medium">Total Peminjaman</span>
                <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
            </div>
            <p class="text-3xl font-bold">{{ $borrowings->count() }}</p>
        </div>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl overflow-hidden" style="border:1px solid #eef0f6; box-shadow:0 1px 4px rgba(0,0,0,0.04);">
        <div class="p-5 overflow-x-auto">
            <table id="borrowingsTable" class="w-full text-sm">
                <thead>
                    <tr style="border-bottom:2px solid #f1f3f9;">
                        <th class="text-left pb-3 px-3 font-semibold text-xs uppercase tracking-wider" style="color:#94a3b8;">Kode</th>
                        <th class="text-left pb-3 px-3 font-semibold text-xs uppercase tracking-wider" style="color:#94a3b8;">Peminjam</th>
                        <th class="text-left pb-3 px-3 font-semibold text-xs uppercase tracking-wider" style="color:#94a3b8;">Buku</th>
                        <th class="text-center pb-3 px-3 font-semibold text-xs uppercase tracking-wider" style="color:#94a3b8;">Jumlah</th>
                        <th class="text-left pb-3 px-3 font-semibold text-xs uppercase tracking-wider" style="color:#94a3b8;">Tanggal</th>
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
                            <p class="text-xs text-slate-500">{{ $borrowing->user->email }}</p>
                        </td>
                        <td class="py-3.5 px-3">
                            <p class="font-semibold text-slate-800 text-sm">{{ $borrowing->book->judul }}</p>
                            <p class="text-xs text-slate-500">{{ $borrowing->book->pengarang }}</p>
                        </td>
                        <td class="py-3.5 px-3 text-center font-bold" style="color:#4f46e5;">{{ $borrowing->jumlah }}</td>
                        <td class="py-3.5 px-3">
                            <p class="text-sm text-slate-700">{{ $borrowing->tanggal_peminjaman->format('d M Y') }}</p>
                            <p class="text-xs {{ $borrowing->isTerlambat() ? 'text-red-600 font-semibold' : 'text-slate-500' }}">
                                JT: {{ $borrowing->tanggal_jatuh_tempo->format('d M Y') }}
                            </p>
                        </td>
                        <td class="py-3.5 px-3 text-center">
                            <span class="inline-flex items-center text-xs font-semibold px-2.5 py-1 rounded-full {{ $borrowing->getStatusBadgeClass() }}">
                                {{ $borrowing->getStatusLabel() }}
                            </span>
                            @if($borrowing->isBorrowed() && $borrowing->isTerlambat())
                                <p class="text-xs text-red-600 font-semibold mt-1">Terlambat!</p>
                            @endif
                        </td>
                        <td class="py-3.5 px-3">
                            <div class="flex items-center justify-center gap-1.5 flex-wrap">
                                @if($borrowing->isPending())
                                    <form action="{{ route('admin.borrowings.approve', $borrowing) }}" method="POST" class="inline-block">
                                        @csrf
                                        <button type="submit"
                                            class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1.5 rounded-lg transition-colors bg-green-100 text-green-700 hover:bg-green-200"
                                            onclick="return confirm('Setujui peminjaman ini?')">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                            </svg>
                                            Setujui
                                        </button>
                                    </form>
                                    <button type="button"
                                        onclick="showRejectModal('{{ route('admin.borrowings.reject', $borrowing) }}')"
                                        class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1.5 rounded-lg transition-colors bg-red-100 text-red-700 hover:bg-red-200">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                        Tolak
                                    </button>
                                @elseif($borrowing->isApproved())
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
                                
                                @if(in_array($borrowing->status, ['approved', 'borrowed']))
                                    <a href="{{ route('admin.borrowings.return.form', $borrowing) }}"
                                       class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1.5 rounded-lg transition-colors bg-blue-100 text-blue-700 hover:bg-blue-200">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                                        </svg>
                                        Kembalikan
                                    </a>
                                @endif

                                @if(in_array($borrowing->status, ['pending', 'rejected']))
                                    <form action="{{ route('admin.borrowings.destroy', $borrowing) }}" method="POST" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1.5 rounded-lg transition-colors bg-red-100 text-red-700 hover:bg-red-200"
                                            onclick="return confirm('Hapus data peminjaman ini?')">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- Modal Tolak --}}
<div id="rejectModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl max-w-md w-full mx-4 p-6">
        <h3 class="text-lg font-bold text-slate-800 mb-4">Tolak Peminjaman</h3>
        <form id="rejectForm" method="POST" action="">
            @csrf
            <div class="mb-4">
                <label for="catatan_admin" class="block text-sm font-medium text-slate-700 mb-2">
                    Alasan Penolakan <span class="text-slate-400">(opsional)</span>
                </label>
                <textarea id="catatan_admin" name="catatan_admin" rows="3"
                    class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400"
                    placeholder="Masukkan alasan penolakan..."></textarea>
            </div>
            <div class="flex gap-3">
                <button type="submit"
                    class="flex-1 bg-red-600 hover:bg-red-700 text-white font-semibold px-4 py-2 rounded-lg transition-colors">
                    Tolak Peminjaman
                </button>
                <button type="button" onclick="closeRejectModal()"
                    class="flex-1 bg-slate-200 hover:bg-slate-300 text-slate-700 font-semibold px-4 py-2 rounded-lg transition-colors">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $('#borrowingsTable').DataTable({
        language: {
            emptyTable: "Belum ada data peminjaman",
            zeroRecords: "Peminjaman tidak ditemukan",
            info: "Menampilkan _START_ - _END_ dari _TOTAL_ peminjaman",
            infoEmpty: "Menampilkan 0 peminjaman",
            infoFiltered: "(difilter dari _MAX_ total)",
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            paginate: { first: "Pertama", last: "Terakhir", next: "›", previous: "‹" }
        },
        order: [[0, 'desc']],
        columnDefs: [{ orderable: false, targets: [6] }],
    });

    function showRejectModal(action) {
        document.getElementById('rejectForm').action = action;
        document.getElementById('rejectModal').classList.remove('hidden');
    }

    function closeRejectModal() {
        document.getElementById('rejectModal').classList.add('hidden');
        document.getElementById('catatan_admin').value = '';
    }

    // Close modal on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeRejectModal();
        }
    });
</script>
@endpush
