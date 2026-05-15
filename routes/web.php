<?php

use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SalaryController;
use App\Http\Controllers\TimeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});
 Route::resource('employees', EmployeeController::class);

Route::get('/checkin',[TimeController::class,'checkin']);

Route::get('/testing', function () {
    return view('testing');
});

// Route::get('/time', function () {
//     return view('time', ['intime' => now('Asia/Bangkok')->format('H:i:s d/m/Y')]);
// });


 Route::post('/valid',[TimeController::class,'validate'])->name('validation');

Route::get('/showtime',[TimeController::class,'showtime']);
Route::post('/checkin',[TimeController::class,'checkin']);
Route::post('/checkout',[TimeController::class,'checkout']);

Route::get('/earlyout',[TimeController::class,'earlyout']);
Route::get('/latetime',[TimeController::class,'latetime']);
Route::get('/edittime/{timeid}',[TimeController::class,'edittime']);
Route::get('/updatetime/{timeid}',[TimeController::class,'updatetime']);

Route::get('/addtime',[TimeController::class,'addtime']);
Route::post('/storetime',[TimeController::class,'storetime']);

Route::post('/addprofile',[ProfileController::class,'addprofile']);

Route::get('/showprofile',[ProfileController::class,'showprofile']);


Route::resource('salarys', SalaryController::class);
Route::post('/salarys/explaination',[SalaryController::class,'explaination']);






