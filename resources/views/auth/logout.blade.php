<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout - Library</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob {
            animation: blob 7s infinite alternate;
        }
    </style>
</head>

<body class="bg-[#F8FAFC] min-h-screen flex items-center justify-center p-6 relative overflow-hidden">

    <div class="absolute top-0 -left-10 w-72 h-72 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob"></div>
    <div class="absolute bottom-0 -right-10 w-72 h-72 bg-indigo-100 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob" style="animation-delay: 2s;"></div>

    <div class="w-full max-w-md bg-white/80 backdrop-blur-xl p-10 rounded-[3rem] shadow-[0_20px_50px_rgba(0,0,0,0.05)] border border-white text-center relative z-10">

        <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-indigo-600 text-white flex items-center justify-center rounded-[2rem] mx-auto mb-8 shadow-xl shadow-blue-200 transform -rotate-6">
            <span class="text-3xl">👋</span>
        </div>

        <h1 class="text-3xl font-black text-slate-900 mb-3 tracking-tight">
            Yakin mau <span class="text-blue-600 italic">Keluar?</span>
        </h1>

        <p class="text-slate-500 font-medium mb-8">
            Simpan dulu semua bacaanmu sebelum meninggalkan <span class="font-bold text-slate-800">Libris</span>.
        </p>

        <div class="flex flex-col gap-3">

            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="w-full">
                @csrf
                <button type="submit"
                    class="w-full py-4 rounded-[1.5rem] bg-blue-600 text-white font-bold hover:bg-blue-700 shadow-xl shadow-blue-100 transition-all transform active:scale-95 group">
                    Ya, Keluar Sekarang <span class="inline-block transition-transform group-hover:translate-x-1">→</span>
                </button>
            </form>

            <a href="{{ url('/dashboard') }}"
                class="w-full py-4 rounded-[1.5rem] bg-white border border-slate-100 text-slate-400 font-bold hover:bg-slate-50 hover:text-slate-600 transition-all active:scale-95 text-sm uppercase tracking-widest block">
                Tetap di Sini
            </a>

        </div>

    </div>

</body>
</html>