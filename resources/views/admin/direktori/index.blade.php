@extends('layouts.admin')
@section('title', 'Direktori UMKM dan Wisata')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-slate-800 dark:text-white mb-1">Kelola Direktori UMKM dan Wisata</h2>
    <p class="text-sm text-slate-500 dark:text-gray-400">Daftar usaha lokal dan tempat wisata yang tampil di website desa.</p>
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

<!-- Form Tambah -->
<div class="bg-white dark:bg-gray-900 border border-slate-200 dark:border-gray-800 rounded-xl p-6 mb-8 shadow-sm">
    <h3 class="text-base font-semibold text-slate-800 dark:text-white mb-4">Tambah Data Baru</h3>
    <form action="{{ route('admin.direktori.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @include('admin.direktori._form', ['d' => null])
        <button type="submit"
            class="bg-secondary-gradient hover:opacity-95 text-white px-5 py-2.5 rounded-lg font-semibold shadow-md transition">
            Simpan
        </button>
    </form>
</div>

<!-- Tabel Daftar -->
<div class="bg-white dark:bg-gray-900 border border-slate-200 dark:border-gray-800 rounded-xl overflow-hidden shadow-sm">
    <div class="px-6 py-4 border-b border-slate-100 dark:border-gray-800">
        <h3 class="font-semibold text-slate-800 dark:text-white text-base">Daftar Direktori</h3>
    </div>
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-slate-50 dark:bg-gray-800/50 border-b border-slate-200 dark:border-gray-800 text-xs uppercase text-slate-500 dark:text-gray-400 font-semibold">
                <th class="p-4">Nama</th>
                <th class="p-4">Kategori</th>
                <th class="p-4">Alamat</th>
                <th class="p-4 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="text-sm divide-y divide-slate-100 dark:divide-gray-800">
            @forelse($daftar as $item)
                <tr class="hover:bg-slate-50/70 dark:hover:bg-gray-800/40 transition">
                    <td class="p-4 text-slate-800 dark:text-white font-medium">{{ $item->nama }}</td>
                    <td class="p-4 text-xs font-semibold text-slate-600 dark:text-gray-300 whitespace-nowrap">{{ $item->label_kategori }}</td>
                    <td class="p-4 text-slate-500 dark:text-gray-400">{{ $item->alamat ?: '-' }}</td>
                    <td class="p-4 text-right whitespace-nowrap">
                        <a href="{{ route('admin.direktori.edit', $item->id) }}" class="inline-block text-emerald-600 hover:text-emerald-700 dark:text-emerald-400 dark:hover:text-emerald-300 text-xs font-semibold px-2 py-1 mr-1">Edit</a>
                        <form action="{{ route('admin.direktori.destroy', $item->id) }}" method="POST" class="inline-block">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-rose-500 hover:text-rose-600 dark:text-rose-400 dark:hover:text-rose-300 text-xs font-semibold px-2 py-1 rounded hover:bg-rose-50 dark:hover:bg-rose-950/30 transition"
                                onclick="return confirm('Hapus data ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="p-8 text-center text-slate-400 dark:text-gray-500">Belum ada data direktori.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
