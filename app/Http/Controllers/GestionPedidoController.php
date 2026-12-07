<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class GestionPedidoController extends Controller
{
    private const ESTADOS = [
        'pendiente',
        'en_preparacion',
        'disponible',
        'entregado',
        'cancelado',
    ];

    private function accionesPorRol(string $rol): array
    {
        return match ($rol) {
            'cajero' => [
                'pendiente' => ['en_preparacion', 'cancelado'],
                'disponible' => ['entregado'],
            ],

            'cocinero' => [
                'en_preparacion' => ['disponible', 'cancelado'],
            ],

            'admin' => [
                'pendiente' => ['en_preparacion', 'cancelado'],
                'en_preparacion' => ['disponible', 'cancelado'],
                'disponible' => ['entregado'],
            ],

            default => [],
        };
    }

    // Mostrar pedidos al personal de la cafetería
    public function index(Request $request)
    {
        $datos = $request->validate([
            'estado' => [
                'nullable',
                'string',
                Rule::in(['todos', ...self::ESTADOS]),
            ],
        ]);

        $estado = $datos['estado'] ?? 'todos';

        $consulta = Order::with(['usuario', 'items'])
            ->orderBy('id', 'desc');

        if ($estado !== 'todos') {
            $consulta->where('estado', $estado);
        }

        $pedidos = $consulta
            ->paginate(10)
            ->withQueryString();

        $acciones = $this->accionesPorRol(
            $request->user()->rol
        );

        return view('pedidos.gestion', compact(
            'pedidos',
            'acciones',
            'estado'
        ));
    }

    // Cambiar el estado de un pedido
    public function actualizarEstado(Request $request, Order $pedido)
    {
        $datos = $request->validate([
            'estado' => [
                'required',
                'string',
                Rule::in(self::ESTADOS),
            ],
        ]);

        $acciones = $this->accionesPorRol(
            $request->user()->rol
        );

        $actualizado = DB::transaction(function () use (
            $pedido,
            $datos,
            $acciones
        ) {
            // Bloquear el pedido durante la actualización
            $pedidoActual = Order::whereKey($pedido->id)
                ->lockForUpdate()
                ->firstOrFail();

            $permitidos = $acciones[$pedidoActual->estado] ?? [];

            // Impedir cambios de estado no autorizados
            if (!in_array($datos['estado'], $permitidos, true)) {
                return false;
            }

            $pedidoActual->update([
                'estado' => $datos['estado'],
            ]);

            return true;
        });

        if (!$actualizado) {
            return redirect()
                ->route('gestion.pedidos.index')
                ->with(
                    'error',
                    'No tenés permiso para ese cambio o el pedido ya cambió de estado.'
                );
        }

        return redirect()
            ->route('gestion.pedidos.index')
            ->with('success', 'Estado del pedido actualizado correctamente.');
    }
}
