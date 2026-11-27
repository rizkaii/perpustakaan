@extends('layouts.app')

@section('title', 'Aturan Denda')
@section('page-title', 'Aturan Denda & Peminjaman')
@section('page-subtitle', 'Konfigurasi aturan denda, batas pinjam, dan toleransi keterlambatan')

@section('content')
<div class="max-w-3xl space-y-6">

    {{-- Info Card --}}
    <div class="bg-gradient-to-r from-amber-400 to-orange-500 rounded-2xl p-6 text-white">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center flex-shrink-0">
                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <h2 class="text-xl font-bold">Pengaturan Denda Aktif</h2>
                <p class="text-amber-100 text-sm mt-1">
                    Denda: <strong>Rp {{ number_format($settings['denda_per_hari']->value ?? 1000, 0, ',', '.') }}</strong>/hari •
                    Maks pinjam: <strong>{{ $settings['max_hari_pinjam']->value ?? 7 }} hari</strong> •
                    Grace period: <strong>{{ $settings['grace_period']->value ?? 0 }} hari</strong>
                </p>
            </div>
        </div>
    </div>

    {{-- Form --}}
    <div class="bg-white rounded-2xl overflow-hidden" style="border:1px solid #eef0f6; box-shadow:0 1px 4px rgba(0,0,0,0.04);">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-amber-50 flex items-center justify-center">
                <svg class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <div>
                <h3 class="font-bold text-slate-800">Konfigurasi Aturan</h3>
                <p class="text-xs text-slate-500">Perubahan berlaku untuk peminjaman baru</p>
            </div>
        </div>

        <form action="{{ route('admin.fine_settings.update') }}" method="POST" class="p-6 space-y-6">
            @csrf

            {{-- Denda per Hari --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Denda per Hari
                        <span class="font-normal text-slate-400">(Rp)</span>
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm font-semibold text-slate-500">Rp</span>
                        <input type="number" name="denda_per_hari" min="0" step="500"
                            value="{{ old('denda_per_hari', $settings['denda_per_hari']->value ?? 1000) }}"
                            class="w-full pl-10 pr-4 py-2.5 border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 {{ $errors->has('denda_per_hari') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}">
                    </div>
                    <p class="text-xs text-slate-400 mt-1">Jumlah denda dalam Rupiah per hari keterlambatan</p>
                    @error('denda_per_hari')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Denda Maksimal
                        <span class="font-normal text-slate-400">(0 = tidak ada batas)</span>
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm font-semibold text-slate-500">Rp</span>
                        <input type="number" name="denda_maksimal" min="0" step="1000"
                            value="{{ old('denda_maksimal', $settings['denda_maksimal']->value ?? 0) }}"
                            class="w-full pl-10 pr-4 py-2.5 border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 {{ $errors->has('denda_maksimal') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}">
                    </div>
                    <p class="text-xs text-slate-400 mt-1">Batas maksimal total denda (opsional)</p>
                    @error('denda_maksimal')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Maksimal Hari Pinjam
                    </label>
                    <div class="relative">
                        <input type="number" name="max_hari_pinjam" min="1" max="365"
                            value="{{ old('max_hari_pinjam', $settings['max_hari_pinjam']->value ?? 7) }}"
                            class="w-full pr-14 pl-4 py-2.5 border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 {{ $errors->has('max_hari_pinjam') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}">
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-slate-400">hari</span>
                    </div>
                    <p class="text-xs text-slate-400 mt-1">Durasi maksimal peminjaman buku</p>
                    @error('max_hari_pinjam')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Maks Buku Dipinjam
                    </label>
                    <div class="relative">
                        <input type="number" name="max_buku_dipinjam" min="1" max="20"
                            value="{{ old('max_buku_dipinjam', $settings['max_buku_dipinjam']->value ?? 3) }}"
                            class="w-full pr-14 pl-4 py-2.5 border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 {{ $errors->has('max_buku_dipinjam') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}">
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-slate-400">buku</span>
                    </div>
                    <p class="text-xs text-slate-400 mt-1">Jumlah peminjaman aktif sekaligus</p>
                    @error('max_buku_dipinjam')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Grace Period
                    </label>
                    <div class="relative">
                        <input type="number" name="grace_period" min="0" max="30"
                            value="{{ old('grace_period', $settings['grace_period']->value ?? 0) }}"
                            class="w-full pr-14 pl-4 py-2.5 border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 {{ $errors->has('grace_period') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}">
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-slate-400">hari</span>
                    </div>
                    <p class="text-xs text-slate-400 mt-1">Toleransi hari sebelum denda dihitung</p>
                    @error('grace_period')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Preview Simulasi --}}
            <div class="bg-slate-50 rounded-xl p-4 border border-slate-200">
                <p class="text-xs font-bold text-slate-600 mb-3 uppercase tracking-wider">Preview Simulasi</p>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center text-sm" id="preview-container">
                    <div class="bg-white rounded-lg p-3 border border-slate-200">
                        <p class="text-xs text-slate-500 mb-1">1 hari terlambat</p>
                        <p class="font-bold text-red-600" id="sim-1">—</p>
                    </div>
                    <div class="bg-white rounded-lg p-3 border border-slate-200">
                        <p class="text-xs text-slate-500 mb-1">3 hari terlambat</p>
                        <p class="font-bold text-red-600" id="sim-3">—</p>
                    </div>
                    <div class="bg-white rounded-lg p-3 border border-slate-200">
                        <p class="text-xs text-slate-500 mb-1">7 hari terlambat</p>
                        <p class="font-bold text-red-600" id="sim-7">—</p>
                    </div>
                    <div class="bg-white rounded-lg p-3 border border-slate-200">
                        <p class="text-xs text-slate-500 mb-1">30 hari terlambat</p>
                        <p class="font-bold text-red-600" id="sim-30">—</p>
                    </div>
                </div>
            </div>

            <div class="flex gap-3 pt-2 border-t border-slate-100">
                <button type="submit"
                    class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white font-semibold text-sm px-6 py-2.5 rounded-xl transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>

</div>
@endsection

@push('scripts')
<script>
    function formatRupiah(n) {
        return 'Rp ' + n.toLocaleString('id-ID');
    }

    function updateSimulation() {
        const perHari  = parseInt(document.querySelector('[name=denda_per_hari]').value) || 0;
        const maxDenda = parseInt(document.querySelector('[name=denda_maksimal]').value) || 0;
        const grace    = parseInt(document.querySelector('[name=grace_period]').value)   || 0;

        [1, 3, 7, 30].forEach(hari => {
            const efektifHari = Math.max(0, hari - grace);
            let total = efektifHari * perHari;
            if (maxDenda > 0) total = Math.min(total, maxDenda);
            document.getElementById('sim-' + hari).textContent = formatRupiah(total);
        });
    }

    document.querySelectorAll('[name=denda_per_hari],[name=denda_maksimal],[name=grace_period]').forEach(el => {
        el.addEventListener('input', updateSimulation);
    });

    updateSimulation();
</script>
@endpush
