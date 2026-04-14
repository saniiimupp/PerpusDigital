@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#F8FAFC] py-12 px-6 relative overflow-hidden">
    
    {{-- Dekorasi Latar Belakang (Blobs) --}}
    <div class="absolute top-0 -right-20 w-96 h-96 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-blob"></div>
    <div class="absolute bottom-20 -left-20 w-96 h-96 bg-indigo-100 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-blob" style="animation-delay: 2s;"></div>

    <div class="max-w-7xl mx-auto relative z-10">
        
       {{-- HEADER & SEARCH BAR --}}
<div class="max-w-2xl mx-auto text-center mb-16 animate-fade-in">
    <h1 class="text-5xl font-black text-slate-900 tracking-tight mb-4">
        <span class="text-blue-600">Library</span>Katalog
    </h1>
    
    {{-- Form Pencarian --}}
    <form action="{{ route('books.index') }}" method="GET" class="relative group mt-8">
        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
            <span class="text-xl group-focus-within:scale-110 transition-transform">🔍</span>
        </div>
        <input type="text" name="search" value="{{ request('search') }}" 
            placeholder="Cari judul buku atau penulis..." 
            class="w-full pl-14 pr-32 py-5 bg-white border border-slate-100 rounded-[2rem] shadow-sm outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-400 transition-all text-slate-700 font-medium placeholder:text-slate-300">
        
        <button type="submit" 
            class="absolute right-2 top-2 bottom-2 px-8 bg-slate-900 text-white font-bold rounded-[1.5rem] hover:bg-blue-600 transition-all active:scale-95 shadow-lg shadow-slate-200">
            Cari
        </button>
    </form>

    @if(request('search'))
        <p class="mt-4 text-sm text-slate-400 font-medium">
            Menampilkan hasil untuk: <span class="text-blue-600 font-bold">"{{ request('search') }}"</span> 
            <a href="{{ route('books.index') }}" class="ml-2 text-red-400 hover:underline italic">× Hapus Filter</a>
        </p>
    @endif
</div>

        {{-- GRID KATALOG --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-8">

            @forelse ($books as $book)
                <div class="animate-card-fade-in" style="animation-delay: {{ $loop->index * 0.1 }}s">
                    <a href="{{ route('books.show', $book->id) }}" class="group block">
                        <div class="bg-white rounded-[2rem] overflow-hidden shadow-[0_10px_30px_rgba(0,0,0,0.03)] border border-slate-100 transition-all duration-500 hover:shadow-[0_30px_60px_rgba(0,0,0,0.08)] hover:-translate-y-3">
                            
                            {{-- COVER DENGAN OVERLAY --}}
                            <div class="aspect-[3/4] overflow-hidden relative">
                                @if($book->cover)
                                    <img src="{{ asset('storage/' . $book->cover) }}"
                                         class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700">
                                @else
                                    <div class="w-full h-full bg-slate-100 flex flex-col items-center justify-center">
                                        <span class="text-4xl mb-2">📖</span>
                                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">No Cover</span>
                                    </div>
                                @endif
                                
                                {{-- Badge Tahun di Atas Gambar --}}
                                <div class="absolute top-4 left-4">
                                    <span class="bg-white/90 backdrop-blur-md px-3 py-1 rounded-full text-[10px] font-black text-slate-800 shadow-sm">
                                        {{ $book->year }}
                                    </span>
                                </div>
                            </div>

                            {{-- INFO BUKU --}}
                            <div class="p-5">
                                <h2 class="text-sm font-extrabold text-slate-900 line-clamp-1 group-hover:text-blue-600 transition-colors leading-tight mb-1">
                                    {{ $book->title }}
                                </h2>

                                <p class="text-[11px] text-slate-400 font-bold uppercase tracking-tighter italic">
                                    {{ $book->author }}
                                </p>
                                
                                <div class="flex items-center justify-between mt-4">
                                    <span class="text-[10px] font-black text-blue-500 uppercase tracking-widest">Detail</span>
                                    <div class="w-6 h-6 rounded-full bg-blue-50 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-span-full flex flex-col items-center justify-center py-24 animate-fade-in">
                    <div class="text-6xl mb-4">empty 😶‍🌫️</div>
                    <p class="text-slate-400 font-bold tracking-widest uppercase text-sm">Belum ada buku di rak kami</p>
                    <a href="{{ route('books.create') }}" class="mt-6 text-blue-600 font-bold hover:underline">Tambah Sekarang</a>
                </div>
            @endforelse

        </div>

    </div>
</div>

<style>
    /* Animasi Latar Belakang Bergerak */
    @keyframes blob {
        0% { transform: translate(0px, 0px) scale(1); }
        33% { transform: translate(30px, -50px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
        100% { transform: translate(0px, 0px) scale(1); }
    }
    .animate-blob {
        animation: blob 7s infinite alternate;
    }

    /* Animasi Masuk */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in {
        animation: fadeInUp 0.8s ease-out forwards;
    }
    .animate-card-fade-in {
        opacity: 0;
        animation: fadeInUp 0.6s ease-out forwards;
    }
</style>
@endsection