{{-- Kartu satu entri direktori. Variabel: $d (model Direktori) --}}
<a href="{{ route('direktori.show', $d->id) }}"
   class="bg-white dark:bg-gray-900 border border-slate-200 dark:border-gray-800 rounded-3xl overflow-hidden hover:border-emerald-500 transition duration-300 group flex flex-col shadow-sm">
    <div class="h-44 bg-slate-100 dark:bg-gray-800 relative overflow-hidden">
        @if($d->foto)
            <img src="{{ asset('storage/' . $d->foto) }}" alt="{{ $d->nama }}"
                 class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
        @else
            <div class="w-full h-full flex items-center justify-center text-slate-400 dark:text-gray-600 text-sm">Tanpa Foto</div>
        @endif
        <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-xs font-bold text-white shadow
            {{ $d->kategori === 'wisata' ? 'bg-sky-600' : 'bg-emerald-600' }}">
            {{ $d->label_kategori }}
        </span>
    </div>
    <div class="p-5 flex-1 flex flex-col">
        <h3 class="text-base font-bold text-slate-900 dark:text-white line-clamp-2 mb-1">{{ $d->nama }}</h3>
        @if($d->alamat)
            <p class="text-xs text-slate-500 dark:text-gray-400 line-clamp-1 mb-2">{{ $d->alamat }}</p>
        @endif
        @if($d->deskripsi)
            <p class="text-sm text-slate-600 dark:text-gray-400 line-clamp-2 leading-relaxed">{{ $d->deskripsi }}</p>
        @endif
    </div>
</a>
