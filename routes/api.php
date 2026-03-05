<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductNameController;

Route::post('/generate-product-names', [ProductNameController::class, 'generate']);