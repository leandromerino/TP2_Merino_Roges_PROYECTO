<?php

namespace App\Http\Controllers;

use App\Models\Horario;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PedidoController extends Controller
{
    // Agregar producto al carrito
    public function agregar(Request $request)
    {
        $datos = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'cantidad' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $producto = Product::findOrFail($datos['product_id']);

        if (!$producto->available) {
            return back()->with(
                'error',
                'El producto no está disponible.'
            );
        }

        $carrito = $request->session()->get('carrito', []);

        $cantidadActual = (int) ($carrito[$producto->id] ?? 0);

        $cantidadNueva = $cantidadActual + (int) $datos['cantidad'];

        if ($cantidadNueva > 20) {
            return back()->with(
                'error',
                'Podés agregar hasta 20 unidades de cada producto.'
            );
        }

        $carrito[$producto->id] = $cantidadNueva;

        $request->session()->put('carrito', $carrito);

        return redirect()
            ->route('carrito.index')
            ->with('success', 'Producto agregado al carrito.');
    }

    // Mostrar carrito
    public function carrito(Request $request)
    {
        $carrito = $request->session()->get('carrito', []);

        $productos = Product::whereIn('id', array_keys($carrito))
            ->get()
            ->keyBy('id');

        $items = [];
        $totalCentavos = 0;
        $hayNoDisponibles = false;

        foreach ($carrito as $id => $cantidad) {
            $producto = $productos->get((int) $id);

            $disponible = $producto && (bool) $producto->available;

            if (!$disponible) {
                $hayNoDisponibles = true;
            }

            $precioCentavos = $disponible
                ? (int) round((float) $producto->price * 100)
                : 0;

            $subtotalCentavos = $precioCentavos * (int) $cantidad;

            $items[] = [
                'id' => (int) $id,
                'producto' => $producto,
                'cantidad' => (int) $cantidad,
                'disponible' => $disponible,
                'subtotal' => $subtotalCentavos / 100,
            ];

            $totalCentavos += $subtotalCentavos;
        }

        $total = $totalCentavos / 100;

        // Comprobar si la cafetería recibe pedidos
        $estadoHorario = Horario::estadoActual();

        return view('carrito.index', compact(
            'items',
            'total',
            'hayNoDisponibles',
            'estadoHorario'
        ));
    }

    // Cambiar cantidad
    public function actualizar(Request $request, int $productId)
    {
        $datos = $request->validate([
            'cantidad' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $carrito = $request->session()->get('carrito', []);

        if (!isset($carrito[$productId])) {
            return redirect()->route('carrito.index');
        }

        $carrito[$productId] = (int) $datos['cantidad'];

        $request->session()->put('carrito', $carrito);

        return redirect()
            ->route('carrito.index')
            ->with('success', 'Cantidad actualizada.');
    }

    // Quitar producto
    public function quitar(Request $request, int $productId)
    {
        $carrito = $request->session()->get('carrito', []);

        unset($carrito[$productId]);

        $request->session()->put('carrito', $carrito);

        return redirect()
            ->route('carrito.index')
            ->with('success', 'Producto quitado del carrito.');
    }

    // Confirmar pedido
    public function confirmar(Request $request)
    {
        // Impedir pedidos cuando CaféMR está cerrado
        $estadoHorario = Horario::estadoActual();

        if (!$estadoHorario['abierto']) {
            return redirect()
                ->route('carrito.index')
                ->with('error', $estadoHorario['mensaje']);
        }

        $carrito = $request->session()->get('carrito', []);

        if (empty($carrito)) {
            return redirect()
                ->route('carrito.index')
                ->with('error', 'Tu carrito está vacío.');
        }

        $pedido = DB::transaction(function () use ($request, $carrito) {

            // Verificar nuevamente los horarios antes de guardar
            $estadoHorario = Horario::estadoActual();

            if (!$estadoHorario['abierto']) {
                throw ValidationException::withMessages([
                    'carrito' => $estadoHorario['mensaje'],
                ]);
            }

            $productos = Product::whereIn('id', array_keys($carrito))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($productos->count() !== count($carrito)) {
                throw ValidationException::withMessages([
                    'carrito' => 'Algunos productos ya no existen. Quitar esos productos del carrito.',
                ]);
            }

            $detalles = [];
            $totalCentavos = 0;

            foreach ($carrito as $id => $cantidad) {
                $producto = $productos->get((int) $id);

                $cantidad = (int) $cantidad;

                if (!$producto || !$producto->available) {
                    throw ValidationException::withMessages([
                        'carrito' => 'Hay productos no disponibles en tu carrito.',
                    ]);
                }

                if ($cantidad < 1 || $cantidad > 20) {
                    throw ValidationException::withMessages([
                        'carrito' => 'La cantidad de productos no es válida.',
                    ]);
                }

                $precioCentavos = (int) round(
                    (float) $producto->price * 100
                );

                $subtotalCentavos = $precioCentavos * $cantidad;

                $detalles[] = [
                    'product_id' => $producto->id,
                    'nombre_producto' => $producto->name,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $precioCentavos / 100,
                    'subtotal' => $subtotalCentavos / 100,
                ];

                $totalCentavos += $subtotalCentavos;
            }

            $pedido = Order::create([
                'user_id' => $request->user()->id,
                'estado' => 'pendiente',
                'total' => $totalCentavos / 100,
            ]);

            $pedido->items()->createMany($detalles);

            return $pedido;
        });

        $request->session()->forget('carrito');

        return redirect()
            ->route('pedidos.index')
            ->with(
                'success',
                'Pedido ' . $pedido->numero . ' confirmado correctamente.'
            );
    }

    // Historial de pedidos del cliente
    public function misPedidos(Request $request)
    {
        $pedidos = Order::where('user_id', $request->user()->id)
            ->with('items')
            ->orderBy('id', 'desc')
            ->paginate(5);

        return view('pedidos.index', compact('pedidos'));
    }
}
