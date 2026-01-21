<?php

namespace App\Http\Controllers;

use App\Models\TradeInRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TradeInController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $requests = TradeInRequest::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('tradein.index', compact('requests'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tradein.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'book_title' => 'required|string|max:255',
            'book_author' => 'required|string|max:255',
            'description_condition' => 'required|string',
            'proposed_price' => 'required|numeric|min:0',
            'image_file' => 'required|image|max:2048', // 2MB Max
        ]);

        $imagePath = null;
        if ($request->hasFile('image_file')) {
            $imagePath = $request->file('image_file')->store('tradein-images', 'public');
        }

        TradeInRequest::create([
            'user_id' => Auth::id(),
            'book_title' => $request->book_title,
            'book_author' => $request->book_author,
            'description_condition' => $request->description_condition,
            'proposed_price' => $request->proposed_price,
            'images' => $imagePath,
            'status' => 'pending'
        ]);

        return redirect()->route('tradein.index')->with('success', 'Permintaan tukar tambah berhasil dikirim! Menunggu verifikasi admin.');
    }
}
