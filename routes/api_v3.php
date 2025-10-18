<?php

use App\Models\User;
use App\Http\Controllers\Api\V3\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v3')->middleware('throttle:30,1')->group(function () {
    Route::get('users', [UserController::class, 'index']);
});
