@extends('layouts.app')

@section('title', 'Agenda Desa')

@section('content')
<div class="max-w-5xl mx-auto px-4 md:px-8 py-10">

    <div class="mb-10 text-center max-w-3xl mx-auto">
        <h1 class="text-3xl md:text-5xl font-extrabold text-slate-900 dark:text-white tracking-tight mb-4">Agenda Desa</h1>
        <p class="text-slate-600 dark:text-gray-400 text-sm md:text-base leading-relaxed">
            Jadwal kegiatan dan acara yang diselenggarakan di Desa Tebel.
        </p>
    </div>

    <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-4">Akan Datang dan Sedang Berlangsung</h2>
    @if($mendatang->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-12">
            @foreach($mendatang as $a)
                @include('partials.kartu-agenda', ['a' => $a])
            @endforeach
        </div>
    @else
        <div class="glass-card rounded-3xl p-10 text-center mb-12">
            <p class="text-slate-600 dark:text-gray-400">Belum ada agenda mendatang.</p>
        </div>
    @endif

    @if($lampau->count() > 0)
        <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-4">Sudah Berlalu</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @foreach($lampau as $a)
                @include('partials.kartu-agenda', ['a' => $a])
            @endforeach
        </div>
        <div class="mt-8">
            {{ $lampau->links() }}
        </div>
    @endif

</div>
@endsection
