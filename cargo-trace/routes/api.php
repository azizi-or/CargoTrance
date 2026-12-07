<?php

use App\Http\Controllers\Api\TrackingApiController;
use Illuminate\Support\Facades\Route;

Route::get('/shipments/{shipmentNumber}/tracking', [TrackingApiController::class, 'showShipment'])
    ->name('api.shipments.tracking');

Route::get('/voyages/{voyage}/positions', [TrackingApiController::class, 'voyagePositions'])
    ->name('api.voyages.positions');

Route::post('/voyages/{voyage}/simulate-step', [TrackingApiController::class, 'simulateStep'])
    ->name('api.voyages.simulate-step');
