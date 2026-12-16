{{-- Kartu satu perangkat desa. Variabel: $p (model PerangkatDesa), $tier ('kades' | 'sekdes' | 'staf') --}}
@php
    $inisial = mb_strtoupper(mb_substr((string) $p->nama, 0, 1));
@endphp

@if($tier === 'kades')
    <div class="w-full max-w-sm relative z-10">
        <div class="bg-white dark:bg-gray-900/90 border-2 border-emerald-600/30 dark:border-emerald-500/40 rounded-3xl p-8 text-center shadow-xl shadow-emerald-950/5 group transition hover:scale-105">
            <div class="w-32 h-32 mx-auto bg-slate-100 dark:bg-gray-800 rounded-full mb-6 overflow-hidden border-4 border-slate-200 dark:border-gray-700 group-hover:border-emerald-500 transition duration-300 flex items-center justify-center">
                @if($p->foto)
                    <img src="{{ asset('storage/' . $p->foto) }}" alt="{{ $p->nama }}" class="w-full h-full object-cover">
                @else
                    <span class="text-4xl text-slate-400 dark:text-gray-500 font-bold">{{ $inisial }}</span>
                @endif
            </div>
            <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2">{{ $p->nama }}</h3>
            <div class="inline-block px-5 py-1.5 rounded-full bg-secondary-gradient text-white text-xs md:text-sm font-bold shadow-md">
                {{ $p->jabatan }}
            </div>
        </div>
    </div>
@elseif($tier === 'sekdes')
    <div class="w-full max-w-sm relative z-10">
        <div class="bg-white dark:bg-gray-900/80 border border-slate-200 dark:border-gray-700 rounded-3xl p-8 text-center shadow-lg hover:border-emerald-500 transition duration-300 group">
            <div class="w-28 h-28 mx-auto bg-slate-100 dark:bg-gray-800 rounded-full mb-6 overflow-hidden border-4 border-slate-200 dark:border-gray-700 group-hover:border-emerald-500 transition duration-300 flex items-center justify-center">
                @if($p->foto)
                    <img src="{{ asset('storage/' . $p->foto) }}" alt="{{ $p->nama }}" class="w-full h-full object-cover">
                @else
                    <span class="text-3xl text-slate-400 dark:text-gray-500 font-bold">{{ $inisial }}</span>
                @endif
            </div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">{{ $p->nama }}</h3>
            <div class="inline-block px-4 py-1.5 rounded-full bg-emerald-50 dark:bg-gray-800 border border-emerald-200 dark:border-gray-700 text-emerald-800 dark:text-emerald-400 text-sm font-semibold">
                {{ $p->jabatan }}
            </div>
        </div>
    </div>
@else
    <div class="bg-white dark:bg-gray-900/60 border border-slate-200 dark:border-gray-800 rounded-3xl p-6 text-center shadow-sm hover:border-emerald-500 transition duration-300 group">
        <div class="w-24 h-24 mx-auto bg-slate-100 dark:bg-gray-800 rounded-full mb-4 overflow-hidden border-2 border-slate-200 dark:border-gray-700 group-hover:border-emerald-500 transition duration-300 flex items-center justify-center">
            @if($p->foto)
                <img src="{{ asset('storage/' . $p->foto) }}" alt="{{ $p->nama }}" class="w-full h-full object-cover">
            @else
                <span class="text-2xl text-slate-400 dark:text-gray-500 font-bold">{{ $inisial }}</span>
            @endif
        </div>
        <h3 class="text-base font-bold text-slate-900 dark:text-white mb-1">{{ $p->nama }}</h3>
        <div class="text-slate-500 dark:text-gray-400 text-xs font-medium">
            {{ $p->jabatan }}
        </div>
    </div>
@endif
