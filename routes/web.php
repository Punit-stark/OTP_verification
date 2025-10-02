<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OtpController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/dashboard', [OtpController::class, 'index'])->name('dash');
Route::post('/send-otp', [OtpController::class, 'sendOtp'])->name('otp.send');
Route::get('/verify',function(){
    return view('verify_otp');
});
Route::post('/verify-otp', [OtpController::class, 'verifyOtp'])->name('otp.verify');
