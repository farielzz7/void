<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{
    AuthController,
    BusinessController,
    SucursalController,
    UserController,
    DispositivoPosController,
    SesionController,
    RolController,
    PermisoController,
    RolPermisoController,
    UsuarioRolController,
    PlanSuscripcionController,
    EstadoSuscripcionController,
    OrigenRenovacionController,
    SuscripcionController,
    SuscripcionEventoController,
    MotivoCancelacionController,
    CancelacionSuscripcionController,
    MetodoPagoSaasController,
    PagoSuscripcionController,
    FacturaSaasController,
    CategoriaController,
    UnidadMedidaController,
    ProductoController,
    VarianteProductoController,
    PrecioSucursalController,
    GrupoModificadorController,
    OpcionModificadorController,
    ProductoGrupoModificadorController,
    RecetaInsumoController,
    LoteCaducidadController,
    ProveedorController,
    EstadoOrdenCompraController,
    OrdenCompraController,
    OrdenCompraDetalleController,
    StockSucursalController,
    TipoMovimientoInventarioController,
    MovimientoInventarioController,
    ClienteController,
    AbonoCreditoClienteController,
    CajaController,
    TurnoCajaController,
    EstadoMesaController,
    MesaAreaController,
    EstadoOrdenController,
    SerieFolioController,
    OrdenController,
    OrdenDetalleController,
    OrdenDetalleModificadorController,
    MetodoPagoPosController,
    PagoOrdenController
};

/*
|--------------------------------------------------------------------------
| API Routes — POS Multiplataforma SaaS & Modular (v1)
|--------------------------------------------------------------------------
| Incluye:
| 1. Autenticación (Email/Password, PIN rápido, Perfil, Logout)
| 2. Operaciones Especiales de Negocio (Cajas, Ordenes, Inventario, Crédito)
| 3. CRUD completo RESTful para las 49 tablas del sistema DBML
*/

Route::prefix('v1')->group(function () {

    // =========================================================================
    // 🔑 1. AUTENTICACIÓN Y SESIONES
    // =========================================================================
    Route::prefix('auth')->group(function () {
        Route::post('login', [AuthController::class, 'login']);
        Route::post('login-pin', [AuthController::class, 'loginPin']);
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
    });

    // =========================================================================
    // 💼 2. OPERACIONES ESPECIALES POS & OPERATIVAS
    // =========================================================================

    // Cajas y Turnos
    Route::post('turnos-caja/abrir', [TurnoCajaController::class, 'store']);
    Route::post('turnos-caja/{id}/cerrar', [TurnoCajaController::class, 'update']);
    Route::get('cajas/{id}/turno-activo', [CajaController::class, 'show']);

    // Órdenes y Sincronización Offline POS
    Route::post('ordenes/{id}/completar', [OrdenController::class, 'update']);
    Route::post('ordenes/{id}/cancelar', [OrdenController::class, 'update']);
    Route::post('ordenes/sincronizar', [\App\Http\Controllers\Api\SyncController::class, 'syncOrdenes']);

    // Inventarios y Kardex
    Route::post('stock-sucursal/ajustar', [MovimientoInventarioController::class, 'store']);

    // Cuentas por cobrar (Abonos)
    Route::post('clientes/{id}/abono', [AbonoCreditoClienteController::class, 'store']);

    // =========================================================================
    // 📁 3. RECURSOS CRUD RESTFUL (49 Entidades DBML)
    // =========================================================================

    // --- Autenticación, Empresas y Acceso ---
    Route::apiResource('businesses', BusinessController::class);
    Route::apiResource('sucursales', SucursalController::class);
    Route::apiResource('users', UserController::class);
    Route::apiResource('dispositivos-pos', DispositivoPosController::class);
    Route::apiResource('sesiones', SesionController::class);
    Route::apiResource('roles', RolController::class);
    Route::apiResource('permisos', PermisoController::class);
    Route::apiResource('rol-permiso', RolPermisoController::class);
    Route::apiResource('usuario-rol', UsuarioRolController::class);

    // --- Suscripciones SaaS ---
    Route::apiResource('planes-suscripcion', PlanSuscripcionController::class);
    Route::apiResource('estados-suscripcion', EstadoSuscripcionController::class);
    Route::apiResource('origenes-renovacion', OrigenRenovacionController::class);
    Route::apiResource('suscripciones', SuscripcionController::class);
    Route::apiResource('suscripcion-eventos', SuscripcionEventoController::class);
    Route::apiResource('motivos-cancelacion', MotivoCancelacionController::class);
    Route::apiResource('cancelaciones-suscripcion', CancelacionSuscripcionController::class);

    // --- Pagos SaaS y Facturación ---
    Route::apiResource('metodos-pago-saas', MetodoPagoSaasController::class);
    Route::apiResource('pagos-suscripcion', PagoSuscripcionController::class);
    Route::apiResource('facturas-saas', FacturaSaasController::class);

    // --- Catálogo y Productos ---
    Route::apiResource('categorias', CategoriaController::class);
    Route::apiResource('unidades-medida', UnidadMedidaController::class);
    Route::apiResource('productos', ProductoController::class);
    Route::apiResource('variantes-producto', VarianteProductoController::class);
    Route::apiResource('precios-sucursal', PrecioSucursalController::class);
    Route::apiResource('grupos-modificadores', GrupoModificadorController::class);
    Route::apiResource('opciones-modificador', OpcionModificadorController::class);
    Route::apiResource('producto-grupo-modificador', ProductoGrupoModificadorController::class);
    Route::apiResource('recetas-insumos', RecetaInsumoController::class);
    Route::apiResource('lotes-caducidad', LoteCaducidadController::class);

    // --- Compras y Proveedores ---
    Route::apiResource('proveedores', ProveedorController::class);
    Route::apiResource('estados-orden-compra', EstadoOrdenCompraController::class);
    Route::apiResource('ordenes-compra', OrdenCompraController::class);
    Route::apiResource('ordenes-compra-detalle', OrdenCompraDetalleController::class);

    // --- Inventario y Stock ---
    Route::apiResource('stock-sucursal', StockSucursalController::class);
    Route::apiResource('tipos-movimiento-inventario', TipoMovimientoInventarioController::class);
    Route::apiResource('movimientos-inventario', MovimientoInventarioController::class);

    // --- Clientes y Crédito (Fiar) ---
    Route::apiResource('clientes', ClienteController::class);
    Route::apiResource('abonos-credito-cliente', AbonoCreditoClienteController::class);

    // --- Operación POS, Cajas y Ventas ---
    Route::apiResource('cajas', CajaController::class);
    Route::apiResource('turnos-caja', TurnoCajaController::class);
    Route::apiResource('estados-mesa', EstadoMesaController::class);
    Route::apiResource('mesas-areas', MesaAreaController::class);
    Route::apiResource('estados-orden', EstadoOrdenController::class);
    Route::apiResource('series-folio', SerieFolioController::class);
    Route::apiResource('ordenes', OrdenController::class);
    Route::apiResource('orden-detalles', OrdenDetalleController::class);
    Route::apiResource('orden-detalle-modificadores', OrdenDetalleModificadorController::class);
    Route::apiResource('metodos-pago-pos', MetodoPagoPosController::class);
    Route::apiResource('pagos-orden', PagoOrdenController::class);
});
