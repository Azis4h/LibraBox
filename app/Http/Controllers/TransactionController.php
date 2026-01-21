<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::where('user_id', Auth::id())
            ->with('items.book')
            ->latest()
            ->paginate(10);

        return view('transactions.index', compact('transactions'));
    }

    // Simple direct checkout for single item (for MVP)
    public function checkout(Request $request, Book $book)
    {
        $request->validate([
            'type' => 'required|in:sale,rent',
            'duration' => 'required_if:type,rent|integer|min:1',
            'quantity' => 'required|integer|min:1|max:' . $book->stock,
        ]);

        try {
            DB::beginTransaction();

            if ($book->stock < $request->quantity) {
                throw new \Exception("Stok tidak mencukupi.");
            }

            // Calculate total
            $price = $request->type == 'sale' ? $book->price_sale : $book->price_rent * $request->duration;
            $total = $price * $request->quantity;

            $transaction = Transaction::create([
                'user_id' => Auth::id(),
                'type' => $request->type,
                'status' => $request->type == 'rent' ? 'active' : 'paid',
                'total_amount' => $total,
                'transaction_date' => now(),
                'due_date' => $request->type == 'rent' ? now()->addDays((int) $request->duration) : null,
            ]);

            TransactionItem::create([
                'transaction_id' => $transaction->id,
                'book_id' => $book->id,
                'quantity' => $request->quantity,
                'price_at_transaction' => $price,
            ]);

            // Reduce stock
            $book->decrement('stock', $request->quantity);

            DB::commit();

            return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    public function returnBook(Transaction $transaction)
    {
        if ($transaction->type !== 'rent' || $transaction->status !== 'active') {
            return back()->with('error', 'Transaksi tidak valid untuk dikembalikan.');
        }

        try {
            DB::beginTransaction();

            $fine = 0;
            $now = now();

            // Calculate fine if overdue
            // Check if now is past start of day of due date to be lenient or strict?
            // Let's go with strict comparison for now or just check days difference if positive
            if ($transaction->due_date && $now->greaterThan($transaction->due_date)) {
                $daysOverdue = $now->diffInDays($transaction->due_date);
                // If it's just a few hours late on the same day, diffInDays might be 0.
                // Let's use startOfDay comparison for day-based fine
                $daysOverdue = $now->startOfDay()->diffInDays($transaction->due_date->startOfDay());

                if ($now->greaterThan($transaction->due_date)) {
                    // Recalculate correctly:
                    // diffInDays returns absolute difference. We need to be sure it's late.
                    // A simple way: $daysOverdue = $now->diffInDays($transaction->due_date, false);
                    // If $daysOverdue is negative (e.g. -1), it means late? No, diffInDays(false) depends on order.
                    // Safest:
                    $daysOverdue = $now->diffInDays($transaction->due_date);
                }

                // Let's simplify: simple daily fine
                // Rp 1.000 per day
                $fine = $daysOverdue * 1000;
            }

            $transaction->update([
                'status' => 'returned',
                'return_date' => $now,
                'fine_amount' => $fine
            ]);

            // Restore stock
            foreach ($transaction->items as $item) {
                $item->book->increment('stock', $item->quantity);
            }

            DB::commit();

            $message = 'Buku berhasil dikembalikan.';
            if ($fine > 0) {
                $message .= ' Denda keterlambatan: Rp ' . number_format($fine, 0, ',', '.');
            }

            return back()->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses pengembalian: ' . $e->getMessage());
        }
    }
}
