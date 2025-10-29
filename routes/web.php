<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReservationController;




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

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



Route::middleware(['auth'])->group(function () {

    // USER FORMS
    Route::get('/reserve/car', [ReservationController::class, 'carCreate'])->name('reserve.car.create');
    Route::post('/reserve/car', [ReservationController::class, 'carStore'])->name('reserve.car.store');

    Route::get('/reserve/lrm', [ReservationController::class, 'lrmCreate'])->name('reserve.lrm.create');
    Route::post('/reserve/lrm', [ReservationController::class, 'lrmStore'])->name('reserve.lrm.store');

    Route::get('/reserve/hall', [ReservationController::class, 'hallCreate'])->name('reserve.hall.create');
    Route::post('/reserve/hall', [ReservationController::class, 'hallStore'])->name('reserve.hall.store');





    // ADMIN SIDE PER SECTION

    // CAR ADMIN ONLY
    Route::middleware(['can:car-admin'])->group(function () {
        Route::get('/admin/reservations/car', [ReservationController::class, 'carIndex'])->name('admin.car.index');
    });

    // LRM ADMIN ONLY
    Route::middleware(['can:lrm-admin'])->group(function () {
        Route::get('/admin/reservations/lrm', [ReservationController::class, 'lrmIndex'])->name('admin.lrm.index');
    });

    // HALL ADMIN ONLY
    Route::middleware(['can:hall-admin'])->group(function () {
        Route::get('/admin/reservations/hall', [ReservationController::class, 'hallIndex'])->name('admin.hall.index');
    });

    // SHARED APPROVE / REJECT
    Route::patch('/reservation/{id}/approve', [ReservationController::class, 'approve'])->name('reservation.approve');
    Route::patch('/reservation/{id}/reject', [ReservationController::class, 'reject'])->name('reservation.reject');


});


// CAR
Route::get('/reservations/car/create/{resource}', [ReservationController::class, 'createCar'])
    ->name('reservations.car.create');
Route::post('/reservations/car/store', [ReservationController::class, 'storeCar'])
    ->name('reservations.car.store');

// LRMDS ROOM
Route::get('/reservations/lrm/create/{resource}', [ReservationController::class, 'createLrm'])
    ->name('reservations.lrm.create');
Route::post('/reservations/lrm/store', [ReservationController::class, 'storeLrm'])
    ->name('reservations.lrm.store');

// CONFERENCE HALL
Route::get('/reservations/hall/create/{resource}', [ReservationController::class, 'createHall'])
    ->name('reservations.hall.create');
Route::post('/reservations/hall/store', [ReservationController::class, 'storeHall'])
    ->name('reservations.hall.store');



Route::prefix('reservations')->group(function () {
    Route::post('/car', [ReservationController::class, 'storeCar'])->name('reservations.car.store');
    Route::post('/lrm', [ReservationController::class, 'storeLrm'])->name('reservations.lrm.store');
    Route::post('/hall', [ReservationController::class, 'storeHall'])->name('reservations.hall.store');
});






require __DIR__.'/auth.php';
