<?php

use App\Http\Controllers\Apps\PermissionManagementController;
use App\Http\Controllers\Apps\RoleManagementController;
use App\Http\Controllers\Apps\UserManagementController;
use App\Http\Controllers\Auth\SocialiteController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PDFController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\CorreosController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\LocalController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\TiendaPublicaController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\CobranzaController;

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
Route::get('/QR', [InventarioController::class, 'qr'])->name('tienda.publica');


Route::get('/', [TiendaPublicaController::class, 'index'])->name('tienda.publica');
Route::get('/sistema', function () {
    // Si el usuario ya está logueado, lo mandamos directo al dashboard, si no, al login
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return view('pages/auth/login');
})->name('login');

// 💡 Ruta temporal para limpiar caché desde el navegador
Route::get('/credicells/limpiar-sistema', function() {
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    return "¡Sistema de CREDICELLS optimizado y rutas actualizadas con éxito!";
});

Route::group(['middleware' => ['auth']], function () {
    
    // --- RUTAS DE INVENTARIO QUE YA TENÍAS ---
    Route::get('/inventario/index', [InventarioController::class, 'index'])->name('inventarios');
    Route::get('/inventario/crear', [InventarioController::class, 'create'])->name('inventarios.create');
    Route::post('/inventario/guardar', [InventarioController::class, 'store'])->name('inventarios.store');
    Route::patch('/inventario/{id}/traspasar', [InventarioController::class, 'traspasarLocal'])->name('inventarios.traspasarLocal');

    // Ruta para revertir una venta y regresar el equipo a stock disponible
    Route::post('/inventarios/{id}/regresar-stock', [InventarioController::class, 'regresarStock'])->name('inventarios.regresarStock');
    
    // 1. Mostrar el formulario de edición con los datos del equipo ({id})
    Route::get('/inventario/{id}/editar', [InventarioController::class, 'edit'])->name('inventarios.edit');
    
    // 2. Procesar la actualización de los datos modificados (Método PUT o PATCH)
    Route::put('/inventario/{id}/actualizar', [InventarioController::class, 'update'])->name('inventarios.update');
    
    // 3. Eliminar permanentemente el equipo del inventario y sus archivos (Método DELETE)
    Route::delete('/inventario/{id}/eliminar', [InventarioController::class, 'destroy'])->name('inventarios.destroy');
    // Cambiar estatus rápido usando método PATCH
    Route::patch('/inventario/{id}/estatus', [InventarioController::class, 'cambiarEstatus'])->name('inventarios.cambiarEstatus');

    Route::put('/inventario/{id}/actualizar-venta', [InventarioController::class, 'actualizarVenta'])->name('inventarios.actualizarVenta');
    Route::post('/inventarios/{id}/fotos', [InventarioController::class, 'agregarFotos'])->name('inventarios.agregarFotos');
    Route::delete('/inventarios/fotos/{id}', [InventarioController::class, 'eliminarFoto'])->name('inventarios.eliminarFoto');
    // 1. Ruta para visualizar la foto
    Route::get('/ver-foto/{path}', function ($path) {
        $fullPath = 'inventario/' . $path;
        
        if (!Storage::disk('public')->exists($fullPath)) {
            abort(404);
        }

        $file = Storage::disk('public')->get($fullPath);
        $type = Storage::disk('public')->mimeType($fullPath);

        return response($file, 200)->header('Content-Type', $type);
    })->where('path', '.*')->name('inventarios.verFoto');

    // 2. Ruta para descargar la foto (AGREGAR ESTA RUTA)
    Route::get('/inventarios/fotos/{id}/descargar', function ($id) {
        $imagen = \App\Models\InventarioImagen::findOrFail($id);
        return Storage::disk('public')->download($imagen->foto_path);
    })->name('inventarios.descargarFoto');

    // 1. Ruta POST para subir fotos desde el modal
    Route::post('/inventarios/{id}/agregar-fotos', [InventarioController::class, 'agregarFotos'])->name('inventarios.agregarFotos');
    // 2. Ruta GET para obtener el listado JSON de fotos de un equipo (AGREGAR ESTA RUTA)
    Route::get('/inventarios/{id}/fotos',       [InventarioController::class, 'obtenerFotosJSON'])->name('inventarios.obtenerFotos');
    Route::patch('/inventarios/{id}/traspasar', [InventarioController::class, 'traspasarLocal'])->name('inventarios.traspasarLocal');
    // Actualizar información de una venta concreta
    Route::put('/inventarios/{id}/actualizar-venta', [InventarioController::class, 'actualizarVenta'])->name('inventarios.actualizarVenta');

    // Revertir venta y regresar el equipo a Disponible
    Route::post('/inventarios/{id}/regresar-stock', [InventarioController::class, 'regresarStock'])->name('inventarios.regresarStock');


    //Locales
        Route::get('/locales/index',            [LocalController::class, 'index'])->name('locales');
        Route::get('/locales/create',           [LocalController::class, 'create'])->name('locales.create');
        Route::get('/locales/edit/{id}',        [LocalController::class, 'edit'])->name('locales.edit');
        Route::post('/locales/guardar',         [LocalController::class, 'store'])->name('locales.store');
        Route::patch('/locales/{post}',         [LocalController::class, 'update'])->name('locales.update');
        Route::delete('/locales/destroy/{id}',  [LocalController::class, 'destroy'])->name('locales.destroy');
    //Fin Locales

    //Cambiar las contraseña
    Route::get('/cambio_contraseña/index',  [HomeController::class, 'password_cambiar'])->name('password_cambiar');
    Route::post('/notificaciones/editar',   [HomeController::class, 'contraseña_update'])->name('contraseña_update'); 

    //Roles
        Route::get('/roles/index',           [RolController::class, 'index'])->name('roles.index');
        Route::get('/roles/index',           [RolController::class, 'index'])->name('roles');
        Route::get('/roles/create',          [RolController::class, 'create'])->name('roles.create');
        Route::get('/roles/edit/{id}',       [RolController::class, 'edit'])->name('roles.edit');
        Route::post('/roles/guardar',        [RolController::class, 'store_rol'])->name('roles.store');
        Route::patch('/roles/update/{post}', [RolController::class, 'update'])->name('roles.update');
        Route::delete('/roles/destroy/{id}', [RolController::class, 'destroy'])->name('roles.destroy');
    //Fin roles
    //Usuarios
        Route::get('/usuarios/index',           [UsuarioController::class, 'index'])->name('usuarios');
        Route::get('/usuarios/create',          [UsuarioController::class, 'create'])->name('usuarios.create');
        Route::get('/usuarios/edit/{id}',       [UsuarioController::class, 'edit'])->name('usuarios.edit');
        Route::post('/usuarios/store',          [UsuarioController::class, 'store'])->name('usuarios.store');
        Route::patch('/usuarios/update/{post}', [UsuarioController::class, 'update'])->name('usuarios.update');
        Route::delete('/usuarios/destroy/{id}', [UsuarioController::class, 'destroy'])->name('usuarios.destroy');
    //Fin de usuarios

    //ProveedorController
        Route::get('/proveedores/index',           [ProveedorController::class, 'index'])->name('proveedores.index');
        Route::get('/proveedores/create',          [ProveedorController::class, 'create'])->name('proveedores.create');
        Route::get('/proveedores/edit/{id}',       [ProveedorController::class, 'edit'])->name('proveedores.edit');
        Route::post('/proveedores/store',          [ProveedorController::class, 'store'])->name('proveedores.store');
        Route::patch('/proveedores/update/{post}', [ProveedorController::class, 'update'])->name('proveedores.update');
        Route::delete('/proveedores/destroy/{id}', [ProveedorController::class, 'destroy'])->name('proveedores.destroy');
    //Fin de ProveedorController

    //Reportes
        Route::get('/reportes/index',           [ReporteController::class, 'index'])->name('reportes.index');
        Route::post('/reportes/generar',        [ReporteController::class, 'generar'])->name('reportes.generar');
        Route::get('/reportes/creditos', [ReporteCreditoController::class, 'index'])->name('reportes.creditos');
    //Fin Reportes

    //marca
        Route::get('/marca/index',            [MarcaController::class, 'index'])->name('marca');
        Route::get('/marca/create',           [MarcaController::class, 'create'])->name('marcas.create');
        Route::get('/marca/edit/{id}',        [MarcaController::class, 'edit'])->name('marcas.edit');
        Route::post('/marca/guardar',         [MarcaController::class, 'store'])->name('marcas.store');
        Route::patch('/marca/{post}',         [MarcaController::class, 'update'])->name('marcas.update');
        Route::delete('/marca/destroy/{id}',  [MarcaController::class, 'destroy'])->name('marcas.destroy');
    //Fin marca

    // Rutas para el menú independiente de Pagos / Cobranza
        Route::get('/cobranza/index',                       [CobranzaController::class, 'index'])->name('cobranza');
        Route::post('/cobranza/pago/{id}',                  [CobranzaController::class, 'registrarPago'])->name('cobranza.registrarPago');
        Route::post('/cobranza/credito/{id}/agregar-pago',  [CobranzaController::class, 'agregarPagoExtra'])->name('cobranza.agregarPagoExtra');
        Route::put('/creditos/{id}/actualizar-pagos',       [CobranzaController::class, 'actualizarPagos'])->name('creditos.actualizarPagos');

    // Control de Ventas en Línea (Administración)
    Route::get('/home', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/ventas-linea/index', [SimuladorPagoController::class, 'indexVentasLinea'])->name('ventas_linea.index');
    Route::patch('/ventas-linea/{id}/confirmar-entrega', [SimuladorPagoController::class, 'confirmarEntrega'])->name('ventas_linea.confirmarEntrega');

});

Route::get('/error', function () {
    abort(500);
});

Route::get('/auth/redirect/{provider}', [SocialiteController::class, 'redirect']);

require __DIR__ . '/auth.php';