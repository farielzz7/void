<?php

namespace App\Services;

use App\Models\Orden;
use App\Models\MetodoPagoPos;
use App\Models\AbonoCreditoCliente;

class CreditService
{
    /**
     * Procesa los pagos de una orden para detectar si se dio crédito ("Fió").
     * Si es así, aumenta la deuda del cliente.
     */
    public function procesarCargoPorVenta(Orden $orden)
    {
        if (!$orden->id_cliente) {
            return; // No se puede dar crédito sin un cliente asignado
        }

        $cliente = $orden->cliente;
        if (!$cliente) {
            return;
        }

        $montoCreditoTotal = 0;

        foreach ($orden->pagos as $pago) {
            // Buscamos si el método de pago utilizado se llama "Crédito" o "Fiar"
            $metodo = MetodoPagoPos::find($pago->id_metodo_pago);
            
            if ($metodo && (stripos($metodo->nombre, 'crédito') !== false || 
                            stripos($metodo->nombre, 'credito') !== false || 
                            stripos($metodo->nombre, 'fiar') !== false)) {
                $montoCreditoTotal += $pago->monto;
            }
        }

        if ($montoCreditoTotal > 0) {
            // Aumentamos la deuda del cliente
            $saldoAnterior = $cliente->saldo_deudor_actual;
            $cliente->saldo_deudor_actual += $montoCreditoTotal;
            $cliente->save();

            // NOTA: Lo ideal aquí es tener una tabla `movimientos_credito_cliente` para registrar
            // este "Cargo" de manera inmutable (como un estado de cuenta).
            // Por ahora, simularemos el registro en la tabla que existe (abonos) con notas claras
            // o simplemente confiaremos en que el 'total' de la orden y su método de pago son el comprobante.
        }
    }
}
