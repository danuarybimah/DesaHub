@extends('layouts.app')

@section('title', $direktori->nama)

@section('content')
<div class="max-w-3xl mx-auto px-4 md:px-8 py-10">

    <a href="{{ route('direktori.index', array_filter(['kategori' => $direktori->kategori])) }}"
       class="text-sm text-slate-500 hover:text-slate-900 dark:text-gray-400 dark:hover:text-white font-medium">&larr; Kembali ke Direktori</a>

    <article class="mt-6">
        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold text-white mb-4
            {{ $direktori->kategori === 'wisata' ? 'bg-sky-600' : 'bg-emerald-600' }}">
            {{ $direktori->label_kategori }}
        </span>
        <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight mb-6">{{ $direktori->nama }}</h1>

        @if($direktori->foto)
            <img src="{{ asset('storage/' . $direktori->foto) }}" alt="{{ $direktori->nama }}"
                 class="w-full rounded-3xl mb-8 object-cover max-h-[420px]">
        @endif

        @if($direktori->deskripsi)
            <div class="text-slate-700 dark:text-gray-300 leading-relaxed text-base mb-8">
                {!! nl2br(e($direktori->deskripsi)) !!}
            </div>
        @endif

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div class="glass-card rounded-2xl p-4">
                <dt class="text-xs text-slate-500 dark:text-gray-400 mb-1">Alamat</dt>
                <dd class="font-semibold text-slate-900 dark:text-white">{{ $direktori->alamat ?: '-' }}</dd>
            </div>
            <div class="glass-card rounded-2xl p-4">
                <dt class="text-xs text-slate-500 dark:text-gray-400 mb-1">Jam Operasional</dt>
                <dd class="font-semibold text-slate-900 dark:text-white">{{ $direktori->jam_operasional ?: '-' }}</dd>
            </div>
            <div class="glass-card rounded-2xl p-4">
                <dt class="text-xs text-slate-500 dark:text-gray-400 mb-1">Kontak</dt>
                <dd class="font-semibold text-slate-900 dark:text-white">{{ $direktori->kontak ?: '-' }}</dd>
            </div>
            @if($direktori->tautan_peta)
                <div class="glass-card rounded-2xl p-4">
                    <dt class="text-xs text-slate-500 dark:text-gray-400 mb-1">Lokasi</dt>
                    <dd>
                        <a href="{{ $direktori->tautan_peta }}" target="_blank" rel="noopener noreferrer"
                           class="font-semibold text-emerald-700 dark:text-emerald-400 underline">Buka di peta</a>
                    </dd>
                </div>
            @endif
        </dl>
    </article>

</div>
@endsection
