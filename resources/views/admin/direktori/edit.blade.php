@extends('layouts.admin')
@section('title', 'Edit Direktori')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.direktori.index') }}" class="text-sm text-slate-500 hover:text-slate-800 dark:text-gray-400 dark:hover:text-white font-medium">&larr; Kembali ke daftar direktori</a>
    <h2 class="text-2xl font-bold text-slate-800 dark:text-white mt-3 mb-1">Edit Data Direktori</h2>
</div>

@if($errors->any())
    <div class="bg-rose-500/10 border border-rose-500/30 text-rose-700 dark:text-rose-400 p-4 rounded-xl mb-6 text-sm">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="bg-white dark:bg-gray-900 border border-slate-200 dark:border-gray-800 rounded-xl p-6 shadow-sm">
    <form action="{{ route('admin.direktori.update', $direktori->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')
        @include('admin.direktori._form', ['d' => $direktori])
        <div class="flex items-center gap-3 pt-2">
            <button type="submit"
                class="bg-secondary-gradient hover:opacity-95 text-white px-5 py-2.5 rounded-lg font-semibold shadow-md transition">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.direktori.index') }}" class="text-sm text-slate-500 hover:text-slate-800 dark:text-gray-400 dark:hover:text-white font-medium">Batal</a>
        </div>
    </form>
</div>
@endsection
