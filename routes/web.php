<?php

use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\TimeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});
 Route::resource('employees', EmployeeController::class);

Route::get('/checkin',[TimeController::class,'checkin']);

// Route::get('/time', function () {
//     return ['time' => now('Asia/Bangkok')->format('H:i:s d/m/Y')];
// });

// Route::get('/time', function () {
//     return view('time', ['intime' => now('Asia/Bangkok')->format('H:i:s d/m/Y')]);
// });

 Route::get('/home',[TimeController::class,'test']);
 Route::post('/valid',[TimeController::class,'validate']);

Route::get('/showtime',[TimeController::class,'showtime']);
Route::post('/checkin',[TimeController::class,'checkin']);
Route::post('/checkout',[TimeController::class,'checkout']);









