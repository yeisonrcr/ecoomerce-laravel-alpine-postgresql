<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MenuController;
use App\Http\Controllers\Api\PedidoController;
use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\NegocioController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\MenuItemController;
use App\Http\Controllers\Api\NegocioConfigController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/configuracion', [NegocioController::class, 'getConfiguracion']);
Route::get('/menu', [MenuController::class, 'getMenuPublico']);

Route::middleware('auth:sanctum')->group(function () {
    
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return $request->user()->load(['checkoutData', 'negocios']);
    });

    Route::put('/user/profile', [UserController::class, 'updateProfile']);

    Route::get('/pedidos', [PedidoController::class, 'index']);
    Route::get('/pedidos/{id}', [PedidoController::class, 'show']);
    Route::post('/pedido/crear', [PedidoController::class, 'store']);
    Route::post('/pedido/dry-run', [PedidoController::class, 'dryRun']);
    Route::post('/pedido/{id}/cancelar', [PedidoController::class, 'cancelar']);
    
    Route::get('/chat/{pedidoId}', [ChatController::class, 'show']);
    Route::post('/chat/{pedidoId}/mensaje', [ChatController::class, 'store']);

    
    Route::get('/negocio/stats', [NegocioController::class, 'stats']);
    Route::get('/negocio/kanban', [NegocioController::class, 'kanban']);
    Route::get('/negocio/pedidos-activos', [NegocioController::class, 'pedidosActivos']);
    
    Route::post('/pedido/{id}/aceptar', [PedidoController::class, 'aceptar']);
    Route::post('/pedido/{id}/rechazar', [PedidoController::class, 'rechazar']);
    Route::patch('/pedido/{id}/cambiar-estado', [PedidoController::class, 'cambiarEstado']);
    Route::post('/pedido/{id}/modificar', [PedidoController::class, 'modificar']);
    
    Route::post('/cliente/{id}/bloquear', [UserController::class, 'bloquear']);
    Route::delete('/cliente/{id}/desbloquear', [UserController::class, 'desbloquear']);

    Route::prefix('admin/menu')->controller(MenuItemController::class)->group(function () {
        Route::get('/', 'index')->name('api.admin.menu.index');
        Route::post('/', 'store')->name('api.admin.menu.store');
        Route::post('/{menuItem}', 'update')->name('api.admin.menu.update'); 
        Route::delete('/{menuItem}', 'destroy')->name('api.admin.menu.destroy');
    });

    Route::prefix('admin/configuracion')->controller(NegocioConfigController::class)->group(function () {
        Route::get('/', 'show')->name('api.admin.config.show');
        Route::post('/', 'update')->name('api.admin.config.update');
    });

    Route::get('/superadmin/stats', function () {
        // Lógica del Super Admin irá aquí
    });
});