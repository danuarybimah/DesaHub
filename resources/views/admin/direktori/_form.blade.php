{{-- Isi form direktori. Variabel: $d (model Direktori atau null saat tambah baru) --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Nama</label>
        <input type="text" name="nama" required value="{{ old('nama', $d->nama ?? '') }}" placeholder="Contoh: Keripik Singkong Bu Ani"
            class="w-full bg-slate-50 dark:bg-gray-800 border border-slate-300 dark:border-gray-700 text-slate-800 dark:text-white rounded-lg p-2.5 outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Kategori</label>
        <select name="kategori" required
            class="w-full bg-slate-50 dark:bg-gray-800 border border-slate-300 dark:border-gray-700 text-slate-800 dark:text-white rounded-lg p-2.5 outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
            <option value="">-- Pilih kategori --</option>
            @foreach(\App\Models\Direktori::KATEGORI as $kunci => $label)
                <option value="{{ $kunci }}" {{ old('kategori', $d->kategori ?? '') === $kunci ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </div>
</div>

<div>
    <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Deskripsi (opsional)</label>
    <textarea name="deskripsi" rows="4" placeholder="Jelaskan usaha atau tempat wisata ini..."
        class="w-full bg-slate-50 dark:bg-gray-800 border border-slate-300 dark:border-gray-700 text-slate-800 dark:text-white rounded-lg p-2.5 outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">{{ old('deskripsi', $d->deskripsi ?? '') }}</textarea>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Alamat (opsional)</label>
        <input type="text" name="alamat" value="{{ old('alamat', $d->alamat ?? '') }}" placeholder="Contoh: Dusun Krajan RT 02 RW 01"
            class="w-full bg-slate-50 dark:bg-gray-800 border border-slate-300 dark:border-gray-700 text-slate-800 dark:text-white rounded-lg p-2.5 outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Jam Operasional (opsional)</label>
        <input type="text" name="jam_operasional" value="{{ old('jam_operasional', $d->jam_operasional ?? '') }}" placeholder="Contoh: 08.00 - 17.00, setiap hari"
            class="w-full bg-slate-50 dark:bg-gray-800 border border-slate-300 dark:border-gray-700 text-slate-800 dark:text-white rounded-lg p-2.5 outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Kontak (opsional)</label>
        <input type="text" name="kontak" value="{{ old('kontak', $d->kontak ?? '') }}" placeholder="Contoh: 0812-xxxx-xxxx"
            class="w-full bg-slate-50 dark:bg-gray-800 border border-slate-300 dark:border-gray-700 text-slate-800 dark:text-white rounded-lg p-2.5 outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
        <p class="text-xs text-amber-600 dark:text-amber-400 mt-1">Kontak akan tampil di website. Isi hanya jika pemilik atau pengelola sudah setuju.</p>
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Tautan Peta (opsional)</label>
        <input type="url" name="tautan_peta" value="{{ old('tautan_peta', $d->tautan_peta ?? '') }}" placeholder="https://maps.google.com/..."
            class="w-full bg-slate-50 dark:bg-gray-800 border border-slate-300 dark:border-gray-700 text-slate-800 dark:text-white rounded-lg p-2.5 outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
        <p class="text-xs text-slate-400 dark:text-gray-500 mt-1">Harus diawali http:// atau https://.</p>
    </div>
</div>

<div>
    <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-2">Foto (opsional)</label>

    @if(isset($d) && $d && $d->foto)
        <img src="{{ asset('storage/' . $d->foto) }}" alt="{{ $d->nama }}"
            class="h-32 rounded-lg object-cover border border-slate-200 dark:border-gray-700 mb-3">
        <label class="flex items-center gap-2 text-sm text-slate-600 dark:text-gray-400 mb-3">
            <input type="checkbox" name="hapus_foto" value="1" class="rounded border-slate-300">
            Hapus foto ini
        </label>
    @endif

    <input type="file" name="foto" accept="image/*"
        class="text-sm text-slate-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-secondary-gradient file:text-white hover:file:opacity-95 cursor-pointer">
    <p class="text-xs text-slate-400 dark:text-gray-500 mt-2">Maksimal 2 MB (jpg atau png). Biarkan kosong jika tidak ingin mengganti foto.</p>
</div>
