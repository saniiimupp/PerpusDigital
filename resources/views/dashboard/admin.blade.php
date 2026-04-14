<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library - Dashboard Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#F9FAFB]">

    <div class="flex min-h-screen">
        
        <aside class="w-72 bg-white border-r border-gray-100 hidden lg:flex flex-col fixed h-full z-20">
            <div class="p-8">
                <div class="flex items-center gap-3 text-blue-600">
                    <div class="bg-blue-600 p-2.5 rounded-2xl shadow-lg shadow-blue-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <span class="text-2xl font-extrabold text-gray-900 tracking-tight">Library</span>
                </div>
            </div>

            <nav class="flex-1 px-6 space-y-2">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-4 ml-4">Main Menu</p>
                
                <a href="#" class="flex items-center gap-4 px-4 py-3.5 bg-blue-50 text-blue-600 rounded-2xl font-bold transition-all">
                    <span class="text-xl">📊</span> Dashboard
                </a>
                
                <a href="{{ route('members.index') }}" class="flex items-center gap-4 px-4 py-3.5 text-gray-500 hover:bg-gray-50 hover:text-blue-600 rounded-2xl font-semibold transition-all group">
                    <span class="group-hover:scale-110 transition-transform">👤</span> Anggota
                </a>

                <a href="{{ route('books.catalog') }}" class="flex items-center gap-4 px-4 py-3.5 text-gray-500 hover:bg-gray-50 hover:text-blue-600 rounded-2xl font-semibold transition-all group">
                    <span class="group-hover:scale-110 transition-transform">📚</span> Koleksi Buku
                </a>
            </nav>

            <div class="p-6">
                <div class="bg-gradient-to-br from-gray-900 to-gray-800 rounded-3xl p-5 shadow-xl">
                    <p class="text-blue-400 text-xs font-bold uppercase tracking-widest">Admin Status</p>
                    <p class="text-white font-bold mt-1">Super Administrator</p>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                    <button class="mt-4 w-full py-2 bg-white/10 hover:bg-white/20 text-white text-xs font-bold rounded-xl transition-all">Logout</button>
                </div>
            </div>
        </aside>

        <main class="flex-1 lg:ml-72 transition-all">
            
            <header class="h-24 px-10 flex items-center justify-between bg-white/70 backdrop-blur-md border-b border-gray-100 sticky top-0 z-10">
                <div>
                    <h2 class="text-sm font-bold text-gray-400 uppercase tracking-[0.1em]">Selamat Datang</h2>
                    <p class="text-xl font-extrabold text-gray-800">Halo, Admin Perpus! 👋</p>
                </div>

                <div class="flex items-center gap-6">
                    <div class="hidden md:flex items-center bg-gray-100 px-4 py-2 rounded-2xl border border-gray-200">
                        
                       
                    <div class="h-12 w-12 bg-blue-100 rounded-2xl border-2 border-white shadow-sm flex items-center justify-center text-xl">
                        👨‍💻
                    </div>
                </div>
            </header>

           <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    
    {{-- Card 1: TOTAL BUKU --}}
    <div class="bg-white p-6 rounded-[2rem] border border-slate-50 shadow-sm flex flex-col items-center text-center">
        <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center mb-4 text-xl">📚</div>
        <h3 class="text-3xl font-black text-slate-900">{{ $totalBuku }}</h3>
        <p class="text-slate-400 text-[10px] font-bold uppercase tracking-widest mt-1">Total Buku</p>
    </div>

    {{-- Card 2: PEMINJAMAN --}}
    <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm flex flex-col items-center text-center">
        <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center mb-4 text-xl">🔄</div>
        <h3 class="text-3xl font-black text-slate-900">{{ $totalPeminjaman }}</h3>
        <p class="text-slate-400 text-[10px] font-bold uppercase tracking-widest mt-1">Peminjaman</p>
    </div>

    {{-- Card 3: DIPINJAM --}}
    <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm flex flex-col items-center text-center">
        <div class="w-12 h-12 bg-amber-50 rounded-2xl flex items-center justify-center mb-4 text-xl">⏳</div>
        <h3 class="text-3xl font-black text-slate-900">{{ $sedangDipinjam }}</h3>
        <p class="text-slate-400 text-[10px] font-bold uppercase tracking-widest mt-1">Dipinjam</p>
    </div>

    {{-- Card 4: KEMBALI --}}
    <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm flex flex-col items-center text-center">
        <div class="w-12 h-12 bg-emerald-50 rounded-2xl flex items-center justify-center mb-4 text-xl">✅</div>
        <h3 class="text-3xl font-black text-slate-900">{{ $telahKembali }}</h3>
        <p class="text-slate-400 text-[10px] font-bold uppercase tracking-widest mt-1">Kembali</p>
    </div>

</div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                    
                    <div class="lg:col-span-1 space-y-6">
                        <h3 class="text-2xl font-extrabold text-gray-900 tracking-tight">Aksi Cepat</h3>
                        <div class="grid grid-cols-1 gap-4">
                            <a href="{{ route('members.create') }}" class="group p-6 bg-white border border-gray-100 rounded-[1.5rem] flex items-center gap-5 hover:border-blue-500 hover:shadow-xl hover:shadow-blue-500/5 transition-all">
                                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-xl group-hover:bg-blue-600 group-hover:text-white transition-all">👤</div>
                                <div>
                                    <p class="font-bold text-gray-800">Tambah Anggota</p>
                                    <p class="text-xs text-gray-400">Registrasi member baru</p>
                                </div>
                            </a>

                            <a href="{{ route('books.index') }}" class="group p-6 bg-white border border-gray-100 rounded-[1.5rem] flex items-center gap-5 hover:border-indigo-500 hover:shadow-xl hover:shadow-indigo-500/5 transition-all">
                                <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center text-xl group-hover:bg-indigo-600 group-hover:text-white transition-all">📖</div>
                                <div>
                                    <p class="font-bold text-gray-800">Input Buku</p>
                                    <p class="text-xs text-gray-400">Tambah koleksi pustaka</p>
                                </div>
                            </a>
                        </div>
                    </div>

                    <div class="lg:col-span-2">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-2xl font-extrabold text-gray-900 tracking-tight">Anggota Baru</h3>
                            <a href="{{ route('members.index') }}" class="text-sm font-bold text-blue-600 hover:underline">Lihat Semua →</a>
                        </div>
                        
                        <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm overflow-hidden">
                            <table class="w-full text-left border-collapse">
                                <thead class="bg-gray-50/50">
                                    <tr>
                                        <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">Nama</th>
                                        <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">Email</th>
                                        <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase tracking-widest text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    {{-- Contoh Row Statis (Nanti looping dari $members) --}}
                                    <tr class="hover:bg-gray-50/50 transition-colors">
                                        <td class="px-6 py-4 font-bold text-gray-700">sanii</td>
                                        <td class="px-6 py-4 text-gray-500 text-sm">sanz@gmail.com</td>
                                        <td class="px-6 py-4 text-right">
                                            <button class="text-blue-600 font-bold text-xs hover:text-blue-800 tracking-tighter">LIHAT DETAIL</button>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-gray-50/50 transition-colors">
                                        <td class="px-6 py-4 font-bold text-gray-700">cacaa</td>
                                        <td class="px-6 py-4 text-gray-500 text-sm">caa@gmail.com</td>
                                        <td class="px-6 py-4 text-right">
                                            <button class="text-blue-600 font-bold text-xs hover:text-blue-800 tracking-tighter">LIHAT DETAIL</button>
                                        </td>
                                    </tr>
                                    </tr>
                                    <tr class="hover:bg-gray-50/50 transition-colors">
                                        <td class="px-6 py-4 font-bold text-gray-700">fahmi</td>
                                        <td class="px-6 py-4 text-gray-500 text-sm">amie@gmail.com</td>
                                        <td class="px-6 py-4 text-right">
                                            <button class="text-blue-600 font-bold text-xs hover:text-blue-800 tracking-tighter">LIHAT DETAIL</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </main>
    </div>

</body>
</html>