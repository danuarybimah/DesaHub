@extends('layouts.app')

@section('title', $berita->judul)

@section('content')
<div class="max-w-3xl mx-auto px-4 md:px-8 py-10">

    <a href="{{ route('berita.index') }}"
       class="text-sm text-slate-500 hover:text-slate-900 dark:text-gray-400 dark:hover:text-white font-medium">&larr; Kembali ke Kabar Desa</a>

    <article class="mt-6">
        <div class="text-xs text-emerald-700 dark:text-emerald-400 mb-3 font-mono font-bold">{{ $berita->created_at->format('d M Y') }}</div>
        <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight mb-6">{{ $berita->judul }}</h1>

        @if($berita->gambar)
            <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}"
                 class="w-full rounded-3xl mb-8 object-cover max-h-[420px]">
        @endif

        <div class="text-slate-700 dark:text-gray-300 leading-relaxed text-base">
            {!! nl2br(e($berita->konten)) !!}
        </div>
    </article>

</div>
@endsection
