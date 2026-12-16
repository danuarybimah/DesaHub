@extends('layouts.admin')
@section('title', 'Agenda Kegiatan')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-slate-800 dark:text-white mb-1">Kelola Agenda Kegiatan</h2>
    <p class="text-sm text-slate-500 dark:text-gray-400">Tambahkan jadwal kegiatan dan acara desa agar warga dapat melihatnya di website.</p>
</div>

@if(session('success'))
    <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-700 dark:text-emerald-400 p-4 rounded-xl mb-6 text-sm">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="bg-rose-500/10 border border-rose-500/30 text-rose-700 dark:text-rose-400 p-4 rounded-xl mb-6 text-sm">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- Form Tambah Agenda -->
<div class="bg-white dark:bg-gray-900 border border-slate-200 dark:border-gray-800 rounded-xl p-6 mb-8 shadow-sm">
    <h3 class="text-base font-semibold text-slate-800 dark:text-white mb-4">Tambah Agenda Baru</h3>
    <form action="{{ route('admin.agenda.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Judul Agenda</label>
            <input type="text" name="judul" required value="{{ old('judul') }}" placeholder="Contoh: Kerja Bakti Bersih Desa"
                class="w-full bg-slate-50 dark:bg-gray-800 border border-slate-300 dark:border-gray-700 text-slate-800 dark:text-white rounded-lg p-2.5 outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" required value="{{ old('tanggal_mulai') }}"
                    class="w-full bg-slate-50 dark:bg-gray-800 border border-slate-300 dark:border-gray-700 text-slate-800 dark:text-white rounded-lg p-2.5 outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Tanggal Selesai (opsional)</label>
                <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}"
                    class="w-full bg-slate-50 dark:bg-gray-800 border border-slate-300 dark:border-gray-700 text-slate-800 dark:text-white rounded-lg p-2.5 outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
                <p class="text-xs text-slate-400 dark:text-gray-500 mt-1">Kosongkan jika acara hanya satu hari.</p>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Waktu (opsional)</label>
                <input type="text" name="waktu" value="{{ old('waktu') }}" placeholder="Contoh: 07.00 - selesai"
                    class="w-full bg-slate-50 dark:bg-gray-800 border border-slate-300 dark:border-gray-700 text-slate-800 dark:text-white rounded-lg p-2.5 outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Lokasi (opsional)</label>
                <input type="text" name="lokasi" value="{{ old('lokasi') }}" placeholder="Contoh: Balai Desa Tebel"
                    class="w-full bg-slate-50 dark:bg-gray-800 border border-slate-300 dark:border-gray-700 text-slate-800 dark:text-white rounded-lg p-2.5 outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Deskripsi (opsional)</label>
            <textarea name="deskripsi" rows="4" placeholder="Keterangan tambahan tentang acara..."
                class="w-full bg-slate-50 dark:bg-gray-800 border border-slate-300 dark:border-gray-700 text-slate-800 dark:text-white rounded-lg p-2.5 outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">{{ old('deskripsi') }}</textarea>
        </div>
        <button type="submit"
            class="bg-secondary-gradient hover:opacity-95 text-white px-5 py-2.5 rounded-lg font-semibold shadow-md transition">
            Simpan Agenda
        </button>
    </form>
</div>

<!-- Tabel Daftar Agenda -->
<div class="bg-white dark:bg-gray-900 border border-slate-200 dark:border-gray-800 rounded-xl overflow-hidden shadow-sm">
    <div class="px-6 py-4 border-b border-slate-100 dark:border-gray-800">
        <h3 class="font-semibold text-slate-800 dark:text-white text-base">Daftar Agenda</h3>
    </div>
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-slate-50 dark:bg-gray-800/50 border-b border-slate-200 dark:border-gray-800 text-xs uppercase text-slate-500 dark:text-gray-400 font-semibold">
                <th class="p-4">Tanggal</th>
                <th class="p-4">Judul</th>
                <th class="p-4">Status</th>
                <th class="p-4 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="text-sm divide-y divide-slate-100 dark:divide-gray-800">
            @forelse($agenda as $item)
                <tr class="hover:bg-slate-50/70 dark:hover:bg-gray-800/40 transition">
                    <td class="p-4 text-slate-600 dark:text-gray-300 font-medium whitespace-nowrap">{{ $item->tanggal_mulai->format('d M Y') }}</td>
                    <td class="p-4 text-slate-800 dark:text-white font-medium">
                        {{ $item->judul }}
                        @if($item->lokasi)
                            <p class="text-xs text-slate-400 dark:text-gray-500 font-normal">{{ $item->lokasi }}</p>
                        @endif
                    </td>
                    <td class="p-4 text-xs font-semibold text-slate-600 dark:text-gray-300 whitespace-nowrap">{{ $item->status }}</td>
                    <td class="p-4 text-right whitespace-nowrap">
                        <a href="{{ route('admin.agenda.edit', $item->id) }}" class="inline-block text-emerald-600 hover:text-emerald-700 dark:text-emerald-400 dark:hover:text-emerald-300 text-xs font-semibold px-2 py-1 mr-1">Edit</a>
                        <form action="{{ route('admin.agenda.destroy', $item->id) }}" method="POST" class="inline-block">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-rose-500 hover:text-rose-600 dark:text-rose-400 dark:hover:text-rose-300 text-xs font-semibold px-2 py-1 rounded hover:bg-rose-50 dark:hover:bg-rose-950/30 transition"
                                onclick="return confirm('Hapus agenda ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="p-8 text-center text-slate-400 dark:text-gray-500">Belum ada agenda.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
