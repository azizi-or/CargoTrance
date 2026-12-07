<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CarrierController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PublicTrackingController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\ShipmentRequestController;
use App\Http\Controllers\VesselController;
use App\Http\Controllers\VoyageController;
use Illuminate\Support\Facades\Route;

// Public Routes (Tanpa Login)
Route::get('/', [PublicTrackingController::class, 'index'])->name('public.track');
Route::get('/track', [PublicTrackingController::class, 'index']);

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated Routes (Semua Role)
Route::middleware(['auth', 'role:admin,operator,customer'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/shipment-requests', [ShipmentRequestController::class, 'index'])->name('shipment-requests.index');
    Route::get('/shipment-requests/{shipmentRequest}', [ShipmentRequestController::class, 'show'])->whereNumber('shipmentRequest')->name('shipment-requests.show');

    Route::get('/shipments', [ShipmentController::class, 'index'])->name('shipments.index');
    Route::get('/shipments/{shipment}', [ShipmentController::class, 'show'])->whereNumber('shipment')->name('shipments.show');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.mark-read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.mark-all-read');
});

// Customer & Operator: Mengajukan Permintaan Pengiriman (Online / Walk-in)
Route::middleware(['auth', 'role:operator,customer'])->group(function () {
    Route::get('/shipment-requests/create', [ShipmentRequestController::class, 'create'])->name('shipment-requests.create');
    Route::post('/shipment-requests', [ShipmentRequestController::class, 'store'])->name('shipment-requests.store');
});

// Operator Only: Operasional Pengiriman, Tracking & Exception
Route::middleware(['auth', 'role:operator'])->group(function () {
    Route::post('/shipment-requests/{shipmentRequest}/review', [ShipmentRequestController::class, 'review'])->name('shipment-requests.review');
    Route::post('/shipment-requests/{shipmentRequest}/approve', [ShipmentRequestController::class, 'approve'])->name('shipment-requests.approve');

    Route::post('/shipments/{shipment}/assign-voyage', [ShipmentController::class, 'assignVoyage'])->name('shipments.assign-voyage');
    Route::post('/shipments/{shipment}/tracking', [ShipmentController::class, 'storeTracking'])->name('shipments.tracking.store');
    Route::post('/shipments/{shipment}/exceptions', [ShipmentController::class, 'storeException'])->name('shipments.exceptions.store');
    Route::patch('/shipments/{shipment}/exceptions/{exception}', [ShipmentController::class, 'resolveException'])->name('shipments.exceptions.resolve');
});

// Admin & Operator: Manajemen Voyage & Master Data View
Route::middleware(['auth', 'role:admin,operator'])->group(function () {
    Route::get('/voyages', [VoyageController::class, 'index'])->name('voyages.index');
    Route::get('/voyages/create', [VoyageController::class, 'create'])->name('voyages.create');
    Route::post('/voyages', [VoyageController::class, 'store'])->name('voyages.store');
    Route::get('/voyages/{voyage}', [VoyageController::class, 'show'])->name('voyages.show');
    Route::patch('/voyages/{voyage}/status', [VoyageController::class, 'updateStatus'])->name('voyages.update-status');
    Route::post('/voyages/{voyage}/stops', [VoyageController::class, 'storeStop'])->name('voyages.stops.store');
    Route::post('/voyages/{voyage}/positions', [VoyageController::class, 'storePosition'])->name('voyages.positions.store');

    Route::get('/locations', [LocationController::class, 'index'])->name('locations.index');
    Route::get('/carriers', [CarrierController::class, 'index'])->name('carriers.index');
    Route::get('/vessels', [VesselController::class, 'index'])->name('vessels.index');
});

// Admin Only: Kelola Master Data & Audit Log
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('locations', LocationController::class)->except(['index', 'show']);
    Route::resource('carriers', CarrierController::class)->except(['index', 'show']);
    Route::resource('vessels', VesselController::class)->except(['index', 'show']);
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
});
