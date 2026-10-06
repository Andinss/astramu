<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ItemRequestController;
use App\Http\Controllers\LetterArchiveController;
use App\Http\Controllers\LogAuditController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\SupplieController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\UserController;

Route::redirect('/', '/login');
// Auth
Route::get('/login', [AuthController::class, 'index'])->name('login.view');
Route::post('/login/auth', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('dashboard')
    ->middleware(['auth', 'role:SuperAdmin'])
    ->group(function () {
        // SuperAdmin
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Bookings
        Route::get('/bookings', [BookingController::class, 'index'])->name('data-booking');
        Route::get('/booking/detail/{id}', [BookingController::class, 'show'])->name('booking.detail');

        // Inventory
        Route::get('/inventories', [InventoryController::class, 'index'])->name('data-inventory');
        Route::get('/inventories/create', [InventoryController::class, 'create'])->name('inventory.create');

        // Supplie
        Route::get('/supplies', [SupplieController::class, 'index'])->name('data-supplie');
        Route::get('/supplies/create', [SupplieController::class, 'create'])->name('supplie.create');

        // Unit
        Route::get('/units', [UnitController::class, 'index'])->name('data-unit');
        Route::get('/units/create', [UnitController::class, 'create'])->name('unit.create');

        // Room
        Route::get('/rooms', [RoomController::class, 'index'])->name('data-room');
        Route::get('/rooms/create', [RoomController::class, 'create'])->name('room.create');

        // Category
        Route::get('/categories', [CategorieController::class, 'index'])->name('data-category');
        Route::get('/categories/create', [CategorieController::class, 'create'])->name('category.create');

        // Complaint
        Route::get('/complaints', [ComplaintController::class, 'index'])->name('data-complaint');
        Route::get('/complaints/create', [ComplaintController::class, 'create'])->name('complaint.create');

        // User
        Route::get('/users', [UserController::class, 'index'])->name('data-user');
        Route::get('/users/create', [UserController::class, 'create'])->name('user.create');

        // Role
        Route::get('/roles', [RoleController::class, 'index'])->name('data-role');
        Route::get('/roles/create', [RoleController::class, 'create'])->name('role.create');

        // Permission
        Route::get('/permissions', [PermissionController::class, 'index'])->name('data-permission');
        Route::get('/permissions/create', [PermissionController::class, 'create'])->name('permission.create');

        //Archive
        Route::get('/archives', [LetterArchiveController::class, 'index'])->name('data-archive');
        Route::get('/archives/create', [LetterArchiveController::class, 'create'])->name('archive.create');

        //ItemRequest
        Route::get('/item-requests', [ItemRequestController::class, 'index'])->name('data-item-request');
        Route::get('/item-requests/create', [ItemRequestController::class, 'create'])->name('item-request.create');

        // LogAudit
        Route::get('/log-audits', [LogAuditController::class, 'index'])->name('data-log-audit');
        Route::get('/log-audits/create', [LogAuditController::class, 'create'])->name('log-audit.create');
    });

// Users
