<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - Library</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        .fade-in {
            animation: fadeIn 0.6s ease-out forwards;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #e2e8f0;
            border-radius: 10px;
        }
    </style>
</head>
<body class="bg-[#F8FAFC] text-slate-800">

    <div class="flex min-h-screen">
        
        <aside class="hidden lg:flex w-72 bg-white border-r border-slate-100 flex-col p-6 sticky top-0 h-screen">
            <div class="flex items-center gap-3 px-2 mb-10">
                <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-blue-100">L</div>
                <span class="text-xl font-extrabold tracking-tight text-slate-900">Library</span>
            </div>

            <nav class="space-y-2 flex-1">
                <a href="#" class="flex items-center gap-3 px-4 py-3 bg-blue-50 text-blue-600 rounded-2xl font-bold transition-all">
                    <span>🏠</span> Dashboard
                </a>
                <a href="{{ route('books.catalog') }}" class="flex items-center gap-3 px-4 py-3 text-slate-500 hover:bg-slate-50 rounded-2xl font-semibold transition-all">
                    <span>📚</span> Koleksi Buku
                </a>
                <a href="{{ route('borrows.create') }}" class="flex items-center gap-3 px-4 py-3 text-slate-500 hover:bg-slate-50 rounded-2xl font-semibold transition-all">
                    <span>🔖</span> Peminjaman
                </a>
            </nav>

            <div class="mt-auto pt-6 border-t border-slate-50">

                <form action="{{ route('logout') }}" method="POST">
                        @csrf
                    <button type="submit" class="flex items-center gap-3 px-4 py-3 text-red-500 hover:bg-red-50 rounded-2xl font-bold transition-all">
                        <span>🚪</span> Logout
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 p-6 lg:p-10 max-w-7xl mx-auto w-full">
            
            <header class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10 fade-in">
                <div>
                    <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Hai, Siswa! 👋</h1>
                    <p class="text-slate-500 mt-1">Langkah kecil menuju mimpi,
Dimulai dari membaca hari ini.</p>
                </div>
                <div class="flex items-center gap-4">
                    <button class="p-3 bg-white border border-slate-100 rounded-2xl shadow-sm hover:bg-slate-50 transition">
                        🔔
                    </button>
                    <div class="flex items-center gap-3 pl-4 border-l border-slate-200">
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-bold text-slate-900 leading-none">alomanie imup</p>
                            <p class="text-xs text-slate-500 mt-1">NISN: 123456789</p>
                        </div>
                        <div class="w-12 h-12 bg-slate-200 rounded-2xl overflow-hidden border-2 border-white shadow-sm">
                            <img src="https://ui-avatars.com/api/?name=Alomanie+Imup&background=0D8ABC&color=fff" alt="Avatar">
                        </div>
                    </div>
                </div>
            </header>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10 fade-in" style="animation-delay: 0.1s;">
                <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-[0_10px_30px_rgba(0,0,0,0.02)] flex items-center gap-5 hover:translate-y-[-5px] transition-all duration-300">
                    <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center text-2xl">📖</div>
                    <div>
                        <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Dipinjam</p>
                        <h3 class="text-2xl font-black text-slate-900">15</h3>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-[0_10px_30px_rgba(0,0,0,0.02)] flex items-center gap-5 hover:translate-y-[-5px] transition-all duration-300">
                    <div class="w-14 h-14 bg-emerald-50 rounded-2xl flex items-center justify-center text-2xl">✅</div>
                    <div>
                        <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Selesai</p>
                        <h3 class="text-2xl font-black text-slate-900">20</h3>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-[0_10px_30px_rgba(0,0,0,0.02)] flex items-center gap-5 hover:translate-y-[-5px] transition-all duration-300">
                    <div class="w-14 h-14 bg-amber-50 rounded-2xl flex items-center justify-center text-2xl">⭐</div>
                    <div>
                        <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Poin</p>
                        <h3 class="text-2xl font-black text-slate-900">1,250</h3>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 fade-in" style="animation-delay: 0.2s;">
                
                <div class="lg:col-span-2 space-y-6">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-extrabold text-slate-900">Sedang Dibaca</h2>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-white p-4 rounded-[1.5rem] border border-slate-100 shadow-sm flex gap-4 group hover:border-blue-200 transition-all">
                            <div class="w-20 h-28 bg-slate-100 rounded-xl overflow-hidden shrink-0 shadow-inner">
                                <img src="{{ asset('img/dilan.jpeg') }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            </div>
                            <div class="flex flex-col justify-between py-1">
                                <div>
                                    <h4 class="font-bold text-slate-900 line-clamp-1 leading-tight">Dilan 1990</h4>
                                    <p class="text-xs text-slate-400 mt-1">Pidi Baiq</p>
                                </div>
                                <div class="mt-auto">
                                    <div class="flex justify-between text-[10px] font-bold text-slate-500 mb-1">
                                        <span>Progres</span>
                                        <span>65%</span>
                                    </div>
                                    <div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden">
                                        <div class="bg-blue-500 h-full w-[65%]" style="width: 65%;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-4 rounded-[1.5rem] border border-slate-100 shadow-sm flex gap-4 group hover:border-blue-200 transition-all">
                            <div class="w-20 h-28 bg-slate-100 rounded-xl overflow-hidden shrink-0 shadow-inner">
                                <img src="{{ asset('img/laskar pelangi.jpeg') }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            </div>
                            <div class="flex flex-col justify-between py-1">
                                <div>
                                    <h4 class="font-bold text-slate-900 line-clamp-1 leading-tight">Laskar Pelangi</h4>
                                    <p class="text-xs text-slate-400 mt-1">Andrea Hirata</p>
                                </div>
                                <div class="mt-auto">
                                    <div class="flex justify-between text-[10px] font-bold text-slate-500 mb-1">
                                        <span>Progres</span>
                                        <span>35%</span>
                                    </div>
                                    <div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden">
                                        <div class="bg-blue-500 h-full w-[20%]" style="width: 20%;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <h2 class="text-xl font-extrabold text-slate-900">Aktivitas Terbaru</h2>
                    <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm space-y-6">
                        <div class="flex gap-4">
                            <div class="w-2 h-2 rounded-full bg-blue-500 mt-2 shrink-0"></div>
                            <div>
                                <p class="text-sm font-bold text-slate-800">Berhasil meminjam buku</p>
                                <p class="text-xs text-slate-400 mt-1">2 jam yang lalu</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="w-2 h-2 rounded-full bg-emerald-500 mt-2 shrink-0"></div>
                            <div>
                                <p class="text-sm font-bold text-slate-800">Mengembalikan buku Fisika</p>
                                <p class="text-xs text-slate-400 mt-1">Kemarin, 14:00</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="w-2 h-2 rounded-full bg-amber-500 mt-2 shrink-0"></div>
                            <div>
                                <p class="text-sm font-bold text-slate-800">Mendapat lencana Pembaca Baru</p>
                                <p class="text-xs text-slate-400 mt-1">3 hari yang lalu</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </main>
    </div>

</body>
</html>