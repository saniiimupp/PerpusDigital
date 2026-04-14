@extends('layouts.app')

@section('content')

<div class="max-w-4xl mx-auto">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <nav class="flex" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3 text-sm text-slate-500 font-medium">
                <li class="inline-flex items-center">
                    <a href="{{ route('books.index') }}" class="hover:text-indigo-600 transition flex items-center gap-2">
                        <i class="fas fa-arrow-left text-xs"></i> Koleksi
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-[10px] mx-2"></i>
                        <span class="text-slate-400 truncate max-w-[150px]">Detail Buku</span>
                    </div>
                </li>
            </ol>
        </nav>

        <div class="flex gap-2">
            <a href="{{ route('books.edit', $book->id) }}"
               class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white px-5 py-2.5 rounded-xl text-sm font-bold transition-all shadow-lg shadow-amber-100">
                <i class="fas fa-pen-to-square text-xs"></i> Edit Buku
            </a>
            <form action="{{ route('books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Hapus buku ini dari koleksi?')">
                @csrf
                @method('DELETE')
                <button class="inline-flex items-center gap-2 bg-white border border-red-100 text-red-500 hover:bg-red-50 px-5 py-2.5 rounded-xl text-sm font-bold transition-all">
                    <i class="fas fa-trash-can text-xs"></i> Hapus
                </button>
            </form>
        </div>
    </div>

    <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
        <div class="md:flex">
            <div class="md:w-1/3 bg-slate-50 p-8 flex flex-col items-center justify-center border-b md:border-b-0 md:border-r border-slate-100">
                <div class="w-48 h-64 bg-white rounded-2xl shadow-inner flex items-center justify-center border border-slate-200 relative">
                    <i class="fas fa-book text-6xl text-slate-200"></i>
                    <div class="absolute inset-x-4 bottom-4 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="w-2/3 h-full bg-indigo-500"></div>
                    </div>
                </div>
                <div class="mt-6 text-center">
                    <span class="inline-block px-4 py-1 rounded-full bg-indigo-50 text-indigo-600 text-[10px] font-black uppercase tracking-widest">
                        Digital Edition
                    </span>
                </div>
            </div>

            <div class="md:w-2/3 p-8 md:p-12">
                <div class="mb-8">
                    <h1 class="text-3xl md:text-4xl font-black text-slate-900 leading-tight mb-2">
                        {{ $book->title }}
                    </h1>
                    <p class="text-xl text-indigo-600 font-semibold italic">
                        {{ $book->author }}
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-8 mb-10">
                    <div class="space-y-1">
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Penerbit</p>
                        <p class="text-slate-700 font-medium flex items-center gap-2">
                            <i class="fas fa-building-columns text-slate-300 text-xs"></i>
                            {{ $book->publisher ?? 'N/A' }}
                        </p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Tahun Terbit</p>
                        <p class="text-slate-700 font-medium flex items-center gap-2">
                            <i class="fas fa-calendar text-slate-300 text-xs"></i>
                            {{ $book->year ?? 'N/A' }}
                        </p>
                    </div>
                </div>

                <div class="space-y-3">
                    <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2 uppercase tracking-wide">
                        <i class="fas fa-align-left text-indigo-500"></i> Sinopsis / Deskripsi
                    </h3>
                    <div class="p-6 bg-slate-50 rounded-2xl border border-slate-100">
                        <p class="text-slate-600 leading-relaxed italic">
                            {{ $book->description ?? 'Buku ini belum memiliki deskripsi tambahan.' }}
                        </p>
                    </div>
                </div>
                
               
            </div>
        </div>
    </div>
</div>

@endsection