@extends('layouts.app')

@section('content')

<div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
    <div>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight flex items-center gap-3">
            <span class="bg-indigo-100 text-indigo-600 p-2 rounded-xl">
                <i class="fas fa-hand-holding-heart"></i>
            </span>
            Log Peminjaman
        </h1>
        <p class="text-slate-500 mt-1">Pantau dan kelola riwayat peminjaman buku anggota.</p>
    </div>

    <a href="{{ route('borrows.create') }}"
       class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl font-bold transition-all shadow-lg shadow-indigo-200 group">
        <i class="fas fa-plus group-hover:rotate-90 transition-transform"></i>
        Pinjam Buku Baru
    </a>
</div>

<div class="bg-white rounded-[1.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 border-b border-slate-100">
                    <th class="px-6 py-4 text-xs font-black uppercase tracking-wider text-slate-400">Peminjam</th>
                    <th class="px-6 py-4 text-xs font-black uppercase tracking-wider text-slate-400">Buku yang Dipinjam</th>
                    <th class="px-6 py-4 text-xs font-black uppercase tracking-wider text-slate-400">Tgl. Pinjam</th>
                    <th class="px-6 py-4 text-xs font-black uppercase tracking-wider text-slate-400">Status Kembali</th>
                    <th class="px-6 py-4 text-xs font-black uppercase tracking-wider text-slate-400 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-50">
                @forelse ($borrows as $b)
                <tr class="hover:bg-slate-50/80 transition-colors group">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-xs">
                                {{ substr($b->name, 0, 1) }}
                            </div>
                            <span class="font-bold text-slate-700">{{ $b->name }}</span>
                        </div>
                    </td>

                    <td class="px-6 py-4">
                        <div class="flex flex-col">
                            <span class="text-slate-800 font-semibold leading-tight">{{ $b->book->title }}</span>
                            <span class="text-[11px] text-slate-400 italic">ID: #B-{{ str_pad($b->book->id, 4, '0', STR_PAD_LEFT) }}</span>
                        </div>
                    </td>

                    <td class="px-6 py-4">
                        <span class="text-sm text-slate-600 font-medium">
                            <i class="far fa-calendar-alt mr-1.5 text-slate-300"></i>
                            {{ \Carbon\Carbon::parse($b->borrow_date)->format('d M Y') }}
                        </span>
                    </td>

                    <td class="px-6 py-4">
                        @if($b->return_date)
                            <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-600 px-3 py-1 rounded-full text-xs font-bold border border-emerald-100">
                                <i class="fas fa-check-circle"></i>
                                {{ \Carbon\Carbon::parse($b->return_date)->format('d M Y') }}
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-600 px-3 py-1 rounded-full text-xs font-bold border border-amber-100">
                                <i class="fas fa-clock"></i>
                                Masih Dipinjam
                            </span>
                        @endif
                    </td>

                    <td class="px-6 py-4">
                        

                            <a href="{{ route('borrows.edit', $b->id) }}"
                               class="p-2 bg-slate-100 text-slate-500 hover:bg-amber-500 hover:text-white rounded-lg transition-all"
                               title="Edit">
                                <i class="fas fa-edit text-sm"></i>
                            </a>

                            <form action="{{ route('borrows.destroy', $b->id) }}" method="POST" onsubmit="return confirm('Hapus data peminjaman ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="p-2 bg-slate-100 text-slate-400 hover:bg-red-500 hover:text-white rounded-lg transition-all"
                                        title="Hapus">
                                    <i class="fas fa-trash-alt text-sm"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-16 text-center">
                        <div class="flex flex-col items-center">
                            <i class="fas fa-inbox text-4xl text-slate-200 mb-3"></i>
                            <p class="text-slate-400 font-medium">Belum ada aktivitas peminjaman saat ini.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection