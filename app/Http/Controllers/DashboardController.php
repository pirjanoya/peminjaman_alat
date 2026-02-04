<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use App\Models\Tool;
use App\Models\Borrowing;
use App\Models\Pengguna;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $userData = [];

        // Role-based dashboard data
        if ($user && $user->isAdmin()) {
            $userData = $this->getAdminDashboard($user);
        } elseif ($user && $user->isPetugas()) {
            $userData = $this->getPetugasDashboard($user);
        } elseif ($user && $user->isPeminjam()) {
            $userData = $this->getPeminjamDashboard($user);
        } else {
            // Default peminjam dashboard untuk role tidak dikenal
            $userData = $this->getPeminjamDashboard($user);
        }

        return view('dashboard', array_merge([
            'user' => $user,
            'userRole' => $user->role ?? 'peminjam',
        ], $userData));
    }

    /**
     * Get admin dashboard data
     */
    private function getAdminDashboard($user): array
    {
        $tools_count = Tool::count();
        $available_tools = Tool::where('available_quantity', '>', 0)->count();
        $borrowings_count = Borrowing::count();
        $active_borrowings = Borrowing::whereIn('status', ['pending', 'borrowed'])->count();
        $pending_borrowings = Borrowing::where('status', 'pending')->count();
        $overdue_count = Borrowing::where('status', 'borrowed')
            ->where('expected_return_date', '<', now())
            ->count();

        // Recent borrowings
        $recent_borrowings = Borrowing::with(['tool', 'pengguna'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // All tools
        $tools = Tool::all();

        return [
            'tools_count' => $tools_count,
            'available_tools' => $available_tools,
            'borrowings_count' => $borrowings_count,
            'active_borrowings' => $active_borrowings,
            'pending_borrowings' => $pending_borrowings,
            'overdue_count' => $overdue_count,
            'recent_borrowings' => $recent_borrowings,
            'tools' => $tools,
        ];
    }

    /**
     * Get petugas (officer) dashboard data
     */
    private function getPetugasDashboard($user): array
    {
        // Get pending borrowings that need approval
        $pending_borrowings = Borrowing::where('status', 'pending')
            ->with(['tool', 'pengguna'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Get active borrowings
        $active_borrowings = Borrowing::where('status', 'borrowed')
            ->with(['tool', 'pengguna'])
            ->orderBy('borrow_date', 'desc')
            ->limit(10)
            ->get();

        // Get overdue items
        $overdue_borrowings = Borrowing::where('status', 'borrowed')
            ->where('expected_return_date', '<', now())
            ->with(['tool', 'pengguna'])
            ->orderBy('expected_return_date', 'asc')
            ->get();

        // Get returned items (history)
        $returned_borrowings = Borrowing::where('status', 'returned')
            ->with(['tool', 'pengguna'])
            ->orderBy('actual_return_date', 'desc')
            ->limit(10)
            ->get();

        $pending_count = $pending_borrowings->count();
        $active_count = $active_borrowings->count();
        $overdue_count = $overdue_borrowings->count();

        return [
            'pending_borrowings' => $pending_borrowings,
            'active_borrowings' => $active_borrowings,
            'overdue_borrowings' => $overdue_borrowings,
            'returned_borrowings' => $returned_borrowings,
            'pending_count' => $pending_count,
            'active_count' => $active_count,
            'overdue_count' => $overdue_count,
        ];
    }

    /**
     * Get peminjam (borrower) dashboard data
     */
    private function getPeminjamDashboard($user): array
    {
        // Get user's borrowings
        $user_borrowings = Borrowing::where('pengguna_id', $user->id)
            ->with('tool')
            ->orderBy('created_at', 'desc')
            ->get();

        // Get available tools for borrowing
        $available_tools = Tool::where('available_quantity', '>', 0)
            ->orderBy('name', 'asc')
            ->get();

        // Count by status
        $pending_count = $user_borrowings->where('status', 'pending')->count();
        $active_count = $user_borrowings->where('status', 'borrowed')->count();
        $returned_count = $user_borrowings->where('status', 'returned')->count();
        $overdue_count = $user_borrowings->where('status', 'borrowed')
            ->filter(fn($b) => now() > $b->expected_return_date)
            ->count();

        return [
            'user_borrowings' => $user_borrowings,
            'available_tools' => $available_tools,
            'pending_count' => $pending_count,
            'active_count' => $active_count,
            'returned_count' => $returned_count,
            'overdue_count' => $overdue_count,
        ];
    }
}
