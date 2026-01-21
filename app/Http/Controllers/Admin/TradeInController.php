<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TradeInRequest;
use Illuminate\Http\Request;

class TradeInController extends Controller
{
    public function index()
    {
        $requests = TradeInRequest::with('user')->latest()->paginate(10);
        return view('admin.tradein.index', compact('requests'));
    }

    public function show(TradeInRequest $tradein)
    {
        return view('admin.tradein.show', ['tradeInRequest' => $tradein]);
    }

    public function update(Request $request, TradeInRequest $tradein)
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected',
            'admin_verified_price' => 'nullable|numeric|min:0',
            'admin_note' => 'nullable|string'
        ]);

        $tradein->update([
            'status' => $validated['status'],
            'admin_verified_price' => $validated['admin_verified_price'] ?? $tradein->proposed_price,
            // 'admin_note' => $validated['admin_note'] // Jika ada kolom note di tabel
        ]);

        return redirect()->route('admin.tradein.index')
            ->with('success', 'Status permintaan tukar tambah berhasil diperbarui.');
    }
}
