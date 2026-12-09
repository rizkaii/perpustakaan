@extends('layouts.app')

@section('title', 'Data Anggota')
@section('page-title', 'Data Anggota')
@section('page-subtitle', 'Kelola anggota perpustakaan yang terhubung dengan akun user')

@section('content')
<div class="space-y-5">

    {{-- Header Card --}}
    <div class="bg-white rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4"
         style="border:1px solid #eef0f6; box-shadow:0 1px 4px rgba(0,0,0,0.04);">
        <div class="flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0"
                 style="background:rgba(124,58,237,0.1);">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" style="color:#7c3aed;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <div>
                <h2 class="text-base font-bold text-slate-800">Daftar Anggota</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    <span class="font-semibold" style="color:#7c3aed;">{{ $members->count() }}</span> anggota terdaftar
                    •
                    <span class="font-semibold text-amber-600">{{ $availableUsers->count() }}</span> akun user belum terdaftar
                </p>
            </div>
        </div>
        <a href="{{ route('members.create') }}"
           class="inline-flex items-center gap-2 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition-all flex-shrink-0"
           style="background:linear-gradient(135deg,#7c3aed,#4f46e5); box-shadow:0 4px 12px rgba(124,58,237,0.3);"
           onmouseover="this.style.opacity='0.9'" onmouseout="this.style.opacity='1'">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Anggota
        </a>
    </div>

    {{-- Akun User Belum Terdaftar Anggota --}}
    <div class="bg-white rounded-2xl overflow-hidden" style="border:1px solid #eef0f6; box-shadow:0 1px 4px rgba(0,0,0,0.04);">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <span class="w-2.5 h-2.5 rounded-full {{ $availableUsers->count() > 0 ? 'bg-amber-400' : 'bg-emerald-400' }}"></span>
                <div>
                    <h3 class="text-sm font-bold text-slate-800">Akun User Belum Terdaftar Anggota</h3>
                    <p class="text-xs text-slate-400">Akun pengguna yang mendaftar dan siap dijadikan anggota perpustakaan</p>
                </div>
            </div>
            <span class="text-xs font-bold px-2.5 py-1 rounded-full {{ $availableUsers->count() > 0 ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700' }}">
                {{ $availableUsers->count() }} akun tersedia
            </span>
        </div>

        @if($availableUsers->count() > 0)
        <div class="p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            @foreach($availableUsers as $availUser)
            <div class="flex items-center justify-between gap-3 p-3.5 rounded-xl border border-slate-200 bg-slate-50/70 hover:border-indigo-300 transition-colors">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-full bg-indigo-100 text-indigo-700 font-bold text-sm flex items-center justify-center flex-shrink-0">
                        {{ strtoupper(substr($availUser->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="font-semibold text-slate-800 text-sm truncate">{{ $availUser->name }}</p>
                        <p class="text-xs text-slate-500 truncate">{{ $availUser->email }}</p>
                    </div>
                </div>
                <a href="{{ route('members.create', ['user_id' => $availUser->id]) }}"
                   class="inline-flex items-center gap-1 text-xs font-semibold px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white transition-colors flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Daftarkan
                </a>
            </div>
            @endforeach
        </div>
        @else
        <div class="px-5 py-4 text-xs text-slate-500 flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Semua akun user yang ada saat ini sudah terdaftar dalam daftar anggota perpustakaan.
        </div>
        @endif
    </div>

    {{-- Table Card: Daftar Anggota Terdaftar --}}
    <div class="bg-white rounded-2xl overflow-hidden" style="border:1px solid #eef0f6; box-shadow:0 1px 4px rgba(0,0,0,0.04);">
        <div class="p-5 overflow-x-auto">
            <table id="membersTable" class="w-full text-sm">
                <thead>
                    <tr style="border-bottom:2px solid #f1f3f9;">
                        <th class="text-left pb-3 px-3 font-semibold text-xs uppercase tracking-wider" style="color:#94a3b8; width:3rem;">#</th>
                        <th class="text-left pb-3 px-3 font-semibold text-xs uppercase tracking-wider" style="color:#94a3b8; width:3.5rem;">Foto</th>
                        <th class="text-left pb-3 px-3 font-semibold text-xs uppercase tracking-wider" style="color:#94a3b8;">Anggota & Akun User</th>
                        <th class="text-left pb-3 px-3 font-semibold text-xs uppercase tracking-wider" style="color:#94a3b8;">No. Anggota</th>
                        <th class="text-center pb-3 px-3 font-semibold text-xs uppercase tracking-wider" style="color:#94a3b8;">Status</th>
                        <th class="text-left pb-3 px-3 font-semibold text-xs uppercase tracking-wider" style="color:#94a3b8;">No. Telepon</th>
                        <th class="text-left pb-3 px-3 font-semibold text-xs uppercase tracking-wider" style="color:#94a3b8;">Alamat</th>
                        <th class="text-center pb-3 px-3 font-semibold text-xs uppercase tracking-wider" style="color:#94a3b8;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($members as $member)
                    <tr class="transition-colors" style="border-bottom:1px solid #f8f9fc;"
                        onmouseover="this.style.background='#fafbff'" onmouseout="this.style.background=''">
                        <td class="py-3.5 px-3 text-xs" style="color:#cbd5e1;">{{ $loop->iteration }}</td>
                        <td class="py-3.5 px-3">
                            @if($member->foto_url)
                                <img src="{{ $member->foto_url }}" alt="Foto"
                                     class="w-9 h-9 rounded-full object-cover" style="border:2px solid #e8eaf0;">
                            @else
                                <div class="w-9 h-9 rounded-full flex items-center justify-center"
                                     style="background:linear-gradient(135deg,#7c3aed,#4f46e5);">
                                    <span class="text-white font-bold text-sm">
                                        {{ strtoupper(substr($member->nama, 0, 1)) }}
                                    </span>
                                </div>
                            @endif
                        </td>
                        <td class="py-3.5 px-3">
                            <p class="font-semibold text-slate-800">{{ $member->nama }}</p>
                            <p class="text-xs text-slate-500 mt-0.5">{{ $member->email }}</p>
                            @if($member->user)
                                <span class="inline-flex items-center gap-1 text-[10px] font-medium text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded mt-1">
                                    Akun User #{{ $member->user->id }}: {{ $member->user->name }}
                                </span>
                            @else
                                <span class="inline-flex items-center text-[10px] font-medium text-rose-600 bg-rose-50 px-2 py-0.5 rounded mt-1">
                                    Belum terhubung akun user
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-3">
                            <span class="inline-flex items-center font-mono text-xs font-semibold px-2 py-1 rounded-lg"
                                  style="background:#f1f5f9; color:#475569;">
                                {{ $member->no_anggota }}
                            </span>
                        </td>
                        <td class="py-3.5 px-3 text-center">
                            @if($member->isActive())
                                <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                    Nonaktif
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-3 text-sm" style="color:#64748b;">{{ $member->no_telp ?? '-' }}</td>
                        <td class="py-3.5 px-3 text-sm max-w-xs" style="color:#94a3b8;">
                            {{ $member->alamat ? \Illuminate\Support\Str::limit($member->alamat, 50) : '-' }}
                        </td>
                        <td class="py-3.5 px-3">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="{{ route('members.edit', $member) }}"
                                   class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1.5 rounded-lg transition-colors"
                                   style="background:#fef3c7; color:#d97706;"
                                   onmouseover="this.style.background='#fde68a'" onmouseout="this.style.background='#fef3c7'">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    Edit
                                </a>
                                <button type="button"
                                    onclick="confirmDelete('{{ route('members.destroy', $member) }}', '{{ addslashes($member->nama) }}')"
                                    class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1.5 rounded-lg transition-colors"
                                    style="background:#fee2e2; color:#dc2626;"
                                    onmouseover="this.style.background='#fecaca'" onmouseout="this.style.background='#fee2e2'">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                    Hapus
                                </button>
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
    $('#membersTable').DataTable({
        language: {
            emptyTable:   "Belum ada data anggota terdaftar",
            zeroRecords:  "Anggota tidak ditemukan",
            info:         "Menampilkan _START_ - _END_ dari _TOTAL_ anggota",
            infoEmpty:    "Menampilkan 0 anggota",
            infoFiltered: "(difilter dari _MAX_ total)",
            search:       "Cari:",
            lengthMenu:   "Tampilkan _MENU_ data",
            paginate: { first:"Pertama", last:"Terakhir", next:"›", previous:"‹" }
        },
        order: [[2, 'asc']],
        columnDefs: [{ orderable: false, targets: [1, 7] }],
    });
</script>
@endpush
