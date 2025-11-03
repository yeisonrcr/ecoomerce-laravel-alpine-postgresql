<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\AdminLoginController; // Importar el controlador de login de admin

/*
|--------------------------------------------------------------------------
| Web Routes (Cliente)
| (Todas estas rutas usan Blade + Alpine)
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('cliente.menu');
});

Route::get('/carrito', function () {
    return view('cliente.carrito');
});

// Ruta de login para el CLIENTE
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
});

// Rutas de Checkout
Route::get('/checkout/step1', function () { return view('cliente.checkout-step1'); });
Route::get('/checkout/step2-pickup', function () { return view('cliente.checkout-step2-pickup'); });
Route::get('/checkout/step2-delivery', function () { return view('cliente.checkout-step2-delivery'); });
Route::get('/checkout/step3', function () { return view('cliente.checkout-step3'); });

// Rutas de Cliente Logueado
Route::get('/mis-pedidos', function () { return view('cliente.mis-pedidos'); });
Route::get('/mis-pedidos/{id}', function ($id) { return view('cliente.pedido-detalle', ['id' => $id]); });
Route::get('/perfil', function () { return view('cliente.perfil'); });


/*
|--------------------------------------------------------------------------
| Web Routes (Admin)
| (Todas estas rutas usan Vue + Inertia)
|--------------------------------------------------------------------------
*/

// --- Rutas de Admin PÚBLICAS (Login y Logout) ---

// Muestra el formulario de login del admin
Route::get('/admin/login', function () {
    return Inertia::render('Admin/Login');
})->name('admin.login');

// Procesa el formulario de login (crea la sesión)
Route::post('/admin/login', [AdminLoginController::class, 'store']);

// Cierra la sesión del admin
Route::post('/admin/logout', [AdminLoginController::class, 'destroy'])->name('admin.logout');


// --- Rutas de Admin PROTEGIDAS ---
// Todas las rutas en este grupo requieren:
// 1. Un prefijo /admin
// 2. Que el middleware 'admin' (CheckAdminRole) se apruebe
Route::prefix('admin')
    ->middleware('admin') 
    ->group(function () {
    
    // Dashboard
    Route::get('/dashboard', function () {
        return Inertia::render('Admin/Dashboard');
    })->name('admin.dashboard');

    // Kanban
    Route::get('/kanban', function () {
        return Inertia::render('Admin/Kanban');
    })->name('admin.kanban');

    // Menú (CRUD)
    Route::get('/menu', function () {
        return Inertia::render('Admin/Menu');
    })->name('admin.menu');

    // Configuración
    Route::get('/configuracion', function () {
        return Inertia::render('Admin/Configuracion');
    })->name('admin.configuracion');
    
});