@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto py-10 px-4">
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">👤 Database Anggota</h1>
            <p class="text-gray-500 mt-1">Kelola dan pantau seluruh anggota perpustakaan Anda di sini.</p>
        </div>

        <a href="{{ route('members.create') }}"
           class="inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-xl shadow-lg shadow-blue-200 transition-all transform hover:-translate-y-1 active:scale-95">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Anggota
        </a>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100">
                        <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase tracking-wider">Nama Anggota</th>
                        <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase tracking-wider">Kontak Email</th>
                        <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase tracking-wider text-center">No. HP</th>
                        <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase tracking-wider text-center">Aksi Terpilih</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-50">
                    @forelse ($members as $m)
                    <tr class="hover:bg-blue-50/30 transition-colors group">
                        <td class="px-6 py-5">
                            <div class="font-bold text-gray-800 group-hover:text-blue-600 transition-colors">{{ $m->name }}</div>
                            <div class="text-xs text-gray-400">ID Anggota: #{{ $m->id }}</div>
                        </td>
                        <td class="px-6 py-5">
                            <span class="text-gray-600">{{ $m->email }}</span>
                        </td>
                        <td class="px-6 py-5 text-center">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-700">
                                {{ $m->phone }}
                            </span>
                        </td>

                        <td class="px-6 py-5">
                            <div class="flex justify-center items-center gap-3">
                                <a href="{{ route('members.show', $m->id) }}"
                                   class="p-2 text-green-600 hover:bg-green-100 rounded-lg transition-colors shadow-sm bg-green-50" title="Lihat Detail">
                                   🔍 <span class="text-xs font-bold ml-1">Detail</span>
                                </a>

                                <a href="{{ route('members.edit', $m->id) }}"
                                   class="p-2 text-amber-600 hover:bg-amber-100 rounded-lg transition-colors shadow-sm bg-amber-50" title="Edit Data">
                                   ✏️ <span class="text-xs font-bold ml-1">Edit</span>
                                </a>

                                <form action="{{ route('members.destroy', $m->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Apakah Anda yakin?')" 
                                            class="p-2 text-red-600 hover:bg-red-100 rounded-lg transition-colors shadow-sm bg-red-50" title="Hapus Anggota">
                                        🗑️ <span class="text-xs font-bold ml-1">Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-20 text-center">
                            <div class="flex flex-col items-center">
                                <span class="text-5xl mb-4">📂</span>
                                <h3 class="text-lg font-bold text-gray-400">Belum Ada Anggota Terdaftar</h3>
                                <p class="text-gray-400 text-sm">Klik tombol "Tambah Anggota" untuk memulai.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="mt-6 flex justify-between items-center text-sm text-gray-500">
        <p>Menampilkan <strong>{{ $members->count() }}</strong> anggota aktif.</p>
    </div>
</div>

@endsection