@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto py-10 px-4">
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">📚 Koleksi Pustaka</h1>
            <p class="text-gray-500 mt-1">Jelajahi dan kelola ribuan pengetahuan dalam satu genggaman.</p>
        </div>

        <a href="{{ route('books.create') }}"
           class="inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white font-bold px-4 py-2.5 rounded-xl shadow-md shadow-blue-200 transition-all transform hover:-translate-y-0.5 active:scale-95 text-xs">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Buku
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
        @forelse ($books as $book)
            <div class="group bg-white rounded-[2rem] border border-gray-100 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 overflow-hidden">
                
                {{-- COVER SECTION --}}
                <div class="relative aspect-[3/4] overflow-hidden">
                    @if($book->cover)
                        <img src="{{ asset('storage/' . $book->cover) }}"
                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-gray-100 to-gray-200 flex flex-col items-center justify-center">
                            <span class="text-4xl mb-2">📖</span>
                            <span class="text-gray-400 text-xs font-bold uppercase tracking-widest">No Cover</span>
                        </div>
                    @endif
                    
                    <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full shadow-sm">
                        <span class="text-[10px] font-black text-gray-700">{{ $book->year }}</span>
                    </div>
                </div>

                {{-- CONTENT SECTION --}}
                <div class="p-6">
                    <div class="mb-4">
                        <h2 class="font-black text-gray-800 text-lg leading-tight line-clamp-1 group-hover:text-blue-600 transition-colors" title="{{ $book->title }}">
                            {{ $book->title }}
                        </h2>
                        <p class="text-sm text-blue-500 font-semibold mt-1">{{ $book->author }}</p>
                    </div>

                    {{-- ACTION BUTTONS --}}
                    <div class="grid grid-cols-3 gap-2 pt-4 border-t border-gray-50">
                        <a href="{{ route('books.show', $book->id) }}"
                           class="flex items-center justify-center py-2 bg-green-50 text-green-600 rounded-lg hover:bg-green-600 hover:text-white transition-all text-[10px] font-bold uppercase">
                           Detail
                        </a>

                        <a href="{{ route('books.edit', $book->id) }}"
                           class="flex items-center justify-center py-2 bg-amber-50 text-amber-600 rounded-lg hover:bg-amber-600 hover:text-white transition-all text-[10px] font-bold uppercase">
                           Edit
                        </a>

                        <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="w-full">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Hapus buku ini?')" 
                                    class="w-full flex items-center justify-center py-2 bg-red-50 text-red-500 rounded-lg hover:bg-red-500 hover:text-white transition-all text-[10px] font-bold uppercase">
                                🗑️
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-20 bg-white rounded-[3rem] border-2 border-dashed border-gray-100 flex flex-col items-center">
                <span class="text-6xl mb-4">📭</span>
                <h3 class="text-xl font-bold text-gray-400">Rak buku masih kosong</h3>
                <p class="text-gray-400 text-sm mt-1">Mulai isi perpustakaan dengan menambahkan buku baru.</p>
            </div>
        @endforelse
    </div>
</div>

@endsection