<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Carrito;
use Illuminate\Support\Facades\Auth;

class CarritoController extends Controller
{
    // Mostrar los productos del carrito del usuario autenticado
    public function index()
    {
        $idUsuario = Auth::id();
        
        // Obtenemos los items del carrito junto con la información del producto
        $carrito = Carrito::where('idUsuario', $idUsuario)->with('producto')->get();

        return view('carrito.index', compact('carrito'));
    }

    // Agregar productos al carrito
    public function agregar(Request $request, $idProducto)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión para agregar productos al carrito.');
        }

        $idUsuario = Auth::id();

        $itemCarrito = Carrito::where('idUsuario', $idUsuario)
                            ->where('idProducto', $idProducto)
                            ->first();

        if ($itemCarrito) {
            $itemCarrito->cantidad += 1;
            $itemCarrito->save();
        } else {
            Carrito::create([
                'idUsuario' => $idUsuario,
                'idProducto' => $idProducto,
                'cantidad' => 1,
            ]);
        }

        return redirect()->back()->with('success', '¡Producto agregado al carrito con éxito!');
    }

    // Eliminar un producto individual del carrito
    public function destroy($id)
    {
        $item = Carrito::where('idCarrito', $id)
                       ->where('idUsuario', Auth::id())
                       ->first();

        if ($item) {
            $item->delete();
        }

        return redirect()->route('carrito.index')->with('success', 'Producto eliminado del carrito.');
    }

    // Actualizar la cantidad de un producto en el carrito (+ o -)
    public function actualizarCantidad(Request $request, $id)
    {
        $item = Carrito::where('idCarrito', $id)
                       ->where('idUsuario', Auth::id())
                       ->first();

        if ($item) {
            $accion = $request->input('accion');

            if ($accion === 'incrementar') {
                $item->cantidad += 1;
                $item->save();
            } elseif ($accion === 'decrementar') {
                if ($item->cantidad > 1) {
                    $item->cantidad -= 1;
                    $item->save();
                } else {
                    // Si la cantidad es 1 y decremente, opcionalmente podemos eliminarlo o dejarlo en 1
                    $item->delete();
                }
            }
        }

        return redirect()->route('carrito.index')->with('success', 'Cantidad actualizada correctamente.');
    }
}