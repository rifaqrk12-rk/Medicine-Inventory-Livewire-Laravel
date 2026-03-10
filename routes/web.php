<?php

use Illuminate\Support\Facades\Route;
use App\Models\Medicine;
use App\Models\purchase_med;
use App\Http\Controllers\DashboardController;


Route::view('addmedicine', 'medicine');
Route::view('supplier', 'supplier.supplier');
Route::view('purchasemedicine', 'purchase.medicines');
Route::view('viewmedicines', 'viewmedicines');

// routes/web.php


Route::get('/',[DashboardController::class,'index']);