<?php
  
use Illuminate\Support\Facades\Route;
  
use App\Http\Controllers\MailController;
use App\Http\Controllers\OrderController;
    
Route::get('send-mail', [MailController::class, 'index']);
Route::post('/orders', [App\Http\Controllers\OrderController::class, 'store']);