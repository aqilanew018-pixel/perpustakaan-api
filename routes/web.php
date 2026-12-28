<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BelajarController;
 Route::get('/belajar-controller', 
 [ BelajarController::class, 'index' ]); 