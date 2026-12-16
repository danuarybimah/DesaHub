@extends('layouts.admin')
@section('title', 'Edit Berita')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.berita.index') }}" class="text-sm text-slate-500 hover:text-slate-800 dark:text-gray-400 dark:hover:text-white font-medium">&larr; Kembali ke daftar berita</a>
    <h2 class="text-2xl font-bold text-slate-800 dark:text-white mt-3 mb-1">Edit Berita</h2>
    <p class="text-sm text-slate-500 dark:text-gray-400">Ubah judul, isi, atau gambar berita yang sudah dipublikasikan.</p>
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
    <form action="{{ route('admin.berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Judul Berita</label>
            <input type="text" name="judul" required value="{{ old('judul', $berita->judul) }}"
                class="w-full bg-slate-50 dark:bg-gray-800 border border-slate-300 dark:border-gray-700 text-slate-800 dark:text-white rounded-lg p-2.5 outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Isi / Konten</label>
            <textarea name="konten" rows="8" required
                class="w-full bg-slate-50 dark:bg-gray-800 border border-slate-300 dark:border-gray-700 text-slate-800 dark:text-white rounded-lg p-2.5 outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">{{ old('konten', $berita->konten) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-2">Gambar</label>

            @if($berita->gambar)
                <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}"
                    class="h-32 rounded-lg object-cover border border-slate-200 dark:border-gray-700 mb-3">
                <label class="flex items-center gap-2 text-sm text-slate-600 dark:text-gray-400 mb-3">
                    <input type="checkbox" name="hapus_gambar" value="1" class="rounded border-slate-300">
                    Hapus gambar ini
                </label>
            @else
                <p class="text-xs text-slate-400 dark:text-gray-500 mb-3">Belum ada gambar.</p>
            @endif

            <input type="file" name="gambar" accept="image/*"
                class="text-sm text-slate-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-secondary-gradient file:text-white hover:file:opacity-95 cursor-pointer">
            <p class="text-xs text-slate-400 dark:text-gray-500 mt-2">Biarkan kosong jika tidak ingin mengganti gambar. Maksimal 2 MB (jpg atau png).</p>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit"
                class="bg-secondary-gradient hover:opacity-95 text-white px-5 py-2.5 rounded-lg font-semibold shadow-md transition">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.berita.index') }}" class="text-sm text-slate-500 hover:text-slate-800 dark:text-gray-400 dark:hover:text-white font-medium">Batal</a>
        </div>
    </form>
</div>
@endsection
