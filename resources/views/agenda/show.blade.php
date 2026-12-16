@extends('layouts.app')

@section('title', $agenda->judul)

@section('content')
<div class="max-w-3xl mx-auto px-4 md:px-8 py-10">

    <a href="{{ route('agenda.index') }}"
       class="text-sm text-slate-500 hover:text-slate-900 dark:text-gray-400 dark:hover:text-white font-medium">&larr; Kembali ke Agenda Desa</a>

    <article class="mt-6">
        <span class="inline-block px-3 py-1 rounded-full bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400 text-xs font-bold mb-4">
            {{ $agenda->status }}
        </span>
        <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight mb-6">{{ $agenda->judul }}</h1>

        <dl class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8 text-sm">
            <div class="glass-card rounded-2xl p-4">
                <dt class="text-xs text-slate-500 dark:text-gray-400 mb-1">Tanggal</dt>
                <dd class="font-semibold text-slate-900 dark:text-white">{{ $agenda->rentang_tanggal }}</dd>
            </div>
            <div class="glass-card rounded-2xl p-4">
                <dt class="text-xs text-slate-500 dark:text-gray-400 mb-1">Waktu</dt>
                <dd class="font-semibold text-slate-900 dark:text-white">{{ $agenda->waktu ?: '-' }}</dd>
            </div>
            <div class="glass-card rounded-2xl p-4">
                <dt class="text-xs text-slate-500 dark:text-gray-400 mb-1">Lokasi</dt>
                <dd class="font-semibold text-slate-900 dark:text-white">{{ $agenda->lokasi ?: '-' }}</dd>
            </div>
        </dl>

        @if($agenda->deskripsi)
            <div class="text-slate-700 dark:text-gray-300 leading-relaxed text-base">
                {!! nl2br(e($agenda->deskripsi)) !!}
            </div>
        @endif
    </article>

</div>
@endsection
