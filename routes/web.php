<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BookController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TradeInController;
use App\Http\Controllers\Admin\TradeInController as AdminTradeInController;

Route::get('/', [BookController::class, 'index'])->name('home');
Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        $totalBooks = \App\Models\Book::count();
        $transactions = \App\Models\Transaction::where('type', 'sale')->count();
        $activeRentals = \App\Models\Transaction::where('type', 'rent')->where('status', 'active')->count();
        $recentBooks = \App\Models\Book::latest()->take(5)->get();

        return view('admin.dashboard', compact('totalBooks', 'transactions', 'activeRentals', 'recentBooks'));
    })->middleware(['auth', 'verified'])->name('dashboard');

    Route::resource('books', AdminBookController::class);
    Route::resource('tradein', AdminTradeInController::class);
});

Route::middleware('auth')->group(function () {
    Route::post('/checkout/{book}', [TransactionController::class, 'checkout'])->name('transaction.checkout');
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::post('/transactions/{transaction}/return', [TransactionController::class, 'returnBook'])->name('transactions.return');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('tradein', TradeInController::class)->only(['index', 'create', 'store']);
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';


