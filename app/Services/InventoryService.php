<?php

namespace App\Services;

use App\Models\Orden;
use App\Models\RecetaInsumo;
use App\Models\StockSucursal;
use App\Models\MovimientoInventario;
use App\Models\TipoMovimientoInventario;

class InventoryService
{
    /**
     * Procesa la salida de inventario al completar una orden.
     * Descuenta insumos si el producto tiene receta, de lo contrario descuenta el producto directo.
     */
    public function procesarSalidaPorVenta(Orden $orden)
    {
        // Obtenemos o creamos un tipo de movimiento genérico para ventas si es necesario
        // Asumiendo que el ID 1 es "Salida por Venta" (puedes ajustar la lógica de ID según tu seeder)
        $tipoMovimientoVenta = TipoMovimientoInventario::firstOrCreate(
            ['nombre' => 'Salida por Venta'],
            ['naturaleza' => 'salida', 'es_sistema' => true]
        );

        foreach ($orden->detalles as $detalle) {
            $varianteVendida = $detalle->variante;
            if (!$varianteVendida) continue;

            $productoVendido = $varianteVendida->producto;
            if (!$productoVendido) continue;

            // Buscamos si el producto tiene una receta definida
            $recetas = RecetaInsumo::where('id_producto_elaborado', $productoVendido->id)->get();

            if ($recetas->isNotEmpty()) {
                // TIENE RECETA: Descontamos los insumos (ej. pan, carne, queso)
                foreach ($recetas as $insumo) {
                    $cantidadADescontar = $detalle->cantidad * $insumo->cantidad_utilizada;
                    $this->descontarStock(
                        $orden->id_sucursal,
                        $insumo->id_variante_insumo,
                        $cantidadADescontar,
                        $tipoMovimientoVenta->id,
                        $orden->id_usuario,
                        "Venta de platillo preparado - Orden #{$orden->folio}"
                    );
                }
            } else {
                // NO TIENE RECETA: Descontamos el producto directo (ej. Coca-Cola, Sabritas)
                $this->descontarStock(
                    $orden->id_sucursal,
                    $varianteVendida->id,
                    $detalle->cantidad,
                    $tipoMovimientoVenta->id,
                    $orden->id_usuario,
                    "Venta directa - Orden #{$orden->folio}"
                );
            }
        }
    }

    /**
     * Helper para descontar el stock y registrar el movimiento
     */
    private function descontarStock($idSucursal, $idVariante, $cantidad, $idTipoMovimiento, $idUsuario, $motivo)
    {
        // Obtenemos el registro actual del stock o creamos uno en cero
        $stock = StockSucursal::firstOrCreate(
            ['id_sucursal' => $idSucursal, 'id_variante' => $idVariante],
            ['stock_actual' => 0, 'stock_minimo' => 0, 'stock_maximo' => 0]
        );

        $stockAnterior = $stock->stock_actual;
        $stock->stock_actual -= $cantidad;
        $stock->save();

        // Registramos el movimiento en el Kardex
        MovimientoInventario::create([
            'id_sucursal'        => $idSucursal,
            'id_variante'        => $idVariante,
            'id_tipo_movimiento' => $idTipoMovimiento,
            'id_usuario'         => $idUsuario,
            'cantidad'           => $cantidad, // Positivo indica la cantidad del movimiento
            'saldo_resultante'   => $stock->stock_actual,
            'motivo'             => $motivo,
            'created_at'         => now(),
        ]);
    }
}
