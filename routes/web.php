<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\CategoriaInstrumentalController;
use App\Models\Producto;

// ==========================================
// 1. PORTADA PRINCIPAL (INICIO / PÚBLICO)
// ==========================================
Route::get('/', function () {
    $ofertas = Producto::whereNotNull('descuento')->where('descuento', '>', 0)->get();
    return view('dashboard', compact('ofertas'));
})->name('dashboard');

// ==========================================
// 2. AUTENTICACIÓN (LOGIN Y REGISTRO PÚBLICO)
// ==========================================
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Registros internos especiales
Route::get('/register/vendedor', [AuthController::class, 'showRegisterVendedorForm'])->name('register.vendedor');
Route::post('/register/vendedor', [AuthController::class, 'registerVendedor']);

Route::get('/register/admin', [AuthController::class, 'showRegisterAdminForm'])->name('register.admin');
Route::post('/register/admin', [AuthController::class, 'registerAdmin']);

// ==========================================
// 3. RUTAS DE CATEGORÍAS DE INSTRUMENTOS
// ==========================================
Route::get('/productos/parlantes', [CategoriaInstrumentalController::class, 'parlantes'])->name('productos.parlantes');
Route::get('/productos/pedales', [CategoriaInstrumentalController::class, 'pedales'])->name('productos.pedales');
Route::get('/productos/guitarras', [CategoriaInstrumentalController::class, 'guitarras'])->name('productos.guitarras');
Route::get('/productos/teclados', [CategoriaInstrumentalController::class, 'teclados'])->name('productos.teclados');
Route::get('/productos/bajos', [CategoriaInstrumentalController::class, 'bajos'])->name('productos.bajos');
Route::get('/productos/electricas', [CategoriaInstrumentalController::class, 'electricas'])->name('productos.electricas');
Route::get('/productos/microfonos', [CategoriaInstrumentalController::class, 'microfonos'])->name('productos.microfonos');
Route::get('/productos/interfaces', [CategoriaInstrumentalController::class, 'interfaces'])->name('productos.interfaces');
Route::get('/productos/accesorios', [CategoriaInstrumentalController::class, 'accesorios'])->name('productos.accesorios');

// ==========================================
// 4. ZONA PROTEGIDA (REQUIERE LOGIN)
// ==========================================
Route::middleware(['auth'])->group(function () {
    Route::get('/auth/confirm-role', [AuthController::class, 'showConfirmRoleForm'])->name('auth.confirm-role');
    Route::post('/auth/confirm-role', [AuthController::class, 'processConfirmRole']);

    // Módulos operativos y de administración (Stock, Inventario, Proveedores, Ventas)
    Route::get('/stock', [StockController::class, 'index'])->name('stock.index');
    Route::get('/ventas/historial', [VentaController::class, 'historial'])->name('ventas.historial');
    
    Route::get('/inventario', [InventarioController::class, 'index'])->name('inventario.index');
    Route::put('/inventario/actualizar/{id}', [InventarioController::class, 'update'])->name('inventario.update');

    Route::get('/proveedores', [ProveedorController::class, 'index'])->name('proveedores.index');

    // ==========================================
    // GESTIÓN DE PRODUCTOS (CRUD ADMINISTRADOR)
    // ==========================================
    Route::get('/productos/crear', [ProductoController::class, 'create'])->name('productos.create'); // Vista del formulario de creación
    Route::post('/productos/guardar', [ProductoController::class, 'store'])->name('productos.store'); // Procesa el almacenamiento
    
    Route::get('/productos/editar/{id}', [ProductoController::class, 'edit'])->name('productos.edit'); // Vista del formulario de edición
    Route::put('/productos/actualizar/{id}', [ProductoController::class, 'update'])->name('productos.update'); // Procesa la actualización
    Route::delete('/productos/eliminar/{id}', [ProductoController::class, 'destroy'])->name('productos.destroy'); // Elimina el producto

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// ==========================================
// 5. GESTIÓN DEL CARRITO
// ==========================================
// ==========================================
Route::middleware(['auth'])->group(function () {
    Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito.index');
    Route::post('/carrito/agregar/{id}', [CarritoController::class, 'agregar'])->name('carrito.agregar');
    
    // Nueva ruta para actualizar la cantidad (incrementar o disminuir)
    Route::patch('/carrito/actualizar/{id}', [CarritoController::class, 'actualizarCantidad'])->name('carrito.actualizar');
    
    Route::delete('/carrito/eliminar/{id}', [CarritoController::class, 'destroy'])->name('carrito.eliminar');
});