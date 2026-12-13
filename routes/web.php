<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\RepairJobController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::resource('vehicles', VehicleController::class)
    ->only(['index', 'create', 'store']);

Route::resource('repair-jobs', RepairJobController::class);

Route::post('repair-jobs/{repairJob}/work-items', [RepairJobController::class, 'storeWorkItem'])
    ->name('repair-jobs.work-items.store');
