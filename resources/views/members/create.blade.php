@extends('layouts.app')

@section('content')

<div class="max-w-2xl mx-auto py-12 px-4">
    <div class="text-center mb-10">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-100 text-blue-600 rounded-full mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="id-card" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
            </svg>
        </div>
        <h1 class="text-3xl font-extrabold text-gray-900">Registrasi Anggota Baru</h1>
        <p class="text-gray-500 mt-2">Lengkapi detail di bawah ini untuk menambahkan anggota ke dalam sistem.</p>
    </div>

    <div class="bg-white p-8 rounded-2xl shadow-xl border border-gray-100">
        <form method="POST" action="{{ route('members.store') }}" class="space-y-6">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                <input type="text" name="name" placeholder="Contoh: John Doe"
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all outline-none">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-500 mb-2">Email Aktif</label>
                    <input type="email" name="email" placeholder="name@company.com"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all outline-none">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-500 mb-2">Nomor WhatsApp</label>
                    <input type="text" name="phone" placeholder="08xxxxxx"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all outline-none">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-500 mb-2">Alamat Domisili</label>
                <textarea name="address" rows="3" placeholder="Tuliskan alamat lengkap..."
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all outline-none"></textarea>
            </div>

            <div class="pt-2">
                <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-200 transition-all transform hover:-translate-y-1 active:scale-95">
                    Konfirmasi & Simpan Anggota
                </button>
                <p class="text-center text-xs text-gray-400 mt-4 italic">
                    Data akan tersimpan secara otomatis ke dalam database sistem.
                </p>
            </div>
        </form>
    </div>

    <div class="text-center mt-8">
        <a href="#" class="text-sm font-medium text-gray-500 hover:text-blue-600 transition-colors">
            &larr; Kembali ke daftar anggota
        </a>
    </div>
</div>

@endsection