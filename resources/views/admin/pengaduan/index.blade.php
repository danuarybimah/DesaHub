@extends('layouts.admin')
@section('title', 'Pengaduan Warga')

@section('content')
@php
    $tab = fn ($aktif) => $aktif
        ? 'bg-secondary-gradient text-white shadow-md'
        : 'bg-white dark:bg-gray-900 text-slate-600 dark:text-gray-300 border border-slate-200 dark:border-gray-800 hover:border-emerald-500';
@endphp
<div class="mb-6">
    <h2 class="text-2xl font-bold text-slate-800 dark:text-white mb-1">Pengaduan Warga</h2>
    <p class="text-sm text-slate-500 dark:text-gray-400">Laporan anonim dari warga. Pelapor memantau tanggapan lewat kode laporan.</p>
</div>

@if(session('success'))
    <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-700 dark:text-emerald-400 p-4 rounded-xl mb-6 text-sm">
        {{ session('success') }}
    </div>
@endif

<div class="flex flex-wrap gap-2 mb-6">
    <a href="{{ route('admin.pengaduan.index') }}" class="px-4 py-2 rounded-full text-sm font-semibold transition {{ $tab(! $status) }}">
        Semua ({{ $jumlah->sum() }})
    </a>
    @foreach(\App\Models\Pengaduan::STATUS as $s)
        <a href="{{ route('admin.pengaduan.index', ['status' => $s]) }}" class="px-4 py-2 rounded-full text-sm font-semibold transition {{ $tab($status === $s) }}">
            {{ $s }} ({{ $jumlah[$s] ?? 0 }})
        </a>
    @endforeach
</div>

<div class="bg-white dark:bg-gray-900 border border-slate-200 dark:border-gray-800 rounded-xl overflow-hidden shadow-sm">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-slate-50 dark:bg-gray-800/50 border-b border-slate-200 dark:border-gray-800 text-xs uppercase text-slate-500 dark:text-gray-400 font-semibold">
                <th class="p-4">Tanggal</th>
                <th class="p-4">Kode</th>
                <th class="p-4">Judul</th>
                <th class="p-4">Status</th>
                <th class="p-4 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="text-sm divide-y divide-slate-100 dark:divide-gray-800">
            @forelse($daftar as $item)
                <tr class="hover:bg-slate-50/70 dark:hover:bg-gray-800/40 transition">
                    <td class="p-4 text-slate-600 dark:text-gray-300 whitespace-nowrap">{{ $item->created_at->format('d M Y') }}</td>
                    <td class="p-4 font-mono text-xs text-slate-500 dark:text-gray-400 whitespace-nowrap">{{ $item->kode }}</td>
                    <td class="p-4 text-slate-800 dark:text-white font-medium">
                        {{ $item->judul }}
                        <p class="text-xs text-slate-400 dark:text-gray-500 font-normal">{{ $item->label_kategori }}</p>
                    </td>
                    <td class="p-4 text-xs font-semibold text-slate-600 dark:text-gray-300 whitespace-nowrap">{{ $item->status }}</td>
                    <td class="p-4 text-right whitespace-nowrap">
                        <a href="{{ route('admin.pengaduan.show', $item->id) }}" class="inline-block text-emerald-600 hover:text-emerald-700 dark:text-emerald-400 dark:hover:text-emerald-300 text-xs font-semibold px-2 py-1 mr-1">Buka</a>
                        <form action="{{ route('admin.pengaduan.destroy', $item->id) }}" method="POST" class="inline-block">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-rose-500 hover:text-rose-600 dark:text-rose-400 dark:hover:text-rose-300 text-xs font-semibold px-2 py-1 rounded hover:bg-rose-50 dark:hover:bg-rose-950/30 transition"
                                onclick="return confirm('Hapus pengaduan ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="p-8 text-center text-slate-400 dark:text-gray-500">Belum ada pengaduan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
