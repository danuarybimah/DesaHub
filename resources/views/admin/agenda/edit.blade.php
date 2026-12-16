@extends('layouts.admin')
@section('title', 'Edit Agenda')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.agenda.index') }}" class="text-sm text-slate-500 hover:text-slate-800 dark:text-gray-400 dark:hover:text-white font-medium">&larr; Kembali ke daftar agenda</a>
    <h2 class="text-2xl font-bold text-slate-800 dark:text-white mt-3 mb-1">Edit Agenda</h2>
</div>

@if($errors->any())
    <div class="bg-rose-500/10 border border-rose-500/30 text-rose-700 dark:text-rose-400 p-4 rounded-xl mb-6 text-sm">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="bg-white dark:bg-gray-900 border border-slate-200 dark:border-gray-800 rounded-xl p-6 shadow-sm">
    <form action="{{ route('admin.agenda.update', $agenda->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Judul Agenda</label>
            <input type="text" name="judul" required value="{{ old('judul', $agenda->judul) }}" placeholder="Contoh: Kerja Bakti Bersih Desa"
                class="w-full bg-slate-50 dark:bg-gray-800 border border-slate-300 dark:border-gray-700 text-slate-800 dark:text-white rounded-lg p-2.5 outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" required value="{{ old('tanggal_mulai', $agenda->tanggal_mulai->format('Y-m-d')) }}"
                    class="w-full bg-slate-50 dark:bg-gray-800 border border-slate-300 dark:border-gray-700 text-slate-800 dark:text-white rounded-lg p-2.5 outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Tanggal Selesai (opsional)</label>
                <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', $agenda->tanggal_selesai ? $agenda->tanggal_selesai->format('Y-m-d') : '') }}"
                    class="w-full bg-slate-50 dark:bg-gray-800 border border-slate-300 dark:border-gray-700 text-slate-800 dark:text-white rounded-lg p-2.5 outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
                <p class="text-xs text-slate-400 dark:text-gray-500 mt-1">Kosongkan jika acara hanya satu hari.</p>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Waktu (opsional)</label>
                <input type="text" name="waktu" value="{{ old('waktu', $agenda->waktu) }}" placeholder="Contoh: 07.00 - selesai"
                    class="w-full bg-slate-50 dark:bg-gray-800 border border-slate-300 dark:border-gray-700 text-slate-800 dark:text-white rounded-lg p-2.5 outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Lokasi (opsional)</label>
                <input type="text" name="lokasi" value="{{ old('lokasi', $agenda->lokasi) }}" placeholder="Contoh: Balai Desa Tebel"
                    class="w-full bg-slate-50 dark:bg-gray-800 border border-slate-300 dark:border-gray-700 text-slate-800 dark:text-white rounded-lg p-2.5 outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Deskripsi (opsional)</label>
            <textarea name="deskripsi" rows="4" placeholder="Keterangan tambahan tentang acara..."
                class="w-full bg-slate-50 dark:bg-gray-800 border border-slate-300 dark:border-gray-700 text-slate-800 dark:text-white rounded-lg p-2.5 outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">{{ old('deskripsi', $agenda->deskripsi) }}</textarea>
        </div>
        <div class="flex items-center gap-3 pt-2">
            <button type="submit"
                class="bg-secondary-gradient hover:opacity-95 text-white px-5 py-2.5 rounded-lg font-semibold shadow-md transition">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.agenda.index') }}" class="text-sm text-slate-500 hover:text-slate-800 dark:text-gray-400 dark:hover:text-white font-medium">Batal</a>
        </div>
    </form>
</div>
@endsection
