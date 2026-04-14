@extends('layouts.app')

@section('content')

<div class="max-w-3xl mx-auto py-12 px-4">
    <div class="mb-6">
        <a href="{{ route('members.index') }}" class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-blue-600 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali ke Daftar Anggota
        </a>
    </div>

    <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
        <div class="h-32 bg-gradient-to-r from-blue-600 to-indigo-700"></div>
        
        <div class="px-8 pb-10">
            <div class="relative -mt-16 mb-6">
                <div class="inline-flex items-center justify-center w-32 h-32 bg-white rounded-2xl shadow-lg border-4 border-white text-4xl font-bold text-blue-600">
                    {{ strtoupper(substr($member->name, 0, 1)) }}
                </div>
            </div>

            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
                <div>
                    <h1 class="text-3xl font-extrabold text-gray-900">{{ $member->name }}</h1>
                    <p class="text-blue-600 font-medium">Anggota Aktif Perpustakaan</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('members.edit', $member->id) }}" 
                       class="px-5 py-2.5 bg-amber-50 text-amber-600 font-bold rounded-xl hover:bg-amber-100 transition-all text-sm">
                       Edit Profil
                    </a>
                </div>
            </div>

            <hr class="border-gray-100 mb-8">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="flex items-start">
                    <div class="p-3 bg-gray-50 rounded-xl mr-4">
                        <span class="text-xl">📧</span>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Email</p>
                        <p class="text-gray-800 font-medium">{{ $member->email }}</p>
                    </div>
                </div>

                <div class="flex items-start">
                    <div class="p-3 bg-gray-50 rounded-xl mr-4">
                        <span class="text-xl">📞</span>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Nomor Telepon</p>
                        <p class="text-gray-800 font-medium">{{ $member->phone }}</p>
                    </div>
                </div>

                <div class="flex items-start md:col-span-2">
                    <div class="p-3 bg-gray-50 rounded-xl mr-4">
                        <span class="text-xl">📍</span>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Alamat Lengkap</p>
                        <p class="text-gray-800 font-medium leading-relaxed italic">
                            {{ $member->address }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-gray-50 px-8 py-4 flex justify-between items-center border-t border-gray-100">
            <span class="text-xs text-gray-400 font-medium italic italic">Terdaftar sejak {{ $member->created_at->format('d M Y') }}</span>
            <div class="flex space-x-1">
                <span class="w-2 h-2 rounded-full bg-green-400"></span>
                <span class="text-[10px] text-gray-400 font-bold uppercase tracking-tighter">Verified Member</span>
            </div>
        </div>
    </div>
</div>

@endsection