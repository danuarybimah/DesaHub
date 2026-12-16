@extends('layouts.app')

@section('title', 'Perizinan Usaha (UMKM)')

@section('content')
<div class="max-w-6xl mx-auto px-4 md:px-8 py-10">

    <!-- Header Section -->
    <div class="mb-10 text-center max-w-3xl mx-auto">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-500/20 text-emerald-800 dark:text-emerald-400 text-xs font-bold mb-4">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            Layanan 03 &bull; Pemberdayaan UMKM Desa
        </div>
        <h1 class="text-3xl md:text-5xl font-extrabold text-slate-900 dark:text-white tracking-tight mb-4">
            Perizinan Usaha & Surat Keterangan Usaha
        </h1>
        <p class="text-slate-600 dark:text-gray-400 text-sm md:text-base leading-relaxed">
            Mendukung legalitas dan kemajuan usaha mikro, kecil, dan menengah (UMKM) warga Desa Tebel. Ajukan permohonan dan upload berkas Surat Keterangan Usaha (SKU) secara langsung ke dalam sistem database desa.
        </p>
    </div>

    <!-- Quick Stats Bar -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-10">
        <div class="glass-card p-4 rounded-2xl text-center">
            <span class="text-xs text-slate-500 dark:text-gray-400 font-semibold">Total UMKM Terdata</span>
            <p class="text-2xl font-extrabold text-slate-900 dark:text-white mt-1">{{ $totalSemua }}</p>
        </div>
        <div class="glass-card p-4 rounded-2xl text-center">
            <span class="text-xs text-slate-500 dark:text-gray-400 font-semibold">Sektor Kuliner</span>
            <p class="text-2xl font-extrabold text-emerald-700 dark:text-emerald-400 mt-1">{{ $totalKuliner }}</p>
        </div>
        <div class="glass-card p-4 rounded-2xl text-center">
            <span class="text-xs text-slate-500 dark:text-gray-400 font-semibold">Sektor Kerajinan</span>
            <p class="text-2xl font-extrabold text-sky-600 dark:text-sky-400 mt-1">{{ $totalKerajinan }}</p>
        </div>
        <div class="glass-card p-4 rounded-2xl text-center">
            <span class="text-xs text-slate-500 dark:text-gray-400 font-semibold">Jasa & Perdagangan</span>
            <p class="text-2xl font-extrabold text-emerald-600 dark:text-emerald-300 mt-1">{{ $totalJasa }}</p>
        </div>
    </div>

    <!-- Tab Buttons -->
    <div class="flex flex-wrap gap-2 p-1.5 glass rounded-2xl mb-8 border border-slate-200 dark:border-white/10" id="tabsNav">
        <button type="button" onclick="switchTab('form')" id="tabBtn-form"
            class="tab-btn flex-1 min-w-[200px] py-3 px-4 rounded-xl text-xs md:text-sm font-semibold transition-all duration-200 flex items-center justify-center gap-2 bg-secondary-gradient text-white shadow-md">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
            </svg>
            <span>Form & Upload Surat Keterangan Usaha (SKU)</span>
        </button>

        <button type="button" onclick="switchTab('riwayat')" id="tabBtn-riwayat"
            class="tab-btn flex-1 min-w-[200px] py-3 px-4 rounded-xl text-xs md:text-sm font-semibold transition-all duration-200 flex items-center justify-center gap-2 text-slate-600 dark:text-gray-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-white/5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
            </svg>
            <span>Data Usaha Terdata Dalam Sistem ({{ $totalSemua }})</span>
        </button>
    </div>

    <!-- TAB PANEL 1: FORMULIR SURAT KETERANGAN USAHA -->
    <div id="panel-form" class="tab-panel">
        <div class="glass-card rounded-3xl p-6 md:p-10 border border-slate-200 dark:border-white/10 relative overflow-hidden">
            <div class="border-b border-slate-200 dark:border-gray-800 pb-5 mb-8">
                <h3 class="text-xl md:text-2xl font-bold text-slate-900 dark:text-white flex items-center gap-3">
                    <span class="w-3 h-3 rounded-full bg-secondary-gradient"></span>
                    Formulir Permohonan Surat Keterangan Usaha (SKU)
                </h3>
                <p class="text-sm text-slate-600 dark:text-gray-400 mt-1">Lengkapi data usaha dan unggah file berkas Surat Keterangan Usaha / foto usaha Anda untuk verifikasi pemerintah desa.</p>
            </div>

            <form action="{{ route('layanan.perizinan-usaha.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Section: Data Pemilik Usaha -->
                <div class="bg-slate-50 dark:bg-gray-900/60 p-5 rounded-2xl border border-slate-200 dark:border-gray-800 space-y-4">
                    <h4 class="text-sm font-bold text-emerald-800 dark:text-emerald-400 uppercase tracking-wider flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        1. Identitas Pemilik Usaha
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-gray-300 mb-2 uppercase tracking-wider">
                                Nama Lengkap Pemilik <span class="text-emerald-600 dark:text-emerald-400">*</span>
                            </label>
                            <input type="text" name="nama_pemilik" value="{{ old('nama_pemilik') }}" required placeholder="Nama pemilik sesuai KTP"
                                class="w-full bg-white dark:bg-gray-900/90 border border-slate-300 dark:border-gray-700 rounded-xl px-4 py-3 text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-gray-300 mb-2 uppercase tracking-wider">
                                Nomor Induk Kependudukan (NIK) <span class="text-emerald-600 dark:text-emerald-400">*</span>
                            </label>
                            <input type="text" name="nik" value="{{ old('nik') }}" maxlength="16" minlength="16" required placeholder="16 Digit NIK Pemilik"
                                class="w-full bg-white dark:bg-gray-900/90 border border-slate-300 dark:border-gray-700 rounded-xl px-4 py-3 text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-gray-300 mb-2 uppercase tracking-wider">
                                Nomor WhatsApp / HP Aktif <span class="text-emerald-600 dark:text-emerald-400">*</span>
                            </label>
                            <input type="text" name="no_hp" value="{{ old('no_hp') }}" required placeholder="Contoh: 081234567890"
                                class="w-full bg-white dark:bg-gray-900/90 border border-slate-300 dark:border-gray-700 rounded-xl px-4 py-3 text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                        </div>
                    </div>
                </div>

                <!-- Section: Informasi Usaha -->
                <div class="bg-slate-50 dark:bg-gray-900/60 p-5 rounded-2xl border border-slate-200 dark:border-gray-800 space-y-4">
                    <h4 class="text-sm font-bold text-emerald-800 dark:text-emerald-400 uppercase tracking-wider flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                        2. Informasi Usaha (UMKM)
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-gray-300 mb-2 uppercase tracking-wider">
                                Nama Usaha / Merk Dagang <span class="text-emerald-600 dark:text-emerald-400">*</span>
                            </label>
                            <input type="text" name="nama_usaha" value="{{ old('nama_usaha') }}" required placeholder="Contoh: Bandeng Presto Bu Tebel / Anyaman Bambu Lestari"
                                class="w-full bg-white dark:bg-gray-900/90 border border-slate-300 dark:border-gray-700 rounded-xl px-4 py-3 text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-gray-300 mb-2 uppercase tracking-wider">
                                Bidang / Jenis Usaha <span class="text-emerald-600 dark:text-emerald-400">*</span>
                            </label>
                            <select name="jenis_usaha" required class="w-full bg-white dark:bg-gray-900/90 border border-slate-300 dark:border-gray-700 rounded-xl px-4 py-3 text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                                <option value="Kuliner & Makanan Minuman">Kuliner & Makanan Minuman</option>
                                <option value="Kerajinan Tangan & Handycraft">Kerajinan Tangan & Handycraft</option>
                                <option value="Perdagangan / Toko Kelontong">Perdagangan / Toko Kelontong</option>
                                <option value="Jasa & Servis / Bengkel">Jasa & Servis / Bengkel</option>
                                <option value="Pertanian / Perikanan / Peternakan">Pertanian / Perikanan / Peternakan</option>
                                <option value="Konveksi / Busana & Fashion">Konveksi / Busana & Fashion</option>
                                <option value="Teknologi / Percetakan">Teknologi / Percetakan</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>

                        <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="md:col-span-2">
                                <label class="block text-xs font-semibold text-slate-700 dark:text-gray-300 mb-2 uppercase tracking-wider">
                                    Alamat Lokasi Usaha di Desa Tebel <span class="text-emerald-600 dark:text-emerald-400">*</span>
                                </label>
                                <input type="text" name="alamat_usaha" value="{{ old('alamat_usaha') }}" required placeholder="Jalan, Gang, atau Dusun tempat usaha beroperasi"
                                    class="w-full bg-white dark:bg-gray-900/90 border border-slate-300 dark:border-gray-700 rounded-xl px-4 py-3 text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-gray-300 mb-2 uppercase tracking-wider">
                                    RT / RW Lokasi Usaha
                                </label>
                                <input type="text" name="rt_rw" value="{{ old('rt_rw') }}" placeholder="Contoh: RT 03 / RW 01"
                                    class="w-full bg-white dark:bg-gray-900/90 border border-slate-300 dark:border-gray-700 rounded-xl px-4 py-3 text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-gray-300 mb-2 uppercase tracking-wider">
                                Lama Usaha Berdiri
                            </label>
                            <input type="text" name="lama_usaha" value="{{ old('lama_usaha') }}" placeholder="Contoh: 2 Tahun / Sejak 2024"
                                class="w-full bg-white dark:bg-gray-900/90 border border-slate-300 dark:border-gray-700 rounded-xl px-4 py-3 text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-gray-300 mb-2 uppercase tracking-wider">
                                Jumlah Tenaga Kerja / Karyawan
                            </label>
                            <input type="number" name="jumlah_karyawan" min="0" value="{{ old('jumlah_karyawan', 1) }}" placeholder="Jumlah orang"
                                class="w-full bg-white dark:bg-gray-900/90 border border-slate-300 dark:border-gray-700 rounded-xl px-4 py-3 text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 dark:text-gray-300 mb-2 uppercase tracking-wider">
                                Keperluan Surat Keterangan Usaha <span class="text-emerald-600 dark:text-emerald-400">*</span>
                            </label>
                            <input type="text" name="keperluan" value="{{ old('keperluan') }}" required placeholder="Contoh: Pengajuan KUR Bank BRI/Mandiri, Persyaratan Izin NIB, Bantuan Modal UMKM"
                                class="w-full bg-white dark:bg-gray-900/90 border border-slate-300 dark:border-gray-700 rounded-xl px-4 py-3 text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                        </div>
                    </div>
                </div>

                <!-- Section: Upload Berkas Surat Keterangan Usaha -->
                <div class="bg-slate-50 dark:bg-gray-900/60 p-5 rounded-2xl border border-slate-200 dark:border-gray-800 space-y-4">
                    <h4 class="text-sm font-bold text-emerald-800 dark:text-emerald-400 uppercase tracking-wider flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                        </svg>
                        3. Upload Berkas Surat Keterangan Usaha & Dokumen Pendukung <span class="text-emerald-600 dark:text-emerald-400">*</span>
                    </h4>

                    <div class="border-2 border-dashed border-slate-300 dark:border-gray-700 rounded-2xl p-6 hover:border-emerald-500 transition bg-white/50 dark:bg-gray-900/50">
                        <div class="flex flex-col items-center justify-center text-center">
                            <svg class="w-12 h-12 text-emerald-600 dark:text-emerald-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <p class="text-sm text-slate-800 dark:text-gray-200 font-bold">Unggah File Surat Keterangan Usaha (SKU) / Foto Tempat Usaha / Pengantar RT</p>
                            <p class="text-xs text-slate-500 dark:text-gray-400 mt-1">Bisa berupa Dokumen (PDF) atau Foto/Gambar (JPG, PNG) &bull; Ukuran maksimal 5MB</p>
                            <input type="file" name="file_dokumen" required accept=".pdf,.jpg,.jpeg,.png"
                                class="mt-4 block w-full max-w-sm text-xs text-slate-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-secondary-gradient file:text-white hover:file:opacity-95 cursor-pointer">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-gray-300 mb-2 uppercase tracking-wider">
                            Keterangan / Deskripsi Produk & Usaha
                        </label>
                        <textarea name="keterangan" rows="2" placeholder="Jelaskan secara singkat produk unggulan atau aktivitas usaha Anda..."
                            class="w-full bg-white dark:bg-gray-900/90 border border-slate-300 dark:border-gray-700 rounded-xl px-4 py-3 text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">{{ old('keterangan') }}</textarea>
                    </div>
                </div>

                <div class="pt-4 flex items-center justify-end gap-4 border-t border-slate-200 dark:border-gray-800">
                    <button type="reset" class="px-6 py-2.5 rounded-full border border-slate-300 dark:border-gray-700 text-sm font-semibold text-slate-600 dark:text-gray-400 hover:text-slate-900 dark:hover:text-white hover:border-slate-400 transition">
                        Reset Form
                    </button>
                    <button type="submit" class="bg-secondary-gradient hover:opacity-95 text-white px-8 py-3 rounded-full text-sm font-bold transition shadow-lg shadow-emerald-950/20">
                        Kirim & Simpan ke Sistem &rarr;
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- TAB PANEL 2: RINGKASAN (TANPA DATA PRIBADI) -->
    <div id="panel-riwayat" class="tab-panel hidden">
        <div class="glass-card rounded-3xl p-6 md:p-10 border border-slate-200 dark:border-white/10">
            <div class="border-b border-slate-200 dark:border-gray-800 pb-6 mb-6">
                <h3 class="text-xl md:text-2xl font-bold text-slate-900 dark:text-white flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-secondary-gradient"></span>
                    Ringkasan Permohonan Perizinan Usaha
                </h3>
                <p class="text-xs md:text-sm text-slate-600 dark:text-gray-400 mt-1">Jumlah permohonan yang telah diterima sistem DesaHub.</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <div class="rounded-2xl border border-emerald-300 dark:border-emerald-800 p-4 text-center">
                    <p class="text-2xl font-extrabold text-emerald-700 dark:text-emerald-400">{{ $totalSemua }}</p>
                    <p class="text-xs text-slate-500 dark:text-gray-400 mt-1">Total Permohonan</p>
                </div>
                <div class="rounded-2xl border border-slate-200 dark:border-gray-800 p-4 text-center">
                    <p class="text-2xl font-extrabold text-slate-900 dark:text-white">{{ $totalKuliner }}</p>
                    <p class="text-xs text-slate-500 dark:text-gray-400 mt-1">Kuliner</p>
                </div>
                <div class="rounded-2xl border border-slate-200 dark:border-gray-800 p-4 text-center">
                    <p class="text-2xl font-extrabold text-slate-900 dark:text-white">{{ $totalKerajinan }}</p>
                    <p class="text-xs text-slate-500 dark:text-gray-400 mt-1">Kerajinan</p>
                </div>
                <div class="rounded-2xl border border-slate-200 dark:border-gray-800 p-4 text-center">
                    <p class="text-2xl font-extrabold text-slate-900 dark:text-white">{{ $totalJasa }}</p>
                    <p class="text-xs text-slate-500 dark:text-gray-400 mt-1">Jasa & Dagang</p>
                </div>
            </div>

            <p class="text-sm text-slate-600 dark:text-gray-400">
                Demi menjaga privasi data pribadi warga, daftar permohonan tidak ditampilkan secara publik.
                Untuk memantau permohonan Anda, gunakan nomor registrasi pada halaman
                <a href="{{ route('layanan.tracking') }}" class="font-semibold text-emerald-700 dark:text-emerald-400 underline">Cek Status Permohonan</a>.
            </p>
        </div>
    </div>


</div>
@endsection

@push('scripts')
<script>
    function switchTab(tabId) {
        document.querySelectorAll('.tab-panel').forEach(panel => {
            panel.classList.add('hidden');
        });

        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('bg-secondary-gradient', 'text-white', 'shadow-md');
            btn.classList.add('text-slate-600', 'dark:text-gray-300', 'hover:text-slate-900', 'dark:hover:text-white', 'hover:bg-slate-100', 'dark:hover:bg-white/5');
        });

        const activePanel = document.getElementById('panel-' + tabId);
        if (activePanel) {
            activePanel.classList.remove('hidden');
        }

        const activeBtn = document.getElementById('tabBtn-' + tabId);
        if (activeBtn) {
            activeBtn.classList.remove('text-slate-600', 'dark:text-gray-300', 'hover:text-slate-900', 'dark:hover:text-white', 'hover:bg-slate-100', 'dark:hover:bg-white/5');
            activeBtn.classList.add('bg-secondary-gradient', 'text-white', 'shadow-md');
        }

        history.replaceState(null, null, '#' + tabId);
    }

    document.addEventListener('DOMContentLoaded', () => {
        const hash = window.location.hash.replace('#', '');
        const urlParams = new URLSearchParams(window.location.search);
        const tabParam = urlParams.get('tab') || hash;

        if (tabParam && document.getElementById('panel-' + tabParam)) {
            switchTab(tabParam);
        }
    });
</script>
@endpush
