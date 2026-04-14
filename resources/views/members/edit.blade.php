@extends('layouts.app')

@section('content')

<div class="max-w-2xl mx-auto py-12 px-4">
    <div class="mb-8">
        <nav class="flex text-sm text-gray-500 mb-4">
            <a href="#" class="hover:text-amber-600">Dashboard</a>
            <span class="mx-2">/</span>
            <a href="#" class="hover:text-amber-600">Anggota</a>
            <span class="mx-2">/</span>
            <span class="text-gray-800 font-medium">Edit Profil</span>
        </nav>
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Perbarui Data Anggota</h1>
        <p class="text-gray-500 mt-1">Silakan sesuaikan informasi di bawah ini untuk memperbarui profil anggota.</p>
    </div>

    <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
        <div class="h-2 bg-amber-400 w-full"></div>

        <form method="POST" action="{{ route('members.update', $member->id) }}" class="p-8 space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2 ml-1">Nama Lengkap</label>
                <div class="relative">
                    <input type="text" name="name" value="{{ $member->name }}" placeholder="Nama Lengkap"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:bg-white focus:ring-4 focus:ring-amber-100 focus:border-amber-400 transition-all outline-none text-gray-800">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2 ml-1">Alamat Email</label>
                    <input type="email" name="email" value="{{ $member->email }}" placeholder="email@contoh.com"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:bg-white focus:ring-4 focus:ring-amber-100 focus:border-amber-400 transition-all outline-none text-gray-800">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2 ml-1">Nomor Telepon</label>
                    <input type="text" name="phone" value="{{ $member->phone }}" placeholder="0812..."
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:bg-white focus:ring-4 focus:ring-amber-100 focus:border-amber-400 transition-all outline-none text-gray-800">
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2 ml-1">Alamat Lengkap</label>
                <textarea name="address" rows="4" placeholder="Tulis alamat di sini..."
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:bg-white focus:ring-4 focus:ring-amber-100 focus:border-amber-400 transition-all outline-none text-gray-800 resize-none">{{ $member->address }}</textarea>
            </div>

            <div class="flex items-center gap-4 pt-4">
                <button type="submit" 
                    class="flex-1 bg-amber-500 hover:bg-amber-600 text-white font-bold py-4 rounded-2xl shadow-lg shadow-amber-200 transition-all transform hover:-translate-y-1 active:scale-95">
                    Simpan Perubahan
                </button>
                
                <a href="#" class="px-6 py-4 bg-gray-100 text-gray-600 font-semibold rounded-2xl hover:bg-gray-200 transition-all">
                    Batal
                </a>
            </div>
        </form>
    </div>

    <p class="text-center mt-8 text-sm text-gray-400">
        Terakhir diperbarui: <span class="font-medium">{{ $member->updated_at ?? 'Baru saja' }}</span>
    </p>
</div>

@endsection