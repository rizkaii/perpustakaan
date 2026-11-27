@extends('layouts.app')

@section('title', 'Tambah Buku')
@section('page-title', 'Tambah Buku')
@section('page-subtitle', 'Formulir penambahan buku baru ke koleksi')

@section('content')
<div class="max-w-3xl">
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">

        {{-- Card Header --}}
        <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
            <a href="{{ route('books.index') }}"
               class="w-8 h-8 flex items-center justify-center rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-50 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <h2 class="text-sm font-semibold text-slate-700">Form Tambah Buku</h2>
        </div>

        <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
            @csrf

            {{-- Row: Judul --}}
            <div>
                <label for="judul" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Judul Buku <span class="text-red-500">*</span>
                </label>
                <input type="text" id="judul" name="judul"
                    value="{{ old('judul') }}" placeholder="Masukkan judul buku..."
                    class="w-full border rounded-lg px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent transition {{ $errors->has('judul') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}">
                @error('judul')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            {{-- Row: Pengarang & Penerbit --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="pengarang" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Pengarang <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="pengarang" name="pengarang"
                        value="{{ old('pengarang') }}" placeholder="Nama pengarang..."
                        class="w-full border rounded-lg px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent transition {{ $errors->has('pengarang') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}">
                    @error('pengarang')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="penerbit" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Penerbit <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="penerbit" name="penerbit"
                        value="{{ old('penerbit') }}" placeholder="Nama penerbit..."
                        class="w-full border rounded-lg px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent transition {{ $errors->has('penerbit') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}">
                    @error('penerbit')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Row: Kategori & Tahun --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="category_id" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Kategori <span class="text-red-500">*</span>
                    </label>
                    <div class="flex gap-2">
                        <select id="category_id" name="category_id"
                            class="flex-1 border rounded-lg px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent transition {{ $errors->has('category_id') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        <button type="button" onclick="toggleNewCategory()"
                            title="Tambah kategori baru"
                            class="flex-shrink-0 w-10 h-10 flex items-center justify-center rounded-lg border border-indigo-300 bg-indigo-50 text-indigo-600 hover:bg-indigo-100 transition-colors">
                            <svg id="btnPlusIcon" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                            <svg id="btnMinusIcon" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4" />
                            </svg>
                        </button>
                    </div>
                    <div id="newCategoryPanel" class="hidden mt-2 p-3 bg-indigo-50 border border-indigo-200 rounded-lg space-y-2">
                        <p class="text-xs font-semibold text-indigo-700">Tambah Kategori Baru</p>
                        <input type="text" id="new_category_name" placeholder="Nama kategori baru..."
                            class="w-full border border-indigo-300 rounded-md px-3 py-2 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-400 bg-white">
                        <input type="text" id="new_category_desc" placeholder="Deskripsi (opsional)..."
                            class="w-full border border-indigo-300 rounded-md px-3 py-2 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-400 bg-white">
                        <button type="button" onclick="submitNewCategory()"
                            class="inline-flex items-center gap-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium px-3 py-1.5 rounded-md transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            Simpan & Pilih
                        </button>
                        <p id="newCategoryMsg" class="text-xs hidden"></p>
                    </div>
                    @error('category_id')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="tahun_terbit" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Tahun Terbit <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="tahun_terbit" name="tahun_terbit"
                        value="{{ old('tahun_terbit') }}"
                        placeholder="{{ date('Y') }}"
                        min="1000" max="{{ date('Y') }}"
                        class="w-full border rounded-lg px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent transition {{ $errors->has('tahun_terbit') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}">
                    @error('tahun_terbit')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Row: ISBN & Stok --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="isbn" class="block text-sm font-medium text-slate-700 mb-1.5">
                        ISBN <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="isbn" name="isbn"
                        value="{{ old('isbn') }}" placeholder="978-xxx-xxx-xxx-x"
                        class="w-full border rounded-lg px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent transition font-mono {{ $errors->has('isbn') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}">
                    @error('isbn')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="stok" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Stok <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="stok" name="stok"
                        value="{{ old('stok', 0) }}" min="0"
                        class="w-full border rounded-lg px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent transition {{ $errors->has('stok') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}">
                    @error('stok')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Cover Section --}}
            <div class="border border-slate-200 rounded-xl overflow-hidden">
                <div class="bg-slate-50 px-4 py-3 border-b border-slate-200">
                    <p class="text-sm font-semibold text-slate-700">Cover Buku</p>
                    <p class="text-xs text-slate-500 mt-0.5">Upload gambar atau masukkan URL dari internet</p>
                </div>
                <div class="p-4 space-y-4">
                    {{-- Tab Switcher --}}
                    <div class="flex gap-2">
                        <button type="button" id="tab-upload"
                            onclick="switchTab('upload')"
                            class="flex-1 py-2 px-3 rounded-lg text-sm font-semibold transition-all bg-indigo-600 text-white">
                            📁 Upload File
                        </button>
                        <button type="button" id="tab-url"
                            onclick="switchTab('url')"
                            class="flex-1 py-2 px-3 rounded-lg text-sm font-semibold transition-all bg-slate-100 text-slate-600 hover:bg-slate-200">
                            🔗 URL Gambar
                        </button>
                    </div>

                    {{-- Upload Panel --}}
                    <div id="panel-upload">
                        <div id="drop-zone"
                             class="relative border-2 border-dashed border-indigo-300 rounded-xl p-6 text-center cursor-pointer hover:border-indigo-500 hover:bg-indigo-50/50 transition-all"
                             onclick="document.getElementById('cover_file').click()"
                             ondragover="handleDragOver(event)"
                             ondragleave="handleDragLeave(event)"
                             ondrop="handleDrop(event)">
                            <input type="file" id="cover_file" name="cover_file"
                                   accept="image/jpeg,image/png,image/jpg,image/webp"
                                   class="sr-only"
                                   onchange="handleFileSelect(event)">

                            <div id="drop-idle">
                                <div class="w-14 h-14 mx-auto mb-3 rounded-2xl bg-indigo-100 flex items-center justify-center">
                                    <svg class="w-7 h-7 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <p class="font-semibold text-slate-700 mb-1">Drag & drop gambar di sini</p>
                                <p class="text-sm text-slate-500 mb-3">atau klik untuk memilih file</p>
                                <span class="inline-flex items-center gap-1 text-xs text-slate-400 bg-slate-100 px-3 py-1.5 rounded-full">
                                    JPG, PNG, WEBP — maks. 2MB
                                </span>
                            </div>

                            <div id="drop-preview" class="hidden">
                                <img id="preview-upload" src="#" alt="Preview"
                                     class="w-32 h-44 object-cover mx-auto rounded-xl shadow-md mb-3">
                                <p id="preview-filename" class="text-sm font-semibold text-slate-700"></p>
                                <button type="button" onclick="clearFile(event)"
                                        class="mt-2 text-xs text-red-500 hover:text-red-700 underline">
                                    Hapus gambar
                                </button>
                            </div>
                        </div>
                        @error('cover_file')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    {{-- URL Panel --}}
                    <div id="panel-url" class="hidden space-y-3">
                        <div class="flex items-start gap-4">
                            <div id="coverPreviewWrap" class="hidden w-20 h-28 rounded-lg border border-slate-200 overflow-hidden flex-shrink-0">
                                <img id="coverPreview" src="#" alt="Preview" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1 space-y-2">
                                <input type="url" id="cover_url" name="cover_url"
                                    value="{{ old('cover_url') }}"
                                    placeholder="https://example.com/cover-image.jpg"
                                    class="w-full border rounded-lg px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent transition {{ $errors->has('cover_url') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}"
                                    oninput="previewImageFromUrl(this.value)">
                                <p class="text-xs text-slate-500">
                                    💡 Tips: Klik kanan gambar di internet → "Salin alamat gambar"
                                </p>
                            </div>
                        </div>
                        @error('cover_url')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex gap-3 pt-2 border-t border-slate-100">
                <button type="submit"
                    class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-5 py-2.5 rounded-lg transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    Simpan Buku
                </button>
                <a href="{{ route('books.index') }}"
                   class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium px-5 py-2.5 rounded-lg transition-colors">
                    Batal
                </a>
            </div>

        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // ── Tab Switcher ───────────────────────────────────────────────
    function switchTab(tab) {
        const isUpload = tab === 'upload';
        document.getElementById('panel-upload').classList.toggle('hidden', !isUpload);
        document.getElementById('panel-url').classList.toggle('hidden', isUpload);
        document.getElementById('tab-upload').className = `flex-1 py-2 px-3 rounded-lg text-sm font-semibold transition-all ${isUpload ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'}`;
        document.getElementById('tab-url').className    = `flex-1 py-2 px-3 rounded-lg text-sm font-semibold transition-all ${!isUpload ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'}`;

        // Clear opposing input
        if (isUpload) {
            document.getElementById('cover_url').value = '';
            document.getElementById('coverPreviewWrap').classList.add('hidden');
        } else {
            clearFile(null, true);
        }
    }

    // ── Drag & Drop ────────────────────────────────────────────────
    function handleDragOver(e) {
        e.preventDefault();
        document.getElementById('drop-zone').classList.add('border-indigo-500', 'bg-indigo-50');
    }
    function handleDragLeave(e) {
        document.getElementById('drop-zone').classList.remove('border-indigo-500', 'bg-indigo-50');
    }
    function handleDrop(e) {
        e.preventDefault();
        document.getElementById('drop-zone').classList.remove('border-indigo-500', 'bg-indigo-50');
        const file = e.dataTransfer.files[0];
        if (file && file.type.startsWith('image/')) {
            showFilePreview(file);
            // Assign to file input
            const dt = new DataTransfer();
            dt.items.add(file);
            document.getElementById('cover_file').files = dt.files;
        }
    }
    function handleFileSelect(e) {
        const file = e.target.files[0];
        if (file) showFilePreview(file);
    }
    function showFilePreview(file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-upload').src = e.target.result;
            document.getElementById('preview-filename').textContent = file.name;
            document.getElementById('drop-idle').classList.add('hidden');
            document.getElementById('drop-preview').classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }
    function clearFile(e, silent = false) {
        if (e) e.stopPropagation();
        document.getElementById('cover_file').value = '';
        document.getElementById('preview-upload').src = '#';
        document.getElementById('preview-filename').textContent = '';
        document.getElementById('drop-idle').classList.remove('hidden');
        document.getElementById('drop-preview').classList.add('hidden');
    }

    // ── URL Preview ────────────────────────────────────────────────
    function previewImageFromUrl(url) {
        const preview = document.getElementById('coverPreview');
        const wrap    = document.getElementById('coverPreviewWrap');
        if (url && url.trim() !== '') {
            const img = new Image();
            img.onload  = () => { preview.src = url; wrap.classList.remove('hidden'); };
            img.onerror = () => { wrap.classList.add('hidden'); };
            img.src = url;
        } else {
            wrap.classList.add('hidden');
        }
    }

    // ── Category Inline Create ─────────────────────────────────────
    function toggleNewCategory() {
        const panel    = document.getElementById('newCategoryPanel');
        const plusIcon = document.getElementById('btnPlusIcon');
        const minusIcon = document.getElementById('btnMinusIcon');
        const isHidden = panel.classList.contains('hidden');
        panel.classList.toggle('hidden', !isHidden);
        plusIcon.classList.toggle('hidden', isHidden);
        minusIcon.classList.toggle('hidden', !isHidden);
        if (isHidden) document.getElementById('new_category_name').focus();
    }

    function submitNewCategory() {
        const name = document.getElementById('new_category_name').value.trim();
        const desc = document.getElementById('new_category_desc').value.trim();
        const msg  = document.getElementById('newCategoryMsg');
        if (!name) {
            msg.textContent = 'Nama kategori tidak boleh kosong.';
            msg.className = 'text-xs text-red-600';
            msg.classList.remove('hidden');
            return;
        }
        const btn = event.currentTarget;
        btn.disabled = true;
        btn.textContent = 'Menyimpan...';
        fetch('{{ route("categories.store") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' },
            body: JSON.stringify({ nama_kategori: name, deskripsi: desc })
        }).then(r => r.json()).then(data => {
            if (data.id) {
                const select = document.getElementById('category_id');
                const option = new Option(data.nama_kategori, data.id, true, true);
                select.appendChild(option);
                select.value = data.id;
                document.getElementById('new_category_name').value = '';
                document.getElementById('new_category_desc').value = '';
                msg.textContent = 'Kategori berhasil ditambahkan.';
                msg.className = 'text-xs text-green-600';
                msg.classList.remove('hidden');
                setTimeout(() => { toggleNewCategory(); msg.classList.add('hidden'); }, 1500);
            } else {
                const errors = data.errors;
                const firstError = errors ? Object.values(errors)[0][0] : 'Terjadi kesalahan.';
                msg.textContent = firstError;
                msg.className = 'text-xs text-red-600';
                msg.classList.remove('hidden');
            }
        }).catch(() => {
            msg.textContent = 'Gagal menghubungi server.';
            msg.className = 'text-xs text-red-600';
            msg.classList.remove('hidden');
        }).finally(() => {
            btn.disabled = false;
            btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg> Simpan & Pilih';
        });
    }

    // Init: show upload tab if old cover_url is set
    @if(old('cover_url'))
        switchTab('url');
        setTimeout(() => previewImageFromUrl('{{ old("cover_url") }}'), 100);
    @endif
</script>
@endpush
