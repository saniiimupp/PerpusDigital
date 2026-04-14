@extends('layouts.app')

@section('content')

<div class="max-w-2xl mx-auto">
    <nav class="flex mb-5" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3 text-sm text-slate-500 font-medium">
            <li class="inline-flex items-center">
                <a href="{{ route('books.index') }}" class="hover:text-indigo-600 transition">Koleksi Buku</a>
            </li>
            <li>
                <div class="flex items-center">
                    <i class="fas fa-chevron-right text-[10px] mx-2"></i>
                    <span class="text-slate-400">Edit Data</span>
                </div>
            </li>
        </ol>
    </nav>

    <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
        <div class="bg-amber-500 px-8 py-6">
            <h1 class="text-2xl font-bold text-white flex items-center gap-3">
                <i class="fas fa-pen-to-square"></i>
                Perbarui Informasi Buku
            </h1>
            <p class="text-amber-50 mt-1 text-sm opacity-90">Mengubah data buku: <span class="font-bold italic">"{{ $book->title }}"</span></p>
        </div>

        <form method="POST" action="{{ route('books.update', $book->id) }}" class="p-8 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid md:grid-cols-2 gap-6">
                <div class="md:col-span-2 space-y-2">
                    <label class="text-sm font-bold text-slate-700 ml-1">Judul Buku</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-heading text-slate-400 group-focus-within:text-amber-500 transition-colors"></i>
                        </div>
                        <input type="text" name="title" value="{{ $book->title }}" placeholder="Judul"
                            class="w-full bg-slate-50 border border-slate-200 text-slate-900 rounded-xl py-3 pl-11 pr-4 focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 focus:bg-white outline-none transition-all" required>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700 ml-1">Penulis</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-user-pen text-slate-400 group-focus-within:text-amber-500 transition-colors"></i>
                        </div>
                        <input type="text" name="author" value="{{ $book->author }}" placeholder="Penulis"
                            class="w-full bg-slate-50 border border-slate-200 text-slate-900 rounded-xl py-3 pl-11 pr-4 focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 focus:bg-white outline-none transition-all" required>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700 ml-1">Penerbit</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-building-columns text-slate-400 group-focus-within:text-amber-500 transition-colors"></i>
                        </div>
                        <input type="text" name="publisher" value="{{ $book->publisher }}" placeholder="Penerbit"
                            class="w-full bg-slate-50 border border-slate-200 text-slate-900 rounded-xl py-3 pl-11 pr-4 focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 focus:bg-white outline-none transition-all">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700 ml-1">Tahun Terbit</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-calendar-check text-slate-400 group-focus-within:text-amber-500 transition-colors"></i>
                        </div>
                        <input type="number" name="year" value="{{ $book->year }}" placeholder="Tahun"
                            class="w-full bg-slate-50 border border-slate-200 text-slate-900 rounded-xl py-3 pl-11 pr-4 focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 focus:bg-white outline-none transition-all">
                    </div>
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-sm font-bold text-slate-700 ml-1">Deskripsi Singkat</label>
                <textarea name="description" rows="4" 
                    class="w-full bg-slate-50 border border-slate-200 text-slate-900 rounded-xl py-3 px-4 focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 focus:bg-white outline-none transition-all resize-none">{{ $book->description }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-50">
                <a href="{{ route('books.index') }}" 
                   class="px-6 py-3 rounded-xl text-sm font-bold text-slate-600 hover:bg-slate-100 transition-colors">
                    Batal
                </a>
                <button type="submit" 
                        class="bg-amber-500 hover:bg-amber-600 text-white px-8 py-3 rounded-xl font-bold transition-all shadow-lg shadow-amber-200 active:scale-95 flex items-center gap-2">
                    <i class="fas fa-save"></i>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@endsection