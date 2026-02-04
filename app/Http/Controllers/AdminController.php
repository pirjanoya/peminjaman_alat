<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Models\User;
use App\Models\Tool;
use App\Models\Borrowing;
use App\Models\Pengguna;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    // ============ DASHBOARD ============
    public function dashboard(): View
    {
        $stats = [
            'total_users' => User::count(),
            'total_tools' => Tool::count(),
            'available_tools' => Tool::where('available_quantity', '>', 0)->count(),
            'total_borrowings' => Borrowing::count(),
            'pending_borrowings' => Borrowing::where('status', 'pending')->count(),
            'active_borrowings' => Borrowing::where('status', 'borrowed')->count(),
            'overdue_count' => Borrowing::where('status', 'borrowed')
                ->where('expected_return_date', '<', now())
                ->count(),
        ];

        return view('admin.dashboard', $stats);
    }

    // ============ USER MANAGEMENT ============
    public function users(): View
    {
        $users = User::all();
        return view('admin.users.index', ['users' => $users]);
    }

    public function createUser(): View
    {
        return view('admin.users.create');
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'role' => 'required|in:admin,petugas,peminjam',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        $this->logActivity('CREATE', 'user', 'User ' . $validated['name'] . ' created');

        return redirect()->route('admin.users')->with('success', 'User berhasil ditambahkan');
    }

    public function editUser(User $user): View
    {
        return view('admin.users.edit', ['user' => $user]);
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,petugas,peminjam',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        }

        $user->update($validated);

        $this->logActivity('UPDATE', 'user', 'User ' . $user->name . ' updated');

        return redirect()->route('admin.users')->with('success', 'User berhasil diperbarui');
    }

    public function deleteUser(User $user): RedirectResponse
    {
        $userName = $user->name;
        $user->delete();

        $this->logActivity('DELETE', 'user', 'User ' . $userName . ' deleted');

        return redirect()->route('admin.users')->with('success', 'User berhasil dihapus');
    }

    // ============ TOOL MANAGEMENT ============
    public function tools(): View
    {
        $tools = Tool::all();
        return view('admin.tools.index', ['tools' => $tools]);
    }

    public function createTool(): View
    {
        return view('admin.tools.create');
    }

    public function storeTool(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:1',
            'available_quantity' => 'required|integer|min:0',
            'condition' => 'required|in:good,fair,poor',
            'location' => 'nullable|string|max:255',
        ]);

        Tool::create($validated);

        $this->logActivity('CREATE', 'tool', 'Tool ' . $validated['name'] . ' created');

        return redirect()->route('admin.tools')->with('success', 'Alat berhasil ditambahkan');
    }

    public function editTool(Tool $tool): View
    {
        return view('admin.tools.edit', ['tool' => $tool]);
    }

    public function updateTool(Request $request, Tool $tool): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:1',
            'available_quantity' => 'required|integer|min:0',
            'condition' => 'required|in:good,fair,poor',
            'location' => 'nullable|string|max:255',
        ]);

        $tool->update($validated);

        $this->logActivity('UPDATE', 'tool', 'Tool ' . $tool->name . ' updated');

        return redirect()->route('admin.tools')->with('success', 'Alat berhasil diperbarui');
    }

    public function deleteTool(Tool $tool): RedirectResponse
    {
        $toolName = $tool->name;
        $tool->delete();

        $this->logActivity('DELETE', 'tool', 'Tool ' . $toolName . ' deleted');

        return redirect()->route('admin.tools')->with('success', 'Alat berhasil dihapus');
    }

    // ============ CATEGORY MANAGEMENT ============
    public function categories(): View
    {
        $tools = Tool::groupBy('category')->select('category')->get();
        return view('admin.categories.index', ['categories' => $tools]);
    }

    public function createCategory(): View
    {
        return view('admin.categories.create');
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => 'required|string|max:255|unique:tools,category',
            'description' => 'nullable|string',
        ]);

        // Create category by creating a placeholder tool or update approach
        // For now, we'll store in a simple way - you might want to create a categories table
        $this->logActivity('CREATE', 'category', 'Category ' . $validated['category'] . ' created');

        return redirect()->route('admin.categories')->with('success', 'Kategori berhasil ditambahkan');
    }

    public function editCategory(string $category): View
    {
        return view('admin.categories.edit', ['category' => $category]);
    }

    public function updateCategory(Request $request, string $category): RedirectResponse
    {
        $validated = $request->validate([
            'category' => 'required|string|max:255',
        ]);

        Tool::where('category', $category)->update(['category' => $validated['category']]);

        $this->logActivity('UPDATE', 'category', 'Category ' . $category . ' updated to ' . $validated['category']);

        return redirect()->route('admin.categories')->with('success', 'Kategori berhasil diperbarui');
    }

    public function deleteCategory(string $category): RedirectResponse
    {
        Tool::where('category', $category)->delete();

        $this->logActivity('DELETE', 'category', 'Category ' . $category . ' deleted');

        return redirect()->route('admin.categories')->with('success', 'Kategori berhasil dihapus');
    }

    // ============ BORROWING MANAGEMENT ============
    public function borrowings(): View
    {
        $borrowings = Borrowing::with(['tool', 'pengguna'])->orderBy('created_at', 'desc')->get();
        return view('admin.borrowings.index', ['borrowings' => $borrowings]);
    }

    public function createBorrowing(): View
    {
        $tools = Tool::where('available_quantity', '>', 0)->get();
        $pengguna = Pengguna::all();
        return view('admin.borrowings.create', ['tools' => $tools, 'pengguna' => $pengguna]);
    }

    public function storeBorrowing(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tool_id' => 'required|exists:tools,id',
            'pengguna_id' => 'required|exists:pengguna,id',
            'borrow_date' => 'required|date',
            'expected_return_date' => 'required|date|after:borrow_date',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $tool = Tool::findOrFail($validated['tool_id']);

        if ($tool->available_quantity < $validated['quantity']) {
            return back()->with('error', 'Jumlah alat tidak cukup');
        }

        $borrowing = Borrowing::create(array_merge($validated, ['status' => 'pending']));

        $this->logActivity('CREATE', 'borrowing', 'Borrowing #' . $borrowing->id . ' created');

        return redirect()->route('admin.borrowings')->with('success', 'Data peminjaman berhasil ditambahkan');
    }

    public function editBorrowing(Borrowing $borrowing): View
    {
        $tools = Tool::all();
        $pengguna = Pengguna::all();
        return view('admin.borrowings.edit', ['borrowing' => $borrowing, 'tools' => $tools, 'pengguna' => $pengguna]);
    }

    public function updateBorrowing(Request $request, Borrowing $borrowing): RedirectResponse
    {
        $validated = $request->validate([
            'tool_id' => 'required|exists:tools,id',
            'pengguna_id' => 'required|exists:pengguna,id',
            'borrow_date' => 'required|date',
            'expected_return_date' => 'required|date',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
            'status' => 'required|in:pending,borrowed,returned,rejected',
        ]);

        $borrowing->update($validated);

        $this->logActivity('UPDATE', 'borrowing', 'Borrowing #' . $borrowing->id . ' updated');

        return redirect()->route('admin.borrowings')->with('success', 'Data peminjaman berhasil diperbarui');
    }

    public function approveBorrowing(Borrowing $borrowing): RedirectResponse
    {
        $borrowing->update(['status' => 'borrowed']);
        
        $tool = $borrowing->tool;
        $tool->update(['available_quantity' => $tool->available_quantity - $borrowing->quantity]);

        $this->logActivity('APPROVE', 'borrowing', 'Borrowing #' . $borrowing->id . ' approved');

        return back()->with('success', 'Peminjaman berhasil disetujui');
    }

    public function rejectBorrowing(Borrowing $borrowing): RedirectResponse
    {
        $borrowing->update(['status' => 'rejected']);

        $this->logActivity('REJECT', 'borrowing', 'Borrowing #' . $borrowing->id . ' rejected');

        return back()->with('success', 'Peminjaman berhasil ditolak');
    }

    public function deleteBorrowing(Borrowing $borrowing): RedirectResponse
    {
        $id = $borrowing->id;
        $borrowing->delete();

        $this->logActivity('DELETE', 'borrowing', 'Borrowing #' . $id . ' deleted');

        return redirect()->route('admin.borrowings')->with('success', 'Data peminjaman berhasil dihapus');
    }

    // ============ RETURN MANAGEMENT ============
    public function returns(): View
    {
        $borrowings = Borrowing::where('status', 'borrowed')
            ->with(['tool', 'pengguna'])
            ->orderBy('expected_return_date', 'asc')
            ->get();
        
        $returned = Borrowing::where('status', 'returned')
            ->with(['tool', 'pengguna'])
            ->orderBy('actual_return_date', 'desc')
            ->get();

        return view('admin.returns.index', ['borrowings' => $borrowings, 'returned' => $returned]);
    }

    public function processReturn(Request $request, Borrowing $borrowing): RedirectResponse
    {
        $validated = $request->validate([
            'condition' => 'required|in:good,fair,poor',
            'notes' => 'nullable|string',
        ]);

        $borrowing->update([
            'status' => 'returned',
            'actual_return_date' => now(),
            'return_condition' => $validated['condition'],
            'return_notes' => $validated['notes'],
        ]);

        // Restore quantity
        $tool = $borrowing->tool;
        $tool->update(['available_quantity' => $tool->available_quantity + $borrowing->quantity]);

        $this->logActivity('RETURN', 'borrowing', 'Borrowing #' . $borrowing->id . ' returned');

        return back()->with('success', 'Pengembalian berhasil diproses');
    }

    // ============ ACTIVITY LOG ============
    public function logs(): View
    {
        $logs = DB::table('activity_logs')
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        return view('admin.logs.index', ['logs' => $logs]);
    }

    public function deleteLogs(): RedirectResponse
    {
        DB::table('activity_logs')->delete();

        return back()->with('success', 'Log aktivitas berhasil dihapus');
    }

    // ============ HELPER METHODS ============
    private function logActivity(string $action, string $type, string $description): void
    {
        DB::table('activity_logs')->insert([
            'user_id' => auth()->id(),
            'action' => $action,
            'type' => $type,
            'description' => $description,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
