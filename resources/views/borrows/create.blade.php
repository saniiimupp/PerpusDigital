@extends('layouts.app')

@section('content')

<div class="max-w-2xl mx-auto">
    <nav class="flex mb-5" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3 text-sm text-slate-500 font-medium">
            <li class="inline-flex items-center">
                <a href="{{ route('borrows.index') }}" class="hover:text-indigo-600 transition">Data Peminjaman</a>
            </li>
            <li>
                <div class="flex items-center">
                    <i class="fas fa-chevron-right text-[10px] mx-2"></i>
                    <span class="text-slate-400">Buat Pinjaman Baru</span>
                </div>
            </li>
        </ol>
    </nav>

    <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/60 border border-slate-100 overflow-hidden">
        <div class="bg-indigo-600 p-8 text-white relative overflow-hidden">
            <div class="relative z-10">
                <h1 class="text-2xl font-bold flex items-center gap-3">
                    <i class="fas fa-calendar-plus"></i>
                    Formulir Peminjaman
                </h1>
                <p class="text-indigo-100 text-sm mt-1 opacity-80">Pastikan data peminjam dan buku sudah sesuai.</p>
            </div>
            <div class="absolute top-0 right-0 -mr-16 -mt-16 w-48 h-48 bg-white/10 rounded-full blur-3xl"></div>
        </div>

        <form method="POST" action="{{ route('borrows.store') }}" class="p-8 space-y-6">
            @csrf

            <div class="space-y-2">
                <label class="text-sm font-bold text-slate-700 ml-1">Nama Lengkap Peminjam</label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fas fa-user text-slate-400 group-focus-within:text-indigo-600 transition-colors"></i>
                    </div>
                    <input type="text" name="name" placeholder="Masukkan nama anggota..."
                        class="w-full bg-slate-50 border border-slate-200 text-slate-900 rounded-2xl py-3.5 pl-11 pr-4 focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:bg-white outline-none transition-all" required>
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-sm font-bold text-slate-700 ml-1">Pilih Koleksi Buku</label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fas fa-book text-slate-400 group-focus-within:text-indigo-600 transition-colors"></i>
                    </div>
                    <select name="book_id" 
                        class="w-full bg-slate-50 border border-slate-200 text-slate-900 rounded-2xl py-3.5 pl-11 pr-4 focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:bg-white outline-none transition-all appearance-none cursor-pointer">
                        <option value="" disabled selected>Cari judul buku di sini...</option>
                        @foreach ($books as $book)
                            <option value="{{ $book->id }}">{{ $book->title }} ({{ $book->author }})</option>
                        @endforeach
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-slate-400">
                        <i class="fas fa-chevron-down text-xs"></i>
                    </div>
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-sm font-bold text-slate-700 ml-1">Tanggal Mulai Pinjam</label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fas fa-calendar-day text-slate-400 group-focus-within:text-indigo-600 transition-colors"></i>
                    </div>
                    <input type="date" name="borrow_date" value="{{ date('Y-m-d') }}"
                        class="w-full bg-slate-50 border border-slate-200 text-slate-900 rounded-2xl py-3.5 pl-11 pr-4 focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:bg-white outline-none transition-all">
                </div>
                <p class="text-[11px] text-slate-400 ml-1 italic">* Default diatur untuk hari ini.</p>
            </div>

            <div class="pt-6 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('borrows.index') }}" class="text-sm font-bold text-slate-500 hover:text-slate-800 transition-colors">
                    Batal
                </a>
                <button type="submit" 
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-10 py-3.5 rounded-2xl font-bold transition-all shadow-xl shadow-indigo-200 hover:shadow-indigo-300 active:scale-95 flex items-center gap-2">
                    <i class="fas fa-check-circle"></i>
                    Konfirmasi Pinjaman
                </button>
            </div>
        </form>
    </div>
</div>

@endsection