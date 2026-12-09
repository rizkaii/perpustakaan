@extends('layouts.app')

@section('title', 'Tambah Anggota')
@section('page-title', 'Tambah Anggota')
@section('page-subtitle', 'Daftarkan akun user yang tersedia menjadi anggota perpustakaan')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">

        {{-- Card Header --}}
        <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
            <a href="{{ route('members.index') }}"
               class="w-8 h-8 flex items-center justify-center rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-50 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h2 class="text-sm font-semibold text-slate-700">Form Tambah Anggota</h2>
                <p class="text-xs text-slate-400">Pilih akun user yang belum terdaftar sebagai anggota</p>
            </div>
        </div>

        @if($users->isEmpty())
        <div class="p-6 space-y-4">
            <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 flex items-start gap-3">
                <svg class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <div>
                    <h3 class="text-sm font-bold text-amber-900">Tidak Ada Akun User Tersedia</h3>
                    <p class="text-xs text-amber-700 mt-1 leading-relaxed">
                        Semua akun user dengan role pengguna saat ini sudah terdaftar sebagai anggota, atau belum ada pengguna baru yang mendaftar melalui halaman registrasi.
                    </p>
                </div>
            </div>
            <a href="{{ route('members.index') }}"
               class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium px-5 py-2.5 rounded-lg transition-colors">
                Kembali ke Daftar Anggota
            </a>
        </div>
        @else
        <form action="{{ route('members.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
            @csrf

            {{-- Pilih Akun User --}}
            <div class="bg-indigo-50/70 border border-indigo-200 rounded-xl p-4 space-y-3">
                <div>
                    <label for="user_id" class="block text-sm font-semibold text-indigo-950 mb-1.5">
                        Pilih Akun User <span class="text-red-500">*</span>
                    </label>
                    <select id="user_id" name="user_id" required
                            onchange="syncUserFields(this)"
                            class="w-full border rounded-lg px-3.5 py-2.5 text-sm text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent transition {{ $errors->has('user_id') ? 'border-red-400 bg-red-50' : 'border-indigo-300' }}">
                        <option value="">-- Pilih Akun User Belum Terdaftar --</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}"
                                    data-name="{{ $user->name }}"
                                    data-email="{{ $user->email }}"
                                    {{ old('user_id', $selectedUserId) == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div id="selectedUserInfo" class="hidden text-xs text-indigo-800 bg-white/80 rounded-lg px-3 py-2 border border-indigo-100">
                    Akun terpilih akan otomatis disinkronkan dengan data anggota ini, dan nomor anggota (<span class="font-mono font-semibold">M-{{ date('Y') }}-XXXX</span>) dibuat otomatis.
                </div>
            </div>

            {{-- Foto upload --}}
            <div class="flex items-center gap-5">
                <div class="relative">
                    <div id="fotoPreviewWrap" class="w-20 h-20 rounded-full border-2 border-slate-200 overflow-hidden bg-slate-100 flex items-center justify-center">
                        <svg id="fotoPlaceholder" xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <img id="fotoPreview" src="#" alt="Preview" class="w-full h-full object-cover hidden absolute inset-0 rounded-full">
                    </div>
                </div>
                <div>
                    <label for="foto" class="inline-flex items-center gap-2 cursor-pointer bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01" />
                        </svg>
                        Upload Foto
                        <input id="foto" name="foto" type="file" accept="image/*" class="hidden"
                               onchange="previewFoto(this)">
                    </label>
                    <p class="text-xs text-slate-400 mt-1.5">JPG, PNG, WebP — maks. 2MB (opsional)</p>
                    @error('foto')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Nama & Status --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="nama" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="nama" name="nama"
                        value="{{ old('nama') }}" placeholder="Terisi otomatis dari akun user..."
                        class="w-full border rounded-lg px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent transition {{ $errors->has('nama') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}">
                    @error('nama')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="status" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Status Keanggotaan <span class="text-red-500">*</span>
                    </label>
                    <select id="status" name="status"
                        class="w-full border rounded-lg px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent transition {{ $errors->has('status') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}">
                        <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Aktif (Dapat Meminjam)</option>
                        <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @error('status')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Email & No Telp --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input type="email" id="email" name="email"
                        value="{{ old('email') }}" placeholder="Terisi otomatis dari akun user..."
                        class="w-full border rounded-lg px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent transition {{ $errors->has('email') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}">
                    @error('email')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="no_telp" class="block text-sm font-medium text-slate-700 mb-1.5">
                        No. Telepon <span class="text-slate-400 font-normal">(opsional)</span>
                    </label>
                    <input type="text" id="no_telp" name="no_telp"
                        value="{{ old('no_telp') }}" placeholder="08xxxxxxxxxx"
                        class="w-full border rounded-lg px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent transition {{ $errors->has('no_telp') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}">
                    @error('no_telp')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Alamat --}}
            <div>
                <label for="alamat" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Alamat <span class="text-slate-400 font-normal">(opsional)</span>
                </label>
                <textarea id="alamat" name="alamat" rows="3"
                    placeholder="Alamat lengkap anggota..."
                    class="w-full border rounded-lg px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent transition resize-none {{ $errors->has('alamat') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}">{{ old('alamat') }}</textarea>
                @error('alamat')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Actions --}}
            <div class="flex gap-3 pt-2">
                <button type="submit"
                    class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-5 py-2.5 rounded-lg transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    Simpan Anggota
                </button>
                <a href="{{ route('members.index') }}"
                   class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium px-5 py-2.5 rounded-lg transition-colors">
                    Batal
                </a>
            </div>

        </form>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    function syncUserFields(selectEl, preserveExisting = false) {
        const opt = selectEl.options[selectEl.selectedIndex];
        const info = document.getElementById('selectedUserInfo');
        const namaInput = document.getElementById('nama');
        const emailInput = document.getElementById('email');

        if (opt && opt.value) {
            if (!preserveExisting || !namaInput.value.trim()) {
                namaInput.value = opt.getAttribute('data-name') || '';
            }
            if (!preserveExisting || !emailInput.value.trim()) {
                emailInput.value = opt.getAttribute('data-email') || '';
            }
            if (info) info.classList.remove('hidden');
        } else {
            if (info) info.classList.add('hidden');
        }
    }

    function previewFoto(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('fotoPreview');
                const placeholder = document.getElementById('fotoPlaceholder');
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                if (placeholder) placeholder.classList.add('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const userSelect = document.getElementById('user_id');
        if (userSelect && userSelect.value) {
            syncUserFields(userSelect, true);
        }
    });
</script>
@endpush
