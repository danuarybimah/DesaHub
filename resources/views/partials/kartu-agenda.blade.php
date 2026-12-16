{{-- Kartu satu agenda. Variabel: $a (model Agenda) --}}
<a href="{{ route('agenda.show', $a->id) }}"
   class="flex gap-5 bg-white dark:bg-gray-900 border border-slate-200 dark:border-gray-800 rounded-3xl p-5 hover:border-emerald-500 transition duration-300 shadow-sm group">
    <div class="flex-shrink-0 w-16 h-16 rounded-2xl bg-secondary-gradient text-white flex flex-col items-center justify-center leading-none shadow-md">
        <span class="text-2xl font-extrabold">{{ $a->tanggal_mulai->format('d') }}</span>
        <span class="text-[11px] font-bold uppercase mt-1">{{ $a->tanggal_mulai->copy()->locale('id')->translatedFormat('M') }}</span>
    </div>
    <div class="min-w-0">
        <h3 class="text-base font-bold text-slate-900 dark:text-white line-clamp-2 group-hover:text-emerald-700 dark:group-hover:text-emerald-400 transition">{{ $a->judul }}</h3>
        <p class="text-xs text-slate-500 dark:text-gray-400 mt-1">
            {{ $a->rentang_tanggal }}
            @if($a->waktu)
                &bull; {{ $a->waktu }}
            @endif
        </p>
        @if($a->lokasi)
            <p class="text-xs text-slate-500 dark:text-gray-400 mt-0.5 truncate">Lokasi: {{ $a->lokasi }}</p>
        @endif
    </div>
</a>
