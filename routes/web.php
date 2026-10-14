<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ItemRequests\Management\ItemRequestController as ManagementItemRequestController;
use App\Http\Controllers\ItemRequests\User\ItemRequestController as UserItemRequestController;
use App\Http\Controllers\LetterArchiveController;
use App\Http\Controllers\LogAuditController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ResetController;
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

Route::middleware('auth')->group(function () {
    Route::get('/reset-password', [ResetController::class, 'index'])->name('reset-password');
    Route::post('/reset-password', [ResetController::class, 'update'])->name('reset-password.update');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'permission:dashboard.view'])
    ->name('dashboard');

Route::prefix('dashboard')
    ->middleware(['auth'])
    ->group(function () {
        // Users
        Route::get('/users', [UserController::class, 'index'])->middleware('permission:users.view')->name('data-user');
        Route::get('/users/create', [UserController::class, 'create'])->middleware('permission:users.create')->name('user.create');
        Route::post('/users', [UserController::class, 'store'])->middleware('permission:users.create')->name('user.store');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->middleware('permission:users.edit')->name('user.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->middleware('permission:users.edit')->name('user.update');
        Route::put('/users/{user}/toggle-active', [UserController::class, 'toggleactive'])->middleware('permission:users.edit')->name('user.update.status');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->middleware('permission:users.delete')->name('user.destroy');

        // Role
        Route::get('/roles', [RoleController::class, 'index'])->middleware('permission:roles.view')->name('data-role');
        Route::get('/roles/create', [RoleController::class, 'create'])->middleware('permission:roles.create')->name('role.create');
        Route::post('/roles', [RoleController::class, 'store'])->middleware('permission:roles.create')->name('role.store');
        Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])->middleware('permission:roles.edit')->name('role.edit');
        Route::put('/roles/{role}', [RoleController::class, 'update'])->middleware('permission:roles.edit')->name('role.update');
        Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->middleware('permission:roles.delete')->name('role.destroy');

        // Bookings
        Route::get('/bookings', [BookingController::class, 'index'])->middleware('permission:bookings.view')->name('data-booking');
        Route::get('/booking/detail/{id}', [BookingController::class, 'show'])->middleware('permission:bookings.view')->name('booking.detail');

       // Inventory
        Route::get('/inventories', [InventoryController::class, 'index'])->middleware('permission:inventories.view')->name('data-inventory');
        Route::get('/inventories/create', [InventoryController::class, 'create'])->middleware('permission:inventories.create')->name('inventory.create');
        Route::post('/inventories', [InventoryController::class, 'store'])->middleware('permission:inventories.create')->name('inventory.store');
        Route::get('/inventories/{inventory}', [InventoryController::class, 'show'])->middleware('permission:inventories.view')->name('inventory.show');
        Route::get('/inventories/{inventory}/edit', [InventoryController::class, 'edit'])->middleware('permission:inventories.edit')->name('inventory.edit');
        Route::put('/inventories/{inventory}', [InventoryController::class, 'update'])->middleware('permission:inventories.edit')->name('inventory.update');
        Route::delete('/inventories/{inventory}', [InventoryController::class, 'destroy'])->middleware('permission:inventories.delete')->name('inventory.destroy');

        // Supplie
        Route::get('/supplies', [SupplieController::class, 'index'])->middleware('permission:supplies.view')->name('data-supplie');
        Route::get('/supplies/create', [SupplieController::class, 'create'])->middleware('permission:supplies.create')->name('supplie.create');
        Route::post('/supplies', [SupplieController::class, 'store'])->middleware('permission:supplies.create')->name('supplie.store');
        Route::get('/supplies/{supply}', [SupplieController::class, 'show'])->middleware('permission:supplies.view')->name('supplie.show');
        Route::get('/supplies/{supply}/edit', [SupplieController::class, 'edit'])->middleware('permission:supplies.edit')->name('supplie.edit');
        Route::put('/supplies/{supply}', [SupplieController::class, 'update'])->middleware('permission:supplies.edit')->name('supplie.update');
        Route::delete('/supplies/{supply}', [SupplieController::class, 'destroy'])->middleware('permission:supplies.delete')->name('supplie.destroy');

        // Unit
        Route::get('/units', [UnitController::class, 'index'])->middleware('permission:units.view')->name('data-unit');
        Route::get('/units/create', [UnitController::class, 'create'])->middleware('permission:units.create')->name('unit.create');
        Route::post('/units', [UnitController::class, 'store'])->middleware('permission:units.create')->name('unit.store');
        Route::get('/units/{unit}/edit', [UnitController::class, 'edit'])->middleware('permission:units.edit')->name('unit.edit');
        Route::put('/units/{unit}', [UnitController::class, 'update'])->middleware('permission:units.edit')->name('unit.update');
        Route::delete('/units/{unit}', [UnitController::class, 'destroy'])->middleware('permission:units.delete')->name('unit.destroy');

        // Room
        Route::get('/rooms', [RoomController::class, 'index'])->middleware('permission:rooms.view')->name('data-room');
        Route::get('/rooms/create', [RoomController::class, 'create'])->middleware('permission:rooms.create')->name('room.create');
         Route::post('/rooms', [RoomController::class, 'store'])->middleware('permission:rooms.create')->name('room.store');
        Route::get('/rooms/{room}/edit', [RoomController::class, 'edit'])->middleware('permission:rooms.edit')->name('room.edit');
        Route::put('/rooms/{room}', [RoomController::class, 'update'])->middleware('permission:rooms.edit')->name('room.update');
        Route::delete('/rooms/{room}', [RoomController::class, 'destroy'])->middleware('permission:rooms.delete')->name('room.destroy');
        
        // Facility
        Route::get('/facilities', [FacilityController::class, 'index'])->middleware('permission:facilities.view')->name('data-facility');
        Route::get('/facilities/create', [FacilityController::class, 'create'])->middleware('permission:facilities.create')->name('facility.create');
        Route::post('/facilities', [FacilityController::class, 'store'])->middleware('permission:facilities.create')->name('facility.store');
        Route::get('/facilities/{facility}/edit', [FacilityController::class, 'edit'])->middleware('permission:facilities.edit')->name('facility.edit');
        Route::put('/facilities/{facility}', [FacilityController::class, 'update'])->middleware('permission:facilities.edit')->name('facility.update');
        Route::delete('/facilities/{facility}', [FacilityController::class, 'destroy'])->middleware('permission:facilities.delete')->name('facility.destroy');


        // Category
        Route::get('/categories', [CategorieController::class, 'index'])->middleware('permission:categories.view')->name('data-category');
        Route::get('/categories/create', [CategorieController::class, 'create'])->middleware('permission:categories.create')->name('category.create');

        // Complaint
        Route::get('/complaints', [ComplaintController::class, 'index'])->middleware('permission:complaints.view')->name('data-complaint');
        Route::get('/complaints/create', [ComplaintController::class, 'create'])->middleware('permission:complaints.create')->name('complaint.create');

        // Permission
        Route::get('/permissions', [PermissionController::class, 'index'])->middleware('permission:permissions.view')->name('data-permission');
        Route::get('/permissions/create', [PermissionController::class, 'create'])->middleware('permission:permissions.create')->name('permission.create');

        // Archive
        Route::get('/archives', [LetterArchiveController::class, 'index'])->middleware('permission:archives.view')->name('data-archive');
        Route::get('/archives/create', [LetterArchiveController::class, 'create'])->middleware('permission:archives.create')->name('archive.create');
        Route::get('/archives/detail', [LetterArchiveController::class, 'show'])->middleware('permission:archives.view')->name('archive.show');
        Route::post('/archives',[LetterArchiveController::class, 'store'])->middleware('permission:archives.create')->name('archive.store');
        Route::get('/archives/{archive}/edit', [LetterArchiveController::class, 'edit'])->middleware('permission:archives.edit')->name('archive.edit');
        Route::put('/archives/{archive}', [LetterArchiveController::class, 'update'])->middleware('permission:archives.edit')->name('archive.update');
        Route::delete('/archives/{archive}', [LetterArchiveController::class, 'destroy'])->middleware('permission:archives.delete')->name('archive.destroy');


      
        Route::get('/item-requests', [ManagementItemRequestController::class, 'index'])
            ->middleware('permission:item-requests.view')->name('data-item-request');
        Route::get('/item-requests/{itemRequest}', [ManagementItemRequestController::class, 'show'])
            ->middleware('permission:item-requests.view')->name('item-request.show');
        Route::put('/item-requests/{itemRequest}/approve', [ManagementItemRequestController::class, 'approve'])
            ->middleware('permission:item-requests.approve')->name('item-request.approve');
        Route::delete('/item-requests/{itemRequest}', [ManagementItemRequestController::class, 'destroy'])
            ->middleware('permission:item-requests.delete')->name('item-request.destroy');

        
        Route::prefix('my-item-request')->group(function () {
            Route::get('/', [UserItemRequestController::class, 'index'])
                ->middleware('permission:my-item-requests.view')->name('data-my-item-request');
            Route::get('/create', [UserItemRequestController::class, 'create'])
                ->middleware('permission:my-item-requests.create')->name('my-item-request.create');
            Route::post('/', [UserItemRequestController::class, 'store'])
                ->middleware('permission:my-item-requests.create')->name('my-item-request.store');
            Route::get('/{itemRequest}/edit', [UserItemRequestController::class, 'edit'])
                ->middleware('permission:my-item-requests.edit')->name('my-item-request.edit');
            Route::put('/{itemRequest}', [UserItemRequestController::class, 'update'])
                ->middleware('permission:my-item-requests.edit')->name('my-item-request.update');
            Route::delete('/{itemRequest}', [UserItemRequestController::class, 'destroy'])
                ->middleware('permission:my-item-requests.delete')->name('my-item-request.destroy');
        });

        // LogAudit
        Route::get('/log-audits', [LogAuditController::class, 'index'])->middleware('permission:log-audits.view')->name('data-log-audit');
        Route::get('/log-audits/create', [LogAuditController::class, 'create'])->middleware('permission:log-audits.create')->name('log-audit.create');
    });
