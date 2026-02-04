<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ToolController;
use App\Http\Controllers\BorrowingController;

// Public Routes - Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Protected Routes - Require Authentication
Route::middleware('auth')->group(function () {
    // Main redirect route
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Tools Routes
    Route::get('/tools', [ToolController::class, 'index'])->name('tools.index');
    Route::get('/tools/{tool}', [ToolController::class, 'show'])->name('tools.show');

    // Borrowing Routes
    Route::get('/borrowings', [BorrowingController::class, 'index'])->name('borrowings.index');
    Route::get('/borrowings/create/{tool}', [BorrowingController::class, 'create'])->name('borrowings.create');
    Route::post('/borrowings/{tool}', [BorrowingController::class, 'store'])->name('borrowings.store');
    Route::post('/borrowings/{borrowing}/return', [BorrowingController::class, 'return'])->name('borrowings.return');
    Route::post('/borrowings/{borrowing}/approve', [BorrowingController::class, 'approve'])->name('borrowings.approve');
    Route::post('/borrowings/{borrowing}/reject', [BorrowingController::class, 'reject'])->name('borrowings.reject');
    
    // Admin Routes - Only accessible to admin users
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        // Dashboard
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        
        // User Management
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
        Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
        Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.destroy');
        
        // Tool Management
        Route::get('/tools', [AdminController::class, 'tools'])->name('tools');
        Route::get('/tools/create', [AdminController::class, 'createTool'])->name('tools.create');
        Route::post('/tools', [AdminController::class, 'storeTool'])->name('tools.store');
        Route::get('/tools/{tool}/edit', [AdminController::class, 'editTool'])->name('tools.edit');
        Route::put('/tools/{tool}', [AdminController::class, 'updateTool'])->name('tools.update');
        Route::delete('/tools/{tool}', [AdminController::class, 'deleteTool'])->name('tools.destroy');
        
        // Category Management
        Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
        Route::get('/categories/create', [AdminController::class, 'createCategory'])->name('categories.create');
        Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
        Route::get('/categories/{category}/edit', [AdminController::class, 'editCategory'])->name('categories.edit');
        Route::put('/categories/{category}', [AdminController::class, 'updateCategory'])->name('categories.update');
        Route::delete('/categories/{category}', [AdminController::class, 'deleteCategory'])->name('categories.destroy');
        
        // Borrowing Management
        Route::get('/borrowings', [AdminController::class, 'borrowings'])->name('borrowings');
        Route::get('/borrowings/create', [AdminController::class, 'createBorrowing'])->name('borrowings.create');
        Route::post('/borrowings', [AdminController::class, 'storeBorrowing'])->name('borrowings.store');
        Route::get('/borrowings/{borrowing}/edit', [AdminController::class, 'editBorrowing'])->name('borrowings.edit');
        Route::put('/borrowings/{borrowing}', [AdminController::class, 'updateBorrowing'])->name('borrowings.update');
        Route::post('/borrowings/{borrowing}/approve', [AdminController::class, 'approveBorrowing'])->name('borrowings.approve');
        Route::post('/borrowings/{borrowing}/reject', [AdminController::class, 'rejectBorrowing'])->name('borrowings.reject');
        Route::delete('/borrowings/{borrowing}', [AdminController::class, 'deleteBorrowing'])->name('borrowings.destroy');
        
        // Return Management
        Route::get('/returns', [AdminController::class, 'returns'])->name('returns');
        Route::post('/returns/{borrowing}', [AdminController::class, 'processReturn'])->name('returns.process');
        
        // Activity Logs
        Route::get('/logs', [AdminController::class, 'logs'])->name('logs');
        Route::delete('/logs', [AdminController::class, 'deleteLogs'])->name('logs.destroy');
    });
    
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

