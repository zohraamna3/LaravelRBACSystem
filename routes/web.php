<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', [AuthController::class, 'register']);
Route::post('/register', [AuthController::class, 'registerUser']);

Route::get('/login', [AuthController::class, 'login']);
Route::post('/login', [AuthController::class, 'loginUser']);

Route::get('logout', [AuthController::class, 'logout']);

Route::get('/dashboard', function(){
    return view('dashboard');
})->middleware('auth');

Route::get('/create-post', function() { 
    return 'Create Page'; 
})->middleware('permission:create_post');

Route::get('/assign-role', [AdminController::class, 'assignRoleToUser'])->middleware('auth');
Route::post('/assign-role', [AdminController::class, 'assignRole'])->middleware('auth');

Route::get('/assign-permission', [AdminController::class, 'assignPermissionToUser'])->middleware('auth');
Route::post('/assign-permission', [AdminController::class, 'assignPermission'])->middleware('auth');