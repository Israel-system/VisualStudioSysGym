<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\HomeController;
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

// Rutas públicas
Route::get('/', [HomeController::class, 'index'])->name('inicio');

// Rutas de autenticación// Ruta GET para mostrar el formulario de login
Route::get('/RegistroIniSesion', [App\Http\Controllers\AuthController::class, 'showLoginForm'])->name('login.form');

// Ruta POST para procesar el formulario de login
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login');

Route::post('/register', [App\Http\Controllers\AuthController::class, 'register'])->name('register');
Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');
Route::get('/Contacto', [ContactoController::class, 'index'])->name('contacto');
Route::post('/Contacto', [ContactoController::class, 'store'])->name('contacto.store');
Route::get('/Entrenadores', [HomeController::class, 'entrenadores'])->name('entrenadores');
Route::get('/Entrenadores1', [HomeController::class, 'entrenador1'])->name('entrenadores.1');
Route::get('/Entrenadores2', [HomeController::class, 'entrenador2'])->name('entrenadores.2');
Route::get('/Entrenadores3', [HomeController::class, 'entrenador3'])->name('entrenadores.3');
Route::get('/Entrenadores4', [HomeController::class, 'entrenador4'])->name('entrenadores.4');
Route::get('/Entrenadores5', [HomeController::class, 'entrenador5'])->name('entrenadores.5');
Route::get('/Espacios', [HomeController::class, 'espacios'])->name('espacios');
Route::get('/Membresia', [HomeController::class, 'membresia'])->name('membresia');
Route::get('/Clases', [HomeController::class, 'clases'])->name('clases');

// Rutas de administración (protegidas con autenticación y rol admin)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    
    // Rutas de Miembros (CRUD completo)
    Route::get('/miembros', [App\Http\Controllers\MiembroController::class, 'index'])->name('miembros');
    Route::get('/miembros/{id}', [App\Http\Controllers\MiembroController::class, 'show'])->name('miembros.show');
    Route::post('/miembros', [App\Http\Controllers\MiembroController::class, 'store'])->name('miembros.store');
    Route::put('/miembros/{id}', [App\Http\Controllers\MiembroController::class, 'update'])->name('miembros.update');
    Route::delete('/miembros/{id}', [App\Http\Controllers\MiembroController::class, 'destroy'])->name('miembros.destroy');
    
    // Rutas de Clases (CRUD completo)
    Route::get('/clases', [App\Http\Controllers\ClaseController::class, 'index'])->name('clases');
    Route::post('/clases', [App\Http\Controllers\ClaseController::class, 'store'])->name('clases.store');
    Route::put('/clases/{id}', [App\Http\Controllers\ClaseController::class, 'update'])->name('clases.update');
    Route::delete('/clases/{id}', [App\Http\Controllers\ClaseController::class, 'destroy'])->name('clases.destroy');
    
    // Rutas de Entrenadores (CRUD completo)
    Route::get('/entrenadores', [App\Http\Controllers\EntrenadorController::class, 'index'])->name('entrenadores');
    Route::post('/entrenadores', [App\Http\Controllers\EntrenadorController::class, 'store'])->name('entrenadores.store');
    Route::put('/entrenadores/{id}', [App\Http\Controllers\EntrenadorController::class, 'update'])->name('entrenadores.update');
    Route::delete('/entrenadores/{id}', [App\Http\Controllers\EntrenadorController::class, 'destroy'])->name('entrenadores.destroy');
    
    Route::get('/reportes', [AdminController::class, 'reportes'])->name('reportes');
    Route::get('/configuracion', [AdminController::class, 'configuracion'])->name('configuracion');
});
