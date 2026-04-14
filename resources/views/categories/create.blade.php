@extends('layouts.app')

@section('content')

<div class="max-w-xl mx-auto py-16 px-4">
    <div class="text-center mb-10">
        <div class="inline-flex items-center justify-center w-20 h-20 bg-blue-50 text-blue-600 rounded-[2rem] mb-6 shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
            </svg>
        </div>
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Buat Kategori Baru</h1>
        <p class="text-gray-500 mt-2">Definisikan kategori baru untuk mengorganisir koleksi buku perpustakaan.</p>
    </div>

    <div class="bg-white p-8 md:p-12 rounded-[2.5rem] shadow-2xl shadow-gray-200/50 border border-gray-100 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-32 h-32 bg-blue-50/50 rounded-full -mr-16 -mt-16"></div>

        <form action="{{ route('categories.store') }}" method="POST" class="relative z-10">
            @csrf

            <div class="mb-8">
                <label class="block text-sm font-bold text-gray-700 mb-3 ml-1 uppercase tracking-widest">Nama Kategori</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-5 flex items-center text-gray-400">
                        🏷️
                    </span>
                    <input type="text" name="name" required
                        class="w-full pl-12 pr-5 py-4 bg-gray-50 border border-transparent rounded-2xl focus:bg-white focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all outline-none text-gray-800 placeholder:text-gray-400 shadow-sm"
                        placeholder="Contoh: Teknologi, Fiksi, Sejarah...">
                </div>
            </div>

            <div class="flex flex-col gap-4">
                <button type="submit" 
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black py-5 rounded-2xl shadow-lg shadow-blue-200 transition-all transform hover:-translate-y-1 active:scale-[0.98] tracking-wider uppercase text-sm">
                    Simpan Kategori
                </button>
                
                <a href="{{ route('categories.index') }}" 
                   class="w-full text-center py-4 text-gray-400 font-bold hover:text-gray-600 transition-colors text-sm uppercase tracking-widest">
                    Batal & Kembali
                </a>
            </div>
        </form>
    </div>

    <p class="text-center mt-8 text-xs text-gray-400 leading-relaxed max-w-xs mx-auto">
        Kategori yang Anda buat akan langsung muncul di katalog siswa dan menu input buku.
    </p>
</div>

@endsection