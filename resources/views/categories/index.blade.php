@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto py-10 px-4">
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">🏷️ Manajemen Kategori</h1>
            <p class="text-gray-500 mt-1">Kelompokkan koleksi buku Anda agar lebih mudah ditemukan oleh siswa.</p>
        </div>

        <a href="{{ route('categories.create') }}"
            class="inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white font-bold px-4 py-2 rounded-xl shadow-md shadow-blue-100 transition-all transform hover:-translate-y-0.5 active:scale-95 text-xs">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
            Tambah Kategori
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 flex items-center p-4 bg-green-50 border-l-4 border-green-500 rounded-r-2xl shadow-sm">
            <span class="text-xl mr-3">✅</span>
            <p class="text-green-800 font-bold text-sm">{{ session('success') }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($categories as $category)
            <div class="group bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm hover:shadow-xl hover:border-blue-100 transition-all duration-300">
                <div class="flex flex-col h-full">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-xl group-hover:bg-blue-600 group-hover:text-white transition-all">
                            📂
                        </div>
                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest bg-gray-50 px-3 py-1 rounded-full">Katalog</span>
                    </div>

                    <div class="mb-6 flex-grow">
                        <h2 class="text-xl font-bold text-gray-800 group-hover:text-blue-600 transition-colors">
                            {{ $category->name }}
                        </h2>
                        <p class="text-xs text-gray-400 mt-1 italic">ID Kategori: #CAT-{{ $category->id }}</p>
                    </div>

                    <div class="flex items-center gap-2 pt-4 border-t border-gray-50">
                        <a href="{{ route('categories.show', $category->id) }}"
                           class="flex-1 text-center py-2 bg-green-50 text-green-600 font-bold text-xs rounded-xl hover:bg-green-100 transition-all">
                           DETAIL
                        </a>

                        <a href="{{ route('categories.edit', $category->id) }}"
                           class="flex-1 text-center py-2 bg-amber-50 text-amber-600 font-bold text-xs rounded-xl hover:bg-amber-100 transition-all">
                           EDIT
                        </a>

                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Hapus kategori ini?')" 
                                    class="p-2 bg-red-50 text-red-600 rounded-xl hover:bg-red-100 transition-all">
                                🗑️
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-20 bg-white rounded-[2.5rem] border-2 border-dashed border-gray-100 flex flex-col items-center">
                <span class="text-6xl mb-4 grayscale opacity-30">📂</span>
                <h3 class="text-xl font-bold text-gray-400">Belum ada kategori tersedia</h3>
                <p class="text-gray-400 text-sm mt-1">Silakan tambahkan kategori buku pertama Anda.</p>
            </div>
        @endforelse
    </div>
</div>

@endsection