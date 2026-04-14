<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Borrow;
use App\Models\Member;
use App\Models\Category;

class DashboardController extends Controller
{
    public function admin()
{
    // Mengambil data statistik dari database
    $totalBuku = \App\Models\Book::count();
    $totalPeminjaman = \App\Models\Borrow::count(); // Sesuaikan nama model kamu
    $sedangDipinjam = \App\Models\Borrow::where('status', 'dipinjam')->count();
    $telahKembali = \App\Models\Borrow::where('status', 'kembali')->count();

    // Pastikan variabel ini dikirim ke view
    return view('dashboard.admin', compact(
        'totalBuku', 
        'totalPeminjaman', 
        'sedangDipinjam', 
        'telahKembali'
    ));
}

    public function siswa()
    {
        return view('dashboard.siswa');
    }
        
}
