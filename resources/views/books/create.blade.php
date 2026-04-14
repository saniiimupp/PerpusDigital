@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#F8FAFC] py-12 px-4 flex items-center justify-center relative overflow-hidden">
    
    {{-- Elemen Dekorasi Latar Belakang --}}
    <div class="absolute top-0 -left-10 w-72 h-72 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob"></div>
    <div class="absolute bottom-0 -right-10 w-72 h-72 bg-emerald-100 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob"></div>

    <div class="w-full max-w-[550px] relative z-10">
        
        <div class="text-center mb-8">
            <h1 class="text-4xl font-black text-slate-900 tracking-tight">Tambah Koleksi</h1>
            <p class="text-slate-500 font-medium mt-2">Lengkapi data untuk menambahkan buku baru ke <span class="text-blue-600 font-extrabold italic">LibroDash</span></p>
        </div>

        <div class="bg-white/80 backdrop-blur-xl p-8 md:p-10 rounded-[2.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.04)] border border-white relative">
            
            {{-- Garis Aksen Atas --}}
            <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-blue-500 to-emerald-500 rounded-t-[2.5rem]"></div>

            <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                {{-- Input Judul --}}
                <div class="group">
                    <label class="block text-xs font-extrabold text-slate-400 uppercase tracking-widest mb-2 ml-2">Judul Buku</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-xl">📚</span>
                        <input type="text" name="title" placeholder="Apa judul bukunya?" required
                            class="w-full pl-12 pr-4 py-4 bg-slate-50/50 border border-slate-100 rounded-[1.5rem] focus:bg-white focus:ring-4 focus:ring-blue-100/50 focus:border-blue-500 transition-all outline-none text-slate-800 placeholder:text-slate-300 font-medium">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Input Penulis --}}
                    <div class="group">
                        <label class="block text-xs font-extrabold text-slate-400 uppercase tracking-widest mb-2 ml-2">Penulis</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-xl">✍️</span>
                            <input type="text" name="author" placeholder="Nama penulis" required
                                class="w-full pl-12 pr-4 py-4 bg-slate-50/50 border border-slate-100 rounded-[1.5rem] focus:bg-white focus:ring-4 focus:ring-blue-100/50 focus:border-blue-500 transition-all outline-none text-slate-800 placeholder:text-slate-300 font-medium text-sm">
                        </div>
                    </div>

                    {{-- Input Tahun --}}
                    <div class="group">
                        <label class="block text-xs font-extrabold text-slate-400 uppercase tracking-widest mb-2 ml-2">Tahun Terbit</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-xl">📅</span>
                            <input type="number" name="year" placeholder="Contoh: 2024" required
                                class="w-full pl-12 pr-4 py-4 bg-slate-50/50 border border-slate-100 rounded-[1.5rem] focus:bg-white focus:ring-4 focus:ring-blue-100/50 focus:border-blue-500 transition-all outline-none text-slate-800 placeholder:text-slate-300 font-medium text-sm">
                        </div>
                    </div>
                </div>

                {{-- Input Cover --}}
               <div class="group">
    <label class="block text-xs font-extrabold text-slate-400 uppercase tracking-widest mb-2 ml-2">Sampul Buku</label>
    
    {{-- Area Klik untuk Upload --}}
    <div onclick="document.getElementById('file-upload').click()" 
         class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-slate-100 border-dashed rounded-[1.5rem] bg-slate-50/30 hover:bg-white hover:border-blue-400 hover:shadow-xl hover:shadow-blue-50 transition-all cursor-pointer relative group/upload">
        
        <div class="space-y-2 text-center">
            <div class="text-4xl group-hover/upload:scale-110 transition-transform duration-300">🖼️</div>
            <div class="flex flex-col text-sm text-slate-600">
                <span class="font-bold text-blue-600 group-hover/upload:text-blue-700">Pilih File Sampul</span>
                <p class="text-xs text-slate-400 font-medium mt-1">atau tarik gambar ke sini</p>
            </div>
            <p id="file-name" class="text-[10px] text-emerald-500 font-bold italic mt-2"></p>
        </div>

        {{-- Input File Asli (Tetap Tersembunyi) --}}
        <input id="file-upload" name="cover" type="file" class="hidden" onchange="showFileName(this)">
    </div>
</div>

                <div class="flex gap-4 pt-4">
                    <a href="/admin/dashboard" class="flex-1 text-center py-4 rounded-[1.5rem] bg-slate-100 text-slate-500 font-bold hover:bg-slate-200 transition-all active:scale-[0.98]">
                        Batal
                    </a>
                    <button type="submit" 
                        class="flex-[2] bg-slate-900 hover:bg-blue-600 text-white font-bold py-4 rounded-[1.5rem] shadow-xl shadow-slate-200 hover:shadow-blue-200 transition-all transform hover:-translate-y-1 active:scale-[0.95] flex items-center justify-center gap-2">
                        <span>Simpan Koleksi</span>
                        <span>✨</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    @keyframes blob {
        0% { transform: translate(0px, 0px) scale(1); }
        33% { transform: translate(30px, -50px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
        100% { transform: translate(0px, 0px) scale(1); }
    }
    .animate-blob { animation: blob 7s infinite alternate; }
</style>
@endsection