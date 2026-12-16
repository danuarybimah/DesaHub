@extends('layouts.admin')
@section('title', 'Detail Pengaduan')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.pengaduan.index') }}" class="text-sm text-slate-500 hover:text-slate-800 dark:text-gray-400 dark:hover:text-white font-medium">&larr; Kembali ke daftar pengaduan</a>
    <h2 class="text-2xl font-bold text-slate-800 dark:text-white mt-3 mb-1">{{ $pengaduan->judul }}</h2>
    <p class="text-xs font-mono text-slate-500 dark:text-gray-400">{{ $pengaduan->kode }}</p>
</div>

@if(session('success'))
    <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-700 dark:text-emerald-400 p-4 rounded-xl mb-6 text-sm">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="bg-rose-500/10 border border-rose-500/30 text-rose-700 dark:text-rose-400 p-4 rounded-xl mb-6 text-sm">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="bg-white dark:bg-gray-900 border border-slate-200 dark:border-gray-800 rounded-xl p-6 mb-6 shadow-sm">
    <dl class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm mb-6">
        <div>
            <dt class="text-xs text-slate-500 dark:text-gray-400 mb-1">Kategori</dt>
            <dd class="font-semibold text-slate-800 dark:text-white">{{ $pengaduan->label_kategori }}</dd>
        </div>
        <div>
            <dt class="text-xs text-slate-500 dark:text-gray-400 mb-1">Lokasi</dt>
            <dd class="font-semibold text-slate-800 dark:text-white">{{ $pengaduan->lokasi ?: '-' }}</dd>
        </div>
        <div>
            <dt class="text-xs text-slate-500 dark:text-gray-400 mb-1">Dikirim</dt>
            <dd class="font-semibold text-slate-800 dark:text-white">{{ $pengaduan->created_at->format('d M Y, H:i') }}</dd>
        </div>
    </dl>
    <h3 class="text-sm font-semibold text-slate-800 dark:text-white mb-2">Isi Laporan</h3>
    <div class="text-slate-700 dark:text-gray-300 text-sm leading-relaxed">
        {!! nl2br(e($pengaduan->isi)) !!}
    </div>
</div>

<div class="bg-white dark:bg-gray-900 border border-slate-200 dark:border-gray-800 rounded-xl p-6 shadow-sm">
    <h3 class="text-base font-semibold text-slate-800 dark:text-white mb-4">Tindak Lanjut</h3>
    <form action="{{ route('admin.pengaduan.update', $pengaduan->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Status</label>
            <select name="status" required
                class="w-full bg-slate-50 dark:bg-gray-800 border border-slate-300 dark:border-gray-700 text-slate-800 dark:text-white rounded-lg p-2.5 outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
                @foreach(\App\Models\Pengaduan::STATUS as $s)
                    <option value="{{ $s }}" {{ old('status', $pengaduan->status) === $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Tanggapan untuk pelapor</label>
            <textarea name="tanggapan" rows="5" placeholder="Tulis tanggapan atau tindak lanjut. Pelapor dapat membacanya lewat kode laporan."
                class="w-full bg-slate-50 dark:bg-gray-800 border border-slate-300 dark:border-gray-700 text-slate-800 dark:text-white rounded-lg p-2.5 outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">{{ old('tanggapan', $pengaduan->tanggapan) }}</textarea>
            <p class="text-xs text-slate-400 dark:text-gray-500 mt-1">Tanggapan ini tampil publik bagi siapa pun yang memiliki kode laporan. Jangan menulis data pribadi.</p>
        </div>
        <button type="submit"
            class="bg-secondary-gradient hover:opacity-95 text-white px-5 py-2.5 rounded-lg font-semibold shadow-md transition">
            Simpan
        </button>
    </form>
</div>
@endsection
