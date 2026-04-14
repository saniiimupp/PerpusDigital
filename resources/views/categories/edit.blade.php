@extends('layouts.app')

@section('content')

<div class="max-w-xl mx-auto py-16 px-4">
    <nav class="flex text-sm text-gray-400 mb-6 justify-center uppercase tracking-[0.2em] font-bold">
        <a href="{{ route('categories.index') }}" class="hover:text-amber-600 transition-colors">Kategori</a>
        <span class="mx-3 text-gray-300">/</span>
        <span class="text-gray-600">Edit Mode</span>
    </nav>

    <div class="text-center mb-10">
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Perbarui Kategori</h1>
        <p class="text-gray-500 mt-2 italic">Mengubah detail klasifikasi untuk koleksi buku Anda.</p>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-gray-200/50 border border-gray-100 overflow-hidden relative">
        <div class="h-2 bg-amber-400 w-full"></div>

        <form action="{{ route('categories.update', $category->id) }}" method="POST" class="p-10 md:p-12">
            @csrf
            @method('PUT')

            <div class="mb-8">
                <label class="block text-sm font-black text-gray-700 mb-3 ml-1 uppercase tracking-widest">
                    Identitas Kategori
                </label>
                <div class="relative group">
                    <span class="absolute inset-y-0 left-0 pl-5 flex items-center text-xl group-focus-within:scale-110 transition-transform">
                        ✏️
                    </span>
                    <input type="text" name="name" value="{{ $category->name }}" required
                        class="w-full pl-14 pr-6 py-4 bg-gray-50 border border-transparent rounded-2xl focus:bg-white focus:ring-4 focus:ring-amber-100 focus:border-amber-400 transition-all outline-none text-gray-800 font-medium shadow-sm"
                        placeholder="Nama Kategori">
                </div>
                <p class="mt-3 ml-1 text-[10px] text-gray-400 font-bold uppercase tracking-tight">
                    ID Referensi: #CAT-{{ $category->id }}
                </p>
            </div>

            <div class="flex flex-col gap-3">
                <button type="submit" 
                    class="w-full bg-amber-500 hover:bg-amber-600 text-white font-black py-5 rounded-2xl shadow-lg shadow-amber-200 transition-all transform hover:-translate-y-1 active:scale-[0.98] tracking-wider uppercase text-sm">
                    Simpan Perubahan
                </button>
                
                <a href="{{ route('categories.index') }}" 
                   class="w-full text-center py-4 text-gray-400 font-bold hover:text-amber-600 transition-colors text-sm uppercase tracking-widest">
                    Batalkan Edit
                </a>
            </div>
        </form>
    </div>

    <div class="mt-12 flex justify-center opacity-20">
        <div class="h-1 w-12 bg-gray-300 rounded-full"></div>
    </div>
</div>

@endsection