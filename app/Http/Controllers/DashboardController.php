<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // 1. Ambil Peminjaman Aktif User
        // Asumsi: status 'active' berarti sedang dipinjam
        $activeRentals = $user->transactions()
            ->where('type', 'rent')
            ->where('status', 'active')
            ->with('items.book')
            ->latest()
            ->get();

        // 2. Rekomendasi Buku (Random 6 buku)
        $recommendedBooks = Book::inRandomOrder()->take(6)->get();

        return view('dashboard', compact('user', 'activeRentals', 'recommendedBooks'));
    }
}
