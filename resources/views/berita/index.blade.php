@extends('layouts.app')

@section('title', 'Kabar Desa')

@section('content')
<div class="max-w-6xl mx-auto px-4 md:px-8 py-10">

    <div class="mb-10 text-center max-w-3xl mx-auto">
        <h1 class="text-3xl md:text-5xl font-extrabold text-slate-900 dark:text-white tracking-tight mb-4">Kabar Desa</h1>
        <p class="text-slate-600 dark:text-gray-400 text-sm md:text-base leading-relaxed">
            Informasi, pengumuman, dan kegiatan terkini dari pemerintah Desa Tebel.
        </p>
    </div>

    @if($berita->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($berita as $item)
                <a href="{{ route('berita.show', $item->id) }}"
                   class="bg-white dark:bg-gray-900 border border-slate-200 dark:border-gray-800 rounded-3xl overflow-hidden hover:border-emerald-500 transition duration-300 group flex flex-col shadow-sm">
                    <div class="h-48 bg-slate-100 dark:bg-gray-800 relative overflow-hidden">
                        @if($item->gambar)
                            <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-400 dark:text-gray-600 text-sm">Tanpa Gambar</div>
                        @endif
                    </div>
                    <div class="p-6 flex-1 flex flex-col">
                        <div class="text-xs text-emerald-700 dark:text-emerald-400 mb-2 font-mono font-bold">{{ $item->created_at->format('d M Y') }}</div>
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-2 line-clamp-2">{{ $item->judul }}</h2>
                        <p class="text-slate-600 dark:text-gray-400 text-sm line-clamp-3 flex-1 leading-relaxed">{{ $item->konten }}</p>
                        <span class="mt-4 text-sm text-emerald-700 dark:text-emerald-400 font-bold">Baca selengkapnya &rarr;</span>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $berita->links() }}
        </div>
    @else
        <div class="glass-card rounded-3xl p-12 text-center">
            <p class="text-slate-600 dark:text-gray-400">Belum ada berita yang dipublikasikan.</p>
        </div>
    @endif

</div>
@endsection
