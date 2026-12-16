{{-- Bagan struktur organisasi bertingkat. Variabel yang dipakai: $perangkatList (Collection PerangkatDesa) --}}
@php
    $struktur = \App\Models\PerangkatDesa::susun(collect($perangkatList ?? []));
    $kades = $struktur['kades'];
    $sekdes = $struktur['sekdes'];
    $kelompok = $struktur['kelompok'];
@endphp

@if($kades || $sekdes || $kelompok->isNotEmpty())
    <div class="flex flex-col items-center">

        {{-- TINGKAT 1: KEPALA DESA --}}
        @if($kades)
            @include('partials.kartu-perangkat', ['p' => $kades, 'tier' => 'kades'])
        @endif

        {{-- TINGKAT 2: SEKRETARIS DESA --}}
        @if($sekdes)
            @if($kades)
                <div class="w-px h-10 bg-slate-300 dark:bg-gray-700"></div>
            @endif
            @include('partials.kartu-perangkat', ['p' => $sekdes, 'tier' => 'sekdes'])
        @endif

        {{-- TINGKAT 3: KELOMPOK JABATAN --}}
        @foreach($kelompok as $g)
            @if($loop->first && ($kades || $sekdes))
                <div class="w-px h-10 bg-slate-300 dark:bg-gray-700"></div>
            @endif

            <div class="w-full max-w-5xl {{ $loop->first ? '' : 'mt-12' }}">
                <div class="flex items-center gap-4 mb-6">
                    <div class="h-px flex-1 bg-slate-300 dark:bg-gray-700"></div>
                    <div class="text-center">
                        <h4 class="text-sm md:text-base font-bold text-slate-900 dark:text-white uppercase tracking-wider">{{ $g['judul'] }}</h4>
                        @if($g['subjudul'] !== '')
                            <p class="text-xs text-slate-500 dark:text-gray-400">{{ $g['subjudul'] }}</p>
                        @endif
                    </div>
                    <div class="h-px flex-1 bg-slate-300 dark:bg-gray-700"></div>
                </div>

                <div class="grid grid-cols-[repeat(auto-fit,minmax(14rem,16rem))] justify-center gap-6">
                    @foreach($g['anggota'] as $anggota)
                        @include('partials.kartu-perangkat', ['p' => $anggota, 'tier' => 'staf'])
                    @endforeach
                </div>
            </div>
        @endforeach

    </div>
@else
    <div class="text-center py-12 bg-white dark:bg-gray-800/30 rounded-3xl border border-slate-200 dark:border-gray-800 shadow-sm">
        <p class="text-slate-500 dark:text-gray-400">Data perangkat desa belum tersedia saat ini.</p>
    </div>
@endif
