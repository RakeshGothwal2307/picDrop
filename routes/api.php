<?php

use Illuminate\Support\Facades\Route;

// Define the API routes for version 1

Route::prefix('v1')->group(base_path('routes/api/v1/api.php'));

//Define the API routes for version 2
// Route::prefix('v2')->group(base_path('routes/api/v2/api.php'));