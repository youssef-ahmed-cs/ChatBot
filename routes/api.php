<?php

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/status', static function () {
    return response()->json(['status' => 'API is running']);
});

Route::post('create-user', static function (Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8',
    ]);

    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
    ]);

    return response()->json($user, 201);
});

Route::prefix('api/v1')->middleware(['throttle:30'])->group(base_path('routes/api_v1.php'));
Route::prefix('api/v2')->middleware(['throttle:30'])->group(base_path('routes/api_v2.php'));

