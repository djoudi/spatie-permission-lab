<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
Route::get('/', fn()=>redirect()->route('dashboard'));
Route::middleware('guest')->group(function () {
    Route::get('/register',[AuthController::class,'showRegister'])->name('register');
    Route::post('/register',[AuthController::class,'register'])->middleware('throttle:5,1');
    Route::get('/login',[AuthController::class,'showLogin'])->name('login');
    Route::post('/login',[AuthController::class,'login'])->middleware('throttle:5,1');
});
Route::middleware('auth')->group(function () {
    Route::view('/dashboard','dashboard')->name('dashboard');
    Route::get('/products', fn()=>view('products'))->middleware('can:products.view')->name('products');
    Route::post('/products/demo/{operation}', function (string $operation) {
        abort_unless(in_array($operation,['create','update','delete'],true),404);
        \Illuminate\Support\Facades\Gate::authorize('products.'.$operation);
        return back()->with('status','Simulation autorisée : '.$operation);
    });
    Route::get('/users', fn()=>view('users',['users'=>\App\Models\User::with('roles')->get()]))->middleware('can:users.manage')->name('users');
    Route::post('/users/{user}/role', [\App\Http\Controllers\RoleController::class,'update'])->middleware('can:users.manage')->name('users.role');
    Route::post('/logout',[AuthController::class,'logout'])->name('logout');
});
