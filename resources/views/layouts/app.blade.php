<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>Library Digital</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body { font-family: 'Inter', sans-serif; }
        .nav-glass {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
    </style>
</head>
<body class="bg-slate-50 antialiased">

    <nav class="sticky top-0 z-50 nav-glass border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                
                <div class="flex items-center gap-2">
                    <div class="bg-indigo-600 p-1.5 rounded-lg text-white">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <span class="text-xl font-bold tracking-tight text-slate-900">
                        Library<span class="text-indigo-600">Digital</span>
                    </span>
                </div>

                <div class="flex items-center gap-6">
                    <a href="{{ route('books.index') }}" 
                       class="text-sm font-semibold text-slate-600 hover:text-indigo-600 transition flex items-center gap-2">
                        <i class="fas fa-book"></i>
                        Koleksi Buku
                    </a>
                    
                    <form action="{{ route('logout') }}" method="POST">
                            @csrf
                        <button type="submit" class="text-red-500 font-bold">
                            Logout
                        </button>
                    </form>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="min-h-[60vh]">
            @yield('content')
        </div>
    </div>

    <footer class="border-t border-slate-200 bg-white py-6 mt-12">
        <div class="max-w-7xl mx-auto px-4 text-center text-slate-500 text-sm">
            &copy; {{ date('Y') }} Library Digital. Semua hak dilindungi.
        </div>
    </footer>

</body>
</html>