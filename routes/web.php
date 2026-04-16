<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistroController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\TiendaController;
use App\Http\Controllers\PerfilController;
use Illuminate\Http\Request;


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
Route::get('/stripe-test', function () {
    dd(config('services.stripe'));
});

Route::get('/pagar', function (Request $request) {
    $stripe = new \Stripe\StripeClient(config('services.stripe.secret'));

    $session = $stripe->checkout->sessions->create([
        'payment_method_types' => ['card'],
        'line_items' => [[
            'price_data' => [
                'currency' => 'mxn',
                'product_data' => [
                    'name' => 'Pago de prueba mascota',
                ],
                'unit_amount' => 5000, // 50.00 MXN
            ],
            'quantity' => 1,
        ]],
        'mode' => 'payment',
        'success_url' => route('pago-exitoso'),
        'cancel_url' => route('pago-cancelado'),
    ]);

    return redirect($session->url);
})->name('pagar') ;

Route::get('/pago-exitoso', [
    RegistroController::class, 'pagoExitoso'
])->name('pago-exitoso');

Route::get('/pago-cancelado', [
    RegistroController::class, 'pagoCancelado'
])->name('pago-cancelado');

Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->is_admin 
            ? redirect()->route('admin-dashboard')
            : redirect()->route('tienda.index');
    }
    return view('welcome');
});

// Usar las rutas con los nombres de los metodos del controlador

// Usar las rutas con los nmbres de los metodos del controlador (Protegido por inicio de Sesion)
Route::middleware(['auth'])->group(function () {
    Route::resource('registro', RegistroController::class);
    
    Route::resource('tienda', TiendaController::class, [
        'only' => ['index', 'show']
    ]);
    
    Route::post('/tienda/{producto}/comprar', [
        TiendaController::class, 'comprar'
    ])->name('tienda.comprar');
    
    Route::get('/tienda/{producto}/compra-exitosa', [
        TiendaController::class, 'compraExitosa'
    ])->name('tienda.compra-exitosa');
    
    Route::get('/tienda/{producto}/compra-cancelada', [
        TiendaController::class, 'compraCancelada'
    ])->name('tienda.compra-cancelada');
    
    Route::get('/perfil/editar', [
        PerfilController::class, 'edit'
    ])->name('perfil.edit');
    
    Route::put('/perfil/actualizar', [
        PerfilController::class, 'update'
    ])->name('perfil.update');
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
    Route::get('/admin-dashboard', [
        AuthController::class, 'adminDashboard'
    ])->name('admin-dashboard');
    
    Route::resource('admin/users', AdminUserController::class, [
        'names' => [
            'index' => 'admin.users.index',
            'create' => 'admin.users.create',
            'store' => 'admin.users.store',
            'edit' => 'admin.users.edit',
            'update' => 'admin.users.update',
            'destroy' => 'admin.users.destroy',
        ]
    ]);
});