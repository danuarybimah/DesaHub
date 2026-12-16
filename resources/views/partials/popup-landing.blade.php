{{--
    Pop-up di halaman beranda: Profil Desa dan Pengaduan Warga (anonim).
    Dibuka lewat bukaModal('modal-profil') / bukaModal('modal-pengaduan', 'kirim'|'status').
    Otomatis terbuka setelah kirim laporan, cek status, atau jika terjadi galat validasi.
--}}
@php
    $statusPengaduan = session('status_pengaduan');
    $kodeBaru = session('kode');
    $bukaSesi = session('buka');
    $bukaProfil = $bukaSesi === 'profil';
    $bukaLogin = $errors->login->any() || $bukaSesi === 'login';
    $bukaPengaduan = $kodeBaru || $errors->any() || $statusPengaduan || in_array($bukaSesi, ['pengaduan', 'pengaduan-status'], true);
    $tabAwal = ($statusPengaduan || $bukaSesi === 'pengaduan-status') ? 'status' : 'kirim';
    $warnaStatus = ['Diterima' => 'bg-slate-500', 'Diproses' => 'bg-amber-500', 'Selesai' => 'bg-emerald-600', 'Ditolak' => 'bg-rose-600'];
@endphp

<!-- ============ POP-UP PROFIL DESA ============ -->
<div id="modal-profil" class="fixed inset-0 z-[100] hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="judul-modal-profil">
    <div class="absolute inset-0 bg-slate-900/70 backdrop-blur-sm" onclick="tutupModal('modal-profil')"></div>
    <div id="modal-profil-box" class="relative bg-white dark:bg-gray-900 rounded-3xl shadow-2xl w-full max-w-3xl max-h-[90vh] overflow-y-auto p-6 md:p-10 transform scale-95 opacity-0 transition duration-200">
        <button type="button" onclick="tutupModal('modal-profil')" aria-label="Tutup"
            class="absolute top-4 right-4 w-9 h-9 rounded-full bg-slate-100 dark:bg-gray-800 text-slate-500 dark:text-gray-400 hover:text-slate-900 dark:hover:text-white text-xl leading-none">&times;</button>

        <div class="text-center mb-8">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400 text-xs font-bold mb-3 border border-emerald-500/20">
                Profil &amp; Selayang Pandang
            </div>
            <h2 id="judul-modal-profil" class="text-3xl font-extrabold text-slate-900 dark:text-white mb-3">Profil Desa Tebel</h2>
            <p class="text-slate-600 dark:text-gray-400 text-sm leading-relaxed">
                Mengenal lebih dekat sejarah, visi, dan misi desa kami dalam mewujudkan masyarakat yang mandiri, inovatif, dan sejahtera.
            </p>
        </div>

        <div class="space-y-5">
            <div class="rounded-3xl border border-slate-200 dark:border-gray-800 p-6">
                <div class="inline-flex items-center gap-2 mb-3">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <h3 class="text-xl font-bold text-slate-900 dark:text-white">Sejarah Singkat</h3>
                </div>
                <p class="text-slate-600 dark:text-gray-300 leading-relaxed text-sm md:text-base">
                    Desa Tebel merupakan salah satu desa yang terletak di Kecamatan Gedangan, Kabupaten Sidoarjo.
                    Sejak dahulu, desa ini dikenal dengan semangat gotong royong warganya yang tinggi serta potensi
                    sektor UMKM yang terus berkembang pesat. Melalui platform DesaHub, kami berkomitmen membawa pelayanan
                    administrasi desa menuju era digital yang terbuka, akuntabel, dan efisien.
                </p>
            </div>

            <div class="rounded-3xl border border-slate-200 dark:border-gray-800 p-6">
                <h3 class="text-lg font-bold text-emerald-800 dark:text-emerald-400 mb-2 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-secondary-gradient"></span>
                    Visi
                </h3>
                <p class="text-slate-600 dark:text-gray-300 text-sm leading-relaxed">
                    Terwujudnya Desa Tebel yang maju, mandiri, berdaya saing tinggi, dan berakhlak mulia melalui penguatan ekonomi kerakyatan dan tata kelola pemerintahan desa yang transparan berbasis teknologi.
                </p>
            </div>

            <div class="rounded-3xl border border-slate-200 dark:border-gray-800 p-6">
                <h3 class="text-lg font-bold text-emerald-800 dark:text-emerald-400 mb-2 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-secondary-gradient"></span>
                    Misi
                </h3>
                <ul class="list-disc list-inside text-slate-600 dark:text-gray-300 text-sm space-y-1.5 leading-relaxed">
                    <li>Meningkatkan kualitas pelayanan administrasi desa secara digital.</li>
                    <li>Mendorong pertumbuhan ekonomi warga berbasis UMKM &amp; industri kreatif.</li>
                    <li>Menjaga kelestarian lingkungan dan melestarikan budaya gotong royong.</li>
                </ul>
            </div>
        </div>

        <div class="mt-8 text-center">
            <button type="button" onclick="tutupModal('modal-profil'); setTimeout(function () { var t = document.getElementById('aparatur'); if (t) t.scrollIntoView({ behavior: 'smooth' }); }, 250);"
                class="inline-flex items-center gap-2 bg-secondary-gradient text-white px-6 py-3 rounded-full text-sm font-bold shadow-md hover:opacity-95 transition">
                <span>Lihat Struktur Organisasi</span>
                <span>&darr;</span>
            </button>
        </div>
    </div>
</div>

<!-- ============ POP-UP PENGADUAN WARGA ============ -->
<div id="modal-pengaduan" class="fixed inset-0 z-[100] hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="judul-modal-pengaduan">
    <div class="absolute inset-0 bg-slate-900/70 backdrop-blur-sm" onclick="tutupModal('modal-pengaduan')"></div>
    <div id="modal-pengaduan-box" class="relative bg-white dark:bg-gray-900 rounded-3xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto p-6 md:p-8 transform scale-95 opacity-0 transition duration-200">
        <button type="button" onclick="tutupModal('modal-pengaduan')" aria-label="Tutup"
            class="absolute top-4 right-4 w-9 h-9 rounded-full bg-slate-100 dark:bg-gray-800 text-slate-500 dark:text-gray-400 hover:text-slate-900 dark:hover:text-white text-xl leading-none">&times;</button>

        <h2 id="judul-modal-pengaduan" class="text-2xl font-extrabold text-slate-900 dark:text-white mb-1">Pengaduan Warga</h2>
        <p class="text-slate-600 dark:text-gray-400 text-sm mb-5">Laporan dikirim <strong>tanpa nama dan tanpa kontak</strong>.</p>

        <div class="flex gap-2 mb-6">
            <button type="button" id="tab-pengaduan-kirim" onclick="tabPengaduan('kirim')" class="px-4 py-2 rounded-full text-sm font-semibold transition">Kirim Laporan</button>
            <button type="button" id="tab-pengaduan-status" onclick="tabPengaduan('status')" class="px-4 py-2 rounded-full text-sm font-semibold transition">Cek Status</button>
        </div>

        {{-- ---- Tab: kirim laporan ---- --}}
        <div id="panel-pengaduan-kirim">
            @if($kodeBaru)
                <div class="bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-500/40 rounded-2xl p-5 mb-6 text-center">
                    <p class="text-emerald-800 dark:text-emerald-300 font-semibold mb-2">Laporan Anda sudah kami terima.</p>
                    <p class="text-sm text-slate-600 dark:text-gray-300 mb-3">Simpan kode laporan berikut untuk memantau tanggapan petugas:</p>
                    <p class="text-2xl font-mono font-extrabold tracking-wider text-slate-900 dark:text-white mb-4">{{ $kodeBaru }}</p>
                    <button type="button" data-kode="{{ $kodeBaru }}" onclick="salinKodeLaporan(this)"
                        class="bg-secondary-gradient text-white px-5 py-2 rounded-lg text-sm font-semibold shadow-md">Salin kode</button>
                    <p class="text-xs text-amber-700 dark:text-amber-400 mt-4">
                        Karena identitas Anda tidak disimpan, kode ini <strong>tidak dapat dipulihkan</strong> jika hilang.
                    </p>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-rose-500/10 border border-rose-500/30 text-rose-700 dark:text-rose-400 p-4 rounded-xl mb-5 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('pengaduan.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Kategori</label>
                    <select name="kategori" required
                        class="w-full bg-slate-50 dark:bg-gray-800 border border-slate-300 dark:border-gray-700 text-slate-800 dark:text-white rounded-lg p-2.5 outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
                        <option value="">-- Pilih kategori --</option>
                        @foreach(\App\Models\Pengaduan::KATEGORI as $kunci => $label)
                            <option value="{{ $kunci }}" {{ old('kategori') === $kunci ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Judul Laporan</label>
                    <input type="text" name="judul" required maxlength="150" value="{{ old('judul') }}" placeholder="Contoh: Lampu jalan mati di Dusun Krajan"
                        class="w-full bg-slate-50 dark:bg-gray-800 border border-slate-300 dark:border-gray-700 text-slate-800 dark:text-white rounded-lg p-2.5 outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Lokasi Kejadian (opsional)</label>
                    <input type="text" name="lokasi" maxlength="150" value="{{ old('lokasi') }}" placeholder="Contoh: Jalan utama Dusun Krajan, dekat balai desa"
                        class="w-full bg-slate-50 dark:bg-gray-800 border border-slate-300 dark:border-gray-700 text-slate-800 dark:text-white rounded-lg p-2.5 outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Isi Laporan</label>
                    <textarea name="isi" rows="5" required minlength="20" maxlength="2000" placeholder="Ceritakan masalahnya dengan jelas: apa yang terjadi, sejak kapan, dan dampaknya."
                        class="w-full bg-slate-50 dark:bg-gray-800 border border-slate-300 dark:border-gray-700 text-slate-800 dark:text-white rounded-lg p-2.5 outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">{{ old('isi') }}</textarea>
                    <p class="text-xs text-slate-400 dark:text-gray-500 mt-1">Minimal 20 karakter. Mohon <strong>jangan menuliskan data pribadi</strong> (nama, nomor telepon, NIK).</p>
                </div>

                {{-- Jebakan bot: manusia tidak melihat kolom ini --}}
                <div style="position:absolute;left:-9999px;" aria-hidden="true">
                    <label>Jangan diisi</label>
                    <input type="text" name="website" tabindex="-1" autocomplete="off">
                </div>

                <button type="submit"
                    class="w-full bg-secondary-gradient hover:opacity-95 text-white px-5 py-3 rounded-xl font-bold shadow-md transition">
                    Kirim Laporan
                </button>
            </form>
        </div>

        {{-- ---- Tab: cek status ---- --}}
        <div id="panel-pengaduan-status" class="hidden">
            <p class="text-sm text-slate-600 dark:text-gray-400 mb-4">Masukkan kode laporan yang Anda terima setelah mengirim pengaduan.</p>
            <form action="{{ route('pengaduan.status') }}" method="GET" class="flex gap-2 mb-6">
                <input type="text" name="kode" value="{{ $statusPengaduan['kode'] ?? '' }}" placeholder="ADU-XXXXX-XXXXX" maxlength="30"
                    class="flex-1 bg-white dark:bg-gray-900 border border-slate-300 dark:border-gray-700 text-slate-800 dark:text-white rounded-lg px-4 py-2.5 font-mono uppercase outline-none focus:border-emerald-500 transition">
                <button type="submit" class="bg-secondary-gradient text-white px-5 py-2.5 rounded-lg font-semibold shadow-md">Cek</button>
            </form>

            @if($statusPengaduan)
                @if($statusPengaduan['ditemukan'])
                    <div class="rounded-2xl border border-slate-200 dark:border-gray-800 p-5">
                        <div class="flex items-start justify-between gap-4 mb-3">
                            <div>
                                <p class="text-xs font-mono text-slate-500 dark:text-gray-400">{{ $statusPengaduan['kode'] }}</p>
                                <h3 class="text-lg font-bold text-slate-900 dark:text-white mt-1">{{ $statusPengaduan['judul'] }}</h3>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-bold text-white whitespace-nowrap {{ $warnaStatus[$statusPengaduan['status']] ?? 'bg-slate-500' }}">
                                {{ $statusPengaduan['status'] }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 dark:text-gray-400 mb-4">{{ $statusPengaduan['kategori'] }} &bull; Dikirim {{ $statusPengaduan['tanggal'] }}</p>
                        <h4 class="text-sm font-bold text-slate-900 dark:text-white mb-1">Tanggapan Petugas</h4>
                        @if($statusPengaduan['tanggapan'])
                            <div class="text-slate-700 dark:text-gray-300 text-sm leading-relaxed">{!! nl2br(e($statusPengaduan['tanggapan'])) !!}</div>
                        @else
                            <p class="text-sm text-slate-500 dark:text-gray-400">Belum ada tanggapan. Silakan cek kembali nanti.</p>
                        @endif
                    </div>
                @else
                    <div class="bg-rose-500/10 border border-rose-500/30 text-rose-700 dark:text-rose-400 p-4 rounded-xl text-sm text-center">
                        Kode laporan tidak ditemukan. Periksa kembali penulisan kode Anda.
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>

<!-- ============ POP-UP LOGIN ADMIN ============ -->
<div id="modal-login" class="fixed inset-0 z-[100] hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="judul-modal-login">
    <div class="absolute inset-0 bg-slate-900/70 backdrop-blur-sm" onclick="tutupModal('modal-login')"></div>
    <div id="modal-login-box" class="relative bg-white dark:bg-gray-900 rounded-3xl shadow-2xl w-full max-w-md max-h-[90vh] overflow-y-auto p-6 md:p-8 transform scale-95 opacity-0 transition duration-200">
        <button type="button" onclick="tutupModal('modal-login')" aria-label="Tutup"
            class="absolute top-4 right-4 w-9 h-9 rounded-full bg-slate-100 dark:bg-gray-800 text-slate-500 dark:text-gray-400 hover:text-slate-900 dark:hover:text-white text-xl leading-none">&times;</button>

        <h2 id="judul-modal-login" class="text-2xl font-extrabold text-slate-900 dark:text-white mb-1">Login Admin</h2>
        <p class="text-slate-600 dark:text-gray-400 text-sm mb-5">Khusus petugas pengelola website Desa Tebel.</p>

        @auth
            <div class="bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-500/40 text-emerald-800 dark:text-emerald-300 p-3.5 rounded-xl mb-5 text-sm text-center">
                Anda masih login sebagai <strong>{{ auth()->user()->email }}</strong>.
                <a href="{{ route('admin.dashboard') }}" class="font-bold underline">Ke dashboard</a>
                atau masuk dengan akun lain di bawah ini untuk mengganti sesi.
            </div>
        @endauth

        @if($errors->login->any())
            <div class="bg-rose-500/10 border border-rose-500/30 text-rose-700 dark:text-rose-400 p-3.5 rounded-xl mb-5 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->login->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="login-email" class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Email</label>
                <input type="email" name="email" id="login-email" value="{{ old('email') }}" required autocomplete="username" placeholder="nama@desa.go.id"
                    class="w-full bg-slate-50 dark:bg-gray-800 border border-slate-300 dark:border-gray-700 text-slate-800 dark:text-white rounded-lg p-2.5 outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
            </div>
            <div>
                <label for="login-password" class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Password</label>
                <input type="password" name="password" id="login-password" required autocomplete="current-password" placeholder="Password"
                    class="w-full bg-slate-50 dark:bg-gray-800 border border-slate-300 dark:border-gray-700 text-slate-800 dark:text-white rounded-lg p-2.5 outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
            </div>
            <button type="submit"
                class="w-full bg-secondary-gradient hover:opacity-95 text-white px-5 py-3 rounded-xl font-bold shadow-md transition">
                Masuk
            </button>
        </form>
    </div>
</div>

<script>
    var daftarModal = ['modal-profil', 'modal-pengaduan', 'modal-login'];

    function bukaModal(id, tab) {
        var modal = document.getElementById(id);
        var box = document.getElementById(id + '-box');
        if (!modal || !box) return;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
        box.scrollTop = 0;
        requestAnimationFrame(function () { box.classList.remove('scale-95', 'opacity-0'); });
        if (id === 'modal-pengaduan') tabPengaduan(tab || 'kirim');
        if (id === 'modal-login') setTimeout(function () { var f = document.getElementById('login-email'); if (f) f.focus(); }, 250);
    }

    function tutupModal(id) {
        var modal = document.getElementById(id);
        var box = document.getElementById(id + '-box');
        if (!modal || !box || modal.classList.contains('hidden')) return;
        box.classList.add('scale-95', 'opacity-0');
        setTimeout(function () {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
        }, 200);
    }

    function tabPengaduan(nama) {
        var aktif = ['bg-secondary-gradient', 'text-white', 'shadow-md'];
        var pasif = ['bg-slate-100', 'dark:bg-gray-800', 'text-slate-600', 'dark:text-gray-300'];
        ['kirim', 'status'].forEach(function (n) {
            var panel = document.getElementById('panel-pengaduan-' + n);
            var tombol = document.getElementById('tab-pengaduan-' + n);
            var sedangAktif = (n === nama);
            panel.classList.toggle('hidden', !sedangAktif);
            aktif.forEach(function (c) { tombol.classList.toggle(c, sedangAktif); });
            pasif.forEach(function (c) { tombol.classList.toggle(c, !sedangAktif); });
        });
    }

    function salinKodeLaporan(tombol) {
        var kode = tombol.getAttribute('data-kode');
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(kode).then(function () { tombol.textContent = 'Tersalin'; });
        } else {
            window.prompt('Salin kode laporan Anda:', kode);
        }
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') daftarModal.forEach(tutupModal);
    });
</script>

@if($bukaLogin)
    <script>bukaModal('modal-login');</script>
@elseif($bukaProfil)
    <script>bukaModal('modal-profil');</script>
@elseif($bukaPengaduan)
    <script>bukaModal('modal-pengaduan', '{{ $tabAwal }}');</script>
@endif
