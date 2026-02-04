<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Tool;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class BorrowingController extends Controller
{
    public function index(): View
    {
        $borrowings = Borrowing::with('tool', 'pengguna')->get();
        return view('borrowings.index', compact('borrowings'));
    }

    public function create(Tool $tool): View
    {
        return view('borrowings.create', compact('tool'));
    }

    public function store(Request $request, Tool $tool)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $tool->available_quantity,
            'expected_return_date' => 'required|date|after:today',
            'notes' => 'nullable|string',
        ]);

        Borrowing::create([
            'pengguna_id' => $user->id,
            'tool_id' => $tool->id,
            'quantity' => $validated['quantity'],
            'borrow_date' => now(),
            'expected_return_date' => $validated['expected_return_date'],
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('dashboard')->with('success', 'Permintaan peminjaman berhasil dibuat! Menunggu persetujuan dari petugas.');
    }

    public function approve(Borrowing $borrowing)
    {
        // Check if user is petugas
        if (Auth::user()->role !== 'petugas') {
            return redirect()->route('dashboard')->with('error', 'Anda tidak memiliki akses untuk menyetujui peminjaman.');
        }

        $borrowing->update([
            'status' => 'borrowed',
            'borrow_date' => now(),
        ]);

        $borrowing->tool->update([
            'available_quantity' => $borrowing->tool->available_quantity - $borrowing->quantity,
        ]);

        return redirect()->route('dashboard')->with('success', 'Peminjaman berhasil disetujui!');
    }

    public function reject(Borrowing $borrowing)
    {
        // Check if user is petugas
        if (Auth::user()->role !== 'petugas') {
            return redirect()->route('dashboard')->with('error', 'Anda tidak memiliki akses untuk menolak peminjaman.');
        }

        $borrowing->update([
            'status' => 'rejected',
        ]);

        return redirect()->route('dashboard')->with('success', 'Peminjaman berhasil ditolak!');
    }

    public function return(Borrowing $borrowing)
    {
        $borrowing->update([
            'status' => 'returned',
            'actual_return_date' => now(),
        ]);

        $borrowing->tool->update([
            'available_quantity' => $borrowing->tool->available_quantity + $borrowing->quantity,
        ]);

        return redirect()->route('borrowings.index')->with('success', 'Alat berhasil dikembalikan!');
    }
}
