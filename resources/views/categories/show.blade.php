@extends('layouts.app')

@section('content')

<div class="max-w-2xl mx-auto py-16 px-4">
    <nav class="flex text-sm text-gray-400 mb-8 justify-center uppercase tracking-[0.2em] font-bold">
        <a href="{{ route('categories.index') }}" class="hover:text-blue-600 transition-colors">Kategori</a>
        <span class="mx-3 text-gray-300">/</span>
        <span class="text-gray-600">Arsip Detail</span>
    </nav>

    <div class="bg-white rounded-[3rem] shadow-2xl shadow-gray-200/60 border border-gray-100 overflow-hidden">
        <div class="bg-gradient-to-br from-blue-600 to-indigo-700 p-12 text-center relative overflow-hidden">
            <div class="absolute top-0 left-0 w-32 h-32 bg-white/10 rounded-full -ml-16 -mt-16 blur-2xl"></div>
            <div class="absolute bottom-0 right-0 w-24 h-24 bg-blue-400/20 rounded-full -mr-10 -mb-10 blur-xl"></div>
            
            <div class="relative z-10">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-white/20 backdrop-blur-md rounded-[2rem] mb-6 text-4xl shadow-inner">
                    📂
                </div>
                <h1 class="text-3xl font-black text-white tracking-tight uppercase">{{ $category->name }}</h1>
                <div class="mt-4 inline-flex items-center px-4 py-1.5 bg-white/10 backdrop-blur-sm rounded-full border border-white/20">
                    <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse mr-2"></span>
                    <span class="text-[10px] font-bold text-white uppercase tracking-widest">Kategori Aktif</span>
                </div>
            </div>
        </div>

        <div class="p-10 md:p-12 space-y-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="p-6 bg-gray-50 rounded-[2rem] border border-gray-100 transition-all hover:bg-white hover:shadow-lg hover:shadow-gray-100">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Nama Klasifikasi</p>
                    <p class="text-xl font-bold text-gray-800">{{ $category->name }}</p>
                </div>

                <div class="p-6 bg-gray-50 rounded-[2rem] border border-gray-100 transition-all hover:bg-white hover:shadow-lg hover:shadow-gray-100">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Waktu Terdaftar</p>
                    <p class="text-lg font-bold text-gray-800">{{ $category->created_at->format('d M Y, H:i') }}</p>
                </div>
            </div>

            <div class="pt-4">
                <p class="text-sm text-gray-500 leading-relaxed italic text-center px-6">
                    "Kategori ini digunakan untuk mengelompokkan koleksi buku perpustakaan agar memudahkan pencarian bagi seluruh anggota dan siswa."
                </p>
            </div>

            <div class="flex flex-col md:flex-row gap-4 pt-6">
                <a href="{{ route('categories.edit', $category->id) }}" 
                   class="flex-1 text-center py-4 bg-amber-500 hover:bg-amber-600 text-white font-black rounded-2xl shadow-lg shadow-amber-200 transition-all transform hover:-translate-y-1 text-sm uppercase tracking-widest">
                   Edit Kategori
                </a>
                
                <a href="{{ route('categories.index') }}" 
                   class="flex-1 text-center py-4 bg-gray-100 hover:bg-gray-200 text-gray-600 font-black rounded-2xl transition-all text-sm uppercase tracking-widest">
                   Kembali Ke Daftar
                </a>
            </div>
        </div>

        <div class="bg-gray-50/50 py-4 px-10 text-center border-t border-gray-100">
            <span class="text-[10px] font-bold text-gray-400 tracking-tighter italic uppercase">Informasi Terenkripsi & Terverifikasi Sistem</span>
        </div>
    </div>
</div>

@endsection