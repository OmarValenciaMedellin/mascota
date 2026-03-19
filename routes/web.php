<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistroController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Usar las rutas con los nombres de los metodos del controlador

// Usar las rutas con los nmbres de los metodos del controlador (Protegido por inicio de Sesion)
Route::middleware(['auth'])->group(function () {
    Route::resource('registro', RegistroController::class);    
});

// Ruta para el catalogo de registros
Route::get('/home', [
    RegistroController::class, 'home'
])->name('home');

// RUTA PARA OBTENER LA VISTA A LA ACTUALIZACION
Route::get('/registro/{id}/edit', [
    RegistroController::class, 'edit'
])->name('registro.edit');

// Ruta para actualizar el registro
Route::put('/registro/{id}', [
    RegistroController::class, 'update'
])->name('registro.update');

// RUTA PARA REGRESAR LA VISTA DEL REGISTRO
Route::get('/register', [
    AuthController::class, 'registerForm'
])->name('register.form');

// Ruta para guardar el registro de usuario
Route::post('/register', [
    AuthController::class, 'register'
])->name('register.store');

// Ruta para regresar la vista de incio de sesion
Route::get('/acceso', [
    AuthController::class, 'loginForm'
])->name('acceso');

// Ruta para iniciar sesion
Route::post('/acceso', [
    AuthController::class, 'login'
])->name('acceso.store');

// Cerrar Sesion
Route::post('/cerrar', [
    AuthController::class, 'logout'
])->name('cerrar');  

Route::middleware(['auth', 'admin'])->group(function () {
    // Ruta para el panel de administrador
    Route::get('/admin-dashboard', [
        AuthController::class, 'adminDashboard'
    ])->name('admin-dashboard');
});