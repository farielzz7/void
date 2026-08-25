<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Orden;
use Illuminate\Http\JsonResponse;
use App\Services\InventoryService;
use App\Services\CreditService;

class SyncController extends Controller
{
    protected $inventoryService;
    protected $creditService;

    public function __construct(InventoryService $inventoryService, CreditService $creditService)
    {
        $this->inventoryService = $inventoryService;
        $this->creditService = $creditService;
    }

    /**
     * Sincronizar órdenes provenientes de un dispositivo offline (Desktop o Móvil).
     * Recibe un array de órdenes complejas (con detalles y pagos) y las inserta
     * en una sola transacción para asegurar consistencia.
     */
    public function syncOrdenes(Request $request): JsonResponse
    {
        $request->validate([
            'ordenes' => 'required|array',
            'ordenes.*.uuid_local' => 'required|string',
            'ordenes.*.detalles' => 'sometimes|array',
            'ordenes.*.pagos' => 'sometimes|array',
        ]);

        $ordenesPayload = $request->input('ordenes');
        $resultados = [];
        $errores = [];

        DB::beginTransaction();

        try {
            foreach ($ordenesPayload as $ordenData) {
                $uuidLocal = $ordenData['uuid_local'];

                // Evitar duplicados si la petición se reintenta por falla de red
                $ordenExistente = Orden::where('uuid_local', $uuidLocal)->first();

                if ($ordenExistente) {
                    $resultados[$uuidLocal] = $ordenExistente->id;
                    continue;
                }

                // 1. Crear Cabecera de la Orden
                // id_business es asignado automáticamente por el trait BelongsToBusiness
                $orden = Orden::create([
                    'id_sucursal'    => $ordenData['id_sucursal'],
                    'id_turno_caja'  => $ordenData['id_turno_caja'] ?? null,
                    'id_dispositivo' => $ordenData['id_dispositivo'] ?? null,
                    'id_usuario'     => $ordenData['id_usuario'],
                    'id_cliente'     => $ordenData['id_cliente'] ?? null,
                    'id_mesa'        => $ordenData['id_mesa'] ?? null,
                    'id_estado'      => $ordenData['id_estado'],
                    'folio'          => $ordenData['folio'],
                    'tipo_servicio'  => $ordenData['tipo_servicio'],
                    'subtotal'       => $ordenData['subtotal'],
                    'descuento'      => $ordenData['descuento'] ?? 0,
                    'impuestos'      => $ordenData['impuestos'],
                    'propina'        => $ordenData['propina'] ?? 0,
                    'total'          => $ordenData['total'],
                    'uuid_local'     => $uuidLocal,
                    'sincronizado'   => true, // Marcamos como sincronizado al subir
                ]);

                // 2. Crear Detalles (Productos)
                if (isset($ordenData['detalles']) && is_array($ordenData['detalles'])) {
                    foreach ($ordenData['detalles'] as $detalle) {
                        $orden->detalles()->create([
                            'id_variante'            => $detalle['id_variante'],
                            'cantidad'               => $detalle['cantidad'],
                            'precio_costo_congelado' => $detalle['precio_costo_congelado'],
                            'precio_unitario_venta'  => $detalle['precio_unitario_venta'],
                            'descuento'              => $detalle['descuento'] ?? 0,
                            'subtotal'               => $detalle['subtotal'],
                            'notas'                  => $detalle['notas'] ?? null,
                        ]);

                        // El inventario se descuenta más abajo mediante el InventoryService
                    }
                }

                // 3. Crear Pagos
                if (isset($ordenData['pagos']) && is_array($ordenData['pagos'])) {
                    foreach ($ordenData['pagos'] as $pago) {
                        $orden->pagos()->create([
                            'id_metodo_pago' => $pago['id_metodo_pago'],
                            'id_caja'        => $pago['id_caja'] ?? null,
                            'monto'          => $pago['monto'],
                            'referencia'     => $pago['referencia'] ?? null,
                            'es_cambio'      => $pago['es_cambio'] ?? false,
                        ]);
                    }
                }

                // 4. Lógica de Negocio (Inventario y Crédito)
                // Es importante hacer $orden->refresh() o cargar las relaciones porque acabamos de insertarlas
                $orden->load('detalles.variante.producto', 'pagos', 'cliente');
                
                $this->inventoryService->procesarSalidaPorVenta($orden);
                $this->creditService->procesarCargoPorVenta($orden);

                // Mapear el uuid_local con el ID real del servidor
                $resultados[$uuidLocal] = $orden->id;
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Sincronización completada',
                'mapped_ids' => $resultados // El dispositivo usa esto para actualizar sus IDs locales
            ], 200);

        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error durante la sincronización',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
