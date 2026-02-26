<?php

namespace App\Http\Controllers\Fidelidad;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cliente;
use App\Models\MovimientosFidelidad;

class FidelidadController extends Controller
{
    /** Registrar compra (Promo 7+1)*/
     public function registrarCompra(Request $request)
    {
        $request->validate([
            'qr_token' => 'required|string'
        ]);

        $cliente = Cliente::where('qr_token', $request->qr_token)->firstOrFail();

        // 🔥 sumar compras
        $cliente->compras_ciclo = ($cliente->compras_ciclo ?? 0) + 1;
        $cliente->compras_totales = ($cliente->compras_totales ?? 0) + 1;

        $mensaje = 'Compra registrada';

        // 🎁 regla: al llegar a 7 → gana café
        if ($cliente->compras_ciclo >= 7) {
            $cliente->recompensas_disponibles = ($cliente->recompensas_disponibles ?? 0) + 1;
            $cliente->compras_ciclo = 0;
            $mensaje = '¡Cliente ganó un café gratis!';
        }

        $cliente->save();

        // 📝 registrar movimiento
            MovimientosFidelidad::create([
            'cliente_id' => $cliente->id,
            'tipo' => 'compra',
            'cantidad' => 1,
            'descripcion' => 'Compra registrada desde mostrador'
        ]);

        return response()->json([
            'cliente' => $cliente->nombre,
            'compras_ciclo' => $cliente->compras_ciclo,
            'compras_totales' => $cliente->compras_totales,
            'recompensas_disponibles' => $cliente->recompensas_disponibles,
            'mensaje' => $mensaje
        ]);
    }

    /**
 * Canjear café gratis
 */
    public function canjearRecompensa(Request $request)
    {
        $request->validate([
            'qr_token' => 'required|string'
        ]);

        $cliente = Cliente::where('qr_token', $request->qr_token)->firstOrFail();

        // 🚫 no tiene recompensas
        if ($cliente->recompensas_disponibles <= 0) {
            return response()->json([
                'ok' => false,
                'mensaje' => 'El cliente no tiene cafés gratis disponibles'
            ], 422);
        }

        // ✅ descontar recompensa
        $cliente->recompensas_disponibles -= 1;
        $cliente->save();

        // 📝 registrar movimiento
        MovimientosFidelidad::create([
            'cliente_id' => $cliente->id,
            'tipo' => 'recompensa_canjeada',
            'cantidad' => 1,
            'descripcion' => 'Café gratis canjeado'
        ]);

        return response()->json([
            'ok' => true,
            'cliente' => $cliente->nombre,
            'recompensas_restantes' => $cliente->recompensas_disponibles,
            'mensaje' => 'Café gratis canjeado correctamente'
        ]);
    }

    /**
     * Consultar estado del cliente
     */
    public function estado($qr_token)
    {
        $cliente = Cliente::where('qr_token', $qr_token)->firstOrFail();

        $cafesParaPremio = max(0, 7 - $cliente->compras_ciclo);

        $porcentaje = ($cliente->compras_ciclo / 7) * 100;

        return response()->json([
            'cliente' => $cliente->nombre,
            'compras_ciclo' => $cliente->compras_ciclo,
            'compras_totales' => $cliente->compras_totales,
            'recompensas_disponibles' => $cliente->recompensas_disponibles,
            'cafes_para_premio' => $cafesParaPremio,
            'progreso_porcentaje' => round($porcentaje, 2),
        ]);
    }


}
