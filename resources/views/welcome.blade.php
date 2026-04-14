<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-effect {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
    </style>
</head>
<body class="bg-[#F0F4F8] text-slate-800">

    <nav class="fixed w-full z-50 top-0 px-6 py-4">
        <div class="max-w-7xl mx-auto glass-effect rounded-2xl px-6 py-3 flex justify-between items-center shadow-sm">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </div>
                <span class="text-xl font-bold tracking-tight text-blue-950">Library<span class="text-blue-600"></span></span>
            </div>

            <div class="hidden md:flex items-center gap-8 text-sm font-semibold text-slate-600">
                <a href="/catalog" class="hover:text-blue-600 transition">Koleksi</a>
            </div>

            <div class="flex items-center gap-3">
                <a href="/login" class="bg-blue-600 text-white text-sm px-5 py-2.5 rounded-xl font-semibold hover:bg-blue-700 transition shadow-lg shadow-blue-100">
                    Login
                </a>
                <a href="/register" class="bg-blue-600 text-white text-sm px-5 py-2.5 rounded-xl font-semibold hover:bg-blue-700 transition shadow-lg shadow-blue-100">
                    Daftar
                </a>
            </div>
        </div>
    </nav>

    <section class="pt-40 pb-20 px-6">
        <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-12 items-center">
            <div>
                <h1 class="text-5xl md:text-6xl font-extrabold text-slate-900 leading-[1.1] mb-6">
                    Eksplorasi Ilmu Tanpa Batas di <span class="text-blue-600 italic text-nowrap">Perpus Digital.</span>
                </h1>

                

            <br>
                <p class="text-lg text-slate-500 mb-3 leading-relaxed">
                    🔍 Temukan, baca, dan pinjam buku favoritmu dengan mudah
                    </p>
                <p class="text-lg text-slate-500 mb-3 leading-relaxed">
                    📖 Buku bukan sekadar bacaan, tapi jendela masa depan
                    </p>
                <p class="text-lg text-slate-500 mb-3 leading-relaxed">
                    🌐 Setiap halaman membawa pengetahuan baru
                    </p>
                <p class="text-lg text-slate-500 mb-3 leading-relaxed">
                    ✨ Nikmati pengalaman membaca tanpa batas
                    </p>
                <p class="text-lg text-slate-500 mb-3 leading-relaxed">
                    📚 Membaca hari ini, sukses di masa depan
                    </p>
            </br>


                <div class="flex flex-col sm:flex-row gap-4">
                    <div class="relative flex-grow max-w-md">
                    </div>
                  
                </div>
            </div>

            <div class="relative">
                <div class="absolute -top-10 -left-10 w-40 h-40 bg-blue-400 rounded-full blur-[100px] opacity-30 animate-pulse"></div>
                <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-indigo-400 rounded-full blur-[100px] opacity-30"></div>
                
                <div class="relative rounded-[2.5rem] overflow-hidden shadow-2xl border-[8px] border-white ring-1 ring-slate-100">
                    <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&q=80&w=1000" alt="Library Digital" class="w-full h-[500px] object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-blue-900/40 to-transparent"></div>
                    
                    
                       
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 py-12">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 bg-white/50 backdrop-blur-sm p-10 rounded-[2.5rem] shadow-sm border border-white">
            <div class="text-center">
                <h3 class="text-3xl font-bold text-blue-600 mb-1">50K+</h3>
                <p class="text-xs text-slate-400 uppercase tracking-[0.2em] font-bold">Koleksi Buku</p>
            </div>
            <div class="text-center">
                <h3 class="text-3xl font-bold text-blue-600 mb-1">12K+</h3>
                <p class="text-xs text-slate-400 uppercase tracking-[0.2em] font-bold">Pembaca Aktif</p>
            </div>
            <div class="text-center">
                <h3 class="text-3xl font-bold text-blue-600 mb-1">200+</h3>
                <p class="text-xs text-slate-400 uppercase tracking-[0.2em] font-bold">Instansi Mitra</p>
            </div>
            <div class="text-center">
                <h3 class="text-3xl font-bold text-blue-600 mb-1">5.0</h3>
                <p class="text-xs text-slate-400 uppercase tracking-[0.2em] font-bold">Kepuasan User</p>
            </div>
        </div>
    </section>

    <footer class="py-12 text-center">
        <div class="w-12 h-1 bg-blue-600 mx-auto mb-6 rounded-full opacity-20"></div>
        <p class="text-sm text-slate-400 font-medium tracking-wide">
            &copy; perpus digital 2026.
        </p>
    </footer>

    <style>
        @keyframes bounce-slow {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-12px); }
        }
        .animate-bounce-slow {
            animation: bounce-slow 4s infinite ease-in-out;
        }
    </style>
</body>
</html>