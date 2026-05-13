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

Route::get('/test',function(){
    return view('testprofile');
});

Route::get('/images',function ($file) {

    $path = 'C:\Users\Wai Yan\OneDrive\Pictures\Screenshots' . $file;

    if (!file_exists($path)) {
        echo "photo not found";
    }

    return response()->file($path);
});









