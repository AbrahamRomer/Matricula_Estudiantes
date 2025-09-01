<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
use App\Http\Controllers\EstudianteController;


Route::get('/', function () {
    return redirect()->route('estudiantes.index');
});

// Resource routes sin el método show
Route::resource('estudiantes', EstudianteController::class)->except(['show']);

use App\Http\Controllers\AuthController;

// Mostrar formulario de login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');

// Validar PIN ingresado
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// Proteger las rutas de estudiantes
Route::middleware('auth.admin')->group(function () {
    Route::resource('estudiantes', \App\Http\Controllers\EstudianteController::class);
});


Route::get('/login', [AuthController::class, 'showLogin'])->name('login.show');
Route::post('/login', [AuthController::class, 'processLogin'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

