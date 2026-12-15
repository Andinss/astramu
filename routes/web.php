<?php

use App\Http\Controllers\AcademicPeriodController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Bookings\Management\BookingController;
use App\Http\Controllers\Bookings\User\BookingController as UserBookingController;
use App\Http\Controllers\Complaints\Management\FacilityComplaintController as ManagementComplaintController;
use App\Http\Controllers\Complaints\User\FacilityComplaintController as UserComplaintController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ItemRequests\Management\ItemRequestController as ManagementItemRequestController;
use App\Http\Controllers\ItemRequests\User\ItemRequestController as UserItemRequestController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LetterArchiveController;
use App\Http\Controllers\LogAuditController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ResetController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\StudyProgramController;
use App\Http\Controllers\SupplyController as ManagementSupplyController;
use App\Http\Controllers\SupplyRequests\Management\SupplyRequestController as ManagementSupplyRequestController;
use App\Http\Controllers\SupplyRequests\User\SupplyRequestController as UserSupplyRequestController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Route::redirect('/', '/login');
Route::get('/', [LandingController::class, 'index'])->name('welcome');

// Data kalender section "Jadwal" landing page (publik, tanpa login).
Route::get('/landing/jadwal', [LandingController::class, 'schedule'])
    ->middleware('throttle:30,1')
    ->name('landing.schedule');
// Auth
Route::get('/login', [AuthController::class, 'index'])->middleware('guest')->name('login.view');
Route::post('/login/auth', [AuthController::class, 'login'])->middleware('throttle:login')->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Tujuan scan QR inventaris (publik — token bersifat rahasia, tanpa login).
// Menampilkan halaman informasi inventaris publik, bukan dashboard.
Route::get('/scan-inventory/{code}', [InventoryController::class, 'scanQr'])->name('inventory.qr.scan');

// Lupa & reset password via email
Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])
    ->middleware('throttle:forgot-password')
    ->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
Route::post('/reset-password/{token}', [AuthController::class, 'resetPassword'])
    ->middleware('throttle:reset-password')
    ->name('password.update');

// Reset password wajib setelah login (mis. akun baru / direset admin)
Route::middleware('auth')->group(function () {
    Route::get('/reset-password', [ResetController::class, 'index'])->name('reset-password');
    Route::post('/reset-password', [ResetController::class, 'update'])
        ->middleware('throttle:reset-password')
        ->name('reset-password.update');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'permission:dashboard.view'])
    ->name('dashboard');

Route::prefix('dashboard')
    ->middleware(['auth'])
    ->group(function () {

        // Export rekap dashboard (Excel/PDF) — sebelum route /dashboard/{...}.
        Route::post('/export', [DashboardController::class, 'export'])
            ->middleware('permission:dashboard.view')
            ->name('dashboard.export');
        Route::get('/print', [DashboardController::class, 'print'])
            ->middleware('permission:dashboard.view')
            ->name('dashboard.print');

        Route::get('/notification', [NotificationController::class, 'index'])
            ->name('data-notification');
        Route::post('/notification/read-all', [NotificationController::class, 'markAllRead'])
            ->name('notification.read-all');
        Route::match(['GET', 'POST'], '/notification/{notification}/read', [NotificationController::class, 'markRead'])
            ->name('notification.read');
        // Users
        Route::get('/users', [UserController::class, 'index'])
            ->middleware('permission:users.view')
            ->name('data-user');
        Route::get('/users/create', [UserController::class, 'create'])
            ->middleware('permission:users.create')
            ->name('user.create');
        Route::post('/users', [UserController::class, 'store'])
            ->middleware('permission:users.create')
            ->name('user.store');

        // Users (Export/Import dari modal) — sebelum /users/{user}.
        Route::post('/users/export', [UserController::class, 'export'])
            ->middleware('permission:users.export')
            ->name('user.export');
        Route::get('/users/print', [UserController::class, 'print'])
            ->middleware('permission:users.export')
            ->name('user.print');
        Route::get('/users/template', [UserController::class, 'template'])
            ->middleware('permission:users.import')
            ->name('user.template');
        Route::post('/users/import', [UserController::class, 'import'])
            ->middleware(['permission:users.import', 'throttle:imports'])
            ->name('user.import');

        Route::get('/users/{user}/edit', [UserController::class, 'edit'])
            ->middleware('permission:users.edit')
            ->name('user.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])
            ->middleware('permission:users.edit')
            ->name('user.update');
        Route::put('/users/{user}/toggle-active', [UserController::class, 'toggleactive'])
            ->middleware('permission:users.edit')
            ->name('user.update.status');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])
            ->middleware('permission:users.delete')
            ->name('user.destroy');

        // Role
        Route::get('/roles', [RoleController::class, 'index'])
            ->middleware('permission:roles.view')
            ->name('data-role');
        Route::get('/roles/create', [RoleController::class, 'create'])
            ->middleware('permission:roles.create')
            ->name('role.create');
        Route::post('/roles', [RoleController::class, 'store'])
            ->middleware('permission:roles.create')
            ->name('role.store');
        Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])
            ->middleware('permission:roles.edit')
            ->name('role.edit');
        Route::put('/roles/{role}', [RoleController::class, 'update'])
            ->middleware('permission:roles.edit')
            ->name('role.update');
        Route::delete('/roles/{role}', [RoleController::class, 'destroy'])
            ->middleware('permission:roles.delete')
            ->name('role.destroy');

        // Bookings
        Route::get('/bookings', [BookingController::class, 'index'])
            ->middleware('permission:bookings.view')
            ->name('data-booking');

        // Kalender jadwal (tampil-saja, JSON untuk FullCalendar)
        Route::get('/bookings/events', [BookingController::class, 'events'])
            ->middleware('permission:bookings.view')
            ->name('schedule.list');

        // Bookings (Export dari modal) — daftarkan sebelum /bookings/{booking}.
        Route::post('/bookings/export', [BookingController::class, 'export'])
            ->middleware('permission:bookings.export')
            ->name('booking.export');
        Route::get('/bookings/print', [BookingController::class, 'print'])
            ->middleware('permission:bookings.export')
            ->name('booking.print');

        // Bookings (Management) — tambah/ubah/hapus tetap di halaman booking,
        // memakai controller & form yang sama dengan pengajuan user.
        Route::get('/bookings/create', [UserBookingController::class, 'create'])
            ->middleware('permission:bookings.create')
            ->name('booking.create');
        Route::post('/bookings', [UserBookingController::class, 'store'])
            ->middleware('permission:bookings.create')
            ->name('booking.store');
        Route::get('/bookings/{booking}/edit', [UserBookingController::class, 'edit'])
            ->middleware('permission:bookings.edit')
            ->name('booking.edit');
        Route::put('/bookings/{booking}', [UserBookingController::class, 'update'])
            ->middleware('permission:bookings.edit')
            ->name('booking.update');
        Route::delete('/bookings/{booking}', [UserBookingController::class, 'destroy'])
            ->middleware('permission:bookings.delete')
            ->name('booking.destroy');

        // Bookings (Management) — detail, approve & pengembalian
        Route::get('/bookings/{booking}', [BookingController::class, 'show'])
            ->middleware('permission:bookings.view')
            ->name('booking.show');
        Route::put('/bookings/{booking}/approve', [BookingController::class, 'approve'])
            ->middleware('permission:bookings.approve')
            ->name('booking.approve');
        Route::put('/bookings/{booking}/complete', [BookingController::class, 'complete'])
            ->middleware('permission:bookings.approve')
            ->name('booking.complete');

        // Bookings (User) — pengajuan peminjaman milik sendiri
        Route::prefix('my-booking')->group(function () {
            Route::get('/', [UserBookingController::class, 'index'])
                ->middleware('permission:my-bookings.view')
                ->name('data-my-booking');
            Route::get('/create', [UserBookingController::class, 'create'])
                ->middleware('permission:my-bookings.create,bookings.create')
                ->name('my-booking.create');
            Route::get('/events', [UserBookingController::class, 'events'])
                ->middleware('permission:my-bookings.view')
                ->name('my-booking.events');
            Route::post('/', [UserBookingController::class, 'store'])
                ->middleware('permission:my-bookings.create,bookings.create')
                ->name('my-booking.store');
            Route::get('/{booking}', [UserBookingController::class, 'show'])
                ->middleware('permission:my-bookings.view')
                ->name('my-booking.show');
            Route::get('/{booking}/edit', [UserBookingController::class, 'edit'])
                ->middleware('permission:my-bookings.edit,bookings.edit')
                ->name('my-booking.edit');
            Route::put('/{booking}', [UserBookingController::class, 'update'])
                ->middleware('permission:my-bookings.edit,bookings.edit')
                ->name('my-booking.update');
            Route::delete('/{booking}', [UserBookingController::class, 'destroy'])
                ->middleware('permission:my-bookings.delete,bookings.delete')
                ->name('my-booking.destroy');
            Route::put('/{booking}/rooms/{room}/return', [UserBookingController::class, 'returnRoom'])
                ->middleware(['permission:my-bookings.edit', 'throttle:uploads'])
                ->name('my-booking.return-room');
            Route::put('/{booking}/items/{item}/return', [UserBookingController::class, 'returnItem'])
                ->middleware(['permission:my-bookings.edit', 'throttle:uploads'])
                ->name('my-booking.return-item');
        });

        // Schedule (kelola jadwal kuliah — daftar, tambah, ubah, hapus)
        Route::get('/schedules', [ScheduleController::class, 'index'])
            ->middleware('permission:schedule.view')
            ->name('data-schedule');
        Route::get('/schedules/create', [ScheduleController::class, 'create'])
            ->middleware('permission:schedule.create')
            ->name('schedule.create');
        Route::post('/schedules', [ScheduleController::class, 'store'])
            ->middleware('permission:schedule.create')
            ->name('schedule.store');
        Route::get('/schedules/{schedule}/edit', [ScheduleController::class, 'edit'])
            ->middleware('permission:schedule.edit')
            ->name('schedule.edit');
        Route::put('/schedules/{schedule}', [ScheduleController::class, 'update'])
            ->middleware('permission:schedule.edit')
            ->name('schedule.update');
        Route::delete('/schedules/{schedule}', [ScheduleController::class, 'destroy'])
            ->middleware('permission:schedule.delete')
            ->name('schedule.destroy');

        // Schedule (Export/Import dari modal)
        Route::post('/schedules/export', [ScheduleController::class, 'export'])
            ->middleware('permission:schedule.export')
            ->name('schedule.export');
        Route::get('/schedules/template', [ScheduleController::class, 'template'])
            ->middleware('permission:schedule.import')
            ->name('schedule.template');
        Route::post('/schedules/import', [ScheduleController::class, 'import'])
            ->middleware(['permission:schedule.import', 'throttle:imports'])
            ->name('schedule.import');
        Route::post('/schedules/import/validate', [ScheduleController::class, 'validateImport'])
            ->middleware(['permission:schedule.import', 'throttle:imports'])
            ->name('schedule.import.validate');
        Route::get('/schedules/print', [ScheduleController::class, 'print'])
            ->middleware('permission:schedule.export')
            ->name('schedule.print');

        // Inventory
        Route::get('/inventories', [InventoryController::class, 'index'])
            ->middleware('permission:inventories.view')
            ->name('data-inventory');

        // Inventaris (Export dari modal) — daftarkan sebelum /inventories/{inventory}.
        Route::post('/inventories/export', [InventoryController::class, 'export'])
            ->middleware('permission:inventories.export')
            ->name('inventory.export');
        Route::get('/inventories/print', [InventoryController::class, 'print'])
            ->middleware('permission:inventories.export')
            ->name('inventory.print');

        Route::get('/inventories/create', [InventoryController::class, 'create'])
            ->middleware('permission:inventories.create')
            ->name('inventory.create');
        Route::post('/inventories', [InventoryController::class, 'store'])
            ->middleware(['permission:inventories.create', 'throttle:uploads'])
            ->name('inventory.store');
        Route::get('/inventories/{inventory}', [InventoryController::class, 'show'])
            ->middleware('permission:inventories.view')
            ->name('inventory.show');

        // QR inventaris: generate gambar + halaman cetak (tanpa library PDF)
        Route::get('/inventories/{inventory}/qr', [InventoryController::class, 'generateQr'])
            ->middleware('permission:inventories.view')
            ->name('inventory.qr.generate');
        Route::get('/inventories/{inventory}/qr/print', [InventoryController::class, 'printQr'])
            ->middleware('permission:inventories.view')
            ->name('inventory.qr.print');
        Route::get('/inventories/{inventory}/edit', [InventoryController::class, 'edit'])
            ->middleware('permission:inventories.edit')
            ->name('inventory.edit');
        Route::put('/inventories/{inventory}', [InventoryController::class, 'update'])
            ->middleware(['permission:inventories.edit', 'throttle:uploads'])
            ->name('inventory.update');
        Route::delete('/inventories/{inventory}', [InventoryController::class, 'destroy'])
            ->middleware('permission:inventories.delete')
            ->name('inventory.destroy');

        // Supply (Management)
        Route::get('/supplies', [ManagementSupplyController::class, 'index'])
            ->middleware('permission:supplies.view')
            ->name('data-supplie');
        Route::get('/supplies/create', [ManagementSupplyController::class, 'create'])
            ->middleware('permission:supplies.create')
            ->name('supplie.create');
        Route::post('/supplies', [ManagementSupplyController::class, 'store'])
            ->middleware(['permission:supplies.create', 'throttle:uploads'])
            ->name('supplie.store');

        // Supply (Export dari modal) — sebelum route show.
        Route::post('/supplies/export', [ManagementSupplyController::class, 'exportSupplies'])
            ->middleware('permission:supplies.export')
            ->name('supplie.export');
        Route::get('/supplies/print', [ManagementSupplyController::class, 'printSupplies'])
            ->middleware('permission:supplies.export')
            ->name('supplie.print');

        Route::get('/supplies/{supply}', [ManagementSupplyController::class, 'show'])
            ->middleware('permission:supplies.view')
            ->name('supplie.show');
        Route::get('/supplies/{supply}/edit', [ManagementSupplyController::class, 'edit'])
            ->middleware('permission:supplies.edit')
            ->name('supplie.edit');
        Route::put('/supplies/{supply}', [ManagementSupplyController::class, 'update'])
            ->middleware(['permission:supplies.edit', 'throttle:uploads'])
            ->name('supplie.update');
        Route::delete('/supplies/{supply}', [ManagementSupplyController::class, 'destroy'])
            ->middleware('permission:supplies.delete')
            ->name('supplie.destroy');
        Route::post('/supplies/{supply}/transaction', [ManagementSupplyController::class, 'transactionStore'])
            ->middleware('permission:supplies.edit')
            ->name('supplie.transaction');

        // Supply Request (Management)
        Route::get('/supply-requests', [ManagementSupplyRequestController::class, 'index'])
            ->middleware('permission:supplies.view')
            ->name('supply-request.index');
        Route::post('/supply-requests/export', [ManagementSupplyRequestController::class, 'export'])
            ->middleware('permission:supplies.export')
            ->name('supply-request.export');
        Route::get('/supply-requests/print', [ManagementSupplyRequestController::class, 'print'])
            ->middleware('permission:supplies.export')
            ->name('supply-request.print');
        Route::get('/supply-requests/{supplyRequest}', [ManagementSupplyRequestController::class, 'show'])
            ->middleware('permission:supplies.view')
            ->name('supply-request.show');
        Route::put('/supply-requests/{supplyRequest}/complete', [ManagementSupplyRequestController::class, 'complete'])
            ->middleware('permission:supplies.edit')
            ->name('supply-request.complete');

        // Supply (User)
        Route::prefix('my-supplies')->group(function () {
            Route::get('/', [UserSupplyRequestController::class, 'index'])
                ->middleware('permission:my-supplies.view')
                ->name('data-my-supply');
            Route::get('/{supply}', [UserSupplyRequestController::class, 'show'])
                ->middleware('permission:my-supplies.view')
                ->name('my-supply.show');
            Route::post('/{supply}/request', [UserSupplyRequestController::class, 'requestStore'])
                ->middleware('permission:my-supplies.view')
                ->name('my-supply.request');
        });

        // Supply Request (User)
        Route::get('/my-supply-requests', [UserSupplyRequestController::class, 'requestIndex'])
            ->middleware('permission:my-supplies.view')
            ->name('my-supply-request.index');
        Route::get('/my-supply-requests/{supplyRequest}', [UserSupplyRequestController::class, 'requestShow'])
            ->middleware('permission:my-supplies.view')
            ->name('my-supply-request.show');

        // Unit
        Route::get('/units', [UnitController::class, 'index'])
            ->middleware('permission:units.view')
            ->name('data-unit');
        Route::get('/units/create', [UnitController::class, 'create'])
            ->middleware('permission:units.create')
            ->name('unit.create');
        Route::post('/units', [UnitController::class, 'store'])
            ->middleware('permission:units.create')
            ->name('unit.store');
        Route::get('/units/{unit}/edit', [UnitController::class, 'edit'])
            ->middleware('permission:units.edit')
            ->name('unit.edit');
        Route::put('/units/{unit}', [UnitController::class, 'update'])
            ->middleware('permission:units.edit')
            ->name('unit.update');
        Route::delete('/units/{unit}', [UnitController::class, 'destroy'])
            ->middleware('permission:units.delete')
            ->name('unit.destroy');

        // Room
        Route::get('/rooms', [RoomController::class, 'index'])
            ->middleware('permission:rooms.view')
            ->name('data-room');
        Route::get('/rooms/create', [RoomController::class, 'create'])
            ->middleware('permission:rooms.create')
            ->name('rooms.create');
        Route::post('/rooms', [RoomController::class, 'store'])
            ->middleware('permission:rooms.create')
            ->name('rooms.store');

        // Room (Export/Import dari modal) — daftarkan sebelum /rooms/{room}.
        Route::post('/rooms/export', [RoomController::class, 'export'])
            ->middleware('permission:rooms.export')
            ->name('room.export');
        Route::get('/rooms/template', [RoomController::class, 'template'])
            ->middleware('permission:rooms.import')
            ->name('room.template');
        Route::post('/rooms/import', [RoomController::class, 'import'])
            ->middleware(['permission:rooms.import', 'throttle:imports'])
            ->name('room.import');
        Route::get('/rooms/print', [RoomController::class, 'print'])
            ->middleware('permission:rooms.export')
            ->name('room.print');

        // Harus didaftarkan sebelum /rooms/{room} agar tidak ditangkap route show.
        Route::get('/rooms/preview-code', [RoomController::class, 'previewCode'])
            ->middleware('permission:rooms.view,rooms.create,rooms.edit')
            ->name('rooms.preview-code');
        Route::get('/rooms/{room}/edit', [RoomController::class, 'edit'])
            ->middleware('permission:rooms.edit')
            ->name('room.edit');
        Route::put('/rooms/{room}', [RoomController::class, 'update'])
            ->middleware('permission:rooms.edit')
            ->name('room.update');
        Route::delete('/rooms/{room}', [RoomController::class, 'destroy'])
            ->middleware('permission:rooms.delete')
            ->name('room.destroy');
        Route::get('/rooms/{room}', [RoomController::class, 'show'])
            ->middleware('permission:rooms.view')
            ->name('room.show');

        // Room Image Management
        Route::post('/rooms/{room}/images/upload', [RoomController::class, 'uploadImage'])
            ->middleware(['permission:rooms.edit', 'throttle:uploads'])
            ->name('room.upload.image');
        Route::delete('/rooms/{room}/images', [RoomController::class, 'deleteImage'])
            ->middleware('permission:rooms.delete')
            ->name('room.delete.image');

        // Complaint (Management)
        Route::get('/complaints', [ManagementComplaintController::class, 'index'])
            ->middleware('permission:complaints.view')
            ->name('data-complaint');

        // Complaint (Export dari modal) — daftarkan sebelum /complaints/{complaint}.
        Route::post('/complaints/export', [ManagementComplaintController::class, 'export'])
            ->middleware('permission:complaints.export')
            ->name('complaint.export');
        Route::get('/complaints/print', [ManagementComplaintController::class, 'print'])
            ->middleware('permission:complaints.export')
            ->name('complaint.print');

        Route::get('/complaints/{complaint}', [ManagementComplaintController::class, 'show'])
            ->middleware('permission:complaints.view')
            ->name('complaint.show');
        Route::put('/complaints/{complaint}', [ManagementComplaintController::class, 'update'])
            ->middleware(['permission:complaints.update', 'throttle:uploads'])
            ->name('complaint.update');

        // Complaint (User)
        Route::prefix('my-complaint')->group(function () {
            Route::get('/', [UserComplaintController::class, 'index'])
                ->middleware('permission:my-complaints.view')
                ->name('data-my-complaint');
            Route::get('/create', [UserComplaintController::class, 'create'])
                ->middleware('permission:my-complaints.create')
                ->name('my-complaint.create');
            Route::post('/', [UserComplaintController::class, 'store'])
                ->middleware(['permission:my-complaints.create', 'throttle:uploads'])
                ->name('my-complaint.store');
            Route::get('/{complaint}', [UserComplaintController::class, 'show'])
                ->middleware('permission:my-complaints.view')
                ->name('my-complaint.show');
            Route::delete('/{complaint}', [UserComplaintController::class, 'destroy'])
                ->middleware('permission:my-complaints.view') // atau permission:my-complaints.create
                ->name('my-complaint.destroy');
        });

        // Permission
        Route::get('/permissions', [PermissionController::class, 'index'])
            ->middleware('permission:permissions.view')
            ->name('data-permission');
        Route::get('/permissions/create', [PermissionController::class, 'create'])
            ->middleware('permission:permissions.create')
            ->name('permission.create');

        // Archive
        Route::get('/archives', [LetterArchiveController::class, 'index'])
            ->middleware('permission:archives.view')
            ->name('data-archive');
        Route::get('/archives/create', [LetterArchiveController::class, 'create'])
            ->middleware('permission:archives.create')
            ->name('archive.create');
        Route::get('/archives/{archive}', [LetterArchiveController::class, 'show'])
            ->middleware('permission:archives.view')
            ->name('archive.show');
        Route::post('/archives', [LetterArchiveController::class, 'store'])
            ->middleware(['permission:archives.create', 'throttle:uploads'])
            ->name('archive.store');
        Route::get('/archives/{archive}/edit', [LetterArchiveController::class, 'edit'])
            ->middleware('permission:archives.edit')
            ->name('archive.edit');
        Route::put('/archives/{archive}', [LetterArchiveController::class, 'update'])
            ->middleware(['permission:archives.edit', 'throttle:uploads'])
            ->name('archive.update');
        Route::delete('/archives/{archive}', [LetterArchiveController::class, 'destroy'])
            ->middleware('permission:archives.delete')
            ->name('archive.destroy');

        // Item Requests (Management)
        // Kode pengajuan mengandung "/" (contoh: 01/BAUK-UM/P/XI/2026), jadi
        // parameter {itemRequest} harus diizinkan menangkap lebih dari satu segmen.
        Route::get('/item-requests', [ManagementItemRequestController::class, 'index'])
            ->middleware('permission:item-requests.view')
            ->name('data-item-request');

        // Item Requests (Export dari modal) — daftarkan sebelum /item-requests/{itemRequest}.
        Route::post('/item-requests/export', [ManagementItemRequestController::class, 'export'])
            ->middleware('permission:item-requests.export')
            ->name('item-request.export');
        Route::get('/item-requests/print', [ManagementItemRequestController::class, 'print'])
            ->middleware('permission:item-requests.export')
            ->name('item-request.print');

        Route::put('/item-requests/{itemRequest}/approve', [ManagementItemRequestController::class, 'approve'])
            ->where('itemRequest', '.*')
            ->middleware('permission:item-requests.approve-step-1,item-requests.approve-step-2')
            ->name('item-request.approve');
        Route::put('/item-requests/{itemRequest}/retrieve', [ManagementItemRequestController::class, 'retrieve'])
            ->where('itemRequest', '.*')
            ->middleware('permission:item-requests.retrieve')
            ->name('item-request.retrieve');
        Route::delete('/item-requests/{itemRequest}', [ManagementItemRequestController::class, 'destroy'])
            ->where('itemRequest', '.*')
            ->middleware('permission:item-requests.delete')
            ->name('item-request.destroy');
        // Daftarkan show paling akhir agar tidak menangkap route dengan suffix.
        Route::get('/item-requests/{itemRequest}', [ManagementItemRequestController::class, 'show'])
            ->where('itemRequest', '.*')
            ->middleware('permission:item-requests.view')
            ->name('item-request.show');

        // Item Requests (User)
        Route::prefix('my-item-request')->group(function () {
            Route::get('/', [UserItemRequestController::class, 'index'])
                ->middleware('permission:my-item-requests.view')
                ->name('data-my-item-request');
            Route::get('/create', [UserItemRequestController::class, 'create'])
                ->middleware('permission:my-item-requests.create')
                ->name('my-item-request.create');
            Route::post('/', [UserItemRequestController::class, 'store'])
                ->middleware('permission:my-item-requests.create')
                ->name('my-item-request.store');
            Route::get('/{itemRequest}/edit', [UserItemRequestController::class, 'edit'])
                ->where('itemRequest', '.*')
                ->middleware('permission:my-item-requests.edit')
                ->name('my-item-request.edit');
            Route::put('/{itemRequest}', [UserItemRequestController::class, 'update'])
                ->where('itemRequest', '.*')
                ->middleware('permission:my-item-requests.edit')
                ->name('my-item-request.update');
            Route::delete('/{itemRequest}', [UserItemRequestController::class, 'destroy'])
                ->where('itemRequest', '.*')
                ->middleware('permission:my-item-requests.delete')
                ->name('my-item-request.destroy');
            // Daftarkan show paling akhir agar tidak menangkap /create atau /edit.
            Route::get('/{itemRequest}', [UserItemRequestController::class, 'show'])
                ->where('itemRequest', '.*')
                ->middleware('permission:my-item-requests.view')
                ->name('my-item-request.show');
        });

        // Academic Period (Tahun Ajaran)
        Route::get('/academic-periods', [AcademicPeriodController::class, 'index'])
            ->middleware('permission:academic-periods.view')
            ->name('data-academic-period');
        Route::get('/academic-periods/create', [AcademicPeriodController::class, 'create'])
            ->middleware('permission:academic-periods.create')
            ->name('academic-period.create');
        Route::post('/academic-periods', [AcademicPeriodController::class, 'store'])
            ->middleware('permission:academic-periods.create')
            ->name('academic-period.store');
        Route::get('/academic-periods/{academicPeriod}', [AcademicPeriodController::class, 'show'])
            ->middleware('permission:academic-periods.view')
            ->name('academic-period.show');
        Route::get('/academic-periods/{academicPeriod}/edit', [AcademicPeriodController::class, 'edit'])
            ->middleware('permission:academic-periods.edit')
            ->name('academic-period.edit');
        Route::put('/academic-periods/{academicPeriod}', [AcademicPeriodController::class, 'update'])
            ->middleware('permission:academic-periods.edit')
            ->name('academic-period.update');
        Route::delete('/academic-periods/{academicPeriod}', [AcademicPeriodController::class, 'destroy'])
            ->middleware('permission:academic-periods.delete')
            ->name('academic-period.destroy');

        // Study Program (Program Studi)
        Route::get('/study-programs', [StudyProgramController::class, 'index'])
            ->middleware('permission:study-programs.view')
            ->name('data-study-program');
        Route::get('/study-programs/create', [StudyProgramController::class, 'create'])
            ->middleware('permission:study-programs.create')
            ->name('study-program.create');
        Route::post('/study-programs', [StudyProgramController::class, 'store'])
            ->middleware('permission:study-programs.create')
            ->name('study-program.store');
        Route::get('/study-programs/{studyProgram}/edit', [StudyProgramController::class, 'edit'])
            ->middleware('permission:study-programs.edit')
            ->name('study-program.edit');
        Route::put('/study-programs/{studyProgram}', [StudyProgramController::class, 'update'])
            ->middleware('permission:study-programs.edit')
            ->name('study-program.update');
        Route::delete('/study-programs/{studyProgram}', [StudyProgramController::class, 'destroy'])
            ->middleware('permission:study-programs.delete')
            ->name('study-program.destroy');

        // LogAudit
        Route::get('/log-audits', [LogAuditController::class, 'index'])
            ->middleware('permission:log-audits.view')
            ->name('data-log-audit');
        Route::get('/log-audits/create', [LogAuditController::class, 'create'])
            ->middleware('permission:log-audits.create')
            ->name('log-audit.create');
    });